// Mesure d'audience minimale : alimente le dataLayer (GTM/GA) et Plausible
// s'ils sont présents, sans dépendance externe obligatoire.
export function track(evenement, donnees = {}) {
  try {
    window.dataLayer = window.dataLayer || []
    window.dataLayer.push({ event: evenement, ...donnees })
  } catch {
    /* dataLayer indisponible */
  }

  if (typeof window.plausible === 'function') {
    try {
      window.plausible(evenement, { props: donnees })
    } catch {
      /* Plausible indisponible */
    }
  }
}
