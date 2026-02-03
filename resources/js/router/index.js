import { createRouter, createWebHistory } from 'vue-router'
import Login from '../login.vue'
import Posts from '../app.vue'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: Login },
  { path: '/posts', component: Posts }
]

export default createRouter({
  history: createWebHistory(),
  routes
})
