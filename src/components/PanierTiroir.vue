<script setup>
import { panier, totalPrix, changerQuantite, retirerDuPanier, formaterPrix } from '../panier.js'

const emit = defineEmits(['commander'])

function commander() {
  panier.ouvert = false
  emit('commander')
}
</script>

<template>
  <div v-if="panier.ouvert" class="fond" @click="panier.ouvert = false"></div>
  <aside class="tiroir" :class="{ ouvert: panier.ouvert }">
    <div class="tiroir-haut">
      <h2>Mon panier</h2>
      <button class="fermer" @click="panier.ouvert = false" aria-label="Fermer">✕</button>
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
        <button class="supprimer" @click="retirerDuPanier(article.id)" aria-label="Retirer">🗑</button>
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
