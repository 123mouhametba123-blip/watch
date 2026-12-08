<script setup>
import { ref, computed, watch, nextTick, onBeforeUnmount } from 'vue'
import { ajouterAuPanier, aPromo, formaterPrix, pourcentagePromo, prixEffectif } from '../panier.js'
import { basculerFavori, estFavori } from '../favoris.js'
import { estConnecte } from '../auth.js'
import { envoyerAvisProduit, recupererAvisProduit, recupererProduitsSimilaires } from '../api.js'
import { definirSeoProduit, reinitialiserSeo } from '../seo.js'
import { track } from '../analytics.js'
import IconeMontre from './IconeMontre.vue'

const props = defineProps({
  montre: Object,
  visible: Boolean,
})
const emit = defineEmits(['fermer', 'ouvrir'])

const imageActive = ref(0)
const quantite = ref(1)
const imagesCassees = ref([])

const zoomOuvert = ref(false)
const avis = ref([])
const noteMoyenne = ref(null)
const nombreAvis = ref(0)
const chargementAvis = ref(false)
const nouvelAvis = ref({ note: 5, commentaire: '' })
const avisEnCours = ref(false)
const avisMessage = ref('')
const avisErreur = ref('')
const similaires = ref([])

const modalRef = ref(null)
const titreId = 'detail-montre-titre'

const dragOffset = ref(0)
const styleGlisser = computed(() =>
  dragOffset.value > 0
    ? { transform: `translateY(${dragOffset.value}px)`, transition: 'none' }
    : null
)

let dernierFocus = null
let positionScroll = 0
let scrollVerrouille = false
let dragStartY = null
let dragActif = false

const images = computed(() => {
  if (!props.montre) return []
  return props.montre.images && props.montre.images.length
    ? props.montre.images
    : [props.montre.image]
})

const imageCourante = computed(() => images.value[imageActive.value] || images.value[0])

const enStock = computed(() => props.montre && props.montre.stock > 0)

const reference = computed(() =>
  props.montre ? 'AUR-' + String(props.montre.id).padStart(4, '0') : ''
)

const noteAffichee = computed(() => noteMoyenne.value ?? props.montre?.note_moyenne ?? 0)
const nombreAvisAffiche = computed(() => nombreAvis.value || props.montre?.nombre_avis || 0)

const etoilesMoyenne = computed(() => {
  const remplies = Math.round(Number(noteAffichee.value) || 0)
  return '★'.repeat(remplies) + '☆'.repeat(5 - remplies)
})

watch(
  () => [props.visible, props.montre],
  () => {
    imageActive.value = 0
    quantite.value = 1
    imagesCassees.value = []
    zoomOuvert.value = false
    avis.value = []
    noteMoyenne.value = null
    nombreAvis.value = 0
    similaires.value = []
    avisMessage.value = ''
    avisErreur.value = ''
    nouvelAvis.value = { note: 5, commentaire: '' }
  }
)

watch(
  () => [props.visible, props.montre?.id],
  ([visible]) => {
    if (visible && props.montre) {
      chargerComplementaires()
    } else if (!visible) {
      reinitialiserSeo()
    }
  }
)

watch(
  () => props.visible,
  (visible) => {
    if (visible) activerModal()
    else desactiverModal()
  },
  { immediate: true }
)

async function chargerComplementaires() {
  const montre = props.montre
  if (!montre) return

  definirSeoProduit(montre)
  track('voir_produit', { produit: montre.nom, prix: montre.prix })

  const identifiant = montre.id
  chargementAvis.value = true

  try {
    const donnees = await recupererAvisProduit(identifiant)
    if (props.montre?.id !== identifiant) return
    avis.value = donnees.data || []
    noteMoyenne.value = donnees.note_moyenne
    nombreAvis.value = donnees.nombre_avis
  } catch {
    /* les avis restent facultatifs */
  } finally {
    if (props.montre?.id === identifiant) chargementAvis.value = false
  }

  try {
    const donnees = await recupererProduitsSimilaires(identifiant)
    if (props.montre?.id === identifiant) {
      similaires.value = donnees.data || []
    }
  } catch {
    /* suggestions facultatives */
  }
}

function etoilesDe(note) {
  const remplies = Math.round(Number(note) || 0)
  return '★'.repeat(remplies) + '☆'.repeat(5 - remplies)
}

