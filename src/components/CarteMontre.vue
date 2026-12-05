<script setup>
import { ref } from 'vue'
import { ajouterAuPanier, formaterPrix } from '../panier.js'

const props = defineProps({
  montre: Object,
})
const emit = defineEmits(['ouvrir'])

const imageCassee = ref(false)

function ouvrir() {
  emit('ouvrir', props.montre)
}

function ajouter() {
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
    <div class="carte-image">
      <img
        v-if="!imageCassee"
        :src="props.montre.image"
        :alt="props.montre.nom"
        loading="lazy"
        @error="imageCassee = true"
      />
      <div v-else class="image-secours">⌚</div>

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
        <span class="prix">{{ formaterPrix(props.montre.prix) }}</span>
        <button class="btn btn-noir btn-petit" @click.stop="ajouter">
          Ajouter
        </button>
      </div>
    </div>
  </article>
</template>
