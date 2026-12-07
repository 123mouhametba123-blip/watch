// Session utilisateur : visiteur, client ou administrateur.
import { computed, reactive } from 'vue'
import {
  connecter as apiConnecter,
  deconnecter as apiDeconnecter,
  inscrire as apiInscrire,
  recupererMoi,
} from './api.js'
import { viderPanier } from './panier.js'

const CLE_JETON = 'jeton-auth'
const CLE_UTILISATEUR = 'utilisateur-auth'

function lireUtilisateur() {
  try {
    return JSON.parse(localStorage.getItem(CLE_UTILISATEUR))
  } catch {
    return null
  }
}

export const auth = reactive({
  jeton: localStorage.getItem(CLE_JETON),
  utilisateur: lireUtilisateur(),
  pret: false,
})

export const estConnecte = computed(() => Boolean(auth.jeton && auth.utilisateur))
export const estAdmin = computed(() => auth.utilisateur?.role === 'admin')

export const authUi = reactive({
  ouverte: false,
  mode: 'connexion',
})

let actionApresConnexion = null

export function ouvrirAuth(mode = 'connexion', apres = null) {
  authUi.mode = mode
  authUi.ouverte = true
  actionApresConnexion = apres
}

export function fermerAuth() {
  authUi.ouverte = false
  actionApresConnexion = null
}

export function executerActionApresConnexion() {
  const action = actionApresConnexion
  actionApresConnexion = null
  if (action) action()
}

function memoriser(reponse) {
  auth.jeton = reponse.token
  auth.utilisateur = reponse.user
  localStorage.setItem(CLE_JETON, reponse.token)
  localStorage.setItem(CLE_UTILISATEUR, JSON.stringify(reponse.user))
}

export async function seConnecter(identifiants) {
  const reponse = await apiConnecter(identifiants)
  memoriser(reponse)
  return reponse.user
}

export async function sInscrire(donnees) {
  const reponse = await apiInscrire(donnees)
  memoriser(reponse)
  return reponse.user
}

export async function seDeconnecter() {
  try {
    await apiDeconnecter()
  } catch {
    // Le jeton est peut-être déjà expiré : on nettoie quand même la session.
  }

  auth.jeton = null
  auth.utilisateur = null
  localStorage.removeItem(CLE_JETON)
  localStorage.removeItem(CLE_UTILISATEUR)
  viderPanier()
}

export async function initialiserAuth() {
  if (!auth.jeton) {
    auth.pret = true
    return
  }

  try {
    const reponse = await recupererMoi()
    auth.utilisateur = reponse.user
    localStorage.setItem(CLE_UTILISATEUR, JSON.stringify(reponse.user))
  } catch {
    auth.jeton = null
    auth.utilisateur = null
    localStorage.removeItem(CLE_JETON)
    localStorage.removeItem(CLE_UTILISATEUR)
  } finally {
    auth.pret = true
  }
}

window.addEventListener('auth-expiree', () => {
  auth.jeton = null
  auth.utilisateur = null
  authUi.ouverte = false
})
