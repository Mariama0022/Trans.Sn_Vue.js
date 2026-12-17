<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { usePagination } from '@/composables/usePagination';
import BarreRechercheFiltre from '@/components/common/BarreRechercheFiltre.vue';
import PaginationNav from '@/components/common/PaginationNav.vue';

const props = defineProps({
    distributeurs: {
        type: Array,
        default: () => [],
    },
    role: {
        type: String,
        required: true,
    },
});

defineEmits(['recharger']);

const messageErreurDistributeur = ref('');
const messageSuccesDistributeur = ref('');

const recherche = ref('');
const filtreSolde = ref('tous');

const optionsFiltre = [
    { value: 'tous', label: 'Tous les distributeurs' },
    { value: 'positif', label: 'Solde approvisionné (> 0 FCFA)' },
    { value: 'zero', label: 'Solde épuisé (0 FCFA)' },
];

const formDistributeur = useForm({
    nom: '',
    prenom: '',
    telephone: '',
    password: '',
});

const distributeursFiltres = computed(() => {
    return props.distributeurs.filter((d) => {
        const solde = Number(d.solde || 0);
        if (filtreSolde.value === 'positif' && solde <= 0) return false;
        if (filtreSolde.value === 'zero' && solde > 0) return false;

        if (!recherche.value.trim()) return true;
        const terme = recherche.value.toLowerCase().trim();
        const nomComplet = `${d.prenom} ${d.nom}`.toLowerCase();
        const tel = (d.telephone || '').toLowerCase();
        const createur = d.cree_par ? `${d.cree_par.prenom} ${d.cree_par.nom}`.toLowerCase() : '';

        return nomComplet.includes(terme) || tel.includes(terme) || createur.includes(terme);
    });
});

const pagination = usePagination(distributeursFiltres, 3);

function validerEtCreerDistributeur() {
    messageErreurDistributeur.value = '';
    messageSuccesDistributeur.value = '';

    if (!formDistributeur.prenom.trim() || !formDistributeur.nom.trim()) {
        messageErreurDistributeur.value = 'Veuillez saisir le prénom et le nom du distributeur.';
        return;
    }

    let tel = formDistributeur.telephone.replace(/\s+/g, '').replace(/^(\+221|221)/, '');
    formDistributeur.telephone = tel;

    const regexSenegal = /^(77|78|76|75|70)[0-9]{7}$/;
    if (!regexSenegal.test(tel)) {
        messageErreurDistributeur.value = 'Le numéro doit comporter 9 chiffres et commencer par 77, 78, 76, 75 ou 70.';
        return;
    }

    if (formDistributeur.password.length < 8) {
        messageErreurDistributeur.value = 'Le mot de passe doit comporter au moins 8 caractères.';
        return;
    }

    formDistributeur.post('/distributeur/creer', {
        preserveScroll: true,
        onSuccess: () => {
            messageSuccesDistributeur.value = 'Nouveau distributeur créé avec succès !';
            formDistributeur.reset();
        },
        onError: (errors) => {
            if (errors.telephone) {
                messageErreurDistributeur.value = errors.telephone;
            } else if (errors.password) {
                messageErreurDistributeur.value = errors.password;
            } else {
                messageErreurDistributeur.value = 'Erreur lors de la création du distributeur.';
            }
        },
    });
}
</script>

