<template>
    <section class="page-hero">
        <div class="container">
            <h1>Online Admission</h1>
            <p>Fill up the form below. Our office will call you to confirm your admission.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="form-card">
                <div v-if="success" class="alert alert-success">
                    ✅ {{ success }}<br>
                    <small>For urgent help, call us at {{ s.phone }}<template v-if="s.phone2">, {{ s.phone2 }}</template>.</small>
                </div>
                <div v-if="error" class="alert alert-error">{{ error }}</div>

                <form @submit.prevent="submit">
                    <div class="form-grid">
                        <div class="field">
                            <label>Student Name *</label>
                            <input v-model.trim="form.name" required placeholder="Full name">
                        </div>
                        <div class="field">
                            <label>Mobile Number *</label>
                            <input v-model.trim="form.phone" required placeholder="01XXXXXXXXX">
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
                            <label>Email</label>
                            <input v-model.trim="form.email" type="email" placeholder="you@example.com">
                        </div>
                        <div class="field">
                            <label>Select Course</label>
                            <select v-model="form.course_id">
                                <option :value="null">— Choose a course —</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.title }}{{ course.duration ? ` (${course.duration})` : '' }}
                                </option>
                            </select>
                        </div>
                        <div class="field full">
                            <label>Address</label>
                            <input v-model.trim="form.address" placeholder="Village / Area, Upazila, District">
                        </div>
                        <div class="field full">
                            <label>Message (optional)</label>
                            <textarea v-model.trim="form.message" rows="3" placeholder="Any question for us?"></textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary" style="width:100%; margin-top:22px" :disabled="loading">
                        {{ loading ? 'Submitting…' : 'Submit Admission Application' }}
                    </button>
                </form>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { useRoute } from 'vue-router';
import api, { errorMessage } from '../api';
import { store } from '../store';

const route = useRoute();
const s = computed(() => store.settings);
const courses = ref([]);
const loading = ref(false);
const success = ref('');
const error = ref('');

const form = reactive({
    name: '', father_name: '', mother_name: '', phone: '',
    email: '', course_id: null, address: '', message: '',
});

onMounted(async () => {
    try {
        const { data } = await api.get('/courses');
        courses.value = Array.isArray(data.data) ? data.data : [];
        if (route.query.course) {
            form.course_id = Number(route.query.course);
        }
    } catch (e) { /* course select stays empty */ }
});

async function submit() {
    loading.value = true;
    success.value = '';
    error.value = '';
    try {
        const { data } = await api.post('/admission', form);
        success.value = data.message;
        Object.assign(form, {
            name: '', father_name: '', mother_name: '', phone: '',
            email: '', course_id: null, address: '', message: '',
        });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (e) {
        error.value = errorMessage(e);
    }
    loading.value = false;
}
</script>
