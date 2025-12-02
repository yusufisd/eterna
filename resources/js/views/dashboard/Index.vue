<template>
  <div>
    <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Toplam Yazı</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ stats.posts }}</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Toplam Kategori</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ stats.categories }}</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Toplam Yorum</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ stats.comments }}</p>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-bold mb-4">Hoş Geldiniz!</h2>
      <p class="text-gray-600">
        Eterna Blog Yönetim Paneline hoş geldiniz. Menüden ilgili bölüme giderek işlemlerinizi yapabilirsiniz.
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/services/api';

const stats = ref({
  posts: 0,
  categories: 0,
  comments: 0
});

onMounted(async () => {
  try {
    const [postsRes, categoriesRes] = await Promise.all([
      api.get('/posts'),
      api.get('/categories')
    ]);
    
    stats.value.posts = postsRes.data.total || postsRes.data.length;
    stats.value.categories = categoriesRes.data.length;
  } catch (error) {
    console.error('İstatistikler yüklenemedi:', error);
  }
});
</script>

