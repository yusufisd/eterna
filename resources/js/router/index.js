import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: () => import('@/views/auth/Login.vue'),
        meta: { guest: true }
    },
    {
        path: '/register',
        name: 'register',
        component: () => import('@/views/auth/Register.vue'),
        meta: { guest: true }
    },
    {
        path: '/',
        component: () => import('@/components/layout/AppLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'dashboard',
                component: () => import('@/views/dashboard/Index.vue')
            },
            {
                path: 'posts',
                name: 'posts.index',
                component: () => import('@/views/posts/Index.vue')
            },
            {
                path: 'posts/create',
                name: 'posts.create',
                component: () => import('@/views/posts/Create.vue'),
                meta: { roles: ['admin', 'author'] }
            },
            {
                path: 'posts/:slug',
                name: 'posts.show',
                component: () => import('@/views/posts/Show.vue')
            },
            {
                path: 'posts/:id/edit',
                name: 'posts.edit',
                component: () => import('@/views/posts/Edit.vue'),
                meta: { roles: ['admin', 'author'] }
            },
            {
                path: 'categories',
                name: 'categories.index',
                component: () => import('@/views/categories/Index.vue'),
                meta: { roles: ['admin'] }
            },
            {
                path: 'comments/pending',
                name: 'comments.pending',
                component: () => import('@/views/comments/Pending.vue'),
                meta: { roles: ['admin'] }
            }
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    const authStore = useAuthStore();
    
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next({ name: 'login' });
    } else if (to.meta.guest && authStore.isAuthenticated) {
        next({ name: 'dashboard' });
    } else if (to.meta.roles && !to.meta.roles.includes(authStore.user?.role)) {
        next({ name: 'dashboard' });
    } else {
        next();
    }
});

export default router;

