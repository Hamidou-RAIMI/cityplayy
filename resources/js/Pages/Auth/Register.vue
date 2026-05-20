<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';

const page = usePage();
const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});
const processing = ref(false);

function submit() {
  processing.value = true;
  router.post(route('register'), form.value, {
    onFinish: () => {
      processing.value = false;
    },
    onError: (errors) => {
      console.error(errors);
    }
  });
}
</script>

<template>
  <Head title="Inscription" />
  <div class="min-h-screen bg-slate-950 flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-sm">
      <div class="flex justify-center">
        <Link :href="route('player.home')" class="flex items-center gap-2">
          <div class="h-12 w-12 rounded-full bg-cyan-600 flex items-center justify-center">
            <span class="text-xl font-bold text-white">CP</span>
          </div>
        </Link>
      </div>

      <div class="mt-8 rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-8">
        <h2 class="text-2xl font-bold text-center text-white">Créer un compte</h2>

        <form @submit.prevent="submit" class="mt-6 space-y-6">
          <div>
            <label class="text-sm font-medium text-neutral-400">Nom</label>
            <input
              v-model="form.name"
              type="text"
              required
              autofocus
              :class="[
                'mt-1 w-full rounded-xl border px-4 py-3 text-white placeholder-neutral-600 focus:outline-none focus:ring-2 transition',
                page.props.errors.name
                  ? 'border-red-500 bg-red-500/10 focus:border-red-400 focus:ring-red-500/20'
                  : 'border-neutral-700 bg-slate-950/70 focus:border-cyan-500 focus:ring-cyan-500/20'
              ]"
              placeholder="Votre nom"
            />
            <InputError :message="page.props.errors.name" class="mt-2" />
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              :class="[
                'mt-1 w-full rounded-xl border px-4 py-3 text-white placeholder-neutral-600 focus:outline-none focus:ring-2 transition',
                page.props.errors.email
                  ? 'border-red-500 bg-red-500/10 focus:border-red-400 focus:ring-red-500/20'
                  : 'border-neutral-700 bg-slate-950/70 focus:border-cyan-500 focus:ring-cyan-500/20'
              ]"
              placeholder="votre@email.com"
            />
            <InputError :message="page.props.errors.email" class="mt-2" />
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Mot de passe</label>
            <input
              v-model="form.password"
              type="password"
              required
              :class="[
                'mt-1 w-full rounded-xl border px-4 py-3 text-white placeholder-neutral-600 focus:outline-none focus:ring-2 transition',
                page.props.errors.password
                  ? 'border-red-500 bg-red-500/10 focus:border-red-400 focus:ring-red-500/20'
                  : 'border-neutral-700 bg-slate-950/70 focus:border-cyan-500 focus:ring-cyan-500/20'
              ]"
              placeholder="••••••••"
            />
            <InputError :message="page.props.errors.password" class="mt-2" />
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Confirmer le mot de passe</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              required
              :class="[
                'mt-1 w-full rounded-xl border px-4 py-3 text-white placeholder-neutral-600 focus:outline-none focus:ring-2 transition',
                page.props.errors.password
                  ? 'border-red-500 bg-red-500/10 focus:border-red-400 focus:ring-red-500/20'
                  : 'border-neutral-700 bg-slate-950/70 focus:border-cyan-500 focus:ring-cyan-500/20'
              ]"
              placeholder="••••••••"
            />
          </div>

          <button
            type="submit"
            :disabled="processing"
            class="w-full rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ processing ? 'Inscription en cours...' : 'Créer un compte' }}
          </button>
        </form>

        <div class="mt-6 text-center text-sm text-neutral-500">
          Vous avez déjà un compte ?
          <Link :href="route('login')" class="text-cyan-400 hover:text-cyan-300 font-semibold">
            Se connecter
          </Link>
        </div>
      </div>
    </div>
  </div>
</template>
