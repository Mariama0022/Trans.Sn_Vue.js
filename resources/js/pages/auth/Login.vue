<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Navbar from '@/components/Navbar.vue';
import CarteIllustration from '@/components/CarteIllustration.vue';

defineOptions({
    layout: null,
});

const form = useForm({
    telephone: '',
    password: '',
    remember: false,
});

const erreurClient = ref('');

function connecter() {
    erreurClient.value = '';

    let tel = form.telephone.replace(/\s+/g, '').replace(/^(\+221|221)/, '');
    form.telephone = tel;

    if (!form.telephone || !form.password) {
        erreurClient.value = 'Veuillez saisir votre numéro de téléphone et votre mot de passe.';
        return;
    }

    const regexSenegal = /^(77|78|76|75|70)[0-9]{7}$/;
    if (!regexSenegal.test(form.telephone)) {
        erreurClient.value = 'Le numéro doit comporter 9 chiffres et commencer par 77, 78, 76, 75 ou 70.';
        return;
    }

    form.post('/connexion', {
        onFinish: () => {
            form.reset('password');
        },
    });
}

function connexionRapideAdmin() {
    form.telephone = '770000001';
    form.password = 'TransSn2026!';
    connecter();
}

function connexionRapideDistributeur() {
    form.telephone = '770000000';
    form.password = 'TransSn2026!';
    connecter();
}
</script>

<template>
    <Head title="Connexion - Trans.Sn" />

    <main class="page">
        <Navbar>
            <a href="/" class="btn-topbar-retour">
                ← Retour à l'accueil
            </a>
        </Navbar>

        <section class="contenu">
            <div class="presentation">
                <span class="badge">SÉCURISÉ · INSTANTANÉ</span>

                <h1>
                    Accédez à votre<br>
                    <span>espace Trans.Sn</span>
                </h1>

                <p>
                    Retrouvez votre compte personnel ou kiosque distributeur.
                    Gérez vos transferts, dépôts et transactions en toute sécurité.
                </p>

                <div class="avantage">
                    <span class="avantage-icon">✓</span>
                    <div>
                        <strong>Connexion rapide et sécurisée</strong>
                        <p>Accédez instantanément à vos fonds et services avec votre numéro.</p>
                    </div>
                </div>

                <div class="avantage">
                    <span class="avantage-icon">✓</span>
                    <div>
                        <strong>Suivi en temps réel</strong>
                        <p>Consultez votre solde disponible et l'historique complet de vos opérations.</p>
                    </div>
                </div>

                <CarteIllustration libelle="ESPACE MEMBRE" solde-texte="Transférez en direct." />
            </div>

            <div class="formulaire-zone">
                <div class="formulaire">
                    <div class="formulaire-entete">
                        <span class="petit-titre">ESPACE DE CONNEXION</span>
                        <h2>Se connecter</h2>
                        <p>Saisissez vos identifiants pour accéder à votre compte.</p>
                    </div>

                    <div v-if="erreurClient" class="notification notification-erreur">
                        {{ erreurClient }}
                    </div>

                    <div v-else-if="form.errors.telephone" class="notification notification-erreur">
                        {{ form.errors.telephone }}
                    </div>

                    <form @submit.prevent="connecter">
                        <div class="champ">
                            <label for="telephone">Numéro de téléphone</label>
                            <div class="telephone-zone">
                                <span class="indicatif">🇸🇳 +221</span>
                                <input
                                    id="telephone"
                                    v-model.trim="form.telephone"
                                    type="tel"
                                    placeholder="77 123 45 67"
                                    autocomplete="tel"
                                    required
                                />
                            </div>
                            <small>Format : 9 chiffres (77, 78, 76, 75, 70)</small>
                        </div>

                        <div class="champ">
                            <label for="password">Mot de passe</label>
                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                required
                            />
                            <small>Saisissez votre mot de passe confidentiel.</small>
                            <p v-if="form.errors.password" class="erreur">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <div class="options-zone">
                            <label class="se-souvenir">
                                <input
                                    v-model="form.remember"
                                    type="checkbox"
                                    name="remember"
                                />
                                <span>Se souvenir de moi</span>
                            </label>
                        </div>

                        <button type="submit" :disabled="form.processing">
                            <span>{{ form.processing ? 'Connexion en cours...' : 'Se connecter' }}</span>
                            <span aria-hidden="true">→</span>
                        </button>

                        <div class="separateur">
                            <span>OU ACCÈS RAPIDE DÉMO</span>
                        </div>

                        <div class="acces-rapide-grille">
                            <button
                                type="button"
                                class="btn-acces-rapide btn-rapide-admin"
                                :disabled="form.processing"
                                @click="connexionRapideAdmin"
                            >
                                <span>👑 Connexion Admin</span>
                            </button>

                            <button
                                type="button"
                                class="btn-acces-rapide btn-distributeur"
                                :disabled="form.processing"
                                @click="connexionRapideDistributeur"
                            >
                                <span>🏪 Connexion Distributeur</span>
                            </button>
                        </div>

                        <div class="lien-inscription">
                            <span>Vous n'avez pas encore de compte ?</span>
                            <a href="/">Créer un compte</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
</template>

<style scoped src="../../../css/login.css"></style>
