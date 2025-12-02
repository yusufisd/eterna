<template>
  <div>
    <h1 class="text-3xl font-bold mb-8">Yazıyı Düzenle</h1>

    <div v-if="loadingPost" class="text-center py-12">Yükleniyor...</div>

    <form v-else @submit.prevent="handleSubmit" class="bg-white rounded-lg shadow p-6">
      <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Başlık</label>
        <input
          v-model="form.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Özet</label>
        <textarea
          v-model="form.excerpt"
          rows="2"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        ></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">İçerik</label>
        <textarea
          v-model="form.content"
          rows="10"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        ></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Kategoriler</label>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
          <label
            v-for="category in categories"
            :key="category.id"
            class="flex items-center space-x-2 cursor-pointer"
          >
            <input
              type="checkbox"
              :value="category.id"
              v-model="form.categories"
              class="rounded"
            >
            <span>{{ category.name }}</span>
          </label>
        </div>
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 text-sm font-bold mb-2">Durum</label>
        <select
          v-model="form.status"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="draft">Taslak</option>
          <option value="published">Yayınla</option>
        </select>
      </div>

      <div class="flex gap-4">
        <button
          type="submit"
          :disabled="loading"
          class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
        >
          {{ loading ? 'Kaydediliyor...' : 'Güncelle' }}
        </button>
        <router-link
          to="/posts"
          class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400"
        >
          İptal
        </router-link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import api from '@/services/api';

const router = useRouter();
const route = useRoute();

const form = ref({
  title: '',
  content: '',
  excerpt: '',
  status: 'draft',
  categories: []
});

const categories = ref([]);
const loading = ref(false);
const loadingPost = ref(true);

async function fetchPost() {
  try {
    const response = await api.get(`/posts/${route.params.id}`);
    const post = response.data;
    
    form.value = {
      title: post.title,
      content: post.content,
      excerpt: post.excerpt || '',
      status: post.status,
      categories: post.categories.map(c => c.id)
    };
  } catch (error) {
    console.error('Yazı yüklenemedi:', error);
    router.push({ name: 'posts.index' });
  } finally {
    loadingPost.value = false;
  }
}

async function handleSubmit() {
  loading.value = true;

  try {
    await api.put(`/posts/${route.params.id}`, form.value);
    router.push({ name: 'posts.index' });
  } catch (error) {
    alert('Yazı güncellenemedi');
  } finally {
    loading.value = false;
  }
}

onMounted(async () => {
  try {
    const [categoriesRes] = await Promise.all([
      api.get('/categories'),
      fetchPost()
    ]);
    categories.value = categoriesRes.data;
  } catch (error) {
    console.error('Veriler yüklenemedi:', error);
  }
});
</script>

