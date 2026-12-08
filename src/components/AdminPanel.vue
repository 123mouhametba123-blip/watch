<script setup>
import { onMounted, reactive, ref, watch } from 'vue'
import {
  changerStatutCommande,
  creerProduit,
  modifierProduit,
  modererAvis,
  recupererAvisAdmin,
  recupererCommandesAdmin,
  recupererProduitsAdmin,
  recupererStatistiquesAdmin,
  supprimerAvis,
  supprimerProduit,
  televerserImage,
} from '../api.js'
import { aPromo, pourcentagePromo } from '../panier.js'

const emit = defineEmits(['fermer'])

const onglet = ref('tableau')
const commandes = ref([])
const produits = ref([])
const avis = ref([])
const stats = ref(null)
const chargementStats = ref(false)
const chargementAvis = ref(false)
const chargementCommandes = ref(false)
const chargementProduits = ref(false)
const filtreAvis = ref('attente')
const televersement = ref(false)
const erreur = ref('')
const erreurForm = ref('')
const message = ref('')
const metaCommandes = ref(null)
const pageCommandes = ref(1)
const formOuvert = ref(false)
const produitEnEdition = ref(null)
const enregistrement = ref(false)

const statuts = [
  { valeur: 'en_attente', label: 'En attente' },
  { valeur: 'confirmee', label: 'Confirmée' },
  { valeur: 'payee', label: 'Payée' },
  { valeur: 'annulee', label: 'Annulée' },
  { valeur: 'echouee', label: 'Échouée' },
]

const formVide = () => ({
  nom: '',
  categorie: 'Homme',
  marque: '',
  prix: '',
  prix_promo: '',
  stock: '',
  description: '',
  image: '',
  materiau: 'Acier inoxydable',
  bracelet: 'Acier',
  diametre: 40,
  mouvement: 'Quartz',
  etancheite: 30,
  verre: 'Minéral',
  garantie: '2 ans',
  genre: '',
  nouveau: false,
  couleurs: 'Or',
})

const form = reactive(formVide())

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

function messageErreur(erreurApi) {
  const erreurs = erreurApi?.donnees?.errors

  if (erreurs) {
    const premier = Object.values(erreurs).flat()[0]
    if (premier) return premier
  }

  return erreurApi?.message || 'Une erreur est survenue.'
}

async function chargerCommandes() {
  chargementCommandes.value = true
  erreur.value = ''

  try {
    const reponse = await recupererCommandesAdmin({
      page: pageCommandes.value,
      per_page: 20,
    })
    commandes.value = reponse?.data || []
    metaCommandes.value = reponse?.meta || null
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    chargementCommandes.value = false
  }
}

async function chargerProduits() {
  chargementProduits.value = true
  erreur.value = ''

  try {
    const reponse = await recupererProduitsAdmin({ per_page: 100 })
    produits.value = reponse?.data || []
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    chargementProduits.value = false
  }
}

async function chargerStats() {
  chargementStats.value = true

  try {
    stats.value = await recupererStatistiquesAdmin()
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    chargementStats.value = false
  }
}

async function chargerAvis() {
  chargementAvis.value = true
  erreur.value = ''

  try {
    const parametres = { per_page: 100 }
    if (filtreAvis.value === 'attente') parametres.approuve = 0
    if (filtreAvis.value === 'publie') parametres.approuve = 1
    const reponse = await recupererAvisAdmin(parametres)
    avis.value = reponse?.data || []
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  } finally {
    chargementAvis.value = false
  }
}

async function changerApprobation(avisClient, approuve) {
  erreur.value = ''
  message.value = ''

  try {
    await modererAvis(avisClient.id, approuve)
    avisClient.approuve = approuve
    message.value = approuve ? 'Avis publié.' : 'Avis masqué.'
    chargerStats()
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  }
}

