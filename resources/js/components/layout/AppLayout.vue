<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-8">
            <router-link to="/" class="text-2xl font-bold text-blue-600">
              Eterna Blog
            </router-link>
            
            <div class="hidden md:flex space-x-4">
              <router-link
                to="/"
                class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-100"
              >
                Dashboard
              </router-link>
              <router-link
                to="/posts"
                class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-100"
              >
                Yazılar
              </router-link>
              <router-link
                v-if="authStore.isAdmin || authStore.isAuthor"
                to="/posts/create"
                class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-100"
              >
                Yeni Yazı
              </router-link>
              <router-link
                v-if="authStore.isAdmin"
                to="/categories"
                class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-100"
              >
                Kategoriler
              </router-link>
              <router-link
                v-if="authStore.isAdmin"
                to="/comments/pending"
                class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-100"
              >
                Bekleyen Yorumlar
              </router-link>
            </div>
          </div>

          <div class="flex items-center space-x-4">
            <span class="text-gray-700">
              {{ authStore.user?.first_name }} {{ authStore.user?.last_name }}
              <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                {{ authStore.user?.role }}
              </span>
            </span>
            <button
              @click="handleLogout"
              class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
            >
              Çıkış
            </button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

async function handleLogout() {
  await authStore.logout();
  router.push({ name: 'login' });
}
</script>

