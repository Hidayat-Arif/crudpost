<template>
  <div class="container py-5">
    <h2 class="text-center mb-4">Post Page</h2>

    <!-- FORM -->
    <div class="card mb-4">
      <div class="card-body">
        <input
          class="form-control mb-2"
          v-model="title"
          placeholder="Judul"
        />

        <textarea
          class="form-control mb-2"
          v-model="content"
          placeholder="Isi post"
        ></textarea>

        <input
          type="file"
          class="form-control mb-3"
          ref="fileInput"
          @change="handleImage"
        />

        <button class="btn btn-primary" @click="storePost">
          Simpan
        </button>
      </div>
    </div>

    <!-- LIST POSTS -->
    <div class="row g-3">
      <div class="col-md-4" v-for="post in posts" :key="post.id">
        <div class="card h-100">
          <img
            v-if="post.image"
            :src="`/storage/${post.image}`"
            class="card-img-top"
            style="height:200px;object-fit:cover"
          />
          <div class="card-body">
            <h5>{{ post.title }}</h5>
            <p>{{ post.content }}</p>
          </div>
          <div class="card-footer text-end">
            <button
              class="btn btn-sm btn-danger"
              @click="deletePost(post.id)"
            >
              Hapus
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { ref, onMounted } from 'vue'
import api from './axios'

const router = useRouter()

const posts = ref([])
const title = ref('')
const content = ref('')
const image = ref(null)
const fileInput = ref(null)

// GET POSTS
const getPosts = async () => {
  const res = await api.get('/posts')
  posts.value = res.data
}

// HANDLE FILE
const handleImage = (e) => {
  image.value = e.target.files[0]
}

// STORE POST
const storePost = async () => {
  if (!title.value || !content.value) return alert('Lengkapi data')

  const formData = new FormData()
  formData.append('title', title.value)
  formData.append('content', content.value)
  if (image.value) formData.append('image', image.value)

  await api.post('/posts', formData)

  title.value = ''
  content.value = ''
  image.value = null
  if (fileInput.value) fileInput.value.value = ''
  getPosts()
}

// DELETE POST
const deletePost = async (id) => {
  if (!confirm('Hapus post?')) return
  await api.delete(`/posts/${id}`)
  getPosts()
}

// AUTH CHECK
onMounted(() => {
  if (!localStorage.getItem('token')) {
    router.push('/login')
    return
  }
  getPosts()
})
</script>
