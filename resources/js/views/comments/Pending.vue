<template>
  <div>
    <h1 class="text-3xl font-bold mb-8">Bekleyen Yorumlar</h1>

    <div v-if="loading" class="text-center py-12">Yükleniyor...</div>

    <div v-else-if="comments.length === 0" class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
      Bekleyen yorum bulunmuyor.
    </div>

    <div v-else class="space-y-4">
      <div
        v-for="comment in comments"
        :key="comment.id"
        class="bg-white rounded-lg shadow p-6"
      >
        <div class="flex justify-between items-start mb-4">
          <div>
            <h3 class="font-bold text-lg">
              {{ comment.user?.first_name }} {{ comment.user?.last_name }}
            </h3>
            <p class="text-sm text-gray-600">
              {{ comment.post?.title }}
            </p>
          </div>
          <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm rounded">
            Beklemede
          </span>
        </div>

        <p class="text-gray-700 mb-4">{{ comment.content }}</p>

        <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
          <span>{{ new Date(comment.created_at).toLocaleDateString('tr-TR') }}</span>
        </div>

        <div class="flex gap-2">
          <button
            @click="approveComment(comment.id)"
            :disabled="processing === comment.id"
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50"
          >
            Onayla
          </button>
          <button
            @click="rejectComment(comment.id)"
            :disabled="processing === comment.id"
            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50"
          >
            Reddet
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/services/api';

const comments = ref([]);
const loading = ref(true);
const processing = ref(null);

async function fetchComments() {
  loading.value = true;
  try {
    const response = await api.get('/comments/pending');
    comments.value = response.data.data || response.data;
  } catch (error) {
    console.error('Yorumlar yüklenemedi:', error);
  } finally {
    loading.value = false;
  }
}

async function approveComment(id) {
  processing.value = id;
  try {
    await api.patch(`/comments/${id}/approve`);
    comments.value = comments.value.filter(c => c.id !== id);
  } catch (error) {
    alert('Yorum onaylanamadı');
  } finally {
    processing.value = null;
  }
}

async function rejectComment(id) {
  processing.value = id;
  try {
    await api.patch(`/comments/${id}/reject`);
    comments.value = comments.value.filter(c => c.id !== id);
  } catch (error) {
    alert('Yorum reddedilemedi');
  } finally {
    processing.value = null;
  }
}

onMounted(() => {
  fetchComments();
});
</script>

