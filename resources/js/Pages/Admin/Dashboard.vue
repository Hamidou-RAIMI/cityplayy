<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Building2, Users, Globe } from 'lucide-vue-next';

const props = defineProps(['stats']);
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Tableau de bord Super Admin</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Vue d'ensemble de la plateforme</p>
        </div>
      </header>

      <div class="max-w-7xl mx-auto">
        <!-- Cartes de statistiques -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-cyan-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                <Building2 class="h-6 w-6 text-cyan-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Mairies</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalMairies }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-purple-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-purple-500/20 flex items-center justify-center">
                <Users class="h-6 w-6 text-purple-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Joueurs</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalPlayers }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-3 mb-4">
              <div class="h-12 w-12 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                <Globe class="h-6 w-6 text-emerald-600" />
              </div>
              <div>
                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Villes & Territoires</span>
              </div>
            </div>
            <p class="text-4xl font-black text-slate-700">{{ stats.totalEnvironments }}</p>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
