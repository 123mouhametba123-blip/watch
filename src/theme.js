// Gestion du thème clair / sombre, mémorisé dans le navigateur.
import { ref, watch } from 'vue'

const actuel = document.documentElement.getAttribute('data-theme')

export const sombre = ref(actuel === 'dark')

watch(sombre, (valeur) => {
  const theme = valeur ? 'dark' : 'light'
  document.documentElement.setAttribute('data-theme', theme)
  try {
    localStorage.setItem('theme-montres', valeur ? 'sombre' : 'clair')
  } catch (e) {
    /* stockage indisponible : on ignore */
  }
})

export function basculerTheme() {
  sombre.value = !sombre.value
}
