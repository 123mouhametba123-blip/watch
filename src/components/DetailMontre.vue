<script setup>
import { ref, computed, watch } from 'vue'
import { ajouterAuPanier, formaterPrix } from '../panier.js'

const props = defineProps({
  montre: Object,
  visible: Boolean,
})
const emit = defineEmits(['fermer'])

const imageActive = ref(0)
const quantite = ref(1)
const imagesCassees = ref([])

const images = computed(() => {
  if (!props.montre) return []
  return props.montre.images && props.montre.images.length
    ? props.montre.images
    : [props.montre.image]
})

const imageCourante = computed(() => images.value[imageActive.value] || images.value[0])

const enStock = computed(() => props.montre && props.montre.stock > 0)

const reference = computed(() =>
  props.montre ? 'AUR-' + String(props.montre.id).padStart(4, '0') : ''
)

watch(
  () => [props.visible, props.montre],
  () => {
    imageActive.value = 0
    quantite.value = 1
    imagesCassees.value = []
  }
)

function estCasse(url) {
  return imagesCassees.value.includes(url)
}

function marquerCasse(url) {
  if (!imagesCassees.value.includes(url)) {
    imagesCassees.value.push(url)
  }
}

function fermer() {
  emit('fermer')
}

function ajouter() {
  if (!enStock.value) return
  ajouterAuPanier(props.montre, quantite.value)
  emit('fermer')
}
</script>

<template>
  <div
    v-if="visible && montre"
    class="fond fond-modal detail-fond"
    @click.self="fermer"
  >
    <div class="modal modal-detail">
      <button class="fermer detail-fermer" @click="fermer" aria-label="Fermer">✕</button>

      <div class="detail-galerie">
        <div class="detail-image-principale">
          <img
            v-if="!estCasse(imageCourante)"
            :src="imageCourante"
            :alt="montre.nom"
            @error="marquerCasse(imageCourante)"
          />
          <div v-else class="image-secours">⌚</div>
          <span v-if="montre.nouveau" class="badge-nouveau">Nouveauté</span>
        </div>

        <div class="detail-vignettes">
          <button
            v-for="(img, i) in images"
            :key="i"
            class="vignette"
            :class="{ active: i === imageActive }"
            :aria-label="'Photo ' + (i + 1)"
            @click="imageActive = i"
          >
            <img
              v-if="!estCasse(img)"
              :src="img"
              :alt="montre.nom + ' photo ' + (i + 1)"
              @error="marquerCasse(img)"
            />
            <span v-else class="image-secours mini">⌚</span>
          </button>
        </div>
      </div>

      <div class="detail-infos">
        <p class="detail-marque">{{ montre.marque }} · {{ montre.categorie }}</p>
        <h2>{{ montre.nom }}</h2>
        <p class="detail-prix">{{ formaterPrix(montre.prix) }}</p>

        <p class="detail-desc">{{ montre.description }}</p>

        <ul class="detail-specs">
          <li><span>Mouvement</span><strong>{{ montre.mouvement }}</strong></li>
          <li><span>Boîtier</span><strong>{{ montre.materiau }}</strong></li>
          <li><span>Diamètre</span><strong>{{ montre.diametre }} mm</strong></li>
          <li><span>Bracelet</span><strong>{{ montre.bracelet }}</strong></li>
          <li><span>Étanchéité</span><strong>{{ montre.etancheite }} m</strong></li>
          <li><span>Verre</span><strong>{{ montre.verre }}</strong></li>
          <li><span>Garantie</span><strong>{{ montre.garantie }}</strong></li>
          <li><span>Référence</span><strong>{{ reference }}</strong></li>
        </ul>

        <div class="detail-couleurs">
          <span class="detail-sous-titre">Coloris</span>
          <span v-for="c in montre.couleurs" :key="c" class="puce-couleur">{{ c }}</span>
        </div>

        <div class="detail-achat">
          <div class="quantite quantite-large">
            <button @click="quantite = Math.max(1, quantite - 1)" aria-label="Diminuer">−</button>
            <span>{{ quantite }}</span>
            <button @click="quantite++" aria-label="Augmenter">+</button>
          </div>
          <button class="btn btn-or detail-ajouter" :disabled="!enStock" @click="ajouter">
            {{ enStock ? 'Ajouter au panier' : 'Épuisé' }}
          </button>
        </div>

        <p class="detail-stock">
          <span class="point" :class="{ vert: enStock }"></span>
          {{ enStock ? 'En stock · ' + montre.stock + ' pièces disponibles' : 'Temporairement épuisé' }}
        </p>

        <div class="detail-reassurance">
          <div>🚚 Livraison 24–48 h</div>
          <div>🛡️ Garantie {{ montre.garantie }}</div>
          <div>🎁 Emballage cadeau offert</div>
        </div>
      </div>
    </div>
  </div>
</template>
