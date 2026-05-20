<script setup>
import { computed } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Users, Building2, MapPin, Globe, Puzzle, TrendingUp } from 'lucide-vue-next';

const props = defineProps(['stats', 'usersByMonth']);

const chartLabels = computed(() => Object.keys(props.usersByMonth));
const chartData = computed(() => Object.values(props.usersByMonth));
const maxChartValue = computed(() => Math.max(...chartData.value, 1));
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Analytics Globales</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Statistiques de la plateforme</p>
        </div>
      </header>

      <div class="max-w-7xl mx-auto space-y-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-cyan-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                <Users class="h-6 w-6 text-cyan-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Utilisateurs total</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalUsers }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-purple-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-purple-500/20 flex items-center justify-center">
                <Building2 class="h-6 w-6 text-purple-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Mairies</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalMairies }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                <Users class="h-6 w-6 text-emerald-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Joueurs</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalPlayers }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-amber-500/20 flex items-center justify-center">
                <Globe class="h-6 w-6 text-amber-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Villes</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalEnvironments }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-pink-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-pink-500/20 flex items-center justify-center">
                <MapPin class="h-6 w-6 text-pink-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Lieux</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalLocations }}</p>
          </div>
        </div>

        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <TrendingUp class="h-6 w-6 text-cyan-600" />
            Nouveaux utilisateurs par mois
          </h2>
          <div class="h-64 flex items-end gap-4">
            <div v-for="(count, index) in chartData" :key="index" class="flex-1 flex flex-col items-center gap-2">
              <div class="w-full bg-white/20 rounded-t-xl relative" :style="{ height: `${(count / maxChartValue) * 100}%` }">
                <div class="absolute inset-0 bg-gradient-to-t from-cyan-500 to-blue-500 rounded-t-xl" />
              </div>
              <span class="text-slate-500 text-xs font-medium">{{ chartLabels[index] }}</span>
              <span class="text-slate-700 text-sm font-bold">{{ count }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
