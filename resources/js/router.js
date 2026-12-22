import { createRouter, createWebHistory } from 'vue-router';
import { isAdminLoggedIn } from './store';

// Route-level code splitting: each page loads only when visited.
const routes = [
    // Public pages
    { path: '/', name: 'home', component: () => import('./views/Home.vue') },
    { path: '/about', name: 'about', component: () => import('./views/About.vue') },
    { path: '/courses', name: 'courses', component: () => import('./views/Courses.vue') },
    { path: '/courses/:slug', name: 'course', component: () => import('./views/CourseDetail.vue') },
    { path: '/regional-center', name: 'regional-center', component: () => import('./views/RegionalCenter.vue') },
    { path: '/result', name: 'result', component: () => import('./views/Result.vue') },
    { path: '/admission', name: 'admission', component: () => import('./views/Admission.vue') },
    { path: '/notices', name: 'notices', component: () => import('./views/Notices.vue') },
    { path: '/notices/:slug', name: 'notice', component: () => import('./views/NoticeDetail.vue') },
    { path: '/contact', name: 'contact', component: () => import('./views/Contact.vue') },

    // Admin
    { path: '/admin/login', name: 'admin-login', component: () => import('./views/admin/Login.vue') },
    {
        path: '/admin',
        component: () => import('./views/admin/AdminLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'admin-dashboard', component: () => import('./views/admin/Dashboard.vue') },
            { path: 'settings', name: 'admin-settings', component: () => import('./views/admin/Settings.vue') },
            { path: 'courses', name: 'admin-courses', component: () => import('./views/admin/Courses.vue') },
            { path: 'regional-centers', name: 'admin-regional-centers', component: () => import('./views/admin/RegionalCenters.vue') },
            { path: 'notices', name: 'admin-notices', component: () => import('./views/admin/Notices.vue') },
            { path: 'results', name: 'admin-results', component: () => import('./views/admin/Results.vue') },
            { path: 'admissions', name: 'admin-admissions', component: () => import('./views/admin/Admissions.vue') },
        ],
    },

    { path: '/:pathMatch(.*)*', name: 'not-found', component: () => import('./views/NotFound.vue') },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior: () => ({ top: 0 }),
});

router.beforeEach((to) => {
    if (to.meta.requiresAuth && !isAdminLoggedIn()) {
        return { name: 'admin-login' };
    }
    if (to.name === 'admin-login' && isAdminLoggedIn()) {
        return { name: 'admin-dashboard' };
    }
});

export default router;
