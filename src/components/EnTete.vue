<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { panier, nombreArticles } from '../panier.js'
import { favoris, nombreFavoris } from '../favoris.js'
import { ouvrirInfo } from '../infos.js'
import { sombre, basculerTheme } from '../theme.js'
import {
  auth,
  estAdmin,
  estConnecte,
  ouvrirAuth,
  seDeconnecter,
} from '../auth.js'

const emit = defineEmits(['commandes', 'admin'])

const menuOuvert = ref(false)
const compteRef = ref(null)

const prenom = computed(() => (auth.utilisateur?.name || '').split(' ')[0])
const initiale = computed(() => (auth.utilisateur?.name || '?').charAt(0).toUpperCase())

function fermerMenu() {
  menuOuvert.value = false
}

function ouvrirCommandes() {
  fermerMenu()
  emit('commandes')
}

function ouvrirAdmin() {
  fermerMenu()
  emit('admin')
}

async function deconnecter() {
  fermerMenu()
  await seDeconnecter()
}

function clicExterieur(evenement) {
  if (compteRef.value && !compteRef.value.contains(evenement.target)) {
    fermerMenu()
  }
}

onMounted(() => document.addEventListener('click', clicExterieur))
onBeforeUnmount(() => document.removeEventListener('click', clicExterieur))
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
      <a href="#contact" @click.prevent="ouvrirInfo('contact')">Contact</a>
    </nav>

    <div class="entete-actions">
      <button v-if="!estConnecte" class="btn-compte" type="button" aria-label="Connexion ou inscription" @click="ouvrirAuth('connexion')">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="8" r="4" /><path d="M4 20c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5" />
        </svg>
        <span>Connexion</span>
      </button>

      <div v-else ref="compteRef" class="compte">
        <button class="btn-compte" type="button" :aria-label="'Mon compte, ' + auth.utilisateur.name" @click.stop="menuOuvert = !menuOuvert">
          <span class="compte-initiale">{{ initiale }}</span>
          <span class="compte-nom">{{ prenom }}</span>
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 9 6 6 6-6" />
          </svg>
        </button>

        <div v-if="menuOuvert" class="menu-compte">
          <div class="compte-entete">
            <strong>{{ auth.utilisateur.name }}</strong>
            <span>{{ auth.utilisateur.email }}</span>
            <em v-if="estAdmin">Administrateur</em>
          </div>
          <button type="button" @click="ouvrirCommandes">Mes commandes</button>
          <button v-if="estAdmin" type="button" @click="ouvrirAdmin">Espace admin</button>
          <button type="button" class="deconnexion" @click="deconnecter">Déconnexion</button>
        </div>
      </div>

      <button
        class="btn-theme"
        type="button"
        @click="basculerTheme"
        :aria-label="sombre ? 'Passer en mode clair' : 'Passer en mode sombre'"
        :title="sombre ? 'Mode clair' : 'Mode sombre'"
      >
        <svg v-if="sombre" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="4" />
          <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
        </svg>
        <svg v-else width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5z" />
        </svg>
      </button>

      <button
        class="btn-panier btn-favoris"
        type="button"
        aria-label="Ouvrir mes favoris"
        @click="favoris.ouvert = true"
      >
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 20s-6.5-4-9-8.2C.8 8.4 2.6 4.5 6.2 4.5c2 0 3.4 1.1 4.3 2.4.4.5 1.1.5 1.5 0 .9-1.3 2.3-2.4 4.3-2.4 3.6 0 5.4 3.9 3.2 7.3C18.5 16 12 20 12 20z" />
        </svg>
        <span v-if="nombreFavoris > 0" class="pastille pastille-favoris">{{ nombreFavoris }}</span>
      </button>

      <button class="btn-panier" @click="panier.ouvert = true" aria-label="Ouvrir le panier">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 7h12l-1 13H7L6 7z" />
          <path d="M9 7a3 3 0 0 1 6 0" />
        </svg>
        <span v-if="nombreArticles > 0" class="pastille">{{ nombreArticles }}</span>
      </button>
    </div>
  </header>
</template>
