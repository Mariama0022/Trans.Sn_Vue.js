<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    utilisateur: {
        type: Object,
        required: true,
    },
    destinatairePreselectionne: {
        type: String,
        default: '',
    },
});

defineEmits(['ouvrirScanner']);

const formTransfert = useForm({
    telephone: props.destinatairePreselectionne || '',
    montant: '',
});

watch(
    () => props.destinatairePreselectionne,
    (nouveauTel) => {
        if (nouveauTel) {
            formTransfert.telephone = nouveauTel;
        }
    }
);

const messageErreurTransfert = ref('');
const messageSuccesTransfert = ref('');

function validerEtEnvoyerTransfert() {
    messageErreurTransfert.value = '';
    messageSuccesTransfert.value = '';

    if (!formTransfert.telephone || !formTransfert.montant) {
        messageErreurTransfert.value = 'Veuillez saisir un numéro de téléphone et un montant.';
        return;
    }

    const montant = Number(formTransfert.montant);
    if (isNaN(montant) || montant <= 0) {
        messageErreurTransfert.value = 'Le montant doit être supérieur à 0 FCFA.';
        return;
    }

    let tel = formTransfert.telephone.replace(/\s+/g, '').replace(/^(\+221|221)/, '');
    formTransfert.telephone = tel;

    const regexSenegal = /^(77|78|76|75|70)[0-9]{7}$/;
    if (!regexSenegal.test(tel)) {
        messageErreurTransfert.value = 'Le numéro doit comporter 9 chiffres et commencer par 77, 78, 76, 75 ou 70.';
        return;
    }

    if (tel === props.utilisateur.telephone) {
        messageErreurTransfert.value = 'Vous ne pouvez pas envoyer d\'argent à votre propre numéro.';
        return;
    }

    if (montant > Number(props.utilisateur.solde)) {
        messageErreurTransfert.value = 'Solde insuffisant ! Votre solde actuel est de ' + Number(props.utilisateur.solde).toLocaleString('fr-FR') + ' FCFA.';
        return;
    }

    if (props.utilisateur.role === 'client') {
        if (tel === '770000001' || tel === '770000000') {
            messageErreurTransfert.value = 'Opération refusée : Un client ne peut envoyer de l\'argent qu\'à un autre client.';
            return;
        }
    }

    if (props.utilisateur.role === 'distributeur') {
        if (tel === '770000001') {
            messageErreurTransfert.value = 'Opération refusée : Vous ne pouvez pas transférer de fonds vers un compte Administrateur.';
            return;
        }
    }

    formTransfert.post('/transfert', {
        preserveScroll: true,
        onSuccess: () => {
            messageSuccesTransfert.value = props.utilisateur.role === 'client'
                ? 'Transfert d\'argent effectué avec succès !'
                : 'Opération effectuée avec succès !';
            formTransfert.reset();
        },
        onError: (errors) => {
            if (errors.telephone) {
                messageErreurTransfert.value = errors.telephone;
            } else if (errors.montant) {
                messageErreurTransfert.value = errors.montant;
            } else {
                messageErreurTransfert.value = 'Une erreur est survenue lors de l\'opération.';
            }
        },
    });
}
</script>

<template>
    <div id="section-transfert" class="section-transfert">
        <div class="carte-formulaire">
            <div class="entete-formulaire">
                <span class="icone-formulaire">💸</span>
                <div>
                    <h2>
                        {{ utilisateur.role === 'admin'
                            ? 'Transférer des fonds (Distributeur ou Client)'
                            : utilisateur.role === 'distributeur'
                                ? 'Effectuer une opération (Dépôt client ou Distributeur filleul)'
                                : 'Transférer de l\'argent' }}
                    </h2>
                    <p class="description-formulaire">
                        {{ utilisateur.role === 'admin'
                            ? 'Alimentez un distributeur ou effectuez un dépôt direct pour un client.'
                            : utilisateur.role === 'distributeur'
                                ? 'Rechargez le compte d\'un client ou alimentez un distributeur que vous avez vous-même créé.'
                                : 'Envoyez de l\'argent instantanément à un autre client Trans.Sn.' }}
                    </p>
                </div>
            </div>

            <div v-if="messageErreurTransfert" class="alerte alerte-erreur">
                ⚠️ {{ messageErreurTransfert }}
            </div>

            <div v-if="messageSuccesTransfert" class="alerte alerte-succes">
                ✅ {{ messageSuccesTransfert }}
            </div>

            <form @submit.prevent="validerEtEnvoyerTransfert" class="formulaire-grid">
                <div class="champ">
                    <div class="champ-label-action">
                        <label for="telephone">Numéro de téléphone du destinataire</label>
                        <button
                            type="button"
                            class="btn-scanner-qr-inline"
                            @click="$emit('ouvrirScanner')"
                        >
                            📷 Scanner un QR Code
                        </button>
                    </div>
                    <input
                        id="telephone"
                        v-model="formTransfert.telephone"
                        type="tel"
                        placeholder="Ex: 771234567"
                        class="champ-input"
                        required
                    />
                    <small class="champ-aide">Format sénégalais (ex: 77XXXXXXX, 78XXXXXXX...)</small>
                </div>

                <div class="champ">
                    <label for="montant">Montant à envoyer (FCFA)</label>
                    <input
                        id="montant"
                        v-model.number="formTransfert.montant"
                        type="number"
                        min="1"
                        placeholder="Ex: 5000"
                        class="champ-input"
                        required
                    />
                    <small class="champ-aide">Montant en Francs CFA</small>
                </div>

                <div class="champ-bouton">
                    <button
                        type="submit"
                        class="btn-valider"
                        :disabled="formTransfert.processing"
                    >
                        {{ formTransfert.processing ? 'Envoi en cours...' : 'Confirmer l\'opération' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
