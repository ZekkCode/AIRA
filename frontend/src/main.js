import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './style.css'

// Matikan auto-scroll native dari browser biar gak tabrakan sama animasi AOS
if ('scrollRestoration' in history) {
  history.scrollRestoration = 'manual'
}

const app = createApp(App)
app.use(router)
app.mount('#app')
