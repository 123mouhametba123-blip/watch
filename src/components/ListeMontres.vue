<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import { montres as montresSecours } from '../montres.js'
import { recupererTousLesProduits } from '../api.js'
import { prixEffectif } from '../panier.js'
import CarteMontre from './CarteMontre.vue'
import IconeMontre from './IconeMontre.vue'

const emit = defineEmits(['ouvrir'])

const categories = ['Tous', 'Homme', 'Femme', 'Luxe']
const tranches = [
  { id: 'tous', label: 'Tous les prix', min: 0, max: Infinity },
  { id: 'bas', label: 'Moins de 100 000', min: 0, max: 99999 },
  { id: 'moyen', label: '100 000 – 300 000', min: 100000, max: 300000 },
  { id: 'haut', label: 'Plus de 300 000', min: 300001, max: Infinity },
]

const recherche = ref('')
const categorieChoisie = ref('Tous')
const tranchePrix = ref('tous')
const tri = ref('defaut')
const page = ref(1)
const parPage = 8
const chargement = ref(true)
const suggestionsOuvertes = ref(false)

// Le catalogue vient de l'API Laravel ; le fichier local sert de secours hors-ligne.
const produits = ref(montresSecours)

async function chargerProduits() {
  try {
    const reponse = await recupererTousLesProduits()
    if (Array.isArray(reponse?.data) && reponse.data.length) {
      produits.value = reponse.data
    }
  } catch (erreur) {
    console.warn('Catalogue local utilisé :', erreur.message)
  } finally {
    chargement.value = false
  }
}

const trisValides = ['defaut', 'prix-asc', 'prix-desc', 'nouveau']

function lireUrl() {
  const parametres = new URLSearchParams(window.location.search)
  const q = parametres.get('q')
  const categorie = parametres.get('categorie')
  const prix = parametres.get('prix')
  const triUrl = parametres.get('tri')
  const numeroPage = Number(parametres.get('page'))

  if (q) recherche.value = q
  if (categories.includes(categorie)) categorieChoisie.value = categorie
  if (tranches.some((tranche) => tranche.id === prix)) tranchePrix.value = prix
  if (trisValides.includes(triUrl)) tri.value = triUrl
  if (Number.isInteger(numeroPage) && numeroPage >= 1) page.value = numeroPage
}

function synchroniserUrl() {
  const parametres = new URLSearchParams(window.location.search)

  const valeurs = {
    q: recherche.value.trim(),
    categorie: categorieChoisie.value === 'Tous' ? '' : categorieChoisie.value,
    prix: tranchePrix.value === 'tous' ? '' : tranchePrix.value,
    tri: tri.value === 'defaut' ? '' : tri.value,
    page: page.value > 1 ? String(page.value) : '',
  }

  for (const [cle, valeur] of Object.entries(valeurs)) {
    if (valeur) parametres.set(cle, valeur)
    else parametres.delete(cle)
  }

  const requete = parametres.toString()
  const url = window.location.pathname + (requete ? `?${requete}` : '') + window.location.hash
  window.history.replaceState({}, '', url)
}

onMounted(() => {
  lireUrl()
  chargerProduits()
  window.addEventListener('catalogue-mis-a-jour', chargerProduits)
})

onBeforeUnmount(() => {
  window.removeEventListener('catalogue-mis-a-jour', chargerProduits)
})

const normaliser = (texte) =>
  (texte || '')
    .toString()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')

const suggestions = computed(() => {
  const q = normaliser(recherche.value.trim())
  if (q.length < 2) return []

  return produits.value
    .filter((montre) => normaliser(`${montre.nom} ${montre.marque}`).includes(q))
    .slice(0, 5)
})

function choisirSuggestion(montre) {
  recherche.value = montre.nom
  suggestionsOuvertes.value = false
}

const resultats = computed(() => {
  const q = normaliser(recherche.value.trim())
  const tranche = tranches.find((t) => t.id === tranchePrix.value)

  const liste = produits.value.filter((m) => {
    const texte = normaliser(
      `${m.nom} ${m.marque} ${m.categorie} ${m.description} ${m.materiau} ${m.bracelet}`
    )
    const okRecherche = q === '' || texte.includes(q)
    const okCategorie = categorieChoisie.value === 'Tous' || m.categorie === categorieChoisie.value
    const prix = prixEffectif(m)
    const okPrix = prix >= tranche.min && prix <= tranche.max
    return okRecherche && okCategorie && okPrix
  })

  if (tri.value === 'prix-asc') {
    liste.sort((a, b) => prixEffectif(a) - prixEffectif(b))
  } else if (tri.value === 'prix-desc') {
    liste.sort((a, b) => prixEffectif(b) - prixEffectif(a))
  } else if (tri.value === 'nouveau') {
    liste.sort((a, b) => Number(b.nouveau) - Number(a.nouveau) || b.id - a.id)
  }

  return liste
})

