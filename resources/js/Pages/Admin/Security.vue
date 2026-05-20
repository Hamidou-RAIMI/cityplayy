<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Shield, Lock, Eye, AlertTriangle } from 'lucide-vue-next';
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Sécurité</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Logs, sessions, bannissements, anti-triche</p>
        </div>
      </header>

      <div class="max-w-7xl mx-auto">
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-12 text-center">
          <div class="mx-auto w-24 h-24 rounded-[2rem] bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center mb-6">
            <Shield class="h-12 w-12 text-purple-600" />
          </div>
          <h2 class="text-2xl font-black text-slate-800 mb-3">Contenu à venir...</h2>
          <p class="text-slate-500 font-medium max-w-md mx-auto">
            Cette section permettra bientôt de consulter les logs, gérer les sessions actives, les bannissements et l'anti-triche.
          </p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
