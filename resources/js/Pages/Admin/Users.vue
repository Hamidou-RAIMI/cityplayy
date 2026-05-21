<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Users, Shield, Building2, User, Calendar } from 'lucide-vue-next';

const props = defineProps(['users']);

function getRoleBadgeColor(role) {
  switch (role) {
    case 'super_admin': return 'bg-amber-500/10 text-amber-700 border-amber-200/30';
    case 'mairie': return 'bg-purple-500/10 text-purple-700 border-purple-200/30';
    case 'joueur': return 'bg-cyan-500/10 text-cyan-700 border-cyan-200/30';
    default: return 'bg-slate-500/10 text-slate-700 border-slate-200/30';
  }
}

function getRoleLabel(role) {
  switch (role) {
    case 'super_admin': return 'Super Admin';
    case 'mairie': return 'Mairie';
    case 'joueur': return 'Joueur';
    default: return role;
  }
}

function getRoleIcon(role) {
  switch (role) {
    case 'super_admin': return Shield;
    case 'mairie': return Building2;
    case 'joueur': return User;
    default: return User;
  }
}
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Utilisateurs</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Gestion de tous les utilisateurs de la plateforme</p>
        </div>
      </header>

      <div class="max-w-7xl mx-auto">
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <Users class="h-6 w-6 text-cyan-600" />
            Tous les utilisateurs ({{ users.length }})
          </h2>

          <div v-if="users.length > 0" class="overflow-x-auto rounded-2xl border border-white/50">
            <table class="w-full text-left">
              <thead>
                <tr class="border-b border-white/50 bg-white/30">
                  <th class="px-6 py-4 text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black">Utilisateur</th>
                  <th class="px-6 py-4 text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black">Email</th>
                  <th class="px-6 py-4 text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black">Rôle</th>
                  <th class="px-6 py-4 text-[10px] uppercase tracking-[0.2em] text-slate-500 font-black">Créé le</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-white/30">
                <tr v-for="user in users" :key="user.id" class="hover:bg-white/20 transition">
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                        {{ user.name?.charAt(0).toUpperCase() }}
                      </div>
                      <span class="font-bold text-slate-800">{{ user.name }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-slate-600 font-medium">{{ user.email }}</td>
                  <td class="px-6 py-4">
                    <span :class="['inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-black border', getRoleBadgeColor(user.role)]">
                      <component :is="getRoleIcon(user.role)" class="h-3.5 w-3.5" />
                      {{ getRoleLabel(user.role) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-slate-500 text-sm font-medium whitespace-nowrap flex items-center gap-2">
                    <Calendar class="h-3.5 w-3.5" />
                    {{ new Date(user.created_at).toLocaleDateString('fr-FR') }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <p v-else class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucun utilisateur pour le moment.
          </p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
