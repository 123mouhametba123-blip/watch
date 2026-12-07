<script setup>
import { ref } from 'vue'
import { ajouterAuPanier, aPromo, formaterPrix, pourcentagePromo, prixEffectif } from '../panier.js'
import { estConnecte, ouvrirAuth } from '../auth.js'
import IconeMontre from './IconeMontre.vue'

const props = defineProps({
  montre: Object,
})
const emit = defineEmits(['ouvrir'])

const imageCassee = ref(false)

function ouvrir() {
  emit('ouvrir', props.montre)
}

function ajouter() {
  if (props.montre.stock <= 0) return

  if (!estConnecte.value) {
    ouvrirAuth('inscription', () => ajouterAuPanier(props.montre))
    return
  }

  ajouterAuPanier(props.montre)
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
      <span class="carte-survol">Voir le détail</span>
    </div>

    <div class="carte-corps">
      <p class="carte-marque">{{ props.montre.marque }}</p>
      <h3>{{ props.montre.nom }}</h3>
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
