<script setup>
import { computed } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps(['stats', 'usersByMonth']);

const chartLabels = computed(() => Object.keys(props.usersByMonth));
const chartData = computed(() => Object.values(props.usersByMonth));
const maxChartValue = computed(() => Math.max(...chartData.value, 1));
</script>

<template>
  <AdminLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">📈 Analytics Globales</h1>
      </header>

      <section class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Utilisateurs total</p>
          <p class="mt-3 text-3xl font-bold text-cyan-400">{{ stats.totalUsers }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Mairies</p>
          <p class="mt-3 text-3xl font-bold text-purple-400">{{ stats.totalMairies }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Joueurs</p>
          <p class="mt-3 text-3xl font-bold text-emerald-400">{{ stats.totalPlayers }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Villes</p>
          <p class="mt-3 text-3xl font-bold text-yellow-400">{{ stats.totalEnvironments }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Lieux</p>
          <p class="mt-3 text-3xl font-bold text-pink-400">{{ stats.totalLocations }}</p>
        </div>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-6">Nouveaux utilisateurs par mois</h2>
        <div class="h-64 flex items-end gap-4">
          <div v-for="(count, index) in chartData" :key="index" class="flex-1 flex flex-col items-center gap-2">
            <div class="w-full bg-neutral-800 rounded-t-lg relative" :style="{ height: `${(count / maxChartValue) * 100}%` }">
              <div class="absolute inset-0 bg-gradient-to-t from-cyan-600 to-cyan-400 rounded-t-lg" />
            </div>
            <span class="text-neutral-400 text-xs">{{ chartLabels[index] }}</span>
            <span class="text-white text-sm font-medium">{{ count }}</span>
          </div>
        </div>
      </section>
    </div>
  </AdminLayout>
</template>
