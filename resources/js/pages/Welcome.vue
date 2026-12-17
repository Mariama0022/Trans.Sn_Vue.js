<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Navbar from '@/components/Navbar.vue';
import CarteIllustration from '@/components/CarteIllustration.vue';

const form = useForm({
    nom: '',
    prenom: '',
    telephone: '',
    password: '',
    password_confirmation: '',
});

const message = ref('');
const succes = ref(false);


function inscrire() {
    message.value = '';
    succes.value = false;

    if (!form.prenom.trim() || !form.nom.trim()) {
        message.value = 'Veuillez saisir votre prénom et votre nom.';
        return;
    }

    if (form.prenom.trim().length < 2 || form.nom.trim().length < 2) {
        message.value = 'Le prénom et le nom doivent comporter au moins 2 caractères.';
        return;
    }

    const regexLettres = /^[a-zA-ZÀ-ÿ\s\-]+$/;
    if (!regexLettres.test(form.prenom.trim()) || !regexLettres.test(form.nom.trim())) {
        message.value = 'Le prénom et le nom ne doivent contenir que des lettres.';
        return;
    }

    let tel = form.telephone.replace(/\s+/g, '');
    tel = tel.replace(/^(\+221|221)/, '');
    form.telephone = tel;

    const regexSenegal = /^(77|78|76|75|70)[0-9]{7}$/;
    if (!regexSenegal.test(form.telephone)) {
        message.value = 'Le numéro doit comporter 9 chiffres et commencer par 77, 78, 76, 75 ou 70.';
        return;
    }

    if (form.telephone === '770000000') {
        message.value = 'Ce numéro est réservé au compte distributeur.';
        return;
    }

    if (!form.password || form.password.length < 8) {
        message.value = 'Le mot de passe doit comporter au moins 8 caractères.';
        return;
    }

    if (form.password !== form.password_confirmation) {
        message.value = 'Les deux mots de passe ne correspondent pas.';
        return;
    }

    form.post('/inscription', {
        preserveScroll: true,
        onSuccess: () => {
            succes.value = true;
            message.value = 'Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.';
            form.reset();
        },
        onError: (errors) => {
            succes.value = false;
            if (errors.telephone) {
                message.value = 'Ce numéro de téléphone est déjà utilisé par un autre compte.';
            } else {
                message.value = 'Veuillez vérifier les informations saisies.';
            }
        },
    });
}
</script>

<template>
    <main class="page">
        <Navbar>
            <a v-if="$page.props.auth?.user" href="/dashboard" class="btn-topbar-dashboard">
                Mon espace ({{ $page.props.auth.user.prenom }}) →
            </a>
            <a v-else href="/login" class="btn-topbar-connexion">
                Se connecter
            </a>
        </Navbar>

        <section class="contenu">
            <div class="presentation">
                <span class="badge">SIMPLE · RAPIDE · SÉCURISÉ</span>

                <h1>
                    Transférez simplement,<br>
                    <span>vivez sereinement.</span>
                </h1>

                <p>
                    Créez votre compte Trans.Sn et profitez d'un service
                    de transfert d'argent simple et accessible.
                </p>

                <div class="avantage">
                    <span class="avantage-icon">✓</span>
                    <div>
                        <strong>Une inscription simple</strong>
                        <p>Quelques informations suffisent pour créer votre compte.</p>
                    </div>
                </div>

                <div class="avantage">
                    <span class="avantage-icon">✓</span>
                    <div>
                        <strong>Un compte personnel</strong>
                        <p>Retrouvez votre compte et suivez vos opérations.</p>
                    </div>
                </div>

                <CarteIllustration libelle="VOTRE COMPTE" solde-texte="Simplement. Sereinement." />
            </div>

            <div class="formulaire-zone">
                <div class="formulaire">
                    <div class="formulaire-entete">
                        <span class="petit-titre">BIENVENUE SUR TRANS.SN</span>
                        <h2>Créer un compte</h2>
                        <p>Renseignez les informations ci-dessous pour vous inscrire.</p>
                    </div>

                    <form @submit.prevent="inscrire">
                        <div class="ligne-champs">
                            <div class="champ">
                                <label for="prenom">Prénom</label>
                                <input
                                    id="prenom"
                                    v-model.trim="form.prenom"
                                    type="text"
                                    placeholder="Ex. : Aïssatou"
                                    autocomplete="given-name"
                                    required
                                >
                                <small>Votre prénom</small>
                                <p v-if="form.errors.prenom" class="erreur">
                                    {{ form.errors.prenom }}
                                </p>
                            </div>

                            <div class="champ">
                                <label for="nom">Nom</label>
                                <input
                                    id="nom"
                                    v-model.trim="form.nom"
                                    type="text"
                                    placeholder="Ex. : Ndiaye"
                                    autocomplete="family-name"
                                    required
                                >
                                <small>Votre nom de famille</small>
                                <p v-if="form.errors.nom" class="erreur">
                                    {{ form.errors.nom }}
                                </p>
                            </div>
                        </div>

                        <div class="champ">
                            <label for="telephone">Numéro de téléphone</label>
                            <div class="telephone-zone">
                                <span class="indicatif">🇸🇳 +221</span>
                                <input
                                    id="telephone"
                                    v-model.trim="form.telephone"
                                    type="tel"
                                    placeholder="77 123 45 67"
                                    autocomplete="tel-national"
                                    inputmode="tel"
                                    required
                                >
                            </div>
                            <small>Utilisez un numéro auquel vous avez accès.</small>
                            <p v-if="form.errors.telephone" class="erreur">
                                {{ form.errors.telephone }}
                            </p>
                        </div>

                        <div class="ligne-champs">
                            <div class="champ">
                                <label for="password">Mot de passe</label>
                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    placeholder="8 caractères min."
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >
                                <small>8 caractères minimum.</small>
                                <p v-if="form.errors.password" class="erreur">
                                    {{ form.errors.password }}
                                </p>
                            </div>

                            <div class="champ">
                                <label for="password_confirmation">Confirmer le mot de passe</label>
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    placeholder="Retapez le mot de passe"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >
                                <small>Confirmation identique.</small>
                                <p v-if="form.errors.password_confirmation" class="erreur">
                                    {{ form.errors.password_confirmation }}
                                </p>
                            </div>
                        </div>

                        <div class="information-securite">
                            <p>Vos informations sont utilisées pour créer votre compte.</p>
                        </div>

                        <div
                            v-if="message"
                            :class="['notification', succes ? 'notification-succes' : 'notification-erreur']"
                            role="status"
                        >
                            {{ message }}
                        </div>

                        <button type="submit" :disabled="form.processing">
                            <span>{{ form.processing ? 'Création en cours...' : 'Créer mon compte' }}</span>
                            <span aria-hidden="true">→</span>
                        </button>

                        <div class="lien-connexion">
                            <span>Vous avez déjà un compte ?</span>
                            <a href="/login">Se connecter</a>
                        </div>

                    </form>

                    <p class="note-bas">
                        En créant votre compte, vous pourrez accéder aux services Trans.Sn.
                    </p>
                </div>

                <p class="copyright">© 2026 Trans.Sn — Tous droits réservés.</p>
            </div>
        </section>
    </main>
</template>

<style scoped src="../../css/welcome.css"></style>

