// Client HTTP de la boutique.
// L'API Laravel tourne par défaut sur le port 8001 (le port 8000 est souvent pris).
// Pour la changer : crée un fichier .env avec VITE_API_URL=http://localhost:8000/api/v1
const BASE = (import.meta.env.VITE_API_URL || 'http://localhost:8001/api/v1').replace(/\/$/, '')
const CLE_JETON = 'jeton-auth'

export const API_URL = BASE

function entetes(options = {}) {
  const jeton = localStorage.getItem(CLE_JETON)

  return {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    ...(jeton ? { Authorization: `Bearer ${jeton}` } : {}),
    ...(options.headers || {}),
  }
}

async function requete(chemin, options = {}) {
  const reponse = await fetch(BASE + chemin, {
    ...options,
    headers: entetes(options),
  })

  const donnees = await reponse.json().catch(() => null)

  if (!reponse.ok) {
    if (reponse.status === 401) {
      localStorage.removeItem(CLE_JETON)
      localStorage.removeItem('utilisateur-auth')
      window.dispatchEvent(new CustomEvent('auth-expiree'))
    }

    const erreur = new Error(donnees?.message || 'Une erreur est survenue.')
    erreur.statut = reponse.status
    erreur.donnees = donnees
    throw erreur
  }

  return donnees
}

function avecParametres(chemin, parametres = {}) {
  const query = new URLSearchParams()

  for (const [cle, valeur] of Object.entries(parametres)) {
    if (valeur !== undefined && valeur !== null && valeur !== '') {
      query.set(cle, valeur)
    }
  }

  const texte = query.toString()

  return chemin + (texte ? `?${texte}` : '')
}

async function recupererToutesLesPages(fetcher, parametres = {}, parPage = 48) {
  const premierePage = await fetcher({ per_page: parPage, ...parametres, page: 1 })
  const donnees = Array.isArray(premierePage?.data) ? [...premierePage.data] : []
  const dernierePage = premierePage?.meta?.last_page ?? 1

  if (dernierePage > 1) {
    const requetes = []
    for (let page = 2; page <= dernierePage; page++) {
      requetes.push(fetcher({ per_page: parPage, ...parametres, page }))
    }
    const reponses = await Promise.all(requetes)
    for (const reponse of reponses) {
      if (Array.isArray(reponse?.data)) {
        donnees.push(...reponse.data)
      }
    }
  }

  return { ...premierePage, data: donnees }
}

export function recupererProduits(parametres = {}) {
  return requete(avecParametres('/produits', parametres))
}

export function recupererTousLesProduits(parametres = {}) {
  return recupererToutesLesPages(recupererProduits, parametres, 48)
}

export function recupererProduit(id) {
  return requete(`/produits/${id}`)
}

export function creerCommande(commande) {
  return requete('/commandes', {
    method: 'POST',
    body: JSON.stringify(commande),
  })
}

export function recupererCommande(numero) {
  return requete(`/commandes/${encodeURIComponent(numero)}`)
}

export function recupererMesCommandes(parametres = {}) {
  return requete(avecParametres('/mes-commandes', parametres))
}

export function inscrire(donnees) {
  return requete('/auth/inscription', {
    method: 'POST',
    body: JSON.stringify(donnees),
  })
}

export function connecter(donnees) {
  return requete('/auth/connexion', {
    method: 'POST',
    body: JSON.stringify(donnees),
  })
}

export function recupererMoi() {
  return requete('/auth/moi')
}

export function deconnecter() {
  return requete('/auth/deconnexion', { method: 'POST' })
}

export function recupererProduitsAdmin(parametres = {}) {
  return requete(avecParametres('/admin/produits', parametres))
}

export function creerProduit(donnees) {
  return requete('/admin/produits', {
    method: 'POST',
    body: JSON.stringify(donnees),
  })
}

export function modifierProduit(id, donnees) {
  return requete(`/admin/produits/${id}`, {
    method: 'PATCH',
    body: JSON.stringify(donnees),
  })
}

export function supprimerProduit(id) {
  return requete(`/admin/produits/${id}`, { method: 'DELETE' })
}

export function recupererCommandesAdmin(parametres = {}) {
  return requete(avecParametres('/admin/commandes', parametres))
}

export function changerStatutCommande(numero, statut) {
  return requete(`/admin/commandes/${encodeURIComponent(numero)}/statut`, {
    method: 'PATCH',
    body: JSON.stringify({ statut }),
  })
}
