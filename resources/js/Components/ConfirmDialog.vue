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
    <div class="relative overflow-hidden">
      <!-- Decorative gradient top -->
      <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-cyan-500 via-blue-500 to-purple-500" />
      
      <div class="p-8">
        <!-- Icon -->
        <div class="flex justify-center mb-6">
          <div :class="[
            'w-20 h-20 rounded-full flex items-center justify-center text-4xl shadow-xl',
            isDangerous 
              ? 'bg-gradient-to-br from-red-100 to-red-200 text-red-600' 
              : 'bg-gradient-to-br from-cyan-100 to-blue-200 text-cyan-600'
          ]">
            {{ isDangerous ? '⚠️' : '🔔' }}
          </div>
        </div>
        
        <!-- Title -->
        <h2 :class="[
          'text-2xl font-bold text-center mb-3',
          isDangerous ? 'text-slate-800' : 'text-slate-800'
        ]">
          {{ title }}
        </h2>
        
        <!-- Message -->
        <p class="text-slate-600 text-center mb-8 leading-relaxed">
          {{ message }}
        </p>
        
        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-3">
          <SecondaryButton @click="close" class="flex-1 py-3 text-base font-semibold">
            {{ cancelText }}
          </SecondaryButton>
          <DangerButton v-if="isDangerous" @click="confirm" class="flex-1 py-3 text-base font-semibold">
            {{ confirmText }}
          </DangerButton>
          <PrimaryButton v-else @click="confirm" class="flex-1 py-3 text-base font-semibold">
            {{ confirmText }}
          </PrimaryButton>
        </div>
      </div>
    </div>
  </Modal>
</template>
