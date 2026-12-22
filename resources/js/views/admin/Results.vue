<template>
    <h1>Student Results</h1>
    <p class="sub">Students search these results on the website by registration number or roll number.</p>

    <!-- CSV import -->
    <div class="panel">
        <h2>📥 Import Results from CSV</h2>
        <p style="color:var(--muted); font-size:14.5px; margin-bottom:16px">
            Download the sample template, fill it in Excel, then upload it here.
            Rows with an existing registration number will be updated, new rows will be added.
        </p>
        <div v-if="importError" class="alert alert-error">{{ importError }}</div>
        <div v-if="importResult" class="alert alert-success">
            ✅ {{ importResult.message }}
            <ul v-if="importResult.errors?.length" style="margin-top:8px; padding-left:18px">
                <li v-for="(err, i) in importResult.errors.slice(0, 10)" :key="i">{{ err }}</li>
            </ul>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center">
            <button class="btn btn-ghost btn-sm" @click="downloadTemplate">⬇️ Download Sample CSV</button>
            <input type="file" accept=".csv,text/csv" @change="onCsv" ref="csvInput">
            <button class="btn btn-primary btn-sm" :disabled="!csvFile || importing" @click="importCsv">
                {{ importing ? 'Importing…' : 'Import CSV' }}
            </button>
        </div>
    </div>

    <!-- Results list -->
    <div class="panel">
        <div class="toolbar">
            <input class="search-input" v-model.trim="search" placeholder="Search by registration, roll or name…"
                   @input="debouncedLoad">
            <button class="btn btn-primary btn-sm" @click="openForm()">+ Add Result</button>
        </div>
        <div v-if="loading" class="loading">Loading…</div>
        <div v-else-if="!results.length" class="empty-state">No results found.</div>
        <div v-else class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Registration</th><th>Roll</th><th>Student Name</th>
                        <th>Course</th><th>CGPA</th><th>Year</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="result in results" :key="result.id">
                        <td><strong>{{ result.registration_number }}</strong></td>
                        <td>{{ result.roll_no || '—' }}</td>
                        <td>{{ result.student_name }}</td>
                        <td>{{ result.subject || '—' }}</td>
                        <td><strong>{{ result.cgpa || '—' }}</strong></td>
                        <td>{{ result.passing_year || '—' }}</td>
                        <td style="text-align:right; white-space:nowrap">
                            <button class="btn btn-ghost btn-sm" @click="openForm(result)">Edit</button>
                            <button class="btn btn-danger btn-sm" @click="remove(result)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p v-if="total" style="color:var(--muted); font-size:13.5px; margin-top:14px">
            Showing {{ results.length }} of {{ total }} result(s).
        </p>
    </div>

    <!-- Add / edit modal -->
    <div v-if="showForm" class="modal-backdrop" @click.self="showForm = false">
        <div class="modal">
            <h2>{{ form.id ? 'Edit Result' : 'Add Result' }}</h2>
            <div v-if="error" class="alert alert-error">{{ error }}</div>
            <form @submit.prevent="save">
                <div class="form-grid">
                    <div class="field">
                        <label>Registration Number *</label>
                        <input v-model.trim="form.registration_number" required>
                    </div>
                    <div class="field">
                        <label>Roll Number</label>
                        <input v-model.trim="form.roll_no">
                    </div>
                    <div class="field full">
                        <label>Student Name *</label>
                        <input v-model.trim="form.student_name" required>
                    </div>
                    <div class="field">
                        <label>Father's Name</label>
                        <input v-model.trim="form.father_name">
                    </div>
                    <div class="field">
                        <label>Mother's Name</label>
                        <input v-model.trim="form.mother_name">
                    </div>
                    <div class="field">
                        <label>Course / Subject</label>
                        <input v-model.trim="form.subject">
                    </div>
                    <div class="field">
                        <label>Course Duration</label>
                        <input v-model.trim="form.course_duration" placeholder="e.g. 3 Months">
                    </div>
                    <div class="field">
                        <label>CGPA</label>
                        <input v-model.trim="form.cgpa" placeholder="e.g. 3.85">
                    </div>
                    <div class="field">
                        <label>Passing Year</label>
                        <input v-model.trim="form.passing_year" placeholder="e.g. 2026">
                    </div>
                    <div class="field">
                        <label>Date of Birth</label>
                        <input v-model="form.date_of_birth" type="date">
                    </div>
                    <div class="field full">
                        <label>Address</label>
                        <input v-model.trim="form.address">
                    </div>
                </div>
                <div style="display:flex; gap:10px; margin-top:22px">
                    <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Saving…' : 'Save Result' }}</button>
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

const results = ref([]);
const total = ref(0);
const search = ref('');
const loading = ref(true);
const showForm = ref(false);
const saving = ref(false);
const error = ref('');

const csvFile = ref(null);
const csvInput = ref(null);
const importing = ref(false);
const importError = ref('');
const importResult = ref(null);

const emptyForm = () => ({
    id: null, registration_number: '', roll_no: '', student_name: '',
    father_name: '', mother_name: '', cgpa: '', subject: '',
    course_duration: '', passing_year: '', date_of_birth: '', address: '',
});
const form = reactive(emptyForm());

let searchTimer = null;
function debouncedLoad() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(load, 350);
}

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/results', { params: { search: search.value } });
        results.value = data.data.data;
        total.value = data.data.total;
    } catch (e) { /* keep empty */ }
    loading.value = false;
}

function openForm(result = null) {
    error.value = '';
    Object.assign(form, result ? { ...result, date_of_birth: result.date_of_birth || '' } : emptyForm());
    showForm.value = true;
}

async function save() {
    saving.value = true;
    error.value = '';
    try {
        if (form.id) {
            await api.put(`/admin/results/${form.id}`, form);
            showToast('Result updated.');
        } else {
            await api.post('/admin/results', form);
            showToast('Result added.');
        }
        showForm.value = false;
        await load();
    } catch (e) {
        error.value = errorMessage(e);
    }
    saving.value = false;
}

async function remove(result) {
    if (!confirm(`Delete result of "${result.student_name}" (${result.registration_number})?`)) return;
    try {
        await api.delete(`/admin/results/${result.id}`);
        showToast('Result deleted.');
        await load();
    } catch (e) {
        alert(errorMessage(e));
    }
}

async function downloadTemplate() {
    try {
        const { data } = await api.get('/admin/results/template', { responseType: 'blob' });
        const url = URL.createObjectURL(data);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'student-results-template.csv';
        link.click();
        URL.revokeObjectURL(url);
    } catch (e) {
        alert(errorMessage(e));
    }
}

function onCsv(event) {
    csvFile.value = event.target.files[0] || null;
    importResult.value = null;
    importError.value = '';
}

async function importCsv() {
    if (!csvFile.value) return;
    importing.value = true;
    importError.value = '';
    importResult.value = null;
    try {
        const payload = new FormData();
        payload.append('file', csvFile.value);
        const { data } = await api.post('/admin/results/import', payload);
        importResult.value = { message: data.message, errors: data.data.errors };
        csvFile.value = null;
        if (csvInput.value) csvInput.value.value = '';
        await load();
    } catch (e) {
        importError.value = errorMessage(e);
    }
    importing.value = false;
}

onMounted(load);
</script>
