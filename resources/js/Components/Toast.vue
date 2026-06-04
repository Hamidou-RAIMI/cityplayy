<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({
  type: {
    type: String,
    default: 'success',
    validator: (value) => ['success', 'error', 'warning', 'info'].includes(value),
  },
  message: {
    type: String,
    required: true,
  },
  duration: {
    type: Number,
    default: 5000,
  },
});

const emit = defineEmits(['close']);

const isVisible = ref(true);

function closeToast() {
  isVisible.value = false;
  setTimeout(() => {
    emit('close');
  }, 300);
}

onMounted(() => {
  if (props.duration > 0) {
    setTimeout(closeToast, props.duration);
  }
});

function getToastStyles() {
  switch (props.type) {
    case 'success':
      return 'bg-emerald-600/90 border-emerald-500';
    case 'error':
      return 'bg-red-600/90 border-red-500';
    case 'warning':
      return 'bg-yellow-600/90 border-yellow-500';
    case 'info':
      return 'bg-cyan-600/90 border-cyan-500';
    default:
      return 'bg-neutral-600/90 border-neutral-500';
  }
}

function getIcon() {
  switch (props.type) {
    case 'success':
      return '✓';
    case 'error':
      return '✕';
    case 'warning':
      return '⚠';
    case 'info':
      return 'ℹ';
    default:
      return '';
  }
}
</script>

<template>
  <transition name="toast">
    <div
      v-if="isVisible"
      :class="[
        'fixed top-4 right-4 z-50 flex items-center gap-3 px-6 py-4 rounded-xl border shadow-2xl max-w-sm',
        getToastStyles()
      ]"
    >
      <span class="text-xl font-bold text-white">
        {{ getIcon() }}
      </span>
      <p class="text-white text-sm font-medium flex-1">
        {{ message }}
      </p>
      <button
        @click="closeToast"
        class="text-white/80 hover:text-white transition"
      >
        ✕
      </button>
    </div>
  </transition>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.3s ease;
}
.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateX(100%);
}
</style>
