<script setup>
import { computed, ref } from 'vue';

const currentCity = ref('Nice');
const timer = ref(18 * 60 + 42); // 18:42 restants
const enigmaTitle = ref('Trouve le monument historique aux trois arches édifié en 1848...');
const enigmaDescription = ref(
  'Repère un lieu dans le quartier historique, observe les trois arches et vérifie les inscriptions gravées sur la pierre.'
);

const unlockedHints = ref([
  { id: 1, number: 1, locked: false, text: 'Cherche le monument près de la rivière.' },
  { id: 2, number: 2, locked: false, text: 'Le lieu est proche d’un grand escalier en pierre.' },
  { id: 3, number: 3, locked: true, text: 'Cette zone cache une inscription ancienne.' },
  { id: 4, number: 4, locked: true, text: 'Regarde sous le porche principal pour plus de détails.' },
]);

const actionHint = ref('Appuie pour valider ta position et recevoir le prochain objectif.');

const unlockedCount = computed(() => unlockedHints.value.filter(hint => !hint.locked).length);

const formattedTimer = computed(() => {
  const minutes = Math.floor(timer.value / 60).toString().padStart(2, '0');
  const seconds = (timer.value % 60).toString().padStart(2, '0');
  return `${minutes}:${seconds}`;
});

function handleAbandonGame() {
  console.log('Abandon de la partie demandé');
}

function verifyLocation() {
  actionHint.value = 'Activation du GPS...';

  if (!navigator.geolocation) {
    actionHint.value = 'Géolocalisation non supportée par ton navigateur.';
    return;
  }

  navigator.geolocation.getCurrentPosition(
    async position => {
      const payload = {
        latitude: position.coords.latitude,
        longitude: position.coords.longitude,
        game_id: 1,
        enigma_id: 1,
      };

      try {
        const response = await fetch('/api/game/verify-location', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
          },
          credentials: 'include',
          body: JSON.stringify(payload),
        });

        const result = await response.json();
        if (!response.ok) {
          throw new Error(result.message || 'Échec de la vérification GPS.');
        }

        actionHint.value = 'Position validée ! Chargement du prochain objectif...';
        console.log('GPS validé :', result);
      } catch (error) {
        actionHint.value = 'Impossible de valider la position. Réessaie.';
        console.error(error);
      }
    },
    error => {
      actionHint.value = 'La géolocalisation a été bloquée ou indisponible.';
      console.error('Erreur GPS :', error);
    },
    {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 0,
    }
  );
}
</script>
<template>
  <div class="min-h-screen bg-slate-950 text-white px-4 py-5">
    <div class="mx-auto max-w-3xl space-y-6 pb-10">
      <!-- Header de Partie -->
      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/90 p-5 shadow-[0_18px_60px_rgba(0,0,0,0.35)] backdrop-blur-md">
        <div class="flex items-center justify-between gap-4">
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-neutral-500">Ville actuelle</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-tight text-white">{{ currentCity }}</h1>
          </div>
          <button @click="handleAbandonGame" class="rounded-3xl border border-neutral-700 bg-slate-950/80 px-4 py-2 text-sm text-neutral-300 transition hover:bg-slate-900">
            Abandonner
          </button>
        </div>

        <div class="mt-5 rounded-3xl bg-slate-950/80 p-4 border border-neutral-800">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-500">Temps restant</p>
          <p class="mt-2 text-3xl font-semibold text-cyan-300">{{ formattedTimer }}</p>
        </div>
      </section>

      <!-- Zone Énigme -->
      <section class="rounded-[2.5rem] border border-neutral-800 bg-slate-900/90 p-6 shadow-[0_18px_60px_rgba(0,0,0,0.35)]">
        <div class="space-y-4">
          <div class="flex items-center justify-between gap-4">
            <div>
              <p class="text-xs uppercase tracking-[0.25em] text-neutral-500">Énigme active</p>
              <h2 class="mt-3 text-xl font-semibold leading-tight text-white">{{ enigmaTitle }}</h2>
            </div>
            <span class="rounded-3xl bg-slate-950/70 px-3 py-2 text-xs uppercase tracking-[0.2em] text-cyan-300">En cours</span>
          </div>

          <p class="rounded-3xl border border-neutral-800 bg-slate-950/80 p-5 text-sm leading-7 text-neutral-300">
            {{ enigmaDescription }}
          </p>
        </div>
      </section>

      <!-- Section Indices -->
      <section>
        <div class="flex items-center justify-between gap-4">
          <div>
            <p class="text-xs uppercase tracking-[0.3em] text-neutral-500">Indices</p>
            <p class="mt-2 text-sm text-neutral-400">Faites glisser pour explorer</p>
          </div>
          <span class="text-xs uppercase tracking-[0.28em] text-neutral-500">{{ unlockedCount }}/{{ unlockedHints.length }}</span>
        </div>

        <div class="mt-4 flex space-x-3 overflow-x-auto pb-2">
          <div
            v-for="hint in unlockedHints"
            :key="hint.id"
            class="min-w-[160px] rounded-[2rem] border border-neutral-800 bg-slate-900/90 p-4 text-sm shadow-[0_10px_40px_rgba(0,0,0,0.2)]"
          >
            <div class="flex items-center justify-between gap-2">
              <span class="font-semibold text-white">Indice {{ hint.number }}</span>
              <template v-if="hint.locked">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-neutral-800 text-xs text-neutral-400">🔒</span>
              </template>
            </div>

            <div class="mt-4 min-h-[72px] rounded-3xl bg-slate-950/80 p-3 text-sm leading-6 text-neutral-300">
              <template v-if="hint.locked">
                Indice verrouillé
              </template>
              <template v-else>
                {{ hint.text }}
              </template>
            </div>
          </div>
        </div>
      </section>

      <!-- Zone d'Action Réelle -->
      <section class="rounded-[2.5rem] border border-cyan-500/20 bg-gradient-to-b from-slate-900 to-slate-950/95 p-6 shadow-[0_22px_80px_rgba(14,165,233,0.18)]">
        <div class="space-y-4">
          <div class="rounded-3xl border border-neutral-800 bg-slate-950/70 p-5 text-sm text-neutral-300">
            <p class="font-semibold text-white">Action GPS</p>
            <p class="mt-2 text-sm text-neutral-400">Vérifie ta position actuelle et confirme que tu es arrivé sur le bon lieu.</p>
          </div>

          <button
            @click="verifyLocation"
            class="w-full rounded-[2.25rem] bg-cyan-500 px-6 py-5 text-lg font-bold text-slate-950 shadow-[0_0_0_8px_rgba(14,165,233,0.08)] transition duration-300 ease-out hover:scale-[1.01] active:scale-[0.99]"
          >
            Je suis sur place
            <span class="block text-sm font-medium text-slate-950/80">(Vérification GPS)</span>
          </button>

          <p class="text-xs text-neutral-500">{{ actionHint }}</p>
        </div>
      </section>
    </div>
  </div>
</template>


