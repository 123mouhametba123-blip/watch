<script setup>
import { montres } from '../montres.js'
import { formaterPrix } from '../panier.js'
import { ref } from 'vue'

const montreVedette = montres[4] // Grand Prestige
const imageCassee = ref(false)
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
      <div v-else class="image-secours">⌚</div>
      <div class="hero-badge">Livraison partout au Sénégal</div>

      <div class="hero-carte">
        <p class="hc-label">Pièce vedette</p>
        <p class="hc-nom">{{ montreVedette.nom }}</p>
        <p class="hc-prix">{{ formaterPrix(montreVedette.prix) }}</p>
        <p class="etoiles">★★★★★</p>
      </div>
    </div>

    <a href="#collection" class="hero-defile">Faire défiler</a>
  </section>
</template>
