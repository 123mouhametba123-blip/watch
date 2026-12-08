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
import Toast from './components/Toast.vue'
import FavorisModal from './components/FavorisModal.vue'
import InfoModal from './components/InfoModal.vue'
import { estAdmin, estConnecte, initialiserAuth, ouvrirAuth } from './auth.js'
import { WHATSAPP_URL } from './constantes.js'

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
    @ouvrir="ouvrirDetail"
  />
  <PanierTiroir @commander="commandeOuverte = true" />
  <CommandeModal :visible="commandeOuverte" @fermer="commandeOuverte = false" />
  <AuthModal />
  <MesCommandes :visible="commandesOuvertes" @fermer="commandesOuvertes = false" />
  <AdminPanel v-if="adminOuvert" @fermer="adminOuvert = false" />
  <FavorisModal />
  <InfoModal />
  <Toast />

  <a
    class="whatsapp-flottant"
    :href="WHATSAPP_URL"
    target="_blank"
    rel="noopener"
    aria-label="Discuter avec nous sur WhatsApp"
    title="Besoin d'un conseil ? Écrivez-nous sur WhatsApp"
  >
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 1.67c2.2 0 4.27.86 5.82 2.42a8.2 8.2 0 0 1 2.41 5.82c0 4.54-3.7 8.24-8.24 8.24a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24zm-2.6 3.4c-.12 0-.32.05-.49.23-.17.18-.64.63-.64 1.53s.66 1.78.75 1.9c.09.12 1.3 1.98 3.15 2.78.44.19.78.3 1.05.39.44.14.84.12 1.16.07.35-.05 1.09-.45 1.24-.88.15-.43.15-.8.1-.88-.04-.08-.16-.12-.34-.21-.18-.09-1.09-.54-1.26-.6-.17-.06-.29-.09-.41.09-.12.18-.47.6-.58.72-.1.12-.21.13-.39.04-.18-.09-.77-.28-1.47-.9-.54-.48-.9-1.08-1.01-1.26-.1-.18-.01-.28.08-.37.08-.08.18-.21.27-.31.09-.1.12-.18.18-.3.06-.12.03-.22-.01-.31-.04-.09-.4-.98-.56-1.34-.14-.33-.29-.29-.4-.29-.1 0-.22-.01-.34-.01z" />
    </svg>
  </a>
</template>