async function retirerAvis(avisClient) {
  if (!window.confirm(`Supprimer l'avis de ${avisClient.auteur} ?`)) return

  erreur.value = ''
  message.value = ''

  try {
    await supprimerAvis(avisClient.id)
    avis.value = avis.value.filter((item) => item.id !== avisClient.id)
    message.value = 'Avis supprimé.'
    chargerStats()
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  }
}

async function choisirImage(evenement) {
  const fichier = evenement.target.files?.[0]
  if (!fichier) return

  televersement.value = true
  erreurForm.value = ''

  try {
    const reponse = await televerserImage(fichier)
    form.image = reponse.url
  } catch (erreurApi) {
    erreurForm.value = messageErreur(erreurApi)
  } finally {
    televersement.value = false
    evenement.target.value = ''
  }
}

watch(onglet, (valeur) => {
  if (valeur === 'tableau') chargerStats()
  if (valeur === 'avis') chargerAvis()
})

watch(filtreAvis, () => {
  if (onglet.value === 'avis') chargerAvis()
})

function changerPageCommandes(nouvelle) {
  if (!metaCommandes.value) return
  if (nouvelle < 1 || nouvelle > metaCommandes.value.last_page) return
  pageCommandes.value = nouvelle
  chargerCommandes()
}

async function changerStatut(commande, evenement) {
  const nouveau = evenement.target.value
  const ancien = commande.statut
  erreur.value = ''
  message.value = ''

  try {
    const reponse = await changerStatutCommande(commande.numero, nouveau)
    Object.assign(commande, reponse.data)
    message.value = 'Statut mis à jour.'
    window.dispatchEvent(new Event('catalogue-mis-a-jour'))
  } catch (erreurApi) {
    evenement.target.value = ancien
    erreur.value = messageErreur(erreurApi)
  }
}

function ouvrirCreation() {
  produitEnEdition.value = null
  Object.assign(form, formVide())
  erreurForm.value = ''
  formOuvert.value = true
}

function ouvrirEdition(produit) {
  produitEnEdition.value = produit
  Object.assign(form, {
    nom: produit.nom,
    categorie: produit.categorie,
    marque: produit.marque,
    prix: produit.prix,
    prix_promo: produit.prix_promo ?? '',
    stock: produit.stock,
    description: produit.description,
    image: produit.image,
    materiau: produit.materiau || 'Acier inoxydable',
    bracelet: produit.bracelet || 'Acier',
    diametre: produit.diametre || 40,
    mouvement: produit.mouvement || 'Quartz',
    etancheite: produit.etancheite || 30,
    verre: produit.verre || 'Minéral',
    garantie: produit.garantie || '2 ans',
    genre: produit.genre || '',
    nouveau: Boolean(produit.nouveau),
    couleurs: (produit.couleurs || []).join(', '),
  })
  erreurForm.value = ''
  formOuvert.value = true
}

function fermerForm() {
  formOuvert.value = false
  produitEnEdition.value = null
}

