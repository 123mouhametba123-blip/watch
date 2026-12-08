// Liste de souhaits, conservée dans le navigateur et partagée par l'interface.
import { computed, reactive, watch } from 'vue'
import { notifier } from './toast.js'
import { track } from './analytics.js'

const CLE = 'favoris-montres'

function lireFavoris() {
  try {
    const data = JSON.parse(localStorage.getItem(CLE))
    return Array.isArray(data) ? data : []
  } catch {
    return []
  }
}

export const favoris = reactive({
  articles: lireFavoris(),
  ouvert: false,
})

watch(
  () => favoris.articles,
  (articles) => {
    try {
      localStorage.setItem(CLE, JSON.stringify(articles))
    } catch {
      /* stockage indisponible */
    }
  },
  { deep: true }
)

export const nombreFavoris = computed(() => favoris.articles.length)

export function estFavori(id) {
  return favoris.articles.some((article) => article.id === id)
}

export function basculerFavori(montre) {
  const index = favoris.articles.findIndex((article) => article.id === montre.id)

  if (index !== -1) {
    favoris.articles.splice(index, 1)
    notifier('Retiré de vos favoris.', 'info')
    track('retirer_favori', { produit: montre.nom })
    return
  }

  favoris.articles.push({ ...montre })
  notifier('Ajouté à vos favoris.', 'succes')
  track('ajouter_favori', { produit: montre.nom, prix: montre.prix })
}

export function retirerFavori(id) {
  const index = favoris.articles.findIndex((article) => article.id === id)
  if (index !== -1) {
    favoris.articles.splice(index, 1)
  }
}
