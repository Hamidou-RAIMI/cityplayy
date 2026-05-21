<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import { Lock, ShieldCheck, ArrowLeft, RefreshCw } from 'lucide-vue-next';

const page = usePage();

const form = useForm({
  code: '',
});

const initialTime = 10 * 60;
const remainingSeconds = ref(initialTime);
let timerInterval = null;

const formattedTime = ref('10:00');

function updateFormattedTime() {
  const minutes = Math.floor(remainingSeconds.value / 60).toString().padStart(2, '0');
  const seconds = (remainingSeconds.value % 60).toString().padStart(2, '0');
  formattedTime.value = `${minutes}:${seconds}`;
}

function startTimer() {
  timerInterval = setInterval(() => {
    if (remainingSeconds.value > 0) {
      remainingSeconds.value--;
      updateFormattedTime();
    } else {
      clearInterval(timerInterval);
    }
  }, 1000);
}

function resendCode() {
  remainingSeconds.value = initialTime;
  updateFormattedTime();
  startTimer();
  form.post(route('two-factor.resend'), {
    onSuccess: () => {
    },
  });
}

function submit() {
  form.post(route('two-factor.login'), {
    onSuccess: () => form.reset(),
  });
}

onMounted(() => {
  startTimer();
});

onUnmounted(() => {
  if (timerInterval) {
    clearInterval(timerInterval);
  }
});
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 px-4 py-5 font-sans relative overflow-hidden flex items-center justify-center">
    <!-- Arrière-plan stylisé -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">
      <!-- Retour -->
      <div class="mb-6">
        <a href="/login" class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-400 hover:text-cyan-600 transition">
          <ArrowLeft class="w-4 h-4" />
          Retour à la connexion
        </a>
      </div>

      <!-- Card principal -->
      <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-8 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md space-y-6">
        <!-- Icône et titre -->
        <div class="text-center space-y-3">
          <div class="h-16 w-16 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
            <Lock class="w-8 h-8 text-white" />
          </div>
          <div>
            <h1 class="text-2xl font-black text-slate-800">Vérification en deux étapes</h1>
            <p class="text-sm text-slate-500 font-medium mt-2">
              Entrez le code de vérification que vous avez reçu par email
            </p>
          </div>
        </div>

        <!-- Minuteur -->
        <div class="text-center">
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cyan-500/10 border border-cyan-200/20">
            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-black text-cyan-600">
              {{ remainingSeconds > 0 ? `Code valide pendant : ${formattedTime}` : 'Code expiré' }}
            </span>
          </div>
        </div>

        <!-- Formulaire -->
        <form @submit.prevent="submit" class="space-y-5">
          <div class="space-y-2">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-400">Code de vérification</label>
            <input
              v-model="form.code"
              type="text"
              inputmode="numeric"
              autocomplete="one-time-code"
              placeholder="123456"
              class="w-full rounded-2xl border border-slate-200/50 bg-white/50 px-6 py-4 text-2xl font-black tracking-[0.5em] text-center text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:ring-2 focus:ring-cyan-500 outline-none transition-all placeholder:text-slate-400"
              :class="{ 'border-red-300 focus:ring-red-500': form.errors.code }"
            />
            <InputError :message="form.errors.code" class="text-center" />
          </div>

          <button
            type="submit"
            :disabled="form.processing || remainingSeconds <= 0"
            class="w-full rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-5 text-base font-extrabold text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 transition-all duration-300 ease-out active:scale-95 disabled:opacity-50 flex items-center justify-center gap-2"
          >
            <ShieldCheck class="w-5 h-5" />
            <span v-if="form.processing">Vérification...</span>
            <span v-else>Vérifier et se connecter</span>
          </button>
        </form>

        <!-- Réenvoyer le code -->
        <div class="text-center space-y-3">
          <button
            v-if="remainingSeconds <= 0"
            @click="resendCode"
            class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-wider text-cyan-600 hover:text-cyan-500 transition"
          >
            <RefreshCw class="w-4 h-4" />
            Renvoyer un nouveau code
          </button>
          <p class="text-[11px] text-slate-400 font-medium">
            Si vous n'avez pas reçu de code, vérifiez votre boîte spam.
          </p>
        </div>
      </section>
    </div>
  </div>
</template>
