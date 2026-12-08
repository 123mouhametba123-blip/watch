// Mise à jour des balises SEO lors de l'ouverture d'une fiche produit.
const base = {
  titre: document.title,
  description:
    document.querySelector('meta[name="description"]')?.getAttribute('content') || '',
  image: document.querySelector('meta[property="og:image"]')?.getAttribute('content') || '',
}

function definirMeta(selection, attribut, valeur) {
  let balise = document.head.querySelector(selection)

  if (!balise) {
    const correspondance = selection.match(/^meta\[([\w:-]+)="([^"]+)"\]$/)
    if (!correspondance) return

    balise = document.createElement('meta')
    balise.setAttribute(correspondance[1], correspondance[2])
    document.head.appendChild(balise)
  }

  balise.setAttribute(attribut, valeur)
}

function definirBaliseJsonLd(id, donnees) {
  let script = document.getElementById(id)

  if (!script) {
    script = document.createElement('script')
    script.type = 'application/ld+json'
    script.id = id
    document.head.appendChild(script)
  }

  script.textContent = JSON.stringify(donnees)
}

export function definirSeoProduit(montre) {
  if (!montre) return

  const titre = `${montre.nom} — ${montre.marque} | Maison Aurum`
  const description =
    (montre.description || '').slice(0, 155) ||
    `Découvrez ${montre.nom} de la marque ${montre.marque} chez Maison Aurum.`

  document.title = titre
  definirMeta('meta[name="description"]', 'content', description)
  definirMeta('meta[property="og:title"]', 'content', titre)
  definirMeta('meta[property="og:description"]', 'content', description)
  definirMeta('meta[property="og:type"]', 'content', 'product')
  definirMeta('meta[name="twitter:title"]', 'content', titre)
  definirMeta('meta[name="twitter:description"]', 'content', description)

  if (montre.image) {
    definirMeta('meta[property="og:image"]', 'content', montre.image)
    definirMeta('meta[name="twitter:image"]', 'content', montre.image)
  }

  definirBaliseJsonLd('seo-produit', {
    '@context': 'https://schema.org',
    '@type': 'Product',
    name: montre.nom,
    description: montre.description,
    brand: { '@type': 'Brand', name: montre.marque },
    image: montre.images?.length ? montre.images : [montre.image],
    offers: {
      '@type': 'Offer',
      price: montre.prix_promo || montre.prix,
      priceCurrency: 'XOF',
      availability:
        montre.stock > 0
          ? 'https://schema.org/InStock'
          : 'https://schema.org/OutOfStock',
    },
  })
}

export function reinitialiserSeo() {
  document.title = base.titre
  definirMeta('meta[name="description"]', 'content', base.description)
  definirMeta('meta[property="og:title"]', 'content', base.titre)
  definirMeta('meta[property="og:description"]', 'content', base.description)
  definirMeta('meta[property="og:type"]', 'content', 'website')

  if (base.image) {
    definirMeta('meta[property="og:image"]', 'content', base.image)
  }

  document.getElementById('seo-produit')?.remove()
}
