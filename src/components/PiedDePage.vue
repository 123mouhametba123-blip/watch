<script setup>
import { ouvrirInfo } from '../infos.js'
import { ADRESSE, EMAIL, TELEPHONE, WHATSAPP_URL } from '../constantes.js'
</script>

<template>
  <section class="apropos" id="apropos">
    <div class="apropos-contenu">
      <p class="petit-titre">Notre maison</p>
      <h2 class="titre-section clair">L'élégance à votre poignet</h2>
      <p>
        Chez Maison Aurum, chaque montre est sélectionnée pour son style et sa qualité.
        Garantie, emballage cadeau et livraison rapide : nous prenons soin de chaque commande.
      </p>
      <div class="avantages">
        <div>
          <svg class="avantage-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 7h11v9H3z" /><path d="M14 10h4l3 3v3h-7z" /><circle cx="7" cy="18" r="1.6" /><circle cx="17" cy="18" r="1.6" />
          </svg>
          <span>Livraison rapide</span>
        </div>
        <div>
          <svg class="avantage-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3 4 6v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V6z" /><path d="m8.5 12 2.5 2.5 4.5-4.5" />
          </svg>
          <span>Garantie 1 an</span>
        </div>
        <div>
          <svg class="avantage-icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="8" width="18" height="12" rx="1.5" /><path d="M12 8v12" /><path d="M12 8c-4 0-6-1.8-6-3.5S8 2 9.5 3 12 8 12 8z" /><path d="M12 8c4 0 6-1.8 6-3.5S16 2 14.5 3 12 8 12 8z" />
          </svg>
          <span>Emballage cadeau</span>
        </div>
      </div>
    </div>
  </section>

  <footer class="pied" id="contact">
    <div class="pied-grille">
      <div class="pied-marque">
        <div class="logo">MAISON <span>AURUM</span></div>
        <p>Des montres d'exception, sélectionnées pour leur élégance et leur précision. Depuis Dakar, pour le monde.</p>
        <div class="pied-social">
          <a href="#" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="3" width="18" height="18" rx="5" />
              <circle cx="12" cy="12" r="4" />
              <circle cx="17.4" cy="6.6" r="0.9" fill="currentColor" stroke="none" />
            </svg>
          </a>
          <a href="#" aria-label="Facebook">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v6h3v-6h3l1-3h-4v-2c0-.6.4-1 1-1z" />
            </svg>
          </a>
          <a :href="WHATSAPP_URL" target="_blank" rel="noopener" aria-label="WhatsApp">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 1.67c2.2 0 4.27.86 5.82 2.42a8.2 8.2 0 0 1 2.41 5.82c0 4.54-3.7 8.24-8.24 8.24a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24zm-2.6 3.4c-.12 0-.32.05-.49.23-.17.18-.64.63-.64 1.53s.66 1.78.75 1.9c.09.12 1.3 1.98 3.15 2.78.44.19.78.3 1.05.39.44.14.84.12 1.16.07.35-.05 1.09-.45 1.24-.88.15-.43.15-.8.1-.88-.04-.08-.16-.12-.34-.21-.18-.09-1.09-.54-1.26-.6-.17-.06-.29-.09-.41.09-.12.18-.47.6-.58.72-.1.12-.21.13-.39.04-.18-.09-.77-.28-1.47-.9-.54-.48-.9-1.08-1.01-1.26-.1-.18-.01-.28.08-.37.08-.08.18-.21.27-.31.09-.1.12-.18.18-.3.06-.12.03-.22-.01-.31-.04-.09-.4-.98-.56-1.34-.14-.33-.29-.29-.4-.29-.1 0-.22-.01-.34-.01z" />
            </svg>
          </a>
        </div>
      </div>

      <div class="pied-col">
        <h4>Boutique</h4>
        <a href="#collection">Collection</a>
        <a href="#collection">Nouveautés</a>
        <a href="#collection">Montres homme</a>
        <a href="#collection">Montres femme</a>
      </div>

      <div class="pied-col">
        <h4>Aide</h4>
        <button type="button" class="pied-lien" @click="ouvrirInfo('livraison')">Livraison</button>
        <button type="button" class="pied-lien" @click="ouvrirInfo('cgv')">Garantie</button>
        <button type="button" class="pied-lien" @click="ouvrirInfo('livraison')">Retours</button>
        <button type="button" class="pied-lien" @click="ouvrirInfo('faq')">FAQ</button>
      </div>

      <div class="pied-col">
        <h4>Contact</h4>
        <p>{{ ADRESSE }}</p>
        <a :href="`tel:${TELEPHONE.replace(/\s/g, '')}`">{{ TELEPHONE }}</a>
        <a :href="`mailto:${EMAIL}`">{{ EMAIL }}</a>
        <a :href="WHATSAPP_URL" target="_blank" rel="noopener">WhatsApp</a>
      </div>
    </div>

    <div class="pied-bas">
      <p class="copyright">© 2026 Maison Aurum. Tous droits réservés.</p>
      <p class="pied-mentions">
        <button type="button" class="pied-lien" @click="ouvrirInfo('confidentialite')">Confidentialité</button>
        ·
        <button type="button" class="pied-lien" @click="ouvrirInfo('cgv')">Conditions de vente</button>
      </p>
    </div>
  </footer>
</template>
