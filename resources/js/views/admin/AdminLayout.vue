<template>
    <div class="admin-shell">
        <aside class="admin-side">
            <div class="brand-name">{{ s.institute_name || 'Institute' }}<br>
                <span style="font-weight:500; font-size:12.5px; opacity:.75">Admin Panel</span>
            </div>
            <router-link to="/admin">📊 Dashboard</router-link>
            <router-link to="/admin/settings">⚙️ Site Settings</router-link>
            <router-link to="/admin/courses">🎓 Courses</router-link>
            <router-link to="/admin/regional-centers">🏢 Regional Centers</router-link>
            <router-link to="/admin/notices">📢 Notices</router-link>
            <router-link to="/admin/results">🏆 Student Results</router-link>
            <router-link to="/admin/admissions">📝 Admission Applications</router-link>
            <div class="spacer"></div>
            <router-link to="/">🌐 View Website</router-link>
            <a href="#" @click.prevent="logout">🚪 Logout</a>
        </aside>
        <main class="admin-main">
            <router-view />
        </main>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import api from '../../api';
import { store } from '../../store';

const router = useRouter();
const s = computed(() => store.settings);

async function logout() {
    try { await api.post('/admin/logout'); } catch (e) { /* token already gone */ }
    localStorage.removeItem('admin_token');
    router.push({ name: 'admin-login' });
}
</script>
