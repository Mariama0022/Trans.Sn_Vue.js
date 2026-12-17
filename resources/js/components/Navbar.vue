<script setup>
</script>

<template>
    <header class="topbar">
        <a class="logo" href="/">
            <span class="logo-icon">T</span>
            <span>Trans<span class="logo-point">.</span>Sn</span>
        </a>

        <div class="topbar-actions">
            <slot />
        </div>
    </header>
</template>

<style scoped>
.topbar {
    min-height: 80px;
    padding: 16px 7%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    background: #ffffff;
    border-bottom: 1px solid #e5eee8;
    width: 100%;
}

.logo {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #123d2b;
    text-decoration: none;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -1px;
}

.logo-icon {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #176b45;
    color: white;
    font-size: 20px;
}

.logo-point {
    color: #25a36a;
}

.topbar-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

@media (max-width: 640px) {
    .topbar {
        padding: 12px 16px;
        min-height: 64px;
    }

    .logo {
        font-size: 20px;
    }

    .logo-icon {
        width: 30px;
        height: 30px;
        font-size: 16px;
    }
}
</style>
