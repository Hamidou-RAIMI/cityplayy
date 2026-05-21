<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Settings, Mail, Bell, Database } from 'lucide-vue-next';
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Configuration Plateforme</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">API, emails, notifications, paramètres système</p>
        </div>
      </header>

      <div class="max-w-7xl mx-auto">
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-12 text-center">
          <div class="mx-auto w-24 h-24 rounded-[2rem] bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center mb-6">
            <Settings class="h-12 w-12 text-amber-600" />
          </div>
          <h2 class="text-2xl font-black text-slate-800 mb-3">Contenu à venir...</h2>
          <p class="text-slate-500 font-medium max-w-md mx-auto">
            Cette section permettra bientôt de configurer l'API, les emails, les notifications et tous les paramètres système de CityPlayy.
          </p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