async function enregistrer() {
  if (enregistrement.value) return

  erreurForm.value = ''

  if (
    form.nom.trim() === ''
    || form.marque.trim() === ''
    || form.description.trim() === ''
    || form.image.trim() === ''
    || form.prix === ''
    || form.stock === ''
  ) {
    erreurForm.value = 'Remplissez le nom, la marque, le prix, le stock, la description et l’image.'
    return
  }

  if (form.prix_promo !== '' && Number(form.prix_promo) > 0 && Number(form.prix_promo) >= Number(form.prix)) {
    erreurForm.value = 'Le prix soldes doit être inférieur au prix normal.'
    return
  }

  const donnees = {
    nom: form.nom.trim(),
    categorie: form.categorie,
    marque: form.marque.trim(),
    prix: Number(form.prix),
    prix_promo: form.prix_promo === '' ? null : Number(form.prix_promo),
    stock: Number(form.stock),
    description: form.description.trim(),
    image: form.image.trim(),
    materiau: form.materiau.trim() || 'Acier inoxydable',
    bracelet: form.bracelet.trim() || 'Acier',
    diametre: Number(form.diametre) || 40,
    mouvement: form.mouvement.trim() || 'Quartz',
    etancheite: Number(form.etancheite) || 30,
    verre: form.verre.trim() || 'Minéral',
    garantie: form.garantie.trim() || '2 ans',
    genre: form.genre.trim() || null,
    nouveau: Boolean(form.nouveau),
    couleurs: form.couleurs
      .split(',')
      .map((couleur) => couleur.trim())
      .filter(Boolean),
  }

  if (donnees.couleurs.length === 0) {
    donnees.couleurs = ['Or']
  }

  enregistrement.value = true
  erreur.value = ''
  message.value = ''

  try {
    if (produitEnEdition.value) {
      await modifierProduit(produitEnEdition.value.id, donnees)
      message.value = 'Produit modifié.'
    } else {
      await creerProduit(donnees)
      message.value = 'Produit créé.'
    }

    fermerForm()
    await chargerProduits()
    window.dispatchEvent(new Event('catalogue-mis-a-jour'))
  } catch (erreurApi) {
    erreurForm.value = messageErreur(erreurApi)
  } finally {
    enregistrement.value = false
  }
}

async function supprimer(produit) {
  if (!window.confirm(`Supprimer « ${produit.nom} » ?`)) return

  erreur.value = ''
  message.value = ''

  try {
    await supprimerProduit(produit.id)
    message.value = 'Produit supprimé.'
    await chargerProduits()
    window.dispatchEvent(new Event('catalogue-mis-a-jour'))
  } catch (erreurApi) {
    erreur.value = messageErreur(erreurApi)
  }
}

onMounted(() => {
  chargerStats()
  chargerCommandes()
  chargerProduits()
})
</script>

