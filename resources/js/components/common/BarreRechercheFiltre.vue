<script setup>
defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    filtre: {
        type: String,
        default: 'tous',
    },
    placeholder: {
        type: String,
        default: 'Rechercher...',
    },
    optionsFiltre: {
        type: Array,
        default: () => [],
    },
});

defineEmits(['update:modelValue', 'update:filtre']);
</script>

<template>
    <div class="barre-recherche-filtre">
        <div class="zone-recherche-input">
            <span class="icone-loupe">🔍</span>
            <input
                :value="modelValue"
                type="text"
                :placeholder="placeholder"
                class="input-recherche"
                @input="$emit('update:modelValue', $event.target.value)"
            />
            <button
                v-if="modelValue"
                type="button"
                class="btn-effacer-recherche"
                title="Effacer"
                @click="$emit('update:modelValue', '')"
            >
                ✕
            </button>
        </div>

        <div v-if="optionsFiltre.length > 0" class="zone-filtre-select">
            <label class="label-filtre">Filtrer :</label>
            <select
                :value="filtre"
                class="select-filtre"
                @change="$emit('update:filtre', $event.target.value)"
            >
                <option
                    v-for="opt in optionsFiltre"
                    :key="opt.value"
                    :value="opt.value"
                >
                    {{ opt.label }}
                </option>
            </select>
        </div>
    </div>
</template>
