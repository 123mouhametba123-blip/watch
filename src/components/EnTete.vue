<script setup>
import { panier, nombreArticles } from '../panier.js'
</script>

<template>
  <div class="annonce">
    <span>Livraison offerte à Dakar dès 150 000 FCFA</span>
    <span>Paiement à la livraison</span>
    <span>Garantie officielle</span>
  </div>

  <header class="entete">
    <a href="#haut" class="logo">MAISON <span>AURUM</span></a>
    <nav class="menu">
      <a href="#collection">Collection</a>
      <a href="#apropos">Notre maison</a>
      <a href="#contact">Contact</a>
    </nav>
    <button class="btn-panier" @click="panier.ouvert = true" aria-label="Ouvrir le panier">
      <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
        <path d="M6 7h12l-1 13H7L6 7z" />
        <path d="M9 7a3 3 0 0 1 6 0" />
      </svg>
      <span v-if="nombreArticles > 0" class="pastille">{{ nombreArticles }}</span>
    </button>
  </header>
</template>
