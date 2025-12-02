<template>
  <div>
    <h1 class="text-3xl font-bold mb-8">Yeni Yazı Oluştur</h1>

    <form @submit.prevent="handleSubmit" class="bg-white rounded-lg shadow p-6">
      <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Başlık</label>
        <input
          v-model="form.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
        <p v-if="errors.title" class="text-red-500 text-sm mt-1">{{ errors.title[0] }}</p>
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
        <p v-if="errors.content" class="text-red-500 text-sm mt-1">{{ errors.content[0] }}</p>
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
          {{ loading ? 'Kaydediliyor...' : 'Kaydet' }}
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
import { useRouter } from 'vue-router';
import api from '@/services/api';

const router = useRouter();

const form = ref({
  title: '',
  content: '',
  excerpt: '',
  status: 'draft',
  categories: []
});

const categories = ref([]);
const errors = ref({});
const loading = ref(false);

async function handleSubmit() {
  errors.value = {};
  loading.value = true;

  try {
    await api.post('/posts', form.value);
    router.push({ name: 'posts.index' });
  } catch (error) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    }
  } finally {
    loading.value = false;
  }
}

onMounted(async () => {
  try {
    const response = await api.get('/categories');
    categories.value = response.data;
  } catch (error) {
    console.error('Kategoriler yüklenemedi:', error);
  }
});
</script>

