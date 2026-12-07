<script setup>
import { ref, computed, watch } from 'vue'
import { ajouterAuPanier, aPromo, formaterPrix, pourcentagePromo, prixEffectif } from '../panier.js'
import { estConnecte, ouvrirAuth } from '../auth.js'
import IconeMontre from './IconeMontre.vue'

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

  if (!estConnecte.value) {
    ouvrirAuth('inscription', () => {
      ajouterAuPanier(props.montre, quantite.value)
      emit('fermer')
    })
    return
  }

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
      <button class="fermer detail-fermer" @click="fermer" aria-label="Fermer">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </button>

      <div class="detail-galerie">
        <div class="detail-image-principale">
          <img
            v-if="!estCasse(imageCourante)"
            :src="imageCourante"
            :alt="montre.nom"
            @error="marquerCasse(imageCourante)"
          />
          <div v-else class="image-secours"><IconeMontre /></div>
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
            <span v-else class="image-secours mini"><IconeMontre /></span>
          </button>
        </div>
      </div>

      <div class="detail-infos">
        <p class="detail-marque">{{ montre.marque }} · {{ montre.categorie }}</p>
        <h2>{{ montre.nom }}</h2>
        <div v-if="aPromo(montre)" class="detail-prix detail-prix-promo">
          <del>{{ formaterPrix(montre.prix_original ?? montre.prix) }}</del>
          <span>{{ formaterPrix(prixEffectif(montre)) }}</span>
          <span class="promo-badge detail-promo-badge">-{{ pourcentagePromo(montre) }} %</span>
        </div>
        <p v-else class="detail-prix">{{ formaterPrix(montre.prix) }}</p>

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
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 7h11v9H3z" /><path d="M14 10h4l3 3v3h-7z" /><circle cx="7" cy="18" r="1.6" /><circle cx="17" cy="18" r="1.6" />
            </svg>
            <span>Livraison 24–48 h</span>
          </div>
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 3 4 6v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V6z" /><path d="m8.5 12 2.5 2.5 4.5-4.5" />
            </svg>
            <span>Garantie {{ montre.garantie }}</span>
          </div>
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="8" width="18" height="12" rx="1.5" /><path d="M12 8v12" /><path d="M12 8c-4 0-6-1.8-6-3.5S8 2 9.5 3 12 8 12 8z" /><path d="M12 8c4 0 6-1.8 6-3.5S16 2 14.5 3 12 8 12 8z" />
            </svg>
            <span>Emballage cadeau offert</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
