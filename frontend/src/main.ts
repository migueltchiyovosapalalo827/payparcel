import { createPinia } from 'pinia'
import { createApp } from 'vue'
import { registerSW } from 'virtual:pwa-register'
import App from './App.vue'
import { setUnauthorizedHandler } from './api/client'
import router from './router'
import { useAuthStore } from './stores/auth'
import './style.css'

registerSW({ immediate: true })

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

const auth = useAuthStore()
setUnauthorizedHandler(() => {
  auth.clearSession()
  const returnUrl = router.currentRoute.value.fullPath
  if (router.currentRoute.value.name !== 'login') {
    void router.push({ name: 'login', query: { returnUrl } })
  }
})

app.mount('#app')
