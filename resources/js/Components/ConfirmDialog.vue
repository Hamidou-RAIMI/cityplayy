<script setup>
import { computed } from 'vue'
import { CheckCircle, AlertTriangle } from 'lucide-vue-next'

const props = defineProps({
  show: { type: Boolean, default: false },
  title: { type: String, required: true },
  message: { type: String, required: true },
  confirmText: { type: String, default: 'Confirmer' },
  cancelText: { type: String, default: 'Annuler' },
  isDangerous: { type: Boolean, default: false }
})

const emit = defineEmits(['confirm', 'close'])
</script>

<template>
  <Teleport to="body">
    <Transition enter-active-class="transition-opacity duration-300" leave-active-class="transition-opacity duration-200" enter-from-class="opacity-0" leave-to-class="opacity-0">
      <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="emit('close')" />
        <div class="relative w-full max-w-md bg-slate-900 border border-neutral-800 rounded-2xl shadow-2xl overflow-hidden">
          <!-- Gradient header -->
          <div :class="[
            'h-2',
            isDangerous ? 'bg-gradient-to-r from-red-600 to-orange-500' : 'bg-gradient-to-r from-cyan-600 to-blue-500'
          ]" />

          <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
              <div :class="[
                'h-12 w-12 rounded-full flex items-center justify-center flex-shrink-0',
                isDangerous ? 'bg-red-500/20' : 'bg-cyan-500/20'
              ]">
                <component :is="isDangerous ? AlertTriangle : CheckCircle" :class="[
                  'h-6 w-6',
                  isDangerous ? 'text-red-400' : 'text-cyan-400'
                ]" />
              </div>
              <h3 class="text-xl font-bold text-white">{{ title }}</h3>
            </div>

            <p class="text-neutral-400 mb-6">{{ message }}</p>

            <div class="flex gap-3">
              <button
                @click="emit('close')"
                class="flex-1 px-4 py-2.5 rounded-xl border border-neutral-700 bg-neutral-800 text-white font-medium hover:bg-neutral-700 transition"
              >
                {{ cancelText }}
              </button>
              <button
                @click="emit('confirm')"
                :class="[
                  'flex-1 px-4 py-2.5 rounded-xl font-medium text-white transition',
                  isDangerous
                    ? 'bg-red-600 hover:bg-red-500'
                    : 'bg-cyan-600 hover:bg-cyan-500'
                ]"
              >
                {{ confirmText }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>
