<script setup>
import { computed, ref } from 'vue'
import { ajouterAuPanier, aPromo, formaterPrix, pourcentagePromo, prixEffectif } from '../panier.js'
import { basculerFavori, estFavori } from '../favoris.js'
import IconeMontre from './IconeMontre.vue'

const props = defineProps({
  montre: Object,
})
const emit = defineEmits(['ouvrir'])

const imageCassee = ref(false)

const etoiles = computed(() => {
  const remplies = Math.round(Number(props.montre.note_moyenne) || 0)
  return '★'.repeat(remplies) + '☆'.repeat(5 - remplies)
})

function ouvrir() {
  emit('ouvrir', props.montre)
}

function ajouter() {
  if (props.montre.stock <= 0) return
  ajouterAuPanier(props.montre)
}

function favori() {
  basculerFavori(props.montre)
}
</script>

<template>
  <article
    class="carte"
    role="button"
    tabindex="0"
    @click="ouvrir"
    @keydown.enter="ouvrir"
  >
    <span v-if="aPromo(props.montre)" class="promo-badge">-{{ pourcentagePromo(props.montre) }} %</span>
    <div class="carte-image">
      <img
        v-if="!imageCassee"
        :src="props.montre.image"
        :alt="props.montre.nom"
        loading="lazy"
        @error="imageCassee = true"
      />
      <div v-else class="image-secours"><IconeMontre /></div>

      <span class="etiquette">{{ props.montre.categorie }}</span>
      <span v-if="props.montre.nouveau" class="etiquette etiquette-nouveau">Nouveau</span>
      <button
        type="button"
        class="carte-favori"
        :class="{ actif: estFavori(props.montre.id) }"
        :aria-label="estFavori(props.montre.id) ? 'Retirer des favoris' : 'Ajouter aux favoris'"
        :aria-pressed="estFavori(props.montre.id)"
        @click.stop="favori"
      >
        <svg width="18" height="18" viewBox="0 0 24 24" :fill="estFavori(props.montre.id) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 20s-6.5-4-9-8.2C.8 8.4 2.6 4.5 6.2 4.5c2 0 3.4 1.1 4.3 2.4.4.5 1.1.5 1.5 0 .9-1.3 2.3-2.4 4.3-2.4 3.6 0 5.4 3.9 3.2 7.3C18.5 16 12 20 12 20z" />
        </svg>
      </button>
      <span class="carte-survol">Voir le détail</span>
    </div>

    <div class="carte-corps">
      <p class="carte-marque">{{ props.montre.marque }}</p>
      <h3>{{ props.montre.nom }}</h3>
      <p v-if="props.montre.nombre_avis > 0" class="carte-note">
        <span class="etoiles" aria-hidden="true">{{ etoiles }}</span>
        <span>{{ props.montre.note_moyenne }} · {{ props.montre.nombre_avis }} avis</span>
      </p>
      <p class="carte-desc">{{ props.montre.description }}</p>

      <div class="carte-specs">
        <span>{{ props.montre.mouvement }}</span>
        <span>{{ props.montre.diametre }} mm</span>
        <span>{{ props.montre.materiau }}</span>
      </div>

      <div class="carte-bas">
        <!-- Prix normal (toujours visible) -->
        <span v-if="!aPromo(props.montre)" class="prix">{{ formaterPrix(props.montre.prix) }}</span>
        <!-- Cas avec promotion : prix barré + prix soldes en dessous -->
        <span v-else>
          <p><del>{{ formaterPrix(props.montre.prix_original ?? props.montre.prix) }}</del></p>
          <p class="prix-promo">{{ formaterPrix(prixEffectif(props.montre)) }}</p>
        </span>
      </div>
      <button class="btn btn-noir btn-petit" :disabled="props.montre.stock <= 0" @click.stop="ajouter">
        {{ props.montre.stock > 0 ? 'Ajouter' : 'Épuisé' }}
      </button>
    </div>
  </article>
</template>
