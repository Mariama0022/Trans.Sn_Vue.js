<script setup>
import { ref, computed } from 'vue';
import { usePagination } from '@/composables/usePagination';
import BarreRechercheFiltre from '@/components/common/BarreRechercheFiltre.vue';
import PaginationNav from '@/components/common/PaginationNav.vue';

const props = defineProps({
    transactions: {
        type: Array,
        default: () => [],
    },
    utilisateurId: {
        type: Number,
        required: true,
    },
});

const recherche = ref('');
const filtreType = ref('tous');

const optionsType = [
    { value: 'tous', label: 'Toutes les opérations' },
    { value: 'depot', label: 'Dépôts' },
    { value: 'transfert', label: 'Transferts' },
];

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

const transactionsFiltrees = computed(() => {
    return props.transactions.filter((t) => {
        if (filtreType.value !== 'tous' && t.type !== filtreType.value) {
            return false;
        }

        if (!recherche.value.trim()) return true;
        const terme = recherche.value.toLowerCase().trim();

        const ref = (t.reference || '').toLowerCase();
        const exp = t.expediteur ? `${t.expediteur.prenom} ${t.expediteur.nom} ${t.expediteur.telephone}`.toLowerCase() : '';
        const dest = t.destinataire ? `${t.destinataire.prenom} ${t.destinataire.nom} ${t.destinataire.telephone}`.toLowerCase() : '';
        const montant = String(t.montant);

        return ref.includes(terme) || exp.includes(terme) || dest.includes(terme) || montant.includes(terme);
    });
});

const pagination = usePagination(transactionsFiltrees, 4);
</script>

<template>
    <div class="section-historique">
        <div class="section-titre-badge">
            <h2>Historique des transactions ({{ transactions.length }})</h2>
        </div>

        <BarreRechercheFiltre
            v-if="transactions.length > 0"
            v-model="recherche"
            v-model:filtre="filtreType"
            :options-filtre="optionsType"
            placeholder="Rechercher par référence, expéditeur, destinataire ou montant..."
        />

        <div v-if="transactions.length === 0" class="aucun-enregistrement">
            <p>Aucune transaction enregistrée pour le moment.</p>
        </div>

        <div v-else-if="transactionsFiltrees.length === 0" class="aucun-enregistrement">
            <p>Aucune transaction ne correspond à vos critères de recherche.</p>
        </div>

        <div v-else class="table-conteneur">
            <table class="table-transactions">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Expéditeur</th>
                        <th>Destinataire</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="t in pagination.elementsPagines" :key="t.id">
                        <td class="font-mono text-gras">{{ t.reference }}</td>
                        <td>{{ formaterDate(t.created_at) }}</td>
                        <td>
                            <span class="badge-type" :class="t.type === 'depot' ? 'type-depot' : 'type-transfert'">
                                {{ t.type === 'depot' ? 'Dépôt' : 'Transfert' }}
                            </span>
                        </td>
                        <td>
                            {{ t.expediteur ? t.expediteur.prenom + ' ' + t.expediteur.nom : 'Système' }}
                        </td>
                        <td>
                            {{ t.destinataire ? t.destinataire.prenom + ' ' + t.destinataire.nom : '-' }}
                        </td>
                        <td class="montant-cell" :class="t.destinataire_id === utilisateurId ? 'montant-recu' : 'montant-envoye'">
                            {{ t.destinataire_id === utilisateurId ? '+' : '-' }}
                            {{ Number(t.montant).toLocaleString('fr-FR') }} FCFA
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationNav :pagination="pagination" />
        </div>
    </div>
</template>
