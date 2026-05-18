<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps(['users']);

function getRoleBadgeColor(role) {
  switch (role) {
    case 'super_admin': return 'bg-yellow-600/20 text-yellow-400';
    case 'mairie': return 'bg-purple-600/20 text-purple-400';
    case 'joueur': return 'bg-cyan-600/20 text-cyan-400';
    default: return 'bg-neutral-700 text-neutral-300';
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
</script>

<template>
  <AdminLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">👥 Utilisateurs</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Tous les utilisateurs ({{ users.length }})</h2>
        
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead>
              <tr class="border-b border-neutral-800">
                <th class="pb-3 text-sm font-medium text-neutral-400">Nom</th>
                <th class="pb-3 text-sm font-medium text-neutral-400">Email</th>
                <th class="pb-3 text-sm font-medium text-neutral-400">Rôle</th>
                <th class="pb-3 text-sm font-medium text-neutral-400">Créé le</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-neutral-800">
              <tr v-for="user in users" :key="user.id" class="py-3">
                <td class="text-white font-medium">{{ user.name }}</td>
                <td class="text-neutral-400">{{ user.email }}</td>
                <td>
                  <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs', getRoleBadgeColor(user.role)]">
                    {{ getRoleLabel(user.role) }}
                  </span>
                </td>
                <td class="text-neutral-500 text-sm">
                  {{ new Date(user.created_at).toLocaleDateString('fr-FR') }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </AdminLayout>
</template>
