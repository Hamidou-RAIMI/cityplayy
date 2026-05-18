<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6">
      <header>
        <p class="text-xs uppercase tracking-[0.35em] text-neutral-500">Accueil</p>
        <h1 class="mt-2 text-2xl font-semibold">Bienvenue, {{ $page.props.auth.user.name }} !</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Vue générale</h2>
        <p class="text-neutral-400">Contenu à venir...</p>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Parties disponibles</h2>
        <p class="text-neutral-400">Contenu à venir...</p>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Événements en cours</h2>
        <p class="text-neutral-400">Contenu à venir...</p>
      </section>
    </div>
  </PlayerLayout>
</template>
