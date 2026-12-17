<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { usePagination } from '@/composables/usePagination';
import BarreRechercheFiltre from '@/components/common/BarreRechercheFiltre.vue';
import PaginationNav from '@/components/common/PaginationNav.vue';

const props = defineProps({
    demandesRecues: {
        type: Array,
        default: () => [],
    },
    demandesEnvoyees: {
        type: Array,
        default: () => [],
    },
    estDistributeur: {
        type: Boolean,
        default: false,
    },
});

const recherche = ref('');
const filtreStatut = ref('tous');

const optionsStatut = [
    { value: 'tous', label: 'Tous les statuts' },
    { value: 'en_attente', label: 'En attente' },
    { value: 'validee', label: 'Validées' },
    { value: 'refusee', label: 'Refusées' },
];

const nbDemandesEnAttente = computed(() => {
    return props.demandesRecues.filter((d) => d.statut === 'en_attente').length;
});

function formaterDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function validerDemande(id) {
    if (confirm('Voulez-vous recharger ce distributeur ? Le montant sera débité de votre solde.')) {
        router.post(`/demande-credit/${id}/valider`, {}, { preserveScroll: true });
    }
}

function refuserDemande(id) {
    if (confirm('Confirmez-vous le refus de cette demande de crédit ?')) {
        router.post(`/demande-credit/${id}/refuser`, {}, { preserveScroll: true });
    }
}

const demandesRecuesFiltrees = computed(() => {
    return props.demandesRecues.filter((d) => {
        if (filtreStatut.value !== 'tous' && d.statut !== filtreStatut.value) {
            return false;
        }

        if (!recherche.value.trim()) return true;
        const terme = recherche.value.toLowerCase().trim();

        const nomDemandeur = d.demandeur ? `${d.demandeur.prenom} ${d.demandeur.nom}`.toLowerCase() : '';
        const tel = d.demandeur ? (d.demandeur.telephone || '').toLowerCase() : '';
        const montant = String(d.montant);

        return nomDemandeur.includes(terme) || tel.includes(terme) || montant.includes(terme);
    });
});

const paginationRecues = usePagination(demandesRecuesFiltrees, 5);
const paginationEnvoyees = usePagination(() => props.demandesEnvoyees, 5);
</script>

<template>
    <div>
        <div v-if="demandesRecues.length > 0" class="section-demandes-recues">
            <div class="section-titre-badge">
                <h2>Demandes de crédit reçues</h2>
                <span v-if="nbDemandesEnAttente > 0" class="badge-alerte">
                    {{ nbDemandesEnAttente }} en attente
                </span>
            </div>

            <BarreRechercheFiltre
                v-model="recherche"
                v-model:filtre="filtreStatut"
                :options-filtre="optionsStatut"
                placeholder="Rechercher par demandeur, numéro ou montant..."
            />

            <div v-if="demandesRecuesFiltrees.length === 0" class="aucun-enregistrement">
                <p>Aucune demande ne correspond à vos critères de recherche.</p>
            </div>

            <div v-else class="table-conteneur">
                <table class="table-transactions">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Distributeur demandeur</th>
                            <th>Téléphone</th>
                            <th>Montant demandé</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="d in paginationRecues.elementsPagines" :key="d.id">
                            <td>{{ formaterDate(d.created_at) }}</td>
                            <td class="text-gras">
                                {{ d.demandeur ? d.demandeur.prenom + ' ' + d.demandeur.nom : 'Inconnu' }}
                            </td>
                            <td class="font-mono">
                                {{ d.demandeur ? d.demandeur.telephone : '-' }}
                            </td>
                            <td class="text-gras montant-cell montant-recu">
                                {{ Number(d.montant).toLocaleString('fr-FR') }} FCFA
                            </td>
                            <td>
                                <span
                                    class="badge-statut"
                                    :class="{
                                        'statut-attente': d.statut === 'en_attente',
                                        'statut-validee': d.statut === 'validee',
                                        'statut-refusee': d.statut === 'refusee',
                                    }"
                                >
                                    {{ d.statut === 'en_attente' ? 'En attente' : d.statut === 'validee' ? 'Validée' : 'Refusée' }}
                                </span>
                            </td>
                            <td>
                                <div v-if="d.statut === 'en_attente'" class="actions-boutons">
                                    <button
                                        type="button"
                                        class="btn-action-valider"
                                        @click="validerDemande(d.id)"
                                    >
                                        ✓ Valider (Recharger)
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-action-refuser"
                                        @click="refuserDemande(d.id)"
                                    >
                                        ✕ Refuser
                                    </button>
                                </div>
                                <span v-else class="texte-grise">—</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <PaginationNav :pagination="paginationRecues" />
            </div>
        </div>

        <div v-if="estDistributeur && demandesEnvoyees.length > 0" class="section-historique-demandes">
            <h2>Mes demandes de crédit envoyées</h2>
            <div class="table-conteneur">
                <table class="table-transactions">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Destinataire</th>
                            <th>Montant demandé</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="demande in paginationEnvoyees.elementsPagines" :key="demande.id">
                            <td>{{ formaterDate(demande.created_at) }}</td>
                            <td>
                                {{ demande.destinataire ? demande.destinataire.prenom + ' ' + demande.destinataire.nom : 'Responsable' }}
                            </td>
                            <td class="text-gras">
                                {{ Number(demande.montant).toLocaleString('fr-FR') }} FCFA
                            </td>
                            <td>
                                <span
                                    class="badge-statut"
                                    :class="{
                                        'statut-attente': demande.statut === 'en_attente',
                                        'statut-validee': demande.statut === 'validee',
                                        'statut-refusee': demande.statut === 'refusee',
                                    }"
                                >
                                    {{ demande.statut === 'en_attente' ? 'En attente' : demande.statut === 'validee' ? 'Validée' : 'Refusée' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <PaginationNav :pagination="paginationEnvoyees" />
            </div>
        </div>
    </div>
</template>
