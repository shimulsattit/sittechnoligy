<template>
    <h1>Regional Centers</h1>
    <p class="sub">Manage the regional centers shown on the website Regional Center page.</p>

    <div class="panel">
        <div class="toolbar">
            <strong>{{ centers.length }} center(s)</strong>
            <button class="btn btn-primary btn-sm" @click="openForm()">+ Add Center</button>
        </div>
        <div v-if="loading" class="loading">Loading…</div>
        <div v-else-if="!centers.length" class="empty-state">No regional centers yet.</div>
        <div v-else class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>RC Director Name</th><th>RC Name</th><th>Address</th>
                        <th>RC No</th><th>Order</th><th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="center in centers" :key="center.id">
                        <td>{{ center.director_name || '—' }}</td>
                        <td><strong>{{ center.name }}</strong></td>
                        <td>{{ center.address || '—' }}</td>
                        <td>{{ center.rc_no || '—' }}</td>
                        <td>{{ center.sort_order }}</td>
                        <td>
                            <span class="badge" :class="center.status ? 'badge-green' : 'badge-grey'">
                                {{ center.status ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td style="text-align:right; white-space:nowrap">
                            <button class="btn btn-ghost btn-sm" @click="openForm(center)">Edit</button>
                            <button class="btn btn-danger btn-sm" @click="remove(center)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div v-if="showForm" class="modal-backdrop" @click.self="showForm = false">
        <div class="modal">
            <h2>{{ form.id ? 'Edit Regional Center' : 'Add Regional Center' }}</h2>
            <div v-if="error" class="alert alert-error">{{ error }}</div>
            <form @submit.prevent="save">
                <div class="form-grid">
                    <div class="field">
                        <label>RC Director Name</label>
                        <input v-model.trim="form.director_name">
                    </div>
                    <div class="field">
                        <label>RC Name *</label>
                        <input v-model.trim="form.name" required>
                    </div>
                    <div class="field full">
                        <label>Address</label>
                        <input v-model.trim="form.address">
                    </div>
                    <div class="field">
                        <label>RC No</label>
                        <input v-model.trim="form.rc_no" placeholder="e.g. SIT-01">
                    </div>
                    <div class="field">
                        <label>Sort Order</label>
                        <input v-model.number="form.sort_order" type="number" min="0">
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <select v-model="form.status">
                            <option :value="true">Published</option>
                            <option :value="false">Hidden</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex; gap:10px; margin-top:22px">
                    <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Saving…' : 'Save Center' }}</button>
                    <button type="button" class="btn btn-ghost" @click="showForm = false">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import api, { errorMessage } from '../../api';
import { showToast } from '../../store';

const centers = ref([]);
const loading = ref(true);
const showForm = ref(false);
const saving = ref(false);
const error = ref('');

const form = reactive({
    id: null, director_name: '', name: '', address: '',
    rc_no: '', sort_order: 0, status: true,
});

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/regional-centers');
        centers.value = data.data;
    } catch (e) { /* keep empty */ }
    loading.value = false;
}

function openForm(center = null) {
    error.value = '';
    Object.assign(form, center
        ? { ...center }
        : {
            id: null, director_name: '', name: '', address: '',
            rc_no: '', sort_order: centers.value.length + 1, status: true,
        });
    showForm.value = true;
}

async function save() {
    saving.value = true;
    error.value = '';
    try {
        const payload = { ...form, status: form.status ? 1 : 0 };
        if (form.id) {
            await api.put(`/admin/regional-centers/${form.id}`, payload);
            showToast('Regional center updated.');
        } else {
            await api.post('/admin/regional-centers', payload);
            showToast('Regional center added.');
        }
        showForm.value = false;
        await load();
    } catch (e) {
        error.value = errorMessage(e);
    }
    saving.value = false;
}

async function remove(center) {
    if (!confirm(`Delete regional center "${center.name}"?`)) return;
    try {
        await api.delete(`/admin/regional-centers/${center.id}`);
        showToast('Regional center deleted.');
        await load();
    } catch (e) {
        alert(errorMessage(e));
    }
}

onMounted(load);
</script>
