// Petites notifications éphémères (ajout panier, favoris, erreurs…).
import { reactive } from 'vue'

export const toasts = reactive([])

let compteur = 0

export function notifier(message, type = 'info', duree = 3600) {
  const id = ++compteur
  toasts.push({ id, message, type })

  if (duree > 0) {
    setTimeout(() => retirerToast(id), duree)
  }

  return id
}

export function retirerToast(id) {
  const index = toasts.findIndex((toast) => toast.id === id)
  if (index !== -1) {
    toasts.splice(index, 1)
  }
}
