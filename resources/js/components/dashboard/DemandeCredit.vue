<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    ouvert: {
        type: Boolean,
        default: false,
    },
    responsable: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['fermer']);

const formCredit = useForm({
    montant: '',
});

const messageErreurCredit = ref('');

function validerEtEnvoyer() {
    messageErreurCredit.value = '';

    const montant = Number(formCredit.montant);
    if (!montant || isNaN(montant) || montant < 1000) {
        messageErreurCredit.value = 'Le montant minimum demandé est de 1 000 FCFA.';
        return;
    }

    formCredit.post('/demande-credit', {
        preserveScroll: true,
        onSuccess: () => {
            formCredit.reset();
            emit('fermer');
        },
        onError: (errors) => {
            messageErreurCredit.value = errors.montant || 'Erreur lors de l\'envoi de la demande.';
        },
    });
}
</script>

<template>
    <Teleport to="body">
        <div v-if="ouvert" class="modal-overlay" @click.self="$emit('fermer')">
            <div class="modal-boite">
                <div class="modal-header">
                    <h3>⚡ Demande de recharge de crédit</h3>
                    <button type="button" class="btn-fermer-modal" @click="$emit('fermer')">×</button>
                </div>

                <div class="modal-body">
                    <div class="encart-responsable">
                        <span class="encart-label">Destinataire de la demande :</span>
                        <strong class="encart-valeur">
                            👤 {{ responsable ? responsable.prenom + ' ' + responsable.nom + ' (+' + responsable.telephone + ')' : 'Super Administrateur (770000001)' }}
                        </strong>
                        <small>Votre demande lui sera transmise instantanément.</small>
                    </div>

                    <div v-if="messageErreurCredit" class="alerte alerte-erreur">
                        ⚠️ {{ messageErreurCredit }}
                    </div>

                    <form @submit.prevent="validerEtEnvoyer" class="form-modal">
                        <div class="champ">
                            <label for="montantCredit">Montant souhaité (FCFA)</label>
                            <input
                                id="montantCredit"
                                v-model.number="formCredit.montant"
                                type="number"
                                min="1000"
                                placeholder="Ex: 50000"
                                class="champ-input"
                                required
                            />
                            <small class="champ-aide">Montant minimum : 1 000 FCFA</small>
                        </div>

                        <div class="modal-actions">
                            <button
                                type="button"
                                class="btn-annuler"
                                @click="$emit('fermer')"
                            >
                                Annuler
                            </button>
                            <button
                                type="submit"
                                class="btn-valider"
                                :disabled="formCredit.processing"
                            >
                                {{ formCredit.processing ? 'Envoi en cours...' : 'Envoyer la demande' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </Teleport>
</template>
