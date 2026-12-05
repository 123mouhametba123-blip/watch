<script setup>
import { ref } from 'vue'
import { panier, totalPrix, viderPanier, formaterPrix } from '../panier.js'

const props = defineProps({ visible: Boolean })
const emit = defineEmits(['fermer'])

const nom = ref('')
const telephone = ref('')
const ville = ref('')
const adresse = ref('')
const paiement = ref('livraison')
const erreur = ref('')
const numeroCommande = ref('')

function valider() {
  if (nom.value.trim() === '') {
    erreur.value = 'Entrez votre nom complet.'
  } else if (telephone.value.trim().length < 9) {
    erreur.value = 'Entrez un numéro de téléphone valide.'
  } else if (ville.value.trim() === '') {
    erreur.value = 'Entrez votre ville.'
  } else if (adresse.value.trim() === '') {
    erreur.value = 'Entrez votre adresse de livraison.'
  } else {
    erreur.value = ''
    // Ici on pourrait envoyer la commande à un backend (Laravel, Node...)
    numeroCommande.value = 'CMD-' + Math.floor(100000 + Math.random() * 900000)
    viderPanier()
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
      <button class="fermer" @click="fermer" aria-label="Fermer">✕</button>

      <!-- Étape 2 : commande confirmée -->
      <div v-if="numeroCommande" class="confirmation">
        <div class="coche">✓</div>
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

        <p v-if="erreur" class="erreur">{{ erreur }}</p>
        <button class="btn btn-or plein" @click="valider">Confirmer la commande</button>
      </div>
    </div>
  </div>
</template>
