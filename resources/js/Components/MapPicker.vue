<script setup>
import { ref, onMounted, watch } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const props = defineProps({
  latitude: {
    type: [Number, String],
    default: 6.3708 // Cotonou par défaut
  },
  longitude: {
    type: [Number, String],
    default: 2.3925
  }
});

const emit = defineEmits(['update:location']);

const mapContainer = ref(null);
const isSearching = ref(false);
let map = null;
let marker = null;

// Fonction de recherche par nom
async function searchByAddress(query) {
  if (!query || query.length < 3) return;
  
  isSearching.value = true;
  try {
    const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`);
    const data = await response.json();
    
    if (data && data.length > 0) {
      const { lat, lon } = data[0];
      const newLat = parseFloat(lat);
      const newLng = parseFloat(lon);
      
      map.setView([newLat, newLng], 15);
      marker.setLatLng([newLat, newLng]);
      emit('update:location', { latitude: newLat.toFixed(6), longitude: newLng.toFixed(6) });
    }
  } catch (error) {
    console.error('Erreur de géocodage:', error);
  } finally {
    isSearching.value = false;
  }
}

// Exposer la fonction au parent
defineExpose({ searchByAddress });

// Correction pour les icônes Leaflet avec Vite/Webpack
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
  iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
  shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

onMounted(() => {
  const initialLat = parseFloat(props.latitude) || 6.3708;
  const initialLng = parseFloat(props.longitude) || 2.3925;

  map = L.map(mapContainer.value).setView([initialLat, initialLng], 13);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

  // Quand on clique sur la carte
  map.on('click', (e) => {
    const { lat, lng } = e.latlng;
    marker.setLatLng([lat, lng]);
    emit('update:location', { latitude: lat.toFixed(6), longitude: lng.toFixed(6) });
  });

  // Quand on déplace le marqueur
  marker.on('dragend', () => {
    const { lat, lng } = marker.getLatLng();
    emit('update:location', { latitude: lat.toFixed(6), longitude: lng.toFixed(6) });
  });
});

// Mettre à jour la carte si les props changent (ex: via les inputs manuels)
watch(() => [props.latitude, props.longitude], ([newLat, newLng]) => {
  if (map && marker) {
    const lat = parseFloat(newLat);
    const lng = parseFloat(newLng);
    if (!isNaN(lat) && !isNaN(lng)) {
      const currentPos = marker.getLatLng();
      if (currentPos.lat !== lat || currentPos.lng !== lng) {
        marker.setLatLng([lat, lng]);
        map.panTo([lat, lng]);
      }
    }
  }
});
</script>

<template>
  <div class="space-y-2 relative">
    <div v-if="isSearching" class="absolute inset-0 bg-white/20 backdrop-blur-[2px] z-[1000] flex items-center justify-center rounded-xl pointer-events-none">
      <div class="bg-white/80 px-4 py-2 rounded-full shadow-lg flex items-center gap-2">
        <svg class="animate-spin h-4 w-4 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span class="text-[10px] font-black uppercase tracking-widest text-cyan-600">Recherche...</span>
      </div>
    </div>
    <div ref="mapContainer" class="h-64 w-full rounded-xl border border-white/50 shadow-inner z-0"></div>
    <p class="text-[10px] text-slate-400 font-bold italic">
      La carte se met à jour automatiquement selon le nom saisi. Vous pouvez aussi déplacer le marqueur manuellement.
    </p>
  </div>
</template>

<style scoped>
/* Assurer que la carte s'affiche correctement */
:deep(.leaflet-container) {
  border-radius: 0.75rem;
}
</style>
