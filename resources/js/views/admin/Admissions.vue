<template>
    <h1>Admission Applications</h1>
    <p class="sub">Online admission applications submitted from the website.</p>

    <div class="panel">
        <div class="toolbar">
            <div style="display:flex; gap:8px; flex-wrap:wrap">
                <button v-for="f in filters" :key="f.value"
                        class="btn btn-sm" :class="statusFilter === f.value ? 'btn-primary' : 'btn-ghost'"
                        @click="statusFilter = f.value; load()">
                    {{ f.label }}
                </button>
            </div>
            <strong>{{ applications.length }} application(s)</strong>
        </div>

        <div v-if="loading" class="loading">Loading…</div>
        <div v-else-if="!applications.length" class="empty-state">No applications found.</div>
        <div v-else class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Applicant</th><th>Phone</th><th>Course</th>
                        <th>Applied</th><th>Status</th><th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="app in applications" :key="app.id">
                        <td>
                            <strong>{{ app.name }}</strong>
                            <br><small style="color:var(--muted)">
                                {{ [app.father_name, app.email, app.address].filter(Boolean).join(' · ') }}
                            </small>
                            <div v-if="app.message" style="font-size:13.5px; margin-top:4px">💬 {{ app.message }}</div>
                        </td>
                        <td><a :href="`tel:${app.phone}`">{{ app.phone }}</a></td>
                        <td>{{ app.course_name || '—' }}</td>
                        <td>{{ formatDate(app.created_at) }}</td>
                        <td><span class="badge" :class="statusClass(app.status)">{{ app.status }}</span></td>
                        <td style="text-align:right; white-space:nowrap">
                            <button v-if="app.status !== 'approved'" class="btn btn-ghost btn-sm"
                                    @click="setStatus(app, 'approved')">Approve</button>
                            <button v-if="app.status !== 'rejected'" class="btn btn-ghost btn-sm"
                                    @click="setStatus(app, 'rejected')">Reject</button>
                            <button class="btn btn-danger btn-sm" @click="remove(app)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api, { errorMessage } from '../../api';
import { showToast } from '../../store';

const applications = ref([]);
const loading = ref(true);
const statusFilter = ref('');
const filters = [
    { label: 'All', value: '' },
    { label: 'Pending', value: 'pending' },
    { label: 'Approved', value: 'approved' },
    { label: 'Rejected', value: 'rejected' },
];

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/admissions', {
            params: statusFilter.value ? { status: statusFilter.value } : {},
        });
        applications.value = data.data;
    } catch (e) { /* keep empty */ }
    loading.value = false;
}

async function setStatus(app, status) {
    try {
        await api.put(`/admin/admissions/${app.id}`, { status });
        app.status = status;
        showToast(`Application ${status}.`);
    } catch (e) {
        alert(errorMessage(e));
    }
}

async function remove(app) {
    if (!confirm(`Delete application of "${app.name}"?`)) return;
    try {
        await api.delete(`/admin/admissions/${app.id}`);
        showToast('Application deleted.');
        await load();
    } catch (e) {
        alert(errorMessage(e));
    }
}

function statusClass(status) {
    return { pending: 'badge-amber', approved: 'badge-green', rejected: 'badge-red' }[status] || 'badge-grey';
}
function formatDate(date) {
    return date ? new Date(date).toLocaleDateString('en-GB') : '—';
}

onMounted(load);
</script>
