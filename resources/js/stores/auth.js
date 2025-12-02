import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '@/services/api';

export const useAuthStore = defineStore('auth', () => {
    const user = ref(JSON.parse(localStorage.getItem('user') || 'null'));
    const token = ref(localStorage.getItem('token'));
    
    const isAuthenticated = computed(() => !!token.value);
    const isAdmin = computed(() => user.value?.role === 'admin');
    const isAuthor = computed(() => user.value?.role === 'author');
    
    async function login(credentials) {
        const response = await api.post('/login', credentials);
        token.value = response.data.token;
        user.value = response.data.user;
        
        localStorage.setItem('token', token.value);
        localStorage.setItem('user', JSON.stringify(user.value));
    }
    
    async function register(data) {
        const response = await api.post('/register', data);
        token.value = response.data.token;
        user.value = response.data.user;
        
        localStorage.setItem('token', token.value);
        localStorage.setItem('user', JSON.stringify(user.value));
    }
    
    async function logout() {
        await api.post('/logout');
        token.value = null;
        user.value = null;
        
        localStorage.removeItem('token');
        localStorage.removeItem('user');
    }
    
    async function fetchUser() {
        if (!token.value) return;
        const response = await api.get('/user');
        user.value = response.data;
        localStorage.setItem('user', JSON.stringify(user.value));
    }
    
    return {
        user,
        token,
        isAuthenticated,
        isAdmin,
        isAuthor,
        login,
        register,
        logout,
        fetchUser
    };
});

