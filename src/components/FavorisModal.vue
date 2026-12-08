<script setup>
import { favoris, retirerFavori } from '../favoris.js'
import { aPromo, ajouterAuPanier, formaterPrix, pourcentagePromo, prixEffectif } from '../panier.js'

function ajouter(article) {
  if (article.stock <= 0) return
  ajouterAuPanier(article)
  favoris.ouvert = false
}

function fermer() {
  favoris.ouvert = false
}
</script>

<template>
  <Teleport to="body">
    <div v-if="favoris.ouvert" class="fond fond-modal" @click.self="fermer">
      <div class="modal modal-favoris" role="dialog" aria-modal="true" aria-labelledby="titre-favoris">
        <button class="fermer" type="button" aria-label="Fermer" @click="fermer">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>

        <h2 id="titre-favoris">Mes favoris</h2>

        <div v-if="favoris.articles.length === 0" class="panier-vide">
          <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 20s-6.5-4-9-8.2C.8 8.4 2.6 4.5 6.2 4.5c2 0 3.4 1.1 4.3 2.4.4.5 1.1.5 1.5 0 .9-1.3 2.3-2.4 4.3-2.4 3.6 0 5.4 3.9 3.2 7.3C18.5 16 12 20 12 20z" />
          </svg>
          <p>Vous n'avez pas encore de favori.</p>
          <p class="discret">Touchez le cœur sur une montre pour la retrouver ici.</p>
          <button class="btn btn-noir" type="button" @click="fermer">Continuer mes achats</button>
        </div>

        <div v-else class="favoris-liste">
          <article v-for="article in favoris.articles" :key="article.id" class="favori-ligne">
            <img :src="article.image" :alt="article.nom" loading="lazy" />
            <div class="favori-infos">
              <p class="carte-marque">{{ article.marque }}</p>
              <h3>{{ article.nom }}</h3>
              <p class="prix">
                <span v-if="aPromo(article)">{{ formaterPrix(prixEffectif(article)) }}</span>
                <span v-else>{{ formaterPrix(article.prix) }}</span>
                <span v-if="aPromo(article)" class="promo-inline">-{{ pourcentagePromo(article) }} %</span>
              </p>
            </div>
            <div class="favori-actions">
              <button
                class="btn btn-noir btn-petit"
                type="button"
                :disabled="article.stock <= 0"
                @click="ajouter(article)"
              >
                {{ article.stock > 0 ? 'Ajouter' : 'Épuisé' }}
              </button>
              <button
                class="supprimer"
                type="button"
                aria-label="Retirer des favoris"
                @click="retirerFavori(article.id)"
              >
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4 7h16" /><path d="M9 7V5h6v2" /><path d="M6 7l1 13h10l1-13" />
                </svg>
              </button>
            </div>
          </article>
        </div>
      </div>
    </div>
  </Teleport>
</template>
