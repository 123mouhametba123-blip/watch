// Pages d'information (contact, FAQ, livraison, CGV, confidentialité).
import { reactive } from 'vue'

export const infoUi = reactive({
  ouverte: false,
  page: 'contact',
})

export function ouvrirInfo(page = 'contact') {
  infoUi.page = page
  infoUi.ouverte = true
}

export function fermerInfo() {
  infoUi.ouverte = false
}
