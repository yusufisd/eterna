<template>
  <div>
    <div v-if="loading" class="text-center py-12">Yükleniyor...</div>

    <div v-else>
      <div class="bg-white rounded-lg shadow p-8 mb-8">
        <h1 class="text-4xl font-bold mb-4">{{ post.title }}</h1>
        
        <div class="flex items-center gap-4 text-sm text-gray-600 mb-6">
          <span>{{ post.user?.first_name }} {{ post.user?.last_name }}</span>
          <span>•</span>
          <span>{{ new Date(post.created_at).toLocaleDateString('tr-TR') }}</span>
        </div>

        <div class="flex gap-2 mb-6">
          <span
            v-for="category in post.categories"
            :key="category.id"
            class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded"
          >
            {{ category.name }}
          </span>
        </div>

        <div class="prose max-w-none">
          {{ post.content }}
        </div>
      </div>

      <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Yorumlar ({{ comments.length }})</h2>

        <form @submit.prevent="addComment" class="mb-8">
          <textarea
            v-model="newComment"
            rows="3"
            placeholder="Yorumunuzu yazın..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          ></textarea>
          <button
            type="submit"
            :disabled="!newComment.trim() || submitting"
            class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
          >
            Yorum Yap
          </button>
        </form>

        <div class="space-y-4">
          <div
            v-for="comment in comments"
            :key="comment.id"
            class="border-b border-gray-200 pb-4"
          >
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <div class="font-semibold">
                  {{ comment.user?.first_name }} {{ comment.user?.last_name }}
                  <span
                    v-if="comment.status === 'pending'"
                    class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded"
                  >
                    Onay Bekliyor
                  </span>
                </div>
                <p class="text-gray-700 mt-2">{{ comment.content }}</p>
                <p class="text-sm text-gray-500 mt-1">
                  {{ new Date(comment.created_at).toLocaleDateString('tr-TR') }}
                </p>
              </div>
            </div>
          </div>
        </div>

        <div v-if="comments.length === 0" class="text-center text-gray-500 py-8">
          Henüz yorum yapılmamış. İlk yorumu siz yapın!
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/services/api';

const route = useRoute();

const post = ref({});
const comments = ref([]);
const loading = ref(true);
const newComment = ref('');
const submitting = ref(false);

async function fetchPost() {
  try {
    const response = await api.get(`/posts/${route.params.slug}`);
    post.value = response.data;
    await fetchComments();
  } catch (error) {
    console.error('Yazı yüklenemedi:', error);
  } finally {
    loading.value = false;
  }
}

async function fetchComments() {
  try {
    const response = await api.get(`/posts/${post.value.id}/comments`);
    comments.value = response.data;
  } catch (error) {
    console.error('Yorumlar yüklenemedi:', error);
  }
}

async function addComment() {
  if (!newComment.value.trim()) return;
  
  submitting.value = true;
  try {
    await api.post(`/posts/${post.value.id}/comments`, {
      content: newComment.value
    });
    newComment.value = '';
    await fetchComments();
  } catch (error) {
    alert('Yorum eklenemedi');
  } finally {
    submitting.value = false;
  }
}

onMounted(() => {
  fetchPost();
});
</script>

