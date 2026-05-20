<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-900 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
        v-model="model"
        ref="input"
    />
</template>