function formaterDate(valeur) {
  if (!valeur) return ''
  return new Date(valeur).toLocaleDateString('fr-FR', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}

async function envoyerAvis() {
  if (!estConnecte.value || avisEnCours.value) return

  avisErreur.value = ''
  avisMessage.value = ''
  avisEnCours.value = true

  try {
    const reponse = await envoyerAvisProduit(props.montre.id, {
      note: nouvelAvis.value.note,
      commentaire: nouvelAvis.value.commentaire.trim() || null,
    })
    avisMessage.value = reponse.message
    track('avis_produit', { produit: props.montre.nom, note: Number(nouvelAvis.value.note) })
    nouvelAvis.value = { note: 5, commentaire: '' }
  } catch (erreur) {
    const erreurs = erreur?.donnees?.errors
    avisErreur.value = erreurs
      ? Object.values(erreurs).flat()[0]
      : erreur?.message || "Impossible d'envoyer votre avis."
  } finally {
    avisEnCours.value = false
  }
}

function ouvrirSimilaire(produit) {
  zoomOuvert.value = false
  emit('ouvrir', produit)
}

function verrouillerScroll() {
  if (scrollVerrouille) return
  positionScroll = window.scrollY || window.pageYOffset || 0
  const ecartScrollbar = window.innerWidth - document.documentElement.clientWidth
  const style = document.body.style
  style.position = 'fixed'
  style.top = `-${positionScroll}px`
  style.left = '0'
  style.right = '0'
  style.width = '100%'
  if (ecartScrollbar > 0) style.paddingRight = `${ecartScrollbar}px`
  scrollVerrouille = true
}

function deverrouillerScroll() {
  if (!scrollVerrouille) return
  const style = document.body.style
  style.position = ''
  style.top = ''
  style.left = ''
  style.right = ''
  style.width = ''
  style.paddingRight = ''
  window.scrollTo(0, positionScroll)
  scrollVerrouille = false
}

function elementsFocusables() {
  if (!modalRef.value) return []
  return Array.from(
    modalRef.value.querySelectorAll(
      'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
    )
  ).filter((el) => el.offsetParent !== null || el === document.activeElement)
}

function gererClavier(evenement) {
  if (evenement.key === 'Escape') {
    evenement.preventDefault()
    if (zoomOuvert.value) {
      zoomOuvert.value = false
      return
    }
    fermer()
    return
  }
  if (evenement.key !== 'Tab') return

  const focusables = elementsFocusables()
  if (!focusables.length) return

  const premier = focusables[0]
  const dernier = focusables[focusables.length - 1]

  if (evenement.shiftKey && document.activeElement === premier) {
    evenement.preventDefault()
    dernier.focus()
  } else if (!evenement.shiftKey && document.activeElement === dernier) {
    evenement.preventDefault()
    premier.focus()
  }
}

async function activerModal() {
  dragOffset.value = 0
  dragStartY = null
  dragActif = false
  dernierFocus = document.activeElement
  verrouillerScroll()
  document.addEventListener('keydown', gererClavier)
  await nextTick()
  const cible = modalRef.value?.querySelector('.detail-fermer')
  cible?.focus({ preventScroll: true })
}

function desactiverModal() {
  document.removeEventListener('keydown', gererClavier)
}

function apresSortie() {
  deverrouillerScroll()
  if (dernierFocus && typeof dernierFocus.focus === 'function') {
    dernierFocus.focus({ preventScroll: true })
  }
  dernierFocus = null
}

function debutGlisser(evenement) {
  if (evenement.touches.length !== 1) return
  const el = modalRef.value
  if (!el || el.scrollTop > 0) {
    dragStartY = null
    return
  }
  dragStartY = evenement.touches[0].clientY
  dragActif = false
}

function glisser(evenement) {
  if (dragStartY === null) return
  if (modalRef.value && modalRef.value.scrollTop > 0) {
    dragOffset.value = 0
    return
  }
  const delta = evenement.touches[0].clientY - dragStartY
  if (delta <= 0) {
    dragOffset.value = 0
    return
  }
  dragActif = true
  dragOffset.value = delta
}

function finGlisser() {
  if (dragStartY === null) return
  const fermerParGlissement = dragActif && dragOffset.value > 110
  dragOffset.value = 0
  dragStartY = null
  dragActif = false
  if (fermerParGlissement) fermer()
}

function annulerGlisser() {
  dragOffset.value = 0
  dragStartY = null
  dragActif = false
}

onBeforeUnmount(() => {
  document.removeEventListener('keydown', gererClavier)
  deverrouillerScroll()
})

function estCasse(url) {
  return imagesCassees.value.includes(url)
}

function marquerCasse(url) {
  if (!imagesCassees.value.includes(url)) {
    imagesCassees.value.push(url)
  }
}

function fermer() {
  emit('fermer')
}

function ajouter() {
  if (!enStock.value) return
  ajouterAuPanier(props.montre, quantite.value)
  emit('fermer')
}

function favori() {
  basculerFavori(props.montre)
}
</script>

<template>
  <Transition name="detail-voile" @after-leave="apresSortie">
    <div
      v-if="visible && montre"
      class="fond fond-modal detail-fond"
      @click.self="fermer"
    >
      <div
        ref="modalRef"
        class="modal modal-detail"
        role="dialog"
        aria-modal="true"
        :aria-labelledby="titreId"
        tabindex="-1"
        :style="styleGlisser"
        @touchstart="debutGlisser"
        @touchmove="glisser"
        @touchend="finGlisser"
        @touchcancel="annulerGlisser"
      >
        <span class="detail-poignee" aria-hidden="true"></span>

        <button class="fermer detail-fermer" @click="fermer" aria-label="Fermer">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>

        <div class="detail-galerie">
        <div class="detail-image-principale">
          <button
            v-if="!estCasse(imageCourante)"
            type="button"
            class="detail-image-zoom"
            aria-label="Agrandir l'image"
            @click="zoomOuvert = true"
          >
            <img :src="imageCourante" :alt="montre.nom" @error="marquerCasse(imageCourante)" />
            <span class="zoom-indice" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5M11 8v6M8 11h6" />
              </svg>
            </span>
          </button>
          <div v-else class="image-secours"><IconeMontre /></div>
          <span v-if="montre.nouveau" class="badge-nouveau">Nouveauté</span>
        </div>

        <div class="detail-vignettes">
          <button
            v-for="(img, i) in images"
            :key="i"
            class="vignette"
            :class="{ active: i === imageActive }"
            :aria-label="'Photo ' + (i + 1)"
            @click="imageActive = i"
          >
            <img
              v-if="!estCasse(img)"
              :src="img"
              :alt="montre.nom + ' photo ' + (i + 1)"
              @error="marquerCasse(img)"
            />
            <span v-else class="image-secours mini"><IconeMontre /></span>
          </button>
        </div>
      </div>

      <div class="detail-infos">
        <p class="detail-marque">{{ montre.marque }} · {{ montre.categorie }}</p>
        <h2 :id="titreId">{{ montre.nom }}</h2>
        <p v-if="nombreAvisAffiche > 0" class="detail-note">
          <span class="etoiles" aria-hidden="true">{{ etoilesMoyenne }}</span>
          <strong>{{ noteAffichee }}/5</strong>
          <span>· {{ nombreAvisAffiche }} avis</span>
        </p>
        <div v-if="aPromo(montre)" class="detail-prix detail-prix-promo">
          <del>{{ formaterPrix(montre.prix_original ?? montre.prix) }}</del>
          <span>{{ formaterPrix(prixEffectif(montre)) }}</span>
          <span class="promo-badge detail-promo-badge">-{{ pourcentagePromo(montre) }} %</span>
        </div>
        <p v-else class="detail-prix">{{ formaterPrix(montre.prix) }}</p>

        <p class="detail-desc">{{ montre.description }}</p>

        <ul class="detail-specs">
          <li><span>Mouvement</span><strong>{{ montre.mouvement }}</strong></li>
          <li><span>Boîtier</span><strong>{{ montre.materiau }}</strong></li>
          <li><span>Diamètre</span><strong>{{ montre.diametre }} mm</strong></li>
          <li><span>Bracelet</span><strong>{{ montre.bracelet }}</strong></li>
          <li><span>Étanchéité</span><strong>{{ montre.etancheite }} m</strong></li>
          <li><span>Verre</span><strong>{{ montre.verre }}</strong></li>
          <li><span>Garantie</span><strong>{{ montre.garantie }}</strong></li>
          <li><span>Référence</span><strong>{{ reference }}</strong></li>
        </ul>

        <div class="detail-couleurs">
          <span class="detail-sous-titre">Coloris</span>
          <span v-for="c in montre.couleurs" :key="c" class="puce-couleur">{{ c }}</span>
        </div>

        <div class="detail-achat">
          <div class="quantite quantite-large">
            <button @click="quantite = Math.max(1, quantite - 1)" aria-label="Diminuer">−</button>
            <span>{{ quantite }}</span>
            <button @click="quantite++" aria-label="Augmenter">+</button>
          </div>
          <button class="btn btn-or detail-ajouter" :disabled="!enStock" @click="ajouter">
            {{ enStock ? 'Ajouter au panier' : 'Épuisé' }}
          </button>
        </div>

        <button
          type="button"
          class="btn-favori-detail"
          :class="{ actif: estFavori(montre.id) }"
          :aria-pressed="estFavori(montre.id)"
          @click="favori"
        >
          <svg width="18" height="18" viewBox="0 0 24 24" :fill="estFavori(montre.id) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 20s-6.5-4-9-8.2C.8 8.4 2.6 4.5 6.2 4.5c2 0 3.4 1.1 4.3 2.4.4.5 1.1.5 1.5 0 .9-1.3 2.3-2.4 4.3-2.4 3.6 0 5.4 3.9 3.2 7.3C18.5 16 12 20 12 20z" />
          </svg>
          {{ estFavori(montre.id) ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
        </button>

        <p class="detail-stock">
          <span class="point" :class="{ vert: enStock }"></span>
          {{ enStock ? 'En stock · ' + montre.stock + ' pièces disponibles' : 'Temporairement épuisé' }}
        </p>

        <div class="detail-reassurance">
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 7h11v9H3z" /><path d="M14 10h4l3 3v3h-7z" /><circle cx="7" cy="18" r="1.6" /><circle cx="17" cy="18" r="1.6" />
            </svg>
            <span>Livraison 24–48 h</span>
          </div>
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 3 4 6v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V6z" /><path d="m8.5 12 2.5 2.5 4.5-4.5" />
            </svg>
            <span>Garantie {{ montre.garantie }}</span>
          </div>
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="8" width="18" height="12" rx="1.5" /><path d="M12 8v12" /><path d="M12 8c-4 0-6-1.8-6-3.5S8 2 9.5 3 12 8 12 8z" /><path d="M12 8c4 0 6-1.8 6-3.5S16 2 14.5 3 12 8 12 8z" />
            </svg>
            <span>Emballage cadeau offert</span>
          </div>
        </div>
      </div>

      <section class="detail-avis" aria-labelledby="titre-avis">
        <div class="detail-avis-entete">
          <h3 id="titre-avis">Avis clients</h3>
          <p v-if="nombreAvisAffiche > 0" class="detail-note">
            <span class="etoiles" aria-hidden="true">{{ etoilesMoyenne }}</span>
            <strong>{{ noteAffichee }}/5</strong>
            <span>· {{ nombreAvisAffiche }} avis</span>
          </p>
        </div>

        <p v-if="chargementAvis" class="discret">Chargement des avis…</p>
        <p v-else-if="avis.length === 0" class="discret">Aucun avis pour le moment.</p>
        <ul v-else class="avis-liste">
          <li v-for="avisClient in avis" :key="avisClient.id" class="avis-item">
            <div class="avis-tete">
              <strong>{{ avisClient.auteur }}</strong>
              <span class="etoiles" :aria-label="`${avisClient.note} sur 5`">{{ etoilesDe(avisClient.note) }}</span>
              <time :datetime="avisClient.cree_le">{{ formaterDate(avisClient.cree_le) }}</time>
            </div>
            <p v-if="avisClient.commentaire">{{ avisClient.commentaire }}</p>
          </li>
        </ul>

        <div class="avis-formulaire">
          <template v-if="estConnecte">
            <h4>Laisser un avis</h4>
            <label class="avis-note">
              Note
              <select v-model.number="nouvelAvis.note">
                <option v-for="n in 5" :key="n" :value="n">{{ n }} / 5</option>
              </select>
            </label>
            <label>
              Commentaire (facultatif)
              <textarea v-model="nouvelAvis.commentaire" rows="3" maxlength="1000" placeholder="Votre expérience avec cette montre…"></textarea>
            </label>
            <p v-if="avisErreur" class="erreur">{{ avisErreur }}</p>
            <p v-if="avisMessage" class="succes">{{ avisMessage }}</p>
            <button class="btn btn-noir" type="button" :disabled="avisEnCours" @click="envoyerAvis">
              {{ avisEnCours ? 'Envoi en cours…' : 'Publier mon avis' }}
            </button>
          </template>
          <p v-else class="discret">Connectez-vous pour partager votre avis sur cette montre.</p>
        </div>
      </section>

      <section v-if="similaires.length" class="detail-similaires" aria-labelledby="titre-similaires">
        <h3 id="titre-similaires">Vous aimerez aussi</h3>
        <div class="similaires-grille">
          <button
            v-for="produit in similaires"
            :key="produit.id"
            type="button"
            class="similaire-carte"
            @click="ouvrirSimilaire(produit)"
          >
            <img :src="produit.image" :alt="produit.nom" loading="lazy" />
            <span class="carte-marque">{{ produit.marque }}</span>
            <strong>{{ produit.nom }}</strong>
            <span class="similaire-prix">{{ formaterPrix(prixEffectif(produit)) }}</span>
          </button>
        </div>
      </section>

      <Transition name="zoom">
        <div
          v-if="zoomOuvert"
          class="zoom-fond"
          role="dialog"
          aria-modal="true"
          aria-label="Image agrandie"
          @click="zoomOuvert = false"
        >
          <button class="fermer zoom-fermer" type="button" aria-label="Fermer l'image" @click.stop="zoomOuvert = false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
              <path d="M6 6l12 12M18 6 6 18" />
            </svg>
          </button>
          <img :src="imageCourante" :alt="montre.nom" />
        </div>
      </Transition>
    </div>
    </div>
  </Transition>
</template>