const totalPages = computed(() => Math.max(1, Math.ceil(resultats.value.length / parPage)))

const montresAffichees = computed(() => {
  const debut = (page.value - 1) * parPage
  return resultats.value.slice(debut, debut + parPage)
})

watch([recherche, categorieChoisie, tranchePrix, tri], () => {
  page.value = 1
})

watch([recherche, categorieChoisie, tranchePrix, tri, page], synchroniserUrl)

function changerPage(nouvelle) {
  if (nouvelle < 1 || nouvelle > totalPages.value) return
  page.value = nouvelle
  document.getElementById('collection')?.scrollIntoView({ behavior: 'smooth' })
}

function reinitialiser() {
  recherche.value = ''
  categorieChoisie.value = 'Tous'
  tranchePrix.value = 'tous'
  tri.value = 'defaut'
}
</script>

<template>
  <section class="section" id="collection">
    <p class="petit-titre centre">Nos pièces</p>
    <h2 class="titre-section">La collection</h2>
    <div class="ornement"><span></span></div>
    <p class="sous-titre-section">
      {{ produits.length }} montres sélectionnées avec soin — trouvez la vôtre.
    </p>

    <div class="barre-outils">
      <div class="recherche">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
          <circle cx="11" cy="11" r="7" />
          <path d="m20 20-3.5-3.5" />
        </svg>
        <input
          v-model="recherche"
          type="search"
          placeholder="Rechercher une montre, une marque…"
          aria-label="Rechercher une montre"
          aria-autocomplete="list"
          @focus="suggestionsOuvertes = true"
          @blur="suggestionsOuvertes = false"
        />
        <button v-if="recherche" class="effacer" @click="recherche = ''" aria-label="Effacer">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>

        <ul v-if="suggestionsOuvertes && suggestions.length" class="suggestions" role="listbox" aria-label="Suggestions">
          <li v-for="suggestion in suggestions" :key="suggestion.id">
            <button type="button" @mousedown.prevent="choisirSuggestion(suggestion)">
              <span>{{ suggestion.nom }}</span>
              <em>{{ suggestion.marque }}</em>
            </button>
          </li>
        </ul>
      </div>

      <div class="outils-selects">
        <label class="select-inline">
          <span>Prix</span>
          <select v-model="tranchePrix">
            <option v-for="t in tranches" :key="t.id" :value="t.id">{{ t.label }}</option>
          </select>
        </label>
        <label class="select-inline">
          <span>Trier par</span>
          <select v-model="tri">
            <option value="defaut">Pertinence</option>
            <option value="prix-asc">Prix croissant</option>
            <option value="prix-desc">Prix décroissant</option>
            <option value="nouveau">Nouveautés</option>
          </select>
        </label>
      </div>
    </div>

    <div class="filtres">
      <button
        v-for="cat in categories"
        :key="cat"
        class="filtre"
        :class="{ actif: categorieChoisie === cat }"
        @click="categorieChoisie = cat"
      >
        {{ cat }}
      </button>
    </div>

    <div class="resultats-barre">
      <span>{{ resultats.length }} pièce{{ resultats.length > 1 ? 's' : '' }}</span>
      <button v-if="recherche || categorieChoisie !== 'Tous' || tranchePrix !== 'tous' || tri !== 'defaut'" class="lien-reinit" @click="reinitialiser">
        Réinitialiser les filtres
      </button>
    </div>

    <div v-if="chargement" class="grille" aria-hidden="true">
      <div v-for="n in parPage" :key="n" class="carte carte-squelette">
        <div class="squelette squelette-image"></div>
        <div class="carte-corps">
          <div class="squelette squelette-ligne courte"></div>
          <div class="squelette squelette-ligne"></div>
          <div class="squelette squelette-ligne moyenne"></div>
          <div class="squelette squelette-prix"></div>
        </div>
      </div>
    </div>

    <div v-else-if="montresAffichees.length" class="grille">
      <CarteMontre
        v-for="montre in montresAffichees"
        :key="montre.id"
        :montre="montre"
        @ouvrir="emit('ouvrir', montre)"
      />
    </div>

    <div v-else class="aucun-resultat">
      <IconeMontre class="aucun-icone" />
      <p>Aucune montre ne correspond à votre recherche.</p>
      <button class="btn btn-noir" @click="reinitialiser">Voir toute la collection</button>
    </div>

    <nav v-if="totalPages > 1" class="pagination" aria-label="Pagination">
      <button class="page-btn" :disabled="page === 1" @click="changerPage(page - 1)" aria-label="Page précédente">‹</button>
      <button
        v-for="n in totalPages"
        :key="n"
        class="page-btn"
        :class="{ actif: n === page }"
        @click="changerPage(n)"
      >
        {{ n }}
      </button>
      <button class="page-btn" :disabled="page === totalPages" @click="changerPage(page + 1)" aria-label="Page suivante">›</button>
    </nav>
  </section>
</template>
