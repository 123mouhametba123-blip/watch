<script setup>
import { ref, watch } from 'vue'
import { recupererMesCommandes } from '../api.js'

const props = defineProps({ visible: Boolean })
const emit = defineEmits(['fermer'])

const commandes = ref([])
const chargement = ref(false)
const erreur = ref('')
const page = ref(1)
const meta = ref(null)

const statuts = {
  en_attente: 'En attente',
  confirmee: 'Confirmée',
  payee: 'Payée',
  annulee: 'Annulée',
  echouee: 'Échouée',
}

function formaterMontant(montant, devise = 'FCFA') {
  return Number(montant || 0).toLocaleString('fr-FR') + ' ' + devise
}

function formaterDate(iso) {
  if (!iso) return ''
  return new Date(iso).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  })
}

async function charger() {
  chargement.value = true
  erreur.value = ''

  try {
    const reponse = await recupererMesCommandes({ page: page.value, per_page: 8 })
    commandes.value = reponse?.data || []
    meta.value = reponse?.meta || null
  } catch (erreurApi) {
    erreur.value = erreurApi?.message || 'Impossible de charger vos commandes.'
  } finally {
    chargement.value = false
  }
}

watch(
  () => props.visible,
  (visible) => {
    if (visible) {
      page.value = 1
      charger()
    }
  }
)

function changerPage(nouvelle) {
  if (!meta.value) return
  if (nouvelle < 1 || nouvelle > meta.value.last_page) return
  page.value = nouvelle
  charger()
}
</script>

<template>
  <div v-if="props.visible" class="fond fond-modal" @click.self="emit('fermer')">
    <div class="modal modal-commandes">
      <button class="fermer" @click="emit('fermer')" aria-label="Fermer">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </button>

      <p class="petit-titre">Votre historique</p>
      <h2>Mes commandes</h2>

      <p v-if="chargement" class="admin-vide">Chargement…</p>
      <p v-else-if="erreur" class="erreur">{{ erreur }}</p>

      <template v-else>
        <div v-if="commandes.length === 0" class="admin-vide">
          <p>Vous n'avez pas encore de commande.</p>
          <a href="#collection" class="btn btn-noir" @click="emit('fermer')">Découvrir la collection</a>
        </div>

        <div v-else class="liste-commandes">
          <article v-for="commande in commandes" :key="commande.numero" class="commande-carte">
            <div class="commande-haut">
              <div>
                <strong>{{ commande.numero }}</strong>
                <span>{{ formaterDate(commande.cree_le) }} · {{ commande.paiement }}</span>
              </div>
              <span class="statut" :class="commande.statut">{{ statuts[commande.statut] || commande.statut }}</span>
            </div>

            <ul class="commande-articles">
              <li v-for="item in commande.items" :key="item.nom + item.quantite">
                {{ item.nom }} × {{ item.quantite }}
              </li>
            </ul>

            <div class="commande-bas">
              <span>Total</span>
              <strong>{{ formaterMontant(commande.total, commande.devise) }}</strong>
            </div>
          </article>
        </div>

        <div v-if="meta && meta.last_page > 1" class="pagination">
          <button class="page-btn" :disabled="page === 1" @click="changerPage(page - 1)" aria-label="Page précédente">‹</button>
          <span class="page-info">Page {{ meta.current_page }} / {{ meta.last_page }}</span>
          <button class="page-btn" :disabled="page === meta.last_page" @click="changerPage(page + 1)" aria-label="Page suivante">›</button>
        </div>
      </template>
    </div>
  </div>
</template>