<template>
    <div class="section-gestion-distributeurs">
        <div class="entete-avec-action">
            <div>
                <h2>
                    {{ role === 'admin'
                        ? 'Réseau des Distributeurs (' + distributeurs.length + ')'
                        : 'Mes Sous-Distributeurs créés (' + distributeurs.length + ')' }}
                </h2>
                <p class="description-section">
                    {{ role === 'admin'
                        ? 'Tous les distributeurs de la plateforme Trans.Sn.'
                        : 'Distributeurs que vous avez créés et que vous pouvez alimenter en crédit.' }}
                </p>
            </div>
        </div>

        <div class="carte carte-creation-distrib">
            <div class="entete-creation">
                <h3>➕ Créer un nouveau compte distributeur</h3>
                <p>Le distributeur sera automatiquement rattaché à votre compte comme créateur.</p>
            </div>

            <div v-if="messageErreurDistributeur" class="alerte alerte-erreur">
                ⚠️ {{ messageErreurDistributeur }}
            </div>
            <div v-if="messageSuccesDistributeur" class="alerte alerte-succes">
                ✅ {{ messageSuccesDistributeur }}
            </div>

            <form @submit.prevent="validerEtCreerDistributeur" class="formulaire-grid">
                <div class="champ">
                    <label for="prenomDistrib">Prénom</label>
                    <input
                        id="prenomDistrib"
                        v-model="formDistributeur.prenom"
                        type="text"
                        placeholder="Ex: Ibrahima"
                        class="champ-input"
                        required
                    />
                </div>

                <div class="champ">
                    <label for="nomDistrib">Nom</label>
                    <input
                        id="nomDistrib"
                        v-model="formDistributeur.nom"
                        type="text"
                        placeholder="Ex: Sow"
                        class="champ-input"
                        required
                    />
                </div>

                <div class="champ">
                    <label for="telDistrib">Numéro de téléphone</label>
                    <input
                        id="telDistrib"
                        v-model="formDistributeur.telephone"
                        type="tel"
                        placeholder="Ex: 771234567"
                        class="champ-input"
                        required
                    />
                    <small class="champ-aide">Format sénégalais (ex: 77XXXXXXX)</small>
                </div>

                <div class="champ">
                    <label for="passDistrib">Mot de passe temporaire</label>
                    <input
                        id="passDistrib"
                        v-model="formDistributeur.password"
                        type="password"
                        placeholder="8 caractères minimum"
                        class="champ-input"
                        minlength="8"
                        required
                    />
                    <small class="champ-aide">Pour sa première connexion</small>
                </div>

                <div class="champ-bouton">
                    <button
                        type="submit"
                        class="btn-valider"
                        :disabled="formDistributeur.processing"
                    >
                        {{ formDistributeur.processing ? 'Création en cours...' : 'Enregistrer le distributeur' }}
                    </button>
                </div>
            </form>
        </div>

        <BarreRechercheFiltre
            v-if="distributeurs.length > 0"
            v-model="recherche"
            v-model:filtre="filtreSolde"
            :options-filtre="optionsFiltre"
            placeholder="Rechercher un distributeur par nom, prénom ou téléphone..."
        />

        <div v-if="distributeurs.length === 0" class="aucun-enregistrement">
            <p>Aucun distributeur enregistré pour le moment. Utilisez le formulaire ci-dessus pour en ajouter un.</p>
        </div>

        <div v-else-if="distributeursFiltres.length === 0" class="aucun-enregistrement">
            <p>Aucun distributeur ne correspond à vos critères de recherche.</p>
        </div>

        <div v-else class="table-conteneur">
            <table class="table-transactions">
                <thead>
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Téléphone</th>
                        <th>Solde actuel</th>
                        <th v-if="role === 'admin'">Créé par</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="distrib in pagination.elementsPagines" :key="distrib.id">
                        <td class="text-gras">
                            🏪 {{ distrib.prenom }} {{ distrib.nom }}
                        </td>
                        <td class="font-mono">
                            🇸🇳 +221 {{ distrib.telephone }}
                        </td>
                        <td class="text-gras montant-cell montant-recu">
                            {{ Number(distrib.solde).toLocaleString('fr-FR') }} FCFA
                        </td>
                        <td v-if="role === 'admin'">
                            {{ distrib.cree_par ? distrib.cree_par.prenom + ' ' + distrib.cree_par.nom : 'Admin / Racine' }}
                        </td>
                        <td>
                            <button
                                type="button"
                                class="btn-action-recharger"
                                @click="$emit('recharger', distrib.telephone)"
                            >
                                💸 Recharger
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationNav :pagination="pagination" />
        </div>
    </div>
</template>
