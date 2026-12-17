<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    utilisateur: {
        type: Object,
        required: true,
    },
    qrInitial: {
        type: Object,
        default: null,
    },
});

const imageSrc = ref(props.qrInitial?.image || '');
let intervalId = null;

async function renouvelerCode() {
    try {
        const reponse = await fetch('/qr-code/mon-code');
        const data = await reponse.json();
        if (data.succes && data.image) {
            imageSrc.value = data.image;
        }
    } catch (e) {
        console.error(e);
    }
}

onMounted(() => {
    if (!imageSrc.value) {
        renouvelerCode();
    }
    intervalId = setInterval(renouvelerCode, 10000);
});

onUnmounted(() => {
    if (intervalId) {
        clearInterval(intervalId);
    }
});
</script>

<template>
    <div class="carte carte-qrcode">
        <div class="carte-qrcode-header">
            <h2>📱 Mon QR Code</h2>
            <span class="chip-securite">SÉCURISÉ · 10s</span>
        </div>

        <p class="description-qrcode">
            Faites scanner ce code pour recevoir un transfert. Il se renouvelle automatiquement toutes les 60 secondes.
        </p>

        <div class="zone-qr-visuel">
            <div class="cadre-qr-direct">
                <img
                    v-if="imageSrc"
                    :src="imageSrc"
                    alt="QR Code de paiement Trans.Sn"
                    class="qr-image-direct"
                />
                <div v-else class="qr-chargement-direct">
                    <span>Génération du code...</span>
                </div>
            </div>

            <div class="badge-action-securisee-mini">
                <span>🔒 Transfert uniquement · Renouvelé toutes les 60s</span>
            </div>
        </div>
    </div>
</template>
