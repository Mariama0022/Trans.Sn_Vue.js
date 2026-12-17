import { ref, computed, reactive, watch, unref } from 'vue';

export function usePagination(source, tailleParDefaut = 5) {
    const pageCourante = ref(1);
    const elementsParPage = ref(tailleParDefaut);

    const liste = computed(() => {
        const s = typeof source === 'function' ? source() : unref(source);
        return Array.isArray(s) ? s : [];
    });

    const totalElements = computed(() => liste.value.length);

    const totalPages = computed(() => {
        return Math.max(1, Math.ceil(totalElements.value / elementsParPage.value));
    });

    const elementsPagines = computed(() => {
        const debut = (pageCourante.value - 1) * elementsParPage.value;
        const fin = debut + elementsParPage.value;
        return liste.value.slice(debut, fin);
    });

    const indexDebut = computed(() => {
        if (totalElements.value === 0) return 0;
        return (pageCourante.value - 1) * elementsParPage.value + 1;
    });

    const indexFin = computed(() => {
        return Math.min(pageCourante.value * elementsParPage.value, totalElements.value);
    });

    const aPagePrecedente = computed(() => pageCourante.value > 1);
    const aPageSuivante = computed(() => pageCourante.value < totalPages.value);

    function pageSuivante() {
        if (aPageSuivante.value) {
            pageCourante.value++;
        }
    }

    function pagePrecedente() {
        if (aPagePrecedente.value) {
            pageCourante.value--;
        }
    }

    function allerPage(p) {
        const pageCible = Math.max(1, Math.min(p, totalPages.value));
        pageCourante.value = pageCible;
    }

    function changerTaille(nouvelleTaille) {
        const taille = Number(nouvelleTaille);
        if (taille > 0) {
            elementsParPage.value = taille;
            pageCourante.value = 1;
        }
    }

    function reinitialiser() {
        pageCourante.value = 1;
    }

    watch(
        () => liste.value.length,
        () => {
            if (pageCourante.value > totalPages.value) {
                pageCourante.value = Math.max(1, totalPages.value);
            }
        }
    );

    return reactive({
        pageCourante,
        elementsParPage,
        totalElements,
        totalPages,
        elementsPagines,
        indexDebut,
        indexFin,
        aPagePrecedente,
        aPageSuivante,
        pageSuivante,
        pagePrecedente,
        allerPage,
        changerTaille,
        reinitialiser,
    });
}
