<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import Navbar from '@/components/Navbar.vue';
import CartesProfilSolde from '@/components/dashboard/CartesProfilSolde.vue';
import DemandeCredit from '@/components/dashboard/DemandeCredit.vue';
import TableauDemandesCredit from '@/components/dashboard/TableauDemandesCredit.vue';
import GestionDistributeurs from '@/components/dashboard/GestionDistributeurs.vue';
import FormulaireTransfert from '@/components/dashboard/FormulaireTransfert.vue';
import TableauTransactions from '@/components/dashboard/TableauTransactions.vue';
import AnnuaireClients from '@/components/dashboard/AnnuaireClients.vue';
import ScannerQR from '@/components/dashboard/ScannerQR.vue';

defineOptions({
    layout: null,
});

const page = usePage();

const props = defineProps({
    utilisateur: {
        type: Object,
        required: true,
    },
    transactions: {
        type: Array,
        default: () => [],
    },
    distributeurs: {
        type: Array,
        default: () => [],
    },
    demandesCreditRecues: {
        type: Array,
        default: () => [],
    },
    demandesCreditEnvoyees: {
        type: Array,
        default: () => [],
    },
    clients: {
        type: Array,
        default: () => [],
    },
    qrCodeInitial: {
        type: Object,
        default: null,
    },
});

const afficherModalCredit = ref(false);
const afficherScannerQR = ref(false);
const destinataireSelectionne = ref('');

function deconnecter() {
    router.post('/logout');
}

function selectionnerDestinataire(telephone) {
    destinataireSelectionne.value = telephone;
    const elem = document.getElementById('section-transfert');
    if (elem) {
        elem.scrollIntoView({ behavior: 'smooth' });
    }
}
</script>

<template>
    <Head title="Tableau de bord - Trans.Sn" />

    <div class="page">
        <Navbar>
            <span v-if="props.utilisateur.role === 'admin'" class="badge-role badge-admin">
                👑 Administrateur
            </span>
            <span v-else-if="props.utilisateur.role === 'distributeur'" class="badge-role badge-distributeur">
                🏪 Distributeur (Kiosque)
            </span>

            <span class="nom-utilisateur">
                {{ props.utilisateur.prenom }} {{ props.utilisateur.nom }}
            </span>

            <button type="button" class="btn-deconnexion" @click="deconnecter">
                Déconnexion
            </button>
        </Navbar>

        <main class="contenu">
            <div class="conteneur">
                <div v-if="page.props.flash?.succes" class="alerte alerte-succes">
                    ✅ {{ page.props.flash.succes }}
                </div>
                <div v-if="page.props.flash?.erreur" class="alerte alerte-erreur">
                    ⚠️ {{ page.props.flash.erreur }}
                </div>

                <div class="banniere-bienvenue">
                    <h1>Bienvenue, {{ props.utilisateur.prenom }} !</h1>
                    <p v-if="props.utilisateur.role === 'admin'">
                        Espace Administrateur — Supervisez le réseau, alimentez vos distributeurs et traitez les demandes de recharge.
                    </p>
                    <p v-else-if="props.utilisateur.role === 'distributeur'">
                        Espace Distributeur — Effectuez des dépôts clients, gérez votre sous-réseau et demandez du crédit à votre responsable.
                    </p>
                    <p v-else>
                        Espace Client — Transférez de l'argent instantanément vers d'autres clients et consultez votre historique.
                    </p>
                </div>

                <CartesProfilSolde
                    :utilisateur="props.utilisateur"
                    :qr-initial="props.qrCodeInitial"
                    @demander-credit="afficherModalCredit = true"
                />

                <DemandeCredit
                    :ouvert="afficherModalCredit"
                    :responsable="props.utilisateur.cree_par"
                    @fermer="afficherModalCredit = false"
                />

                <ScannerQR
                    :ouvert="afficherScannerQR"
                    :utilisateur-actuel="props.utilisateur"
                    @destinataire-scanne="selectionnerDestinataire"
                    @fermer="afficherScannerQR = false"
                />

                <TableauDemandesCredit
                    v-if="['admin', 'distributeur'].includes(props.utilisateur.role)"
                    :demandes-recues="props.demandesCreditRecues"
                    :demandes-envoyees="props.demandesCreditEnvoyees"
                    :est-distributeur="props.utilisateur.role === 'distributeur'"
                />

                <GestionDistributeurs
                    v-if="['admin', 'distributeur'].includes(props.utilisateur.role)"
                    :distributeurs="props.distributeurs"
                    :role="props.utilisateur.role"
                    @recharger="selectionnerDestinataire"
                />

                <FormulaireTransfert
                    :utilisateur="props.utilisateur"
                    :destinataire-preselectionne="destinataireSelectionne"
                    @ouvrir-scanner="afficherScannerQR = true"
                />

                <AnnuaireClients
                    :clients="props.clients"
                    @choisir-client="selectionnerDestinataire"
                />

                <TableauTransactions
                    :transactions="props.transactions"
                    :utilisateur-id="props.utilisateur.id"
                />
            </div>
        </main>
    </div>
</template>

<style src="../../css/dashboard.css"></style>