<template>
  <div class="admin-fond" @click.self="emit('fermer')">
    <div class="admin-panneau">
      <header class="admin-entete">
        <div>
          <p class="petit-titre">Maison Aurum</p>
          <h2>Espace administrateur</h2>
        </div>
        <button class="fermer" @click="emit('fermer')" aria-label="Fermer l'espace administrateur">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>
      </header>

      <nav class="admin-onglets">
        <button
          type="button"
          :class="{ actif: onglet === 'tableau' }"
          @click="onglet = 'tableau'"
        >
          Tableau de bord
        </button>
        <button
          type="button"
          :class="{ actif: onglet === 'commandes' }"
          @click="onglet = 'commandes'"
        >
          Commandes <span>{{ metaCommandes?.total ?? commandes.length }}</span>
        </button>
        <button
          type="button"
          :class="{ actif: onglet === 'produits' }"
          @click="onglet = 'produits'"
        >
          Produits <span>{{ produits.length }}</span>
        </button>
        <button
          type="button"
          :class="{ actif: onglet === 'avis' }"
          @click="onglet = 'avis'"
        >
          Avis
          <span v-if="stats?.avis_en_attente">{{ stats.avis_en_attente }}</span>
        </button>
      </nav>

      <p v-if="message" class="admin-message">{{ message }}</p>
      <p v-if="erreur" class="erreur">{{ erreur }}</p>

      <section v-if="onglet === 'tableau'" class="admin-contenu">
        <div class="admin-barre">
          <h3>Tableau de bord</h3>
          <button class="btn btn-noir btn-petit" type="button" @click="chargerStats">
            Actualiser
          </button>
        </div>

        <p v-if="chargementStats && !stats" class="admin-vide">Chargement…</p>

        <template v-else-if="stats">
          <div class="stats-grille">
            <article class="stat-carte">
              <span>Chiffre d'affaires</span>
              <strong>{{ formaterMontant(stats.chiffre_affaires) }}</strong>
            </article>
            <article class="stat-carte">
              <span>Commandes</span>
              <strong>{{ stats.commandes_total }}</strong>
              <em>{{ stats.commandes_en_attente }} en attente</em>
            </article>
            <article class="stat-carte">
              <span>Produits</span>
              <strong>{{ stats.produits_total }}</strong>
            </article>
            <article class="stat-carte">
              <span>Avis à modérer</span>
              <strong>{{ stats.avis_en_attente }}</strong>
            </article>
          </div>

          <div class="stats-deux-colonnes">
            <div class="stats-bloc">
              <h4>Meilleures ventes</h4>
              <p v-if="!stats.top_produits?.length" class="admin-vide">Pas encore de vente.</p>
              <ul v-else class="stats-liste">
                <li v-for="(produit, index) in stats.top_produits" :key="produit.nom">
                  <span class="stats-rang">{{ index + 1 }}</span>
                  <span class="stats-nom">{{ produit.nom }}</span>
                  <strong>{{ produit.quantite }} vendu{{ produit.quantite > 1 ? 's' : '' }}</strong>
                </li>
              </ul>
            </div>

            <div class="stats-bloc">
              <h4>Stock faible</h4>
              <p v-if="!stats.stock_faible?.length" class="admin-vide">Tous les stocks sont confortables.</p>
              <ul v-else class="stats-liste">
                <li v-for="produit in stats.stock_faible" :key="produit.id">
                  <img :src="produit.image" :alt="produit.nom" />
                  <span class="stats-nom">{{ produit.nom }}</span>
                  <strong :class="{ 'stock-alerte': produit.stock <= 2 }">{{ produit.stock }} restant{{ produit.stock > 1 ? 's' : '' }}</strong>
                </li>
              </ul>
            </div>
          </div>
        </template>
      </section>

      <section v-else-if="onglet === 'commandes'" class="admin-contenu">
        <div class="admin-barre">
          <h3>Suivi des commandes</h3>
          <button class="btn btn-noir btn-petit" type="button" @click="chargerCommandes">
            Actualiser
          </button>
        </div>

        <p v-if="chargementCommandes" class="admin-vide">Chargement…</p>
        <p v-else-if="commandes.length === 0" class="admin-vide">Aucune commande pour le moment.</p>

        <div v-else class="admin-tableau-enveloppe">
          <table class="admin-tableau">
            <thead>
              <tr>
                <th>Commande</th>
                <th>Client</th>
                <th>Articles</th>
                <th>Total</th>
                <th>Paiement</th>
                <th>Statut</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="commande in commandes" :key="commande.numero">
                <td>
                  <strong>{{ commande.numero }}</strong>
                  <span>{{ formaterDate(commande.cree_le) }}</span>
                </td>
                <td>
                  <strong>{{ commande.utilisateur?.nom || commande.client.nom }}</strong>
                  <span>{{ commande.utilisateur?.email || commande.client.telephone }}</span>
                </td>
                <td>
                  <span v-for="item in commande.items" :key="item.nom + item.quantite" class="ligne-article">
                    {{ item.nom }} × {{ item.quantite }}
                  </span>
                </td>
                <td>{{ formaterMontant(commande.total, commande.devise) }}</td>
                <td>{{ commande.paiement }}</td>
                <td>
                  <select :value="commande.statut" @change="changerStatut(commande, $event)">
                    <option v-for="statut in statuts" :key="statut.valeur" :value="statut.valeur">
                      {{ statut.label }}
                    </option>
                  </select>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="metaCommandes && metaCommandes.last_page > 1" class="pagination">
          <button class="page-btn" :disabled="pageCommandes === 1" @click="changerPageCommandes(pageCommandes - 1)" aria-label="Page précédente">‹</button>
          <span class="page-info">Page {{ metaCommandes.current_page }} / {{ metaCommandes.last_page }}</span>
          <button class="page-btn" :disabled="pageCommandes === metaCommandes.last_page" @click="changerPageCommandes(pageCommandes + 1)" aria-label="Page suivante">›</button>
        </div>
      </section>

      <section v-else-if="onglet === 'produits'" class="admin-contenu">
        <div class="admin-barre">
          <h3>Catalogue</h3>
          <div class="admin-barre-actions">
            <button class="btn btn-noir btn-petit" type="button" @click="chargerProduits">
              Actualiser
            </button>
            <button class="btn btn-or btn-petit" type="button" @click="ouvrirCreation">
              Nouveau produit
            </button>
          </div>
        </div>

        <p v-if="chargementProduits" class="admin-vide">Chargement…</p>
        <p v-else-if="produits.length === 0" class="admin-vide">Aucun produit.</p>

        <div v-else class="admin-tableau-enveloppe">
          <table class="admin-tableau">
            <thead>
              <tr>
                <th>Produit</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="produit in produits" :key="produit.id">
                <td class="cellule-produit">
                  <img :src="produit.image" :alt="produit.nom" />
                  <div>
                    <strong>{{ produit.nom }}</strong>
                    <span>{{ produit.marque }}</span>
                  </div>
                </td>
                <td>{{ produit.categorie }}</td>
                <td>
                  <template v-if="aPromo(produit)">
                    <div><del>{{ formaterMontant(produit.prix_original ?? produit.prix) }}</del></div>
                    <div class="prix-promo">{{ formaterMontant(produit.prix_promo) }} <span class="promo-badge">-{{ pourcentagePromo(produit) }} %</span></div>
                  </template>
                  <span v-else>{{ formaterMontant(produit.prix) }}</span>
                </td>
                <td>{{ produit.stock }}</td>
                <td>
                  <div class="admin-actions">
                    <button type="button" class="lien-action" @click="ouvrirEdition(produit)" aria-label="Modifier le produit" title="Modifier">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />
                      </svg>
                    </button>
                    <button type="button" class="lien-action lien-danger" @click="supprimer(produit)" aria-label="Supprimer le produit" title="Supprimer">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 7h16" /><path d="M9 7V5h6v2" /><path d="M6 7l1 13h10l1-13" /><path d="M10 11v6M14 11v6" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section v-else class="admin-contenu">
        <div class="admin-barre">
          <h3>Modération des avis</h3>
          <div class="admin-barre-actions">
            <select v-model="filtreAvis" aria-label="Filtrer les avis">
              <option value="attente">En attente</option>
              <option value="publie">Publiés</option>
              <option value="tous">Tous</option>
            </select>
            <button class="btn btn-noir btn-petit" type="button" @click="chargerAvis">
              Actualiser
            </button>
          </div>
        </div>

        <p v-if="chargementAvis" class="admin-vide">Chargement…</p>
        <p v-else-if="avis.length === 0" class="admin-vide">Aucun avis dans cette liste.</p>

        <div v-else class="avis-admin-liste">
          <article v-for="avisClient in avis" :key="avisClient.id" class="avis-admin-carte">
            <div class="avis-admin-haut">
              <div>
                <strong>{{ avisClient.auteur }}</strong>
                <span class="etoiles" :aria-label="`${avisClient.note} sur 5`">
                  {{ '★'.repeat(avisClient.note) }}{{ '☆'.repeat(5 - avisClient.note) }}
                </span>
              </div>
              <span class="statut" :class="avisClient.approuve ? 'confirmee' : 'en_attente'">
                {{ avisClient.approuve ? 'Publié' : 'En attente' }}
              </span>
            </div>
            <p class="avis-admin-produit">{{ avisClient.produit?.nom }}</p>
            <p v-if="avisClient.commentaire" class="avis-admin-commentaire">{{ avisClient.commentaire }}</p>
            <div class="avis-admin-actions">
              <button
                v-if="!avisClient.approuve"
                class="btn btn-or btn-petit"
                type="button"
                @click="changerApprobation(avisClient, true)"
              >
                Publier
              </button>
              <button
                v-else
                class="btn btn-noir btn-petit"
                type="button"
                @click="changerApprobation(avisClient, false)"
              >
                Masquer
              </button>
              <button class="lien-action lien-danger" type="button" title="Supprimer" aria-label="Supprimer l'avis" @click="retirerAvis(avisClient)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4 7h16" /><path d="M9 7V5h6v2" /><path d="M6 7l1 13h10l1-13" /><path d="M10 11v6M14 11v6" />
                </svg>
              </button>
            </div>
          </article>
        </div>
      </section>

      <div v-if="formOuvert" class="fond fond-modal" @click.self="fermerForm">
        <div class="modal modal-produit">
          <button class="fermer" @click="fermerForm" aria-label="Fermer">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
              <path d="M6 6l12 12M18 6 6 18" />
            </svg>
          </button>

          <p class="petit-titre">Catalogue</p>
          <h2>{{ produitEnEdition ? 'Modifier le produit' : 'Nouveau produit' }}</h2>

          <form class="form-produit" @submit.prevent="enregistrer">
            <label>Nom<input v-model="form.nom" type="text" maxlength="150" /></label>
            <label>
              Catégorie
              <select v-model="form.categorie">
                <option>Homme</option>
                <option>Femme</option>
                <option>Luxe</option>
              </select>
            </label>
            <label>Marque<input v-model="form.marque" type="text" maxlength="100" /></label>
            <label>Prix (FCFA)<input v-model.number="form.prix" type="number" min="0" /></label>
            <label>Prix soldes (FCFA)<input v-model.number="form.prix_promo" type="number" min="0" /></label>
            <label>Stock<input v-model.number="form.stock" type="number" min="0" /></label>
            <label>Genre<input v-model="form.genre" type="text" maxlength="20" placeholder="Homme, Femme, Mixte" /></label>
            <label class="pleine-largeur">Description<textarea v-model="form.description" rows="3" maxlength="2000"></textarea></label>
            <label class="pleine-largeur">Image principale (URL)<input v-model="form.image" type="url" maxlength="2048" /></label>
            <label class="pleine-largeur">
              Ou téléverser une image
              <input type="file" accept="image/*" :disabled="televersement" @change="choisirImage" />
              <small class="discret">{{ televersement ? 'Envoi en cours…' : 'JPG ou PNG, 4 Mo maximum' }}</small>
            </label>
            <div v-if="form.image" class="apercu-image pleine-largeur">
              <img :src="form.image" alt="Aperçu de l'image du produit" />
            </div>
            <label>Matière<input v-model="form.materiau" type="text" maxlength="100" /></label>
            <label>Bracelet<input v-model="form.bracelet" type="text" maxlength="100" /></label>
            <label>Diamètre (mm)<input v-model.number="form.diametre" type="number" min="20" max="60" /></label>
            <label>Mouvement<input v-model="form.mouvement" type="text" maxlength="50" /></label>
            <label>Étanchéité (m)<input v-model.number="form.etancheite" type="number" min="0" max="1000" /></label>
            <label>Verre<input v-model="form.verre" type="text" maxlength="50" /></label>
            <label>Garantie<input v-model="form.garantie" type="text" maxlength="50" /></label>
            <label>Coloris (séparés par des virgules)<input v-model="form.couleurs" type="text" /></label>
            <label class="case">
              <input v-model="form.nouveau" type="checkbox" />
              Nouveauté
            </label>

            <p v-if="erreurForm" class="erreur pleine-largeur">{{ erreurForm }}</p>

            <div class="auth-actions pleine-largeur">
              <button class="btn btn-noir" type="button" @click="fermerForm">Annuler</button>
              <button class="btn btn-or" type="submit" :disabled="enregistrement">
                {{ enregistrement ? 'Enregistrement…' : 'Enregistrer' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>
