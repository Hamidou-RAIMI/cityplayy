<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { XCircle, CheckCircle, AlertTriangle, Info, X } from 'lucide-vue-next'

const page = usePage()

console.log('ToastContainer page.props:', page.props)
console.log('ToastContainer page.props.flash:', page.props.flash)

const toasts = ref([])

const toastConfig = {
  success: { icon: CheckCircle, color: 'text-green-600', bg: 'bg-green-500/10', border: 'border-green-500/30' },
  error: { icon: XCircle, color: 'text-red-600', bg: 'bg-red-500/10', border: 'border-red-500/30' },
  warning: { icon: AlertTriangle, color: 'text-amber-600', bg: 'bg-amber-500/10', border: 'border-amber-500/30' },
  info: { icon: Info, color: 'text-blue-600', bg: 'bg-blue-500/10', border: 'border-blue-500/30' }
}

function removeToast(id) {
  const index = toasts.value.findIndex(t => t.id === id)
  if (index > -1) {
    toasts.value.splice(index, 1)
  }
}

function addToast(type, message) {
  console.log('Adding toast:', type, message)
  const id = Date.now()
  toasts.value.push({ id, type, message })
  setTimeout(() => removeToast(id), 5000)
}

// Watch for flash messages
watch(() => page.props.flash, (flash) => {
  console.log('Flash changed:', flash)
  if (flash?.success) addToast('success', flash.success)
  if (flash?.error) addToast('error', flash.error)
  if (flash?.warning) addToast('warning', flash.warning)
  if (flash?.info) addToast('info', flash.info)
}, { immediate: true, deep: true })
</script>

<template>
  <div class="fixed top-4 right-4 z-[100] flex flex-col gap-3">
    <TransitionGroup name="toast">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        :class="[
          'flex items-start gap-3 rounded-2xl border px-5 py-4 shadow-xl backdrop-blur-md bg-white/80',
          toastConfig[toast.type].bg,
          toastConfig[toast.type].border
        ]"
      >
        <component :is="toastConfig[toast.type].icon" :class="['h-6 w-6 mt-0.5 flex-shrink-0', toastConfig[toast.type].color]" />
        <p class="text-sm text-slate-800 flex-1 font-medium leading-relaxed">{{ toast.message }}</p>
        <button @click="removeToast(toast.id)" class="text-slate-400 hover:text-slate-700 transition flex-shrink-0 p-1 rounded-lg hover:bg-white/60">
          <X class="h-5 w-5" />
        </button>
      </div>
    </TransitionGroup>
  </div>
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
