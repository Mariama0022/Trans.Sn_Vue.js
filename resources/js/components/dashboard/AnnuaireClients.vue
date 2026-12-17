<script setup>
import { ref, computed } from 'vue';
import { usePagination } from '@/composables/usePagination';
import BarreRechercheFiltre from '@/components/common/BarreRechercheFiltre.vue';
import PaginationNav from '@/components/common/PaginationNav.vue';

const props = defineProps({
    clients: {
        type: Array,
        default: () => [],
    },
});

defineEmits(['choisirClient']);

const recherche = ref('');
const filtrePrefixe = ref('tous');

const optionsPrefixe = [
    { value: 'tous', label: 'Tous les numéros' },
    { value: '77', label: 'Orange (77)' },
    { value: '78', label: 'Orange (78)' },
    { value: '76', label: 'Free (76)' },
    { value: '70', label: 'Expresso (70)' },
    { value: '75', label: 'Promobile (75)' },
];

const clientsFiltres = computed(() => {
    return props.clients.filter((client) => {
        if (filtrePrefixe.value !== 'tous') {
            if (!client.telephone.startsWith(filtrePrefixe.value)) {
                return false;
            }
        }

        if (!recherche.value.trim()) return true;
        const terme = recherche.value.toLowerCase().trim();
        const nomComplet = `${client.prenom} ${client.nom}`.toLowerCase();
        const tel = client.telephone.toLowerCase();

        return nomComplet.includes(terme) || tel.includes(terme);
    });
});

const pagination = usePagination(clientsFiltres, 4);
</script>

<template>
    <div class="section-annuaire-clients">
        <div class="entete-section-annuaire">
            <div>
                <h2>👥 Annuaire des Clients ({{ clients.length }})</h2>
                <p class="description-section">
                    Consultez la liste des clients inscrits pour initier rapidement un transfert ou un dépôt.
                </p>
            </div>
        </div>

        <BarreRechercheFiltre
            v-model="recherche"
            v-model:filtre="filtrePrefixe"
            :options-filtre="optionsPrefixe"
            placeholder="Rechercher un client par nom, prénom ou téléphone..."
        />

        <div v-if="clientsFiltres.length === 0" class="aucun-enregistrement">
            <p>Aucun client ne correspond à votre recherche.</p>
        </div>

        <div v-else class="table-conteneur">
            <table class="table-transactions">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Numéro de téléphone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="client in pagination.elementsPagines" :key="client.id">
                        <td class="text-gras">
                            👤 {{ client.prenom }} {{ client.nom }}
                        </td>
                        <td class="font-mono">
                            🇸🇳 +221 {{ client.telephone }}
                        </td>
                        <td>
                            <button
                                type="button"
                                class="btn-action-recharger"
                                @click="$emit('choisirClient', client.telephone)"
                            >
                                💸 Envoyer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationNav :pagination="pagination" />
        </div>
    </div>
</template>
