<script setup>
import { ref } from 'vue';
import { Link, router, Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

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
  });
}
</script>

<template>
  <GuestLayout>
    <Head title="Inscription" />
    
    <h2 class="text-2xl font-black text-center text-slate-800 mb-6 uppercase tracking-wider">Créer un compte</h2>

    <form @submit.prevent="submit" class="space-y-2">
      <div>
        <InputLabel value="Nom" />
        <TextInput
          v-model="form.name"
          type="text"
          required
          autofocus
          class="mt-1 block w-full"
          placeholder="Votre nom"
        />
      </div>
      
      
      <div>
        <InputLabel value="Email" />
        <TextInput
          v-model="form.email"
          type="email"
          required
          class="mt-1 block w-full"
          placeholder="votre@email.com"
        />
      </div>

      <div>
        <InputLabel value="Mot de passe" />
        <TextInput
          v-model="form.password"
          type="password"
          required
          class="mt-1 block w-full"
          placeholder="••••••••"
        />
      </div>

      <div>
        <InputLabel value="Confirmer le mot de passe" />
        <TextInput
          v-model="form.password_confirmation"
          type="password"
          required
          class="mt-1 block w-full"
          placeholder="••••••••"
        />
      </div>

      <PrimaryButton
        :class="{'opacity-25': processing, 'w-full': true}"
        :disabled="processing"
      >
        {{ processing ? 'Inscription en cours...' : 'Créer un compte' }}
      </PrimaryButton>
    </form>

    <div class="mt-6 text-center text-sm font-bold text-slate-500">
      Vous avez déjà un compte ?
      <Link :href="route('login')" class="text-cyan-600 hover:text-cyan-500 underline ml-1">
        Se connecter
      </Link>
    </div>
  </GuestLayout>
</template>
