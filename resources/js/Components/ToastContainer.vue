<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Toast from './Toast.vue';

const page = usePage();

const toasts = ref([]);

function addToast(toast) {
  const id = Date.now();
  toasts.value.push({ id, ...toast });
}

function removeToast(id) {
  toasts.value = toasts.value.filter(t => t.id !== id);
}

watch(() => page.props.flash, (newFlash) => {
  if (newFlash?.success) {
    addToast({ type: 'success', message: newFlash.success });
  }
  if (newFlash?.error) {
    addToast({ type: 'error', message: newFlash.error });
  }
  if (newFlash?.warning) {
    addToast({ type: 'warning', message: newFlash.warning });
  }
  if (newFlash?.info) {
    addToast({ type: 'info', message: newFlash.info });
  }
}, { immediate: true });
</script>

<template>
  <div class="fixed top-0 right-0 z-50 p-4 space-y-3 pointer-events-none">
    <div class="pointer-events-auto">
      <Toast
        v-for="toast in toasts"
        :key="toast.id"
        :type="toast.type"
        :message="toast.message"
        @close="removeToast(toast.id)"
      />
    </div>
  </div>
</template>
