<template>
  <div>
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold">Kategoriler</h1>
      <button
        @click="showCreateModal = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
      >
        Yeni Kategori
      </button>
    </div>

    <div v-if="loading" class="text-center py-12">Yükleniyor...</div>

    <div v-else class="bg-white rounded-lg shadow overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
              Kategori Adı
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
              Açıklama
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
              Yazı Sayısı
            </th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
              İşlemler
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="category in categories" :key="category.id">
            <td class="px-6 py-4 whitespace-nowrap font-medium">
              {{ category.name }}
            </td>
            <td class="px-6 py-4 text-gray-600">
              {{ category.description }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              {{ category.posts_count || 0 }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
              <button
                @click="editCategory(category)"
                class="text-blue-600 hover:text-blue-900"
              >
                Düzenle
              </button>
              <button
                @click="deleteCategory(category.id)"
                class="text-red-600 hover:text-red-900"
              >
                Sil
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div
      v-if="showCreateModal || showEditModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click.self="closeModals"
    >
      <div class="bg-white rounded-lg p-8 max-w-md w-full">
        <h2 class="text-2xl font-bold mb-4">
          {{ showEditModal ? 'Kategori Düzenle' : 'Yeni Kategori' }}
        </h2>
        
        <form @submit.prevent="handleSubmit">
          <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori Adı</label>
            <input
              v-model="form.name"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
          </div>

          <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Açıklama</label>
            <textarea
              v-model="form.description"
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            ></textarea>
          </div>

          <div class="flex gap-4">
            <button
              type="submit"
              :disabled="submitting"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
            >
              {{ submitting ? 'Kaydediliyor...' : 'Kaydet' }}
            </button>
            <button
              type="button"
              @click="closeModals"
              class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400"
            >
              İptal
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/services/api';

const categories = ref([]);
const loading = ref(true);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const submitting = ref(false);
const editingId = ref(null);

const form = ref({
  name: '',
  description: ''
});

async function fetchCategories() {
  loading.value = true;
  try {
    const response = await api.get('/categories');
    categories.value = response.data;
  } catch (error) {
    console.error('Kategoriler yüklenemedi:', error);
  } finally {
    loading.value = false;
  }
}

function editCategory(category) {
  form.value = {
    name: category.name,
    description: category.description || ''
  };
  editingId.value = category.id;
  showEditModal.value = true;
}

async function handleSubmit() {
  submitting.value = true;
  try {
    if (showEditModal.value) {
      await api.put(`/categories/${editingId.value}`, form.value);
    } else {
      await api.post('/categories', form.value);
    }
    closeModals();
    await fetchCategories();
  } catch (error) {
    alert('İşlem başarısız');
  } finally {
    submitting.value = false;
  }
}

async function deleteCategory(id) {
  if (!confirm('Bu kategoriyi silmek istediğinizden emin misiniz?')) return;
  
  try {
    await api.delete(`/categories/${id}`);
    await fetchCategories();
  } catch (error) {
    alert('Kategori silinemedi');
  }
}

function closeModals() {
  showCreateModal.value = false;
  showEditModal.value = false;
  editingId.value = null;
  form.value = { name: '', description: '' };
}

onMounted(() => {
  fetchCategories();
});
</script>

