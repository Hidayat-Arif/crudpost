import { createApp } from 'vue'
import router from './router'
import 'bootstrap/dist/css/bootstrap.min.css'

import Main from './main.vue'

createApp(Main)
  .use(router)
  .mount('#app')
