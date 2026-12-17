<script setup>
import CarteQRCode from '@/components/dashboard/CarteQRCode.vue';

defineProps({
    utilisateur: {
        type: Object,
        required: true,
    },
    qrInitial: {
        type: Object,
        default: null,
    },
});

defineEmits(['demanderCredit']);
</script>

<template>
    <div class="grille-cartes">
        <div class="carte carte-solde">
            <div class="carte-solde-header">
                <h2>Mon solde</h2>
                <span class="chip-solde">DISPONIBLE</span>
            </div>
            <p class="solde-montant">
                {{ Number(utilisateur.solde).toLocaleString('fr-FR') }} FCFA
            </p>
            <p class="solde-sous-texte">
                {{ utilisateur.role === 'admin'
                    ? 'Fonds administrateur pour l\'approvisionnement du réseau.'
                    : utilisateur.role === 'distributeur'
                        ? 'Fonds disponibles pour recharger les clients et vos sous-distributeurs.'
                        : 'Solde utilisable pour vos transferts vers d\'autres clients.' }}
            </p>

            <div v-if="utilisateur.role === 'distributeur'" class="solde-action">
                <button
                    type="button"
                    class="btn-demande-credit"
                    @click="$emit('demanderCredit')"
                >
                    ⚡ Demander du crédit
                </button>
            </div>
        </div>

        <CarteQRCode
            :utilisateur="utilisateur"
            :qr-initial="qrInitial"
        />
    </div>
</template>
