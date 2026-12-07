<script setup>
import { onMounted, ref, watch } from 'vue'
import EnTete from './components/EnTete.vue'
import Hero from './components/Hero.vue'
import ListeMontres from './components/ListeMontres.vue'
import DetailMontre from './components/DetailMontre.vue'
import PanierTiroir from './components/PanierTiroir.vue'
import CommandeModal from './components/CommandeModal.vue'
import PiedDePage from './components/PiedDePage.vue'
import AuthModal from './components/AuthModal.vue'
import MesCommandes from './components/MesCommandes.vue'
import AdminPanel from './components/AdminPanel.vue'
import { estAdmin, estConnecte, initialiserAuth, ouvrirAuth } from './auth.js'

const commandeOuverte = ref(false)
const commandesOuvertes = ref(false)
const adminOuvert = ref(false)
const montreSelectionnee = ref(null)
const paiementRetour = ref(null)

function ouvrirAdmin() {
  if (!estAdmin.value) {
    ouvrirAuth('connexion')
    return
  }

  adminOuvert.value = true
}

watch(estAdmin, (admin) => {
  if (!admin) adminOuvert.value = false
})

watch(estConnecte, (connecte) => {
  if (!connecte) commandesOuvertes.value = false
})

onMounted(() => {
  initialiserAuth()

  const parametres = new URLSearchParams(window.location.search)
  const statut = parametres.get('paiement')

  if (!statut) return

  paiementRetour.value = {
    statut,
    numero: parametres.get('numero'),
  }

  window.history.replaceState({}, '', window.location.pathname + window.location.hash)
})

function ouvrirDetail(montre) {
  montreSelectionnee.value = montre
}

function fermerDetail() {
  montreSelectionnee.value = null
}
</script>

<template>
  <EnTete
    @commandes="commandesOuvertes = true"
    @admin="ouvrirAdmin"
  />

  <div
    v-if="paiementRetour"
    class="banniere-paiement"
    :class="paiementRetour.statut"
    role="status"
  >
    <svg v-if="paiementRetour.statut === 'succes'" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <circle cx="12" cy="12" r="9" /><path d="m8 12.5 2.7 2.7L16.5 9" />
    </svg>
    <svg v-else width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <circle cx="12" cy="12" r="9" /><path d="M12 8v5" /><path d="M12 16.5h.01" />
    </svg>
    <p v-if="paiementRetour.statut === 'succes'">
      Paiement confirmé — commande <strong>{{ paiementRetour.numero }}</strong> validée. Nous vous contactons pour la livraison.
    </p>
    <p v-else-if="paiementRetour.statut === 'annule'">
      Le paiement de la commande <strong>{{ paiementRetour.numero }}</strong> a été annulé. Votre panier n'a pas été débité.
    </p>
    <p v-else-if="paiementRetour.statut === 'attente'">
      Paiement en attente pour la commande <strong>{{ paiementRetour.numero }}</strong>. Nous vérifions la transaction.
    </p>
    <p v-else>
      Nous n'avons pas retrouvé ce paiement. Contactez-nous si le montant a été débité.
    </p>
    <button type="button" class="fermer-banniere" aria-label="Fermer la notification" @click="paiementRetour = null">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
        <path d="M6 6l12 12M18 6 6 18" />
      </svg>
    </button>
  </div>

  <main>
    <Hero />

    <section class="bande-services" aria-label="Nos engagements">
      <div class="service">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 7h11v9H3z" /><path d="M14 10h4l3 3v3h-7z" /><circle cx="7" cy="18" r="1.6" /><circle cx="17" cy="18" r="1.6" />
        </svg>
        <div><strong>Livraison 24–48 h</strong><span>Partout au Sénégal</span></div>
      </div>
      <div class="service">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 3 4 6v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V6z" /><path d="m8.5 12 2.5 2.5 4.5-4.5" />
        </svg>
        <div><strong>Garantie officielle</strong><span>Jusqu'à 5 ans</span></div>
      </div>
      <div class="service">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2.5" y="5" width="19" height="14" rx="2" /><path d="M2.5 9.5h19" /><path d="M6 14.5h4" />
        </svg>
        <div><strong>Paiement sécurisé</strong><span>Wave, Orange, livraison</span></div>
      </div>
      <div class="service">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="8" width="18" height="12" rx="1.5" /><path d="M12 8v12" /><path d="M12 8c-4 0-6-1.8-6-3.5S8 2 9.5 3 12 8 12 8z" /><path d="M12 8c4 0 6-1.8 6-3.5S16 2 14.5 3 12 8 12 8z" />
        </svg>
        <div><strong>Emballage cadeau</strong><span>Offert sur demande</span></div>
      </div>
    </section>

    <ListeMontres @ouvrir="ouvrirDetail" />
  </main>
  <PiedDePage />
  <DetailMontre
    :montre="montreSelectionnee"
    :visible="montreSelectionnee !== null"
    @fermer="fermerDetail"
  />
  <PanierTiroir @commander="commandeOuverte = true" />
  <CommandeModal :visible="commandeOuverte" @fermer="commandeOuverte = false" />
  <AuthModal />
  <MesCommandes :visible="commandesOuvertes" @fermer="commandesOuvertes = false" />
  <AdminPanel v-if="adminOuvert" @fermer="adminOuvert = false" />
</template>
