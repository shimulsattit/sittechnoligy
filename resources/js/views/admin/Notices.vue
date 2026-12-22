<template>
    <h1>Notices</h1>
    <p class="sub">Publish notices on the website notice board.</p>

    <div class="panel">
        <div class="toolbar">
            <strong>{{ notices.length }} notice(s)</strong>
            <button class="btn btn-primary btn-sm" @click="openForm()">+ Add Notice</button>
        </div>
        <div v-if="loading" class="loading">Loading…</div>
        <div v-else-if="!notices.length" class="empty-state">No notices yet.</div>
        <div v-else class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Title</th><th>Date</th><th>Status</th><th style="text-align:right">Actions</th></tr>
                </thead>
                <tbody>
                    <tr v-for="notice in notices" :key="notice.id">
                        <td><strong>{{ notice.title }}</strong></td>
                        <td>{{ formatDate(notice.notice_date) }}</td>
                        <td>
                            <span class="badge" :class="notice.status ? 'badge-green' : 'badge-grey'">
                                {{ notice.status ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td style="text-align:right; white-space:nowrap">
                            <button class="btn btn-ghost btn-sm" @click="openForm(notice)">Edit</button>
                            <button class="btn btn-danger btn-sm" @click="remove(notice)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div v-if="showForm" class="modal-backdrop" @click.self="showForm = false">
        <div class="modal">
            <h2>{{ form.id ? 'Edit Notice' : 'Add Notice' }}</h2>
            <div v-if="error" class="alert alert-error">{{ error }}</div>
            <form @submit.prevent="save">
                <div class="form-grid">
                    <div class="field full">
                        <label>Notice Title *</label>
                        <input v-model.trim="form.title" required>
                    </div>
                    <div class="field full">
                        <label>Notice Details</label>
                        <textarea v-model.trim="form.body" rows="6"></textarea>
                    </div>
                    <div class="field">
                        <label>Date</label>
                        <input v-model="form.notice_date" type="date">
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
                    <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Saving…' : 'Save Notice' }}</button>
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

const notices = ref([]);
const loading = ref(true);
const showForm = ref(false);
const saving = ref(false);
const error = ref('');

const form = reactive({ id: null, title: '', body: '', notice_date: '', status: true });

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/notices');
        notices.value = data.data;
    } catch (e) { /* keep empty */ }
    loading.value = false;
}

function openForm(notice = null) {
    error.value = '';
    Object.assign(form, notice
        ? { ...notice, notice_date: notice.notice_date || '' }
        : { id: null, title: '', body: '', notice_date: new Date().toISOString().slice(0, 10), status: true });
    showForm.value = true;
}

async function save() {
    saving.value = true;
    error.value = '';
    try {
        const payload = { ...form, status: form.status ? 1 : 0 };
        if (form.id) {
            await api.put(`/admin/notices/${form.id}`, payload);
            showToast('Notice updated.');
        } else {
            await api.post('/admin/notices', payload);
            showToast('Notice published.');
        }
        showForm.value = false;
        await load();
    } catch (e) {
        error.value = errorMessage(e);
    }
    saving.value = false;
}

async function remove(notice) {
    if (!confirm(`Delete notice "${notice.title}"?`)) return;
    try {
        await api.delete(`/admin/notices/${notice.id}`);
        showToast('Notice deleted.');
        await load();
    } catch (e) {
        alert(errorMessage(e));
    }
}

function formatDate(date) {
    return date ? new Date(date).toLocaleDateString('en-GB') : '—';
}

onMounted(load);
</script>
