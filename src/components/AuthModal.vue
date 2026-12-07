<script setup>
import { ref, computed, watch } from 'vue'
import {
  authUi,
  executerActionApresConnexion,
  fermerAuth,
  sInscrire,
  seConnecter,
} from '../auth.js'

const nom = ref('')
const email = ref('')
const motDePasse = ref('')
const confirmation = ref('')
const erreur = ref('')
const enCours = ref(false)

const estInscription = computed(() => authUi.mode === 'inscription')

watch(
  () => authUi.ouverte,
  (ouverte) => {
    if (ouverte) {
      erreur.value = ''
      motDePasse.value = ''
      confirmation.value = ''
    }
  }
)

function basculerMode(mode) {
  authUi.mode = mode
  erreur.value = ''
}

function messageErreur(erreurApi) {
  const erreurs = erreurApi?.donnees?.errors

  if (erreurs) {
    const premier = Object.values(erreurs).flat()[0]
    if (premier) return premier
  }

  if (erreurApi instanceof TypeError) {
    return "Le serveur est injoignable. Vérifiez que l'API Laravel est lancée."
  }

  return erreurApi?.message || 'Une erreur est survenue.'
}

async function soumettre() {
  if (enCours.value) return

  erreur.value = ''

  if (estInscription.value && nom.value.trim() === '') {
    erreur.value = 'Entrez votre nom complet.'
    return
  }

  if (email.value.trim() === '') {
    erreur.value = 'Entrez votre email.'
    return
  }

  if (motDePasse.value.length < 8) {
    erreur.value = 'Le mot de passe doit contenir au moins 8 caractères.'
    return
  }

  if (estInscription.value && motDePasse.value !== confirmation.value) {
    erreur.value = 'Les deux mots de passe ne correspondent pas.'
    return
  }

  enCours.value = true

  try {
    if (estInscription.value) {
      await sInscrire({
        name: nom.value.trim(),
        email: email.value.trim(),
        password: motDePasse.value,
        password_confirmation: confirmation.value,
      })
    } else {
      await seConnecter({
        email: email.value.trim(),
        password: motDePasse.value,
      })
    }

    authUi.ouverte = false
    executerActionApresConnexion()
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    enCours.value = false
  }
}
</script>

<template>
  <div v-if="authUi.ouverte" class="fond fond-modal" @click.self="fermerAuth">
    <div class="modal modal-auth">
      <button class="fermer" @click="fermerAuth" aria-label="Fermer">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </button>

      <div class="auth-entete">
        <p class="petit-titre">Votre compte</p>
        <h2>{{ estInscription ? 'Créer un compte' : 'Se connecter' }}</h2>
        <p class="auth-intro">
          {{ estInscription
            ? 'Un compte vous permet de réserver vos montres et de suivre vos commandes.'
            : 'Retrouvez votre panier, vos commandes et votre espace personnel.' }}
        </p>
      </div>

      <div class="auth-onglets" role="tablist">
        <button
          type="button"
          role="tab"
          :aria-selected="!estInscription"
          :class="{ actif: !estInscription }"
          @click="basculerMode('connexion')"
        >
          Connexion
        </button>
        <button
          type="button"
          role="tab"
          :aria-selected="estInscription"
          :class="{ actif: estInscription }"
          @click="basculerMode('inscription')"
        >
          Inscription
        </button>
      </div>

      <form class="auth-form" @submit.prevent="soumettre">
        <label v-if="estInscription">
          Nom complet
          <input v-model="nom" type="text" autocomplete="name" placeholder="Ex : Awa Diop" />
        </label>

        <label>
          Email
          <input v-model="email" type="email" autocomplete="email" placeholder="vous@exemple.com" />
        </label>

        <label>
          Mot de passe
          <input
            v-model="motDePasse"
            type="password"
            :autocomplete="estInscription ? 'new-password' : 'current-password'"
            placeholder="8 caractères minimum"
          />
        </label>

        <label v-if="estInscription">
          Confirmer le mot de passe
          <input v-model="confirmation" type="password" autocomplete="new-password" />
        </label>

        <p v-if="erreur" class="erreur">{{ erreur }}</p>

        <button class="btn btn-or plein" type="submit" :disabled="enCours">
          {{ enCours ? 'Patientez…' : estInscription ? 'Créer mon compte' : 'Se connecter' }}
        </button>
      </form>

      <p class="auth-note" v-if="!estInscription">
        L'accès administrateur utilise les identifiants fournis par la maison.
      </p>
      <p class="auth-note" v-else>
        Les visiteurs peuvent consulter la collection. La commande nécessite un compte.
      </p>
    </div>
  </div>
</template>
