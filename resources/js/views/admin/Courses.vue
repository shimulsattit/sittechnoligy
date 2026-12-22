<template>
    <h1>Courses</h1>
    <p class="sub">Add, edit or hide courses shown on the website.</p>

    <div class="panel">
        <div class="toolbar">
            <strong>{{ courses.length }} course(s)</strong>
            <button class="btn btn-primary btn-sm" @click="openForm()">+ Add Course</button>
        </div>
        <div v-if="loading" class="loading">Loading…</div>
        <div v-else-if="!courses.length" class="empty-state">No courses yet. Add your first course.</div>
        <div v-else class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Title</th><th>Code</th><th>Min. Qualification</th><th>Duration</th><th>Fee</th><th>Order</th><th>Status</th><th style="text-align:right">Actions</th></tr>
                </thead>
                <tbody>
                    <tr v-for="course in courses" :key="course.id">
                        <td><strong>{{ course.title }}</strong><br><small style="color:var(--muted)">/courses/{{ course.slug }}</small></td>
                        <td>{{ course.course_code || '—' }}</td>
                        <td>{{ course.minimum_qualification || '—' }}</td>
                        <td>{{ course.duration || '—' }}</td>
                        <td>{{ course.fee ? '৳' + Number(course.fee).toLocaleString() : '—' }}</td>
                        <td>{{ course.sort_order }}</td>
                        <td>
                            <span class="badge" :class="course.status ? 'badge-green' : 'badge-grey'">
                                {{ course.status ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td style="text-align:right; white-space:nowrap">
                            <button class="btn btn-ghost btn-sm" @click="openForm(course)">Edit</button>
                            <button class="btn btn-danger btn-sm" @click="remove(course)">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div v-if="showForm" class="modal-backdrop" @click.self="showForm = false">
        <div class="modal">
            <h2>{{ form.id ? 'Edit Course' : 'Add Course' }}</h2>
            <div v-if="error" class="alert alert-error">{{ error }}</div>
            <form @submit.prevent="save">
                <div class="form-grid">
                    <div class="field full">
                        <label>Course Title *</label>
                        <input v-model.trim="form.title" required>
                    </div>
                    <div class="field">
                        <label>Course Code</label>
                        <input v-model.trim="form.course_code" placeholder="e.g. DC">
                    </div>
                    <div class="field">
                        <label>Minimum Qualification</label>
                        <input v-model.trim="form.minimum_qualification" placeholder="e.g. S.S.C">
                    </div>
                    <div class="field full">
                        <label>Short Description</label>
                        <input v-model.trim="form.short_description" maxlength="500">
                    </div>
                    <div class="field full">
                        <label>Full Description</label>
                        <textarea v-model.trim="form.description" rows="5"></textarea>
                    </div>
                    <div class="field">
                        <label>Duration</label>
                        <input v-model.trim="form.duration" placeholder="e.g. 3 Months">
                    </div>
                    <div class="field">
                        <label>Course Fee (৳)</label>
                        <input v-model="form.fee" type="number" min="0" step="any">
                    </div>
                    <div class="field">
                        <label>Course Image</label>
                        <input type="file" accept="image/*" @change="onImage">
                    </div>
                    <div class="field">
                        <label>Sort Order</label>
                        <input v-model="form.sort_order" type="number">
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
                    <button class="btn btn-primary" :disabled="saving">{{ saving ? 'Saving…' : 'Save Course' }}</button>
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

const courses = ref([]);
const loading = ref(true);
const showForm = ref(false);
const saving = ref(false);
const error = ref('');
const imageFile = ref(null);

const form = reactive({
    id: null, title: '', course_code: '', minimum_qualification: '', short_description: '', description: '',
    duration: '', fee: '', sort_order: 0, status: true,
});

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/courses');
        courses.value = data.data;
    } catch (e) { /* keep empty */ }
    loading.value = false;
}

function openForm(course = null) {
    error.value = '';
    imageFile.value = null;
    Object.assign(form, course
        ? { ...course, course_code: course.course_code ?? '', minimum_qualification: course.minimum_qualification ?? '', short_description: course.short_description ?? '', description: course.description ?? '', duration: course.duration ?? '', fee: course.fee ?? '' }
        : { id: null, title: '', course_code: '', minimum_qualification: '', short_description: '', description: '', duration: '', fee: '', sort_order: 0, status: true });
    showForm.value = true;
}

function onImage(event) {
    imageFile.value = event.target.files[0] || null;
}

async function save() {
    saving.value = true;
    error.value = '';
    try {
        const payload = new FormData();
        ['title', 'course_code', 'minimum_qualification', 'short_description', 'description', 'duration', 'fee', 'sort_order'].forEach((key) => {
            payload.append(key, form[key] ?? '');
        });
        payload.append('status', form.status ? '1' : '0');
        if (imageFile.value) payload.append('image', imageFile.value);

        if (form.id) {
            payload.append('_method', 'PUT');
            await api.post(`/admin/courses/${form.id}`, payload);
            showToast('Course updated.');
        } else {
            await api.post('/admin/courses', payload);
            showToast('Course added.');
        }
        showForm.value = false;
        await load();
    } catch (e) {
        error.value = errorMessage(e);
    }
    saving.value = false;
}

async function remove(course) {
    if (!confirm(`Delete course "${course.title}"?`)) return;
    try {
        await api.delete(`/admin/courses/${course.id}`);
        showToast('Course deleted.');
        await load();
    } catch (e) {
        alert(errorMessage(e));
    }
}

onMounted(load);
</script>
