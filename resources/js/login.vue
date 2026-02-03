<script setup>
import { ref } from 'vue'
import api from './axios'
import { useRouter } from 'vue-router'

const email = ref('')
const password = ref('')
const router = useRouter()

const login = async () => {
  try {
    // panggil endpoint API login
    const res = await api.post('/login', {   // ini sudah mengarah ke /api/login karena baseURL di axios.js
      email: email.value,
      password: password.value
    })

    // simpan token dari response
    localStorage.setItem('token', res.data.token)

    // redirect ke halaman post (App.vue)
    router.push('/posts')
  } catch (err) {
    alert('Login gagal')
  }
}
</script>

<template>
  <div class="container mt-5">
    <h2>Login</h2>
    <input v-model="email" placeholder="Email" class="form-control mb-2" />
    <input v-model="password" type="password" placeholder="Password" class="form-control mb-2" />
    <button class="btn btn-primary" @click="login">Login</button>
  </div>
</template>
