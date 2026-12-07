<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { montres as montresSecours } from '../montres.js'
import { recupererTousLesProduits } from '../api.js'
import { aPromo, formaterPrix, prixEffectif } from '../panier.js'
import IconeMontre from './IconeMontre.vue'

const produits = ref(montresSecours)
const imageCassee = ref(false)

const montreVedette = computed(
  () =>
    produits.value.find((montre) => montre.nom === 'Grand Prestige') ??
    produits.value[4] ??
    produits.value[0]
)

async function chargerProduits() {
  try {
    const reponse = await recupererTousLesProduits()
    if (Array.isArray(reponse?.data) && reponse.data.length) {
      produits.value = reponse.data
    }
  } catch (erreur) {
    console.warn('Catalogue local utilisé :', erreur.message)
  }
}

onMounted(() => {
  chargerProduits()
  window.addEventListener('catalogue-mis-a-jour', chargerProduits)
})

onBeforeUnmount(() => {
  window.removeEventListener('catalogue-mis-a-jour', chargerProduits)
})
</script>

<template>
  <section class="hero" id="haut">
    <div class="hero-texte">
      <p class="petit-titre">Collection 2026</p>
      <h1>Le temps,<br /><em>sublimé.</em></h1>
      <p class="hero-sous-titre">
        Des montres d'exception, choisies pour leur élégance. Or, acier et lignes pures :
        trouvez la pièce qui vous ressemble.
      </p>

      <div class="hero-actions">
        <a href="#collection" class="btn btn-or">Découvrir la collection</a>
        <a href="#apropos" class="lien-fleche">Notre savoir-faire <span>→</span></a>
      </div>

      <div class="hero-stats">
        <div><strong>+120</strong><span>Modèles</span></div>
        <div><strong>24–48 h</strong><span>Livraison</span></div>
        <div><strong>4,9/5</strong><span>Clients satisfaits</span></div>
      </div>
    </div>

    <div class="hero-image">
      <img v-if="!imageCassee" :src="montreVedette.image" :alt="montreVedette.nom" @error="imageCassee = true" />
      <div v-else class="image-secours"><IconeMontre /></div>
      <div class="hero-badge">Livraison partout au Sénégal</div>

      <div class="hero-carte">
        <p class="hc-label">Pièce vedette</p>
        <p class="hc-nom">{{ montreVedette.nom }}</p>
        <p class="hc-prix">
          <del v-if="aPromo(montreVedette)" class="hc-prix-barre">{{ formaterPrix(montreVedette.prix_original ?? montreVedette.prix) }}</del>
          {{ formaterPrix(prixEffectif(montreVedette)) }}
        </p>
        <p class="etoiles" aria-label="Note 5 sur 5">
          <svg v-for="n in 5" :key="n" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="m12 2 2.9 6.2 6.8.9-5 4.7 1.3 6.7L12 17.8 5.9 20.5 7.2 13.8l-5-4.7 6.8-.9z" />
          </svg>
        </p>
      </div>
    </div>

    <a href="#collection" class="hero-defile">Faire défiler</a>
  </section>
</template>
