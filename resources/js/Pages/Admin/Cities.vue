<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps(['locations', 'environments']);
</script>

<template>
  <AdminLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">🌍 Villes & Territoires</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Environnements ({{ environments.length }})</h2>
        <div v-if="environments.length > 0" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
          <div v-for="env in environments" :key="env.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-4">
            <h3 class="font-semibold text-white">{{ env.name }}</h3>
            <p class="text-neutral-400 text-sm mt-1">
              Mairie : {{ env.mairie?.name || 'Non affecté' }}
            </p>
            <p class="text-neutral-500 text-xs mt-2">
              Conservation : {{ env.data_retention_days }} jours
            </p>
          </div>
        </div>
        <p v-else class="text-neutral-500">Aucun environnement pour le moment.</p>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Lieux créés ({{ locations.length }})</h2>
        <div v-if="locations.length > 0" class="space-y-3">
          <div v-for="loc in locations" :key="loc.id" class="flex items-center justify-between gap-4 border-b border-neutral-800 pb-3 last:border-0 last:pb-0">
            <div>
              <h4 class="font-medium text-white">{{ loc.name }}</h4>
              <p class="text-neutral-400 text-sm">
                Environnement : {{ loc.environment?.name || 'Non affecté' }}
              </p>
            </div>
            <span class="text-neutral-500 text-sm">
              {{ new Date(loc.created_at).toLocaleDateString('fr-FR') }}
            </span>
          </div>
        </div>
        <p v-else class="text-neutral-500">Aucun lieu pour le moment.</p>
      </section>
    </div>
  </AdminLayout>
</template>
