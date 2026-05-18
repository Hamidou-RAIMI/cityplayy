<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6">
      <header>
        <p class="text-xs uppercase tracking-[0.35em] text-neutral-500">Notifications</p>
        <h1 class="mt-2 text-2xl font-semibold">🔔 Notifications</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Défis débloqués</h2>
        <p class="text-neutral-400">Contenu à venir...</p>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Messages système</h2>
        <p class="text-neutral-400">Contenu à venir...</p>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Événements proches</h2>
        <p class="text-neutral-400">Contenu à venir...</p>
      </section>
    </div>
  </PlayerLayout>
</template>
