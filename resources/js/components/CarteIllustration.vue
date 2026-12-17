<script setup>
defineProps({
    libelle: {
        type: String,
        default: 'VOTRE COMPTE',
    },
    soldeTexte: {
        type: String,
        default: 'Simplement. Sereinement.',
    },
});
</script>

<template>
    <div class="illustration" aria-hidden="true">
        <div class="carte carte-arriere"></div>
        <div class="carte carte-avant">
            <div class="carte-entete">
                <span>Trans.Sn</span>
                <span class="puce">▦</span>
            </div>
            <div class="carte-libelle">{{ libelle }}</div>
            <div class="carte-solde">{{ soldeTexte }}</div>
            <div class="carte-bas">
                <span>TRANSFERT D'ARGENT</span>
                <span>SN</span>
            </div>
        </div>
        <span class="decor decor-un"></span>
        <span class="decor decor-deux"></span>
    </div>
</template>

<style scoped>
.illustration {
    position: relative;
    height: 165px;
    max-width: 390px;
    margin-top: 30px;
}

.carte {
    position: absolute;
    width: 270px;
    height: 150px;
    border-radius: 18px;
}

.carte-arriere {
    top: 0;
    left: 35px;
    transform: rotate(-8deg);
    background: #bce8cc;
}

.carte-avant {
    top: 10px;
    left: 0;
    background: linear-gradient(135deg, #176b45, #0d422a);
    color: white;
    padding: 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 16px 36px rgba(23, 107, 69, 0.25);
}

.carte-entete,
.carte-bas {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    letter-spacing: 1px;
    opacity: 0.85;
}

.puce {
    font-size: 16px;
    color: #e5b95a;
}

.carte-libelle {
    font-size: 10px;
    letter-spacing: 2px;
    color: #a8dfbc;
    margin-top: 10px;
}

.carte-solde {
    font-size: 14px;
    font-weight: 700;
}

.decor {
    position: absolute;
    border-radius: 50%;
    background: radial-gradient(circle, #25a36a 0%, rgba(37, 163, 106, 0) 70%);
    opacity: 0.35;
    pointer-events: none;
}

.decor-un {
    width: 140px;
    height: 140px;
    top: -30px;
    right: 20px;
}

.decor-deux {
    width: 90px;
    height: 90px;
    bottom: -20px;
    left: 100px;
}

@media (max-width: 960px) {
    .illustration {
        margin: 20px auto 0;
    }
}
</style>
