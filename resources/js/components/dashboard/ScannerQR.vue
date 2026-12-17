<script setup>
import { ref, watch, onUnmounted } from 'vue';
import jsQR from 'jsqr';

const props = defineProps({
    ouvert: {
        type: Boolean,
        default: false,
    },
    utilisateurActuel: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['fermer', 'destinataireScanne']);

const videoRef = ref(null);
const fluxVideo = ref(null);
const messageErreur = ref('');
const messageSucces = ref('');
let timerScan = null;
let canvasScan = null;
let ctxScan = null;

async function activerCamera() {
    messageErreur.value = '';
    messageSucces.value = '';

    if (!navigator.mediaDevices?.getUserMedia) {
        messageErreur.value = 'La caméra n\'est pas supportée par ce navigateur.';
        return;
    }

    try {
        fluxVideo.value = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment' },
        });
        if (videoRef.value) {
            videoRef.value.srcObject = fluxVideo.value;
            demarrerScan();
        }
    } catch {
        messageErreur.value = 'Impossible d\'accéder à la caméra (permission refusée ou caméra absente).';
    }
}

function arreterCamera() {
    if (timerScan) {
        clearInterval(timerScan);
        timerScan = null;
    }
    if (fluxVideo.value) {
        fluxVideo.value.getTracks().forEach((track) => track.stop());
        fluxVideo.value = null;
    }
}

function demarrerScan() {
    if (!canvasScan) {
        canvasScan = document.createElement('canvas');
    }

    timerScan = setInterval(() => {
        if (!videoRef.value || videoRef.value.readyState < 2 || messageSucces.value) return;

        const video = videoRef.value;
        const w = video.videoWidth;
        const h = video.videoHeight;
        if (w === 0 || h === 0) return;

        if (canvasScan.width !== w || canvasScan.height !== h) {
            canvasScan.width = w;
            canvasScan.height = h;
            ctxScan = canvasScan.getContext('2d', { willReadFrequently: true });
        }

        if (ctxScan) {
            ctxScan.drawImage(video, 0, 0, w, h);
            const imageData = ctxScan.getImageData(0, 0, w, h);
            const code = jsQR(imageData.data, imageData.width, imageData.height, {
                inversionAttempts: 'dontInvert',
            });
            if (code && code.data) {
                verifierCode(code.data);
            }
        }
    }, 250);
}

async function verifierCode(donnees) {
    messageErreur.value = '';

    try {
        const reponse = await fetch('/qr-code/verifier', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({ donnees }),
        });

        const data = await reponse.json();

        if (reponse.ok && data.valide) {
            const dest = data.destinataire;
            if (dest.telephone === props.utilisateurActuel?.telephone) {
                messageErreur.value = 'Vous ne pouvez pas effectuer un transfert vers votre propre compte.';
                return;
            }

            messageSucces.value = `✅ QR Code vérifié : ${dest.prenom} ${dest.nom} (${dest.telephone})`;
            setTimeout(() => {
                emit('destinataireScanne', dest.telephone);
                emit('fermer');
            }, 600);
        } else {
            messageErreur.value = data.message || 'QR Code non valide.';
        }
    } catch {
        messageErreur.value = 'Erreur lors de la vérification du QR Code.';
    }
}

watch(() => props.ouvert, (estOuvert) => {
    if (estOuvert) {
        messageErreur.value = '';
        messageSucces.value = '';
        activerCamera();
    } else {
        arreterCamera();
    }
});

onUnmounted(arreterCamera);
</script>

<template>
    <Teleport to="body">
        <div v-if="ouvert" class="modal-overlay" @click.self="$emit('fermer')">
            <div class="modal-boite modal-scanner-boite">
                <div class="modal-header">
                    <div>
                        <h3>📷 Scanner un QR Code de Transfert</h3>
                        <p class="sous-titre-modal">Capturez le QR Code pour envoyer de l'argent</p>
                    </div>
                    <button type="button" class="btn-fermer-modal" @click="$emit('fermer')">×</button>
                </div>

                <div class="modal-body">
                    <div v-if="messageErreur" class="alerte alerte-erreur">
                        {{ messageErreur }}
                    </div>
                    <div v-if="messageSucces" class="alerte alerte-succes">
                        {{ messageSucces }}
                    </div>

                    <div class="zone-camera">
                        <div class="viseur-camera">
                            <video ref="videoRef" autoplay playsinline class="video-flux" />
                            <div class="cadre-viseur" />
                        </div>
                        <p class="aide-camera">Placez le QR Code devant l'objectif pour le scanner automatiquement.</p>
                    </div>

                    <div class="modal-actions">
                        <button
                            type="button"
                            class="btn-annuler"
                            @click="$emit('fermer')"
                        >
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>
