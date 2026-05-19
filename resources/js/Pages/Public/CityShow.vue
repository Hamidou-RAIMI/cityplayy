<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environment']);
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-white">
    <header class="border-b border-neutral-800">
      <div class="max-w-6xl mx-auto flex h-16 items-center justify-between px-4">
        <Link :href="route('public.index')" class="flex items-center gap-2 text-neutral-400 hover:text-white transition">
          ← Retour aux villes
        </Link>
        <div class="flex items-center gap-3">
          <Link :href="route('login')" class="text-neutral-400 hover:text-white transition">
            Se connecter
          </Link>
          <Link :href="route('register')" class="rounded-full bg-cyan-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-cyan-500 transition">
            S'inscrire
          </Link>
        </div>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-12">
      <section class="mb-12">
        <h1 class="text-4xl font-bold mb-4">{{ environment.name }}</h1>
        <p class="text-xl text-neutral-400">
          Mairie : {{ environment.mairie?.name || 'Non renseigné' }}
        </p>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-8 mb-8">
        <h2 class="text-2xl font-semibold mb-4">À propos de cette ville</h2>
        <p class="text-neutral-400">{{ environment.conclusion_message }}</p>
      </section>

      <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-6">Lieux et énigmes ({{ environment.locations?.length || 0 }})</h2>
        
        <div v-if="environment.locations && environment.locations.length > 0" class="space-y-4">
          <div v-for="loc in environment.locations" :key="loc.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-6">
            <h3 class="text-xl font-semibold mb-2">{{ loc.name }}</h3>
            <p v-if="loc.description" class="text-neutral-400 text-sm mb-4">
              {{ loc.description }}
            </p>
            
            <!-- <div v-if="loc.enigmas && loc.enigmas.length > 0" class="mt-4 pt-4 border-t border-neutral-800">
              <h4 class="text-sm font-semibold text-neutral-400 mb-3">Énigmes disponibles ({{ loc.enigmas.length }})</h4>
              <div class="space-y-2">
                <div v-for="enigma in loc.enigmas" :key="enigma.id" class="bg-neutral-800/50 rounded-lg p-4">
                  <p class="text-white font-medium">{{ enigma.question_text }}</p>
                  <p v-if="enigma.description" class="text-neutral-500 text-sm mt-1">
                    {{ enigma.description }}
                  </p>
                  <div class="flex items-center gap-3 mt-2">
                    <span class="text-xs text-cyan-400">
                      Niveau {{ enigma.difficulty || '1' }}
                    </span>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
        </div>
      </section>

      <section class="text-center">
        <Link
          :href="route('register')"
          class="inline-flex rounded-full bg-cyan-600 px-8 py-4 text-lg font-semibold text-white hover:bg-cyan-500 transition"
        >
          Démarrer l'aventure
        </Link>
      </section>
    </main>
  </div>
</template>
