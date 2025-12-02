<template>
  <div>
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold">Blog Yazıları</h1>
      <router-link
        v-if="authStore.isAdmin || authStore.isAuthor"
        to="/posts/create"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
      >
        Yeni Yazı
      </router-link>
    </div>

    <div class="mb-6 flex gap-4">
      <input
        v-model="search"
        @input="fetchPosts"
        type="text"
        placeholder="Ara..."
        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
      <select
        v-model="statusFilter"
        @change="fetchPosts"
        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
        <option value="">Tüm Durumlar</option>
        <option value="published">Yayında</option>
        <option value="draft">Taslak</option>
      </select>
    </div>

    <div v-if="loading" class="text-center py-12">Yükleniyor...</div>

    <div v-else class="grid grid-cols-1 gap-6">
      <div
        v-for="post in posts"
        :key="post.id"
        class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
      >
        <div class="flex justify-between items-start">
          <div class="flex-1">
            <router-link
              :to="`/posts/${post.slug}`"
              class="text-xl font-bold hover:text-blue-600"
            >
              {{ post.title }}
            </router-link>
            <p class="text-gray-600 mt-2">{{ post.excerpt }}</p>
            <div class="flex gap-2 mt-3">
              <span
                v-for="category in post.categories"
                :key="category.id"
                class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded"
              >
                {{ category.name }}
              </span>
            </div>
            <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
              <span>{{ post.user?.first_name }} {{ post.user?.last_name }}</span>
              <span>{{ new Date(post.created_at).toLocaleDateString('tr-TR') }}</span>
              <span
                class="px-2 py-1 rounded text-xs"
                :class="post.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
              >
                {{ post.status === 'published' ? 'Yayında' : 'Taslak' }}
              </span>
            </div>
          </div>
          <div class="flex gap-2 ml-4">
            <router-link
              v-if="canEdit(post)"
              :to="`/posts/${post.id}/edit`"
              class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
            >
              Düzenle
            </router-link>
            <button
              v-if="canDelete(post)"
              @click="deletePost(post.id)"
              class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700"
            >
              Sil
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="!loading && posts.length === 0" class="text-center py-12 text-gray-500">
      Henüz yazı bulunmuyor.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import api from '@/services/api';

const authStore = useAuthStore();
const posts = ref([]);
const loading = ref(true);
const search = ref('');
const statusFilter = ref('');

async function fetchPosts() {
  loading.value = true;
  try {
    const params = {};
    if (search.value) params.search = search.value;
    if (statusFilter.value) params.status = statusFilter.value;
    
    const response = await api.get('/posts', { params });
    posts.value = response.data.data || response.data;
  } catch (error) {
    console.error('Yazılar yüklenemedi:', error);
  } finally {
    loading.value = false;
  }
}

function canEdit(post) {
  return authStore.isAdmin || post.user_id === authStore.user?.id;
}

function canDelete(post) {
  return authStore.isAdmin || post.user_id === authStore.user?.id;
}

async function deletePost(id) {
  if (!confirm('Bu yazıyı silmek istediğinizden emin misiniz?')) return;
  
  try {
    await api.delete(`/posts/${id}`);
    await fetchPosts();
  } catch (error) {
    alert('Yazı silinemedi');
  }
}

onMounted(() => {
  fetchPosts();
});
</script>

