// Coordonnées et règles d'expédition affichées côté boutique.
const numero = String(import.meta.env.VITE_WHATSAPP || '221770000000').replace(/\D/g, '')

export const WHATSAPP_NUMERO = numero
export const WHATSAPP_URL = `https://wa.me/${numero}`
export const TELEPHONE = import.meta.env.VITE_TELEPHONE || '+221 77 000 00 00'
export const EMAIL = import.meta.env.VITE_EMAIL || 'contact@maison-aurum.sn'
export const ADRESSE = import.meta.env.VITE_ADRESSE || 'Almadies, Dakar — Sénégal'

export const SEUIL_LIVRAISON_GRATUITE = 150000

export const VILLES_LIVRAISON = [
  { nom: 'Dakar', frais: 0 },
  { nom: 'Rufisque', frais: 1500 },
  { nom: 'Thiès', frais: 2000 },
  { nom: 'Mbour', frais: 2500 },
  { nom: 'Touba', frais: 3000 },
  { nom: 'Saint-Louis', frais: 3500 },
  { nom: 'Kaolack', frais: 3000 },
  { nom: 'Ziguinchor', frais: 4000 },
]

export function fraisLivraison(ville, sousTotal) {
  if (sousTotal >= SEUIL_LIVRAISON_GRATUITE) return 0

  const trouvee = VILLES_LIVRAISON.find(
    (item) => item.nom.toLowerCase() === String(ville || '').trim().toLowerCase()
  )

  return trouvee ? trouvee.frais : 3000
}
