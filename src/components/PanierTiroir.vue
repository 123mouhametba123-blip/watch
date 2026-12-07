<script setup>
import { panier, totalPrix, changerQuantite, retirerDuPanier, formaterPrix } from '../panier.js'
import { estConnecte, ouvrirAuth } from '../auth.js'

const emit = defineEmits(['commander'])

function commander() {
  if (!estConnecte.value) {
    ouvrirAuth('inscription', () => {
      panier.ouvert = false
      emit('commander')
    })
    return
  }

  panier.ouvert = false
  emit('commander')
}
</script>

<template>
  <div v-if="panier.ouvert" class="fond" @click="panier.ouvert = false"></div>
  <aside class="tiroir" :class="{ ouvert: panier.ouvert }">
    <div class="tiroir-haut">
      <h2>Mon panier</h2>
      <button class="fermer" @click="panier.ouvert = false" aria-label="Fermer">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </button>
    </div>

    <div v-if="panier.articles.length === 0" class="panier-vide">
      <p>Votre panier est vide.</p>
      <a href="#collection" class="btn btn-noir" @click="panier.ouvert = false">Voir la collection</a>
    </div>

    <div v-else class="tiroir-liste">
      <div v-for="article in panier.articles" :key="article.id" class="ligne">
        <img :src="article.image" :alt="article.nom" />
        <div class="ligne-infos">
          <h4>{{ article.nom }}</h4>
          <p class="ligne-prix">{{ formaterPrix(article.prix) }}</p>
          <div class="quantite">
            <button @click="changerQuantite(article.id, -1)">−</button>
            <span>{{ article.quantite }}</span>
            <button @click="changerQuantite(article.id, 1)">+</button>
          </div>
        </div>
        <button class="supprimer" @click="retirerDuPanier(article.id)" aria-label="Retirer">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 7h16" /><path d="M9 7V5h6v2" /><path d="M6 7l1 13h10l1-13" /><path d="M10 11v6M14 11v6" />
          </svg>
        </button>
      </div>
    </div>

    <div v-if="panier.articles.length > 0" class="tiroir-bas">
      <div class="total">
        <span>Total</span>
        <strong>{{ formaterPrix(totalPrix) }}</strong>
      </div>
      <button class="btn btn-or plein" @click="commander">Passer la commande</button>
    </div>
  </aside>
</template>
