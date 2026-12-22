<template>
    <h1>Dashboard</h1>
    <p class="sub">Welcome to the {{ s.institute_name }} website admin panel.</p>

    <div v-if="loading" class="loading">Loading…</div>
    <template v-else>
        <div class="stat-grid">
            <div class="stat-card"><div class="num">{{ stats.courses }}</div><div class="lbl">Courses</div></div>
            <div class="stat-card"><div class="num">{{ stats.notices }}</div><div class="lbl">Notices</div></div>
            <div class="stat-card"><div class="num">{{ stats.results }}</div><div class="lbl">Student Results</div></div>
            <div class="stat-card">
                <div class="num">{{ stats.admissions }}</div>
                <div class="lbl">Admission Applications
                    <span v-if="stats.pending_admissions" class="badge badge-amber">
                        {{ stats.pending_admissions }} pending
                    </span>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Recent Admission Applications</h2>
            <div v-if="!stats.recent_admissions?.length" class="empty-state">No applications yet.</div>
            <div v-else class="table-wrap">
                <table class="data">
                    <thead><tr><th>Name</th><th>Phone</th><th>Course</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        <tr v-for="a in stats.recent_admissions" :key="a.id">
                            <td><strong>{{ a.name }}</strong></td>
                            <td>{{ a.phone }}</td>
                            <td>{{ a.course_name || '—' }}</td>
                            <td><span class="badge" :class="statusClass(a.status)">{{ a.status }}</span></td>
                            <td>{{ formatDate(a.created_at) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <router-link to="/admin/admissions" class="btn btn-ghost btn-sm" style="margin-top:16px">
                View All Applications →
            </router-link>
        </div>

        <div class="panel">
            <h2>Quick Actions</h2>
            <div style="display:flex; gap:10px; flex-wrap:wrap">
                <router-link to="/admin/results" class="btn btn-primary btn-sm">🏆 Import Results (CSV)</router-link>
                <router-link to="/admin/courses" class="btn btn-ghost btn-sm">🎓 Manage Courses</router-link>
                <router-link to="/admin/notices" class="btn btn-ghost btn-sm">📢 Add Notice</router-link>
                <router-link to="/admin/settings" class="btn btn-ghost btn-sm">⚙️ Site Settings</router-link>
            </div>
        </div>
    </template>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api from '../../api';
import { store } from '../../store';

const s = computed(() => store.settings);
const stats = ref({});
const loading = ref(true);

function statusClass(status) {
    return { pending: 'badge-amber', approved: 'badge-green', rejected: 'badge-red' }[status] || 'badge-grey';
}
function formatDate(date) {
    return date ? new Date(date).toLocaleDateString('en-GB') : '';
}

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/dashboard');
        stats.value = data.data;
    } catch (e) { /* stats stay empty */ }
    loading.value = false;
});
</script>
