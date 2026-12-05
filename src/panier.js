// Le panier : simple et partagé par tous les composants.
import { reactive, computed, watch } from 'vue'

// On récupère le panier sauvegardé dans le navigateur (s'il existe)
let panierSauvegarde = []
const texte = localStorage.getItem('panier-montres')
if (texte) {
  panierSauvegarde = JSON.parse(texte)
}

export const panier = reactive({
  articles: panierSauvegarde, // chaque article : { id, nom, prix, image, quantite }
  ouvert: false,
})

// Sauvegarde automatique à chaque changement
watch(
  () => panier.articles,
  (nouveau) => {
    localStorage.setItem('panier-montres', JSON.stringify(nouveau))
  },
  { deep: true }
)

export const nombreArticles = computed(() => {
  let total = 0
  for (const article of panier.articles) {
    total = total + article.quantite
  }
  return total
})

export const totalPrix = computed(() => {
  let total = 0
  for (const article of panier.articles) {
    total = total + article.prix * article.quantite
  }
  return total
})

export function ajouterAuPanier(montre, quantite = 1) {
  let existant = null
  for (const article of panier.articles) {
    if (article.id === montre.id) {
      existant = article
    }
  }

  if (existant) {
    existant.quantite = existant.quantite + quantite
  } else {
    panier.articles.push({
      id: montre.id,
      nom: montre.nom,
      prix: montre.prix,
      image: montre.image,
      quantite: quantite,
    })
  }
  panier.ouvert = true
}

export function changerQuantite(id, changement) {
  for (const article of panier.articles) {
    if (article.id === id) {
      article.quantite = article.quantite + changement
      if (article.quantite <= 0) {
        retirerDuPanier(id)
      }
      return
    }
  }
}

export function retirerDuPanier(id) {
  const index = panier.articles.findIndex((a) => a.id === id)
  if (index !== -1) {
    panier.articles.splice(index, 1)
  }
}

export function viderPanier() {
  panier.articles.splice(0, panier.articles.length)
}

export function formaterPrix(prix) {
  return prix.toLocaleString('fr-FR') + ' FCFA'
}
