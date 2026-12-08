<script setup>
import { computed, ref, watch } from 'vue'
import { panier, totalPrix, viderPanier, formaterPrix } from '../panier.js'
import { creerCommande, verifierCodePromo } from '../api.js'
import { auth, estConnecte, ouvrirAuth } from '../auth.js'
import { SEUIL_LIVRAISON_GRATUITE, VILLES_LIVRAISON, fraisLivraison } from '../constantes.js'
import { track } from '../analytics.js'

const props = defineProps({ visible: Boolean })
const emit = defineEmits(['fermer'])

const nom = ref('')
const telephone = ref('')
const ville = ref('')
const adresse = ref('')
const paiement = ref('livraison')
const codePromo = ref('')
const promoAppliquee = ref(null)
const promoErreur = ref('')
const promoEnCours = ref(false)
const erreur = ref('')
const numeroCommande = ref('')
const totalConfirme = ref(0)
const enCours = ref(false)

const sousTotal = computed(() => totalPrix.value)
const remise = computed(() => promoAppliquee.value?.remise || 0)
const frais = computed(() => fraisLivraison(ville.value, sousTotal.value))
const total = computed(() => Math.max(0, sousTotal.value - remise.value) + frais.value)

function appliquerPromo() {
  const code = codePromo.value.trim()

  if (code === '') {
    promoAppliquee.value = null
    promoErreur.value = ''
    return
  }

  if (promoEnCours.value) return

  promoEnCours.value = true
  promoErreur.value = ''

  verifierCodePromo(code, sousTotal.value)
    .then((reponse) => {
      promoAppliquee.value = reponse
      promoErreur.value = ''
      track('code_promo_applique', { code: reponse.code, remise: reponse.remise })
    })
    .catch((erreurApi) => {
      promoAppliquee.value = null
      promoErreur.value = erreurApi?.message || "Ce code promo n'est pas valide."
    })
    .finally(() => {
      promoEnCours.value = false
    })
}

function retirerPromo() {
  promoAppliquee.value = null
  codePromo.value = ''
  promoErreur.value = ''
}

watch([() => props.visible, estConnecte], ([visible, connecte]) => {
  if (!visible) return

  if (ville.value.trim() === '') {
    ville.value = 'Dakar'
  }

  if (connecte && nom.value.trim() === '' && auth.utilisateur) {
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
      code_promo: promoAppliquee.value?.code || null,
      articles: panier.articles.map((article) => ({
        product_id: article.id,
        quantite: article.quantite,
      })),
    })

    track('commande_validee', {
      paiement: paiement.value,
      total: reponse.order?.total ?? total.value,
      articles: panier.articles.length,
    })

    if (reponse.payment?.url) {
      viderPanier()
      window.location.assign(reponse.payment.url)
      return
    }

    numeroCommande.value = reponse.order.numero
    totalConfirme.value = reponse.order?.total ?? total.value
    viderPanier()
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    enCours.value = false
  }
}

function fermer() {
  numeroCommande.value = ''
  totalConfirme.value = 0
  nom.value = ''
  telephone.value = ''
  ville.value = ''
  adresse.value = ''
  codePromo.value = ''
  promoAppliquee.value = null
  promoErreur.value = ''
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
        <p>Total : <strong>{{ formaterPrix(totalConfirme) }}</strong>.</p>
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
          <div class="recap-ligne recap-sous-total">
            <span>Sous-total</span>
            <span>{{ formaterPrix(sousTotal) }}</span>
          </div>
          <div v-if="remise > 0" class="recap-ligne recap-remise">
            <span>Remise {{ promoAppliquee.code }}</span>
            <span>-{{ formaterPrix(remise) }}</span>
          </div>
          <div class="recap-ligne recap-livraison">
            <span>Livraison</span>
            <span>{{ frais === 0 ? 'Offerte' : formaterPrix(frais) }}</span>
          </div>
          <div class="recap-ligne recap-total">
            <span>Total</span>
            <span>{{ formaterPrix(total) }}</span>
          </div>
        </div>

        <div class="bloc-promo">
          <label>
            Code promo
            <div class="promo-champ">
              <input v-model="codePromo" type="text" placeholder="Ex : AURUM10" @keydown.enter.prevent="appliquerPromo" />
              <button type="button" class="btn btn-noir" :disabled="promoEnCours" @click="appliquerPromo">
                {{ promoEnCours ? '…' : 'Appliquer' }}
              </button>
            </div>
          </label>
          <p v-if="promoAppliquee" class="promo-succes">
            {{ promoAppliquee.libelle }} appliqué.
            <button type="button" class="lien-reinit" @click="retirerPromo">Retirer</button>
          </p>
          <p v-else-if="promoErreur" class="erreur">{{ promoErreur }}</p>
        </div>

        <label>Nom complet <input v-model="nom" type="text" placeholder="Ex : Mouhamed Diop" /></label>
        <label>Téléphone <input v-model="telephone" type="tel" placeholder="Ex : 77 123 45 67" /></label>
        <div class="deux-colonnes">
          <label>
            Ville
            <input v-model="ville" type="text" list="villes-livraison" placeholder="Dakar" />
            <datalist id="villes-livraison">
              <option v-for="item in VILLES_LIVRAISON" :key="item.nom" :value="item.nom"></option>
            </datalist>
          </label>
          <label>Adresse <input v-model="adresse" type="text" placeholder="Quartier, rue..." /></label>
        </div>
        <p v-if="ville && sousTotal < SEUIL_LIVRAISON_GRATUITE" class="note-livraison">
          Livraison offerte dès {{ SEUIL_LIVRAISON_GRATUITE.toLocaleString('fr-FR') }} FCFA d'achat.
        </p>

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
