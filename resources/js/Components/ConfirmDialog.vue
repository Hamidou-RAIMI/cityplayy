<script setup>
import Modal from './Modal.vue';
import PrimaryButton from './PrimaryButton.vue';
import DangerButton from './DangerButton.vue';
import SecondaryButton from './SecondaryButton.vue';

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  title: {
    type: String,
    default: 'Confirmer',
  },
  message: {
    type: String,
    default: 'Êtes-vous sûr de vouloir faire ça ?',
  },
  confirmText: {
    type: String,
    default: 'Confirmer',
  },
  cancelText: {
    type: String,
    default: 'Annuler',
  },
  isDangerous: {
    type: Boolean,
    default: true,
  },
});

const emit = defineEmits(['confirm', 'close']);

function confirm() {
  emit('confirm');
}

function close() {
  emit('close');
}
</script>

<template>
  <Modal :show="show" @close="close">
    <div class="p-6">
      <h2 class="text-xl font-semibold text-white mb-2">{{ title }}</h2>
      <p class="text-neutral-400 mb-6">{{ message }}</p>
      
      <div class="flex justify-end gap-3">
        <SecondaryButton @click="close">
          {{ cancelText }}
        </SecondaryButton>
        <DangerButton v-if="isDangerous" @click="confirm">
          {{ confirmText }}
        </DangerButton>
        <PrimaryButton v-else @click="confirm">
          {{ confirmText }}
        </PrimaryButton>
      </div>
    </div>
  </Modal>
</template>
