import { createApp } from 'vue/dist/vue.esm-bundler'
import UserForm from './components/UserForm.vue'
import ToastPlugin from 'vue-toast-notification'
import 'vue-toast-notification/dist/theme-bootstrap.css'

const app = createApp({
  components: {
    UserForm,
  },
})

// notifications
app.use(ToastPlugin)

// mount in #app (in admin-layout)
app.mount('#app')
