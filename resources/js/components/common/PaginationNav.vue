<script setup>
import { computed } from 'vue';

const props = defineProps({
    pagination: {
        type: Object,
        required: true,
    },
    taillesDisponibles: {
        type: Array,
        default: () => [3, 5, 10],
    },
});

function val(propriete) {
    if (propriete === undefined || propriete === null) return 0;
    return typeof propriete === 'object' && 'value' in propriete ? propriete.value : propriete;
}

const totalElements = computed(() => Number(val(props.pagination.totalElements)) || 0);
const totalPages = computed(() => Math.max(1, Number(val(props.pagination.totalPages)) || 1));
const pageCourante = computed(() => Math.max(1, Number(val(props.pagination.pageCourante)) || 1));
const indexDebut = computed(() => Number(val(props.pagination.indexDebut)) || 0);
const indexFin = computed(() => Number(val(props.pagination.indexFin)) || 0);
const tailleActuelle = computed(() => Number(val(props.pagination.elementsParPage)) || 5);
const aPrecedente = computed(() => Boolean(val(props.pagination.aPagePrecedente)));
const aSuivante = computed(() => Boolean(val(props.pagination.aPageSuivante)));

const listePages = computed(() => {
    const pages = [];
    const max = totalPages.value;
    for (let i = 1; i <= max; i++) {
        pages.push(i);
    }
    return pages;
});
</script>

<template>
    <div v-if="totalElements > 0" class="pagination-conteneur">
        <div class="pagination-info">
            Affichage de <strong>{{ indexDebut }}</strong> à <strong>{{ indexFin }}</strong> sur <strong>{{ totalElements }}</strong>
        </div>

        <div v-if="props.pagination.changerTaille && totalElements > 3" class="pagination-taille">
            <label for="select-taille-pagination">Par page :</label>
            <select
                id="select-taille-pagination"
                :value="tailleActuelle"
                class="select-pagination-taille"
                @change="props.pagination.changerTaille(Number($event.target.value))"
            >
                <option v-for="t in taillesDisponibles" :key="t" :value="t">
                    {{ t }}
                </option>
            </select>
        </div>

        <div class="pagination-boutons">
            <button
                type="button"
                class="btn-page"
                :disabled="!aPrecedente"
                @click="props.pagination.pagePrecedente()"
            >
                ← Précédent
            </button>

            <div v-if="totalPages > 1" class="pagination-numeros">
                <button
                    v-for="p in listePages"
                    :key="p"
                    type="button"
                    class="btn-page-num"
                    :class="{ 'btn-page-actif': p === pageCourante }"
                    @click="props.pagination.allerPage(p)"
                >
                    {{ p }}
                </button>
            </div>
            <span v-else class="page-indicateur">
                Page <strong>1</strong> sur <strong>1</strong>
            </span>

            <button
                type="button"
                class="btn-page"
                :disabled="!aSuivante"
                @click="props.pagination.pageSuivante()"
            >
                Suivant →
            </button>
        </div>
    </div>
</template>
