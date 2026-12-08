<script setup>
import { computed } from 'vue'
import { fermerInfo, infoUi, ouvrirInfo } from '../infos.js'
import {
  ADRESSE,
  EMAIL,
  SEUIL_LIVRAISON_GRATUITE,
  TELEPHONE,
  VILLES_LIVRAISON,
  WHATSAPP_URL,
} from '../constantes.js'

const pages = [
  { cle: 'contact', titre: 'Nous contacter' },
  { cle: 'livraison', titre: 'Livraison & retours' },
  { cle: 'faq', titre: 'Questions fréquentes' },
  { cle: 'cgv', titre: 'Conditions de vente' },
  { cle: 'confidentialite', titre: 'Confidentialité' },
]

const titre = computed(
  () => pages.find((page) => page.cle === infoUi.page)?.titre || 'Informations'
)

function fermer() {
  fermerInfo()
}
</script>

<template>
  <Teleport to="body">
    <div v-if="infoUi.ouverte" class="fond fond-modal" @click.self="fermer">
      <div class="modal modal-info" role="dialog" aria-modal="true" aria-labelledby="titre-info">
        <button class="fermer" type="button" aria-label="Fermer" @click="fermer">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>

        <div class="info-onglets" role="tablist" aria-label="Informations">
          <button
            v-for="page in pages"
            :key="page.cle"
            type="button"
            role="tab"
            :aria-selected="infoUi.page === page.cle"
            :class="{ actif: infoUi.page === page.cle }"
            @click="ouvrirInfo(page.cle)"
          >
            {{ page.titre }}
          </button>
        </div>

        <h2 id="titre-info">{{ titre }}</h2>

        <div v-if="infoUi.page === 'contact'" class="info-contenu">
          <p>Une question sur une montre, une commande ou un conseil personnalisé ? Notre équipe vous répond rapidement.</p>
          <ul class="info-coordonnees">
            <li><strong>WhatsApp</strong><a :href="WHATSAPP_URL" target="_blank" rel="noopener">{{ TELEPHONE }}</a></li>
            <li><strong>Téléphone</strong><a :href="`tel:${TELEPHONE.replace(/\s/g, '')}`">{{ TELEPHONE }}</a></li>
            <li><strong>E-mail</strong><a :href="`mailto:${EMAIL}`">{{ EMAIL }}</a></li>
            <li><strong>Boutique</strong><span>{{ ADRESSE }}</span></li>
          </ul>
          <p class="discret">Du lundi au samedi, de 9 h à 19 h.</p>
          <a class="btn btn-or plein" :href="WHATSAPP_URL" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
        </div>

        <div v-else-if="infoUi.page === 'livraison'" class="info-contenu">
          <p>Livraison en 24 à 48 h ouvrées à Dakar et dans les principales villes du Sénégal. Chaque montre est contrôlée et emballée avec soin.</p>
          <p>La livraison est <strong>offerte dès {{ SEUIL_LIVRAISON_GRATUITE.toLocaleString('fr-FR') }} FCFA</strong> d'achat.</p>
          <table class="info-tarifs">
            <thead><tr><th>Ville</th><th>Frais</th></tr></thead>
            <tbody>
              <tr v-for="ville in VILLES_LIVRAISON" :key="ville.nom">
                <td>{{ ville.nom }}</td>
                <td>{{ ville.frais === 0 ? 'Offert' : `${ville.frais.toLocaleString('fr-FR')} FCFA` }}</td>
              </tr>
            </tbody>
          </table>
          <p>Autres localités : 3 000 FCFA. Retours acceptés sous 7 jours si la montre est non portée et dans son emballage d'origine.</p>
        </div>

        <div v-else-if="infoUi.page === 'faq'" class="info-contenu">
          <details open><summary>Les montres sont-elles authentiques ?</summary><p>Oui, toutes nos montres sont neuves, d'origine et accompagnées de leur garantie constructeur.</p></details>
          <details><summary>Puis-je payer à la livraison ?</summary><p>Oui, le paiement à la livraison est disponible à Dakar et dans la plupart des villes. Wave et Orange Money sont aussi acceptés.</p></details>
          <details><summary>Puis-je essayer avant d'acheter ?</summary><p>Un essayage est possible dans notre boutique d'Almadies sur rendez-vous via WhatsApp.</p></details>
          <details><summary>La garantie couvre-t-elle quoi ?</summary><p>La garantie constructeur couvre les défauts de fabrication, hors usure normale, chocs et immersion non prévue.</p></details>
        </div>

        <div v-else-if="infoUi.page === 'cgv'" class="info-contenu">
          <p>Les présentes conditions encadrent la vente de montres via Maison Aurum. Toute commande implique l'acceptation des prix, descriptions et disponibilités affichés.</p>
          <p>Le paiement s'effectue à la livraison, par Wave ou Orange Money. La commande est confirmée après validation du paiement ou de la commande à la livraison.</p>
          <p>Droit de rétractation : 7 jours après réception, montre non portée et complète. Les frais de retour sont à la charge du client sauf erreur de notre part.</p>
          <p>Les montres bénéficient de la garantie constructeur indiquée sur chaque fiche produit.</p>
        </div>

        <div v-else class="info-contenu">
          <p>Nous collectons uniquement les informations nécessaires au traitement de vos commandes : nom, téléphone, adresse et e-mail.</p>
          <p>Ces données ne sont ni revendues ni transmises à des tiers en dehors des prestataires de paiement et de livraison.</p>
          <p>Vous pouvez demander leur suppression à tout moment en écrivant à <a :href="`mailto:${EMAIL}`">{{ EMAIL }}</a>.</p>
          <p>Le panier et les favoris sont enregistrés localement dans votre navigateur.</p>
        </div>
      </div>
    </div>
  </Teleport>
</template>
