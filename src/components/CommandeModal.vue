<script setup>
import { ref, watch } from 'vue'
import { panier, totalPrix, viderPanier, formaterPrix } from '../panier.js'
import { creerCommande } from '../api.js'
import { auth, estConnecte, ouvrirAuth } from '../auth.js'

const props = defineProps({ visible: Boolean })
const emit = defineEmits(['fermer'])

const nom = ref('')
const telephone = ref('')
const ville = ref('')
const adresse = ref('')
const paiement = ref('livraison')
const erreur = ref('')
const numeroCommande = ref('')
const enCours = ref(false)

watch([() => props.visible, estConnecte], ([visible, connecte]) => {
  if (visible && connecte && nom.value.trim() === '' && auth.utilisateur) {
    nom.value = auth.utilisateur.name
  }
})

function messageErreur(erreurApi) {
  const erreurs = erreurApi?.donnees?.errors

  if (erreurs) {
    const premier = Object.values(erreurs).flat()[0]
    if (premier) return premier
  }

  if (erreurApi instanceof TypeError) {
    return "Le serveur de commande est injoignable. Vérifiez que l'API Laravel est lancée."
  }

  return erreurApi?.message || 'Impossible de créer la commande.'
}

async function valider() {
  if (enCours.value) return

  if (nom.value.trim() === '') {
    erreur.value = 'Entrez votre nom complet.'
    return
  }

  if (telephone.value.trim().length < 9) {
    erreur.value = 'Entrez un numéro de téléphone valide.'
    return
  }

  if (ville.value.trim() === '') {
    erreur.value = 'Entrez votre ville.'
    return
  }

  if (adresse.value.trim() === '') {
    erreur.value = 'Entrez votre adresse de livraison.'
    return
  }

  erreur.value = ''
  enCours.value = true

  try {
    const reponse = await creerCommande({
      client: {
        nom: nom.value.trim(),
        telephone: telephone.value.trim(),
        ville: ville.value.trim(),
        adresse: adresse.value.trim(),
      },
      paiement: paiement.value,
      articles: panier.articles.map((article) => ({
        product_id: article.id,
        quantite: article.quantite,
      })),
    })

    if (reponse.payment?.url) {
      viderPanier()
      window.location.assign(reponse.payment.url)
      return
    }

    numeroCommande.value = reponse.order.numero
    viderPanier()
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    enCours.value = false
  }
}

function fermer() {
  numeroCommande.value = ''
  nom.value = ''
  telephone.value = ''
  ville.value = ''
  adresse.value = ''
  emit('fermer')
}
</script>

<template>
  <div v-if="props.visible" class="fond fond-modal" @click.self="fermer">
    <div class="modal">
      <button class="fermer" @click="fermer" aria-label="Fermer">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </button>

      <!-- Compte requis -->
      <div v-if="!estConnecte" class="confirmation">
        <div class="coche">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4" /><path d="M4 20c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5" />
          </svg>
        </div>
        <h2>Un compte est nécessaire</h2>
        <p>Créez votre compte ou connectez-vous pour finaliser votre commande.</p>
        <div class="auth-actions">
          <button class="btn btn-or" @click="ouvrirAuth('inscription')">Créer un compte</button>
          <button class="btn btn-noir" @click="ouvrirAuth('connexion')">Se connecter</button>
        </div>
      </div>

      <!-- Étape 2 : commande confirmée -->
      <div v-else-if="numeroCommande" class="confirmation">
        <div class="coche">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m5 12.5 4.5 4.5L19 7" />
          </svg>
        </div>
        <h2>Merci {{ nom }} !</h2>
        <p>Votre commande <strong>{{ numeroCommande }}</strong> est bien enregistrée.</p>
        <p>Nous vous appelons très vite au {{ telephone }} pour confirmer la livraison.</p>
        <button class="btn btn-noir" @click="fermer">Retour à la boutique</button>
      </div>

      <!-- Étape 1 : formulaire -->
      <div v-else>
        <h2>Finaliser la commande</h2>

        <div class="recap">
          <div v-for="article in panier.articles" :key="article.id" class="recap-ligne">
            <span>{{ article.nom }} × {{ article.quantite }}</span>
            <span>{{ formaterPrix(article.prix * article.quantite) }}</span>
          </div>
          <div class="recap-ligne recap-total">
            <span>Total</span>
            <span>{{ formaterPrix(totalPrix) }}</span>
          </div>
        </div>

        <label>Nom complet <input v-model="nom" type="text" placeholder="Ex : Mouhamed Diop" /></label>
        <label>Téléphone <input v-model="telephone" type="tel" placeholder="Ex : 77 123 45 67" /></label>
        <div class="deux-colonnes">
          <label>Ville <input v-model="ville" type="text" placeholder="Dakar" /></label>
          <label>Adresse <input v-model="adresse" type="text" placeholder="Quartier, rue..." /></label>
        </div>

        <p class="label-titre">Mode de paiement</p>
        <div class="paiements">
          <label class="choix"><input v-model="paiement" type="radio" value="livraison" /> À la livraison</label>
          <label class="choix"><input v-model="paiement" type="radio" value="wave" /> Wave</label>
          <label class="choix"><input v-model="paiement" type="radio" value="orange" /> Orange Money</label>
        </div>

        <p v-if="paiement !== 'livraison'" class="note-paiement">
          Vous serez redirigé vers la page de paiement sécurisée.
        </p>

        <p v-if="erreur" class="erreur">{{ erreur }}</p>
        <button class="btn btn-or plein" :disabled="enCours" @click="valider">
          {{ enCours ? 'Envoi en cours…' : 'Confirmer la commande' }}
        </button>
      </div>
    </div>
  </div>
</template>
