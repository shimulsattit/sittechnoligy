<template>
    <div v-if="loading" class="loading">Loading course…</div>
    <div v-else-if="!course" class="empty-state">
        <p>Course not found.</p>
        <router-link to="/courses" class="btn btn-primary" style="margin-top:16px">All Courses</router-link>
    </div>
    <template v-else>
        <section class="page-hero">
            <div class="container">
                <h1>{{ course.title }}</h1>
                <p v-if="course.short_description">{{ course.short_description }}</p>
            </div>
        </section>

        <section class="section">
            <div class="container" style="display:grid; grid-template-columns: 1fr 340px; gap:40px; align-items:start" id="course-layout">
                <div>
                    <CourseBanner :course="course" large style="margin-bottom:28px" />
                    <div v-if="course.description" class="prose"><p>{{ course.description }}</p></div>
                </div>
                <aside class="card" style="position:sticky; top:110px">
                    <h3>Course Information</h3>
                    <table class="data" style="margin:14px 0 20px">
                        <tbody>
                            <tr v-if="course.course_code"><th>Course Code</th><td>{{ course.course_code }}</td></tr>
                            <tr v-if="course.minimum_qualification"><th>Minimum Qualification</th><td>{{ course.minimum_qualification }}</td></tr>
                            <tr v-if="course.duration"><th>Duration</th><td>{{ course.duration }}</td></tr>
                            <tr v-if="course.fee"><th>Course Fee</th><td><strong>৳{{ Number(course.fee).toLocaleString() }}</strong></td></tr>
                            <tr><th>Certificate</th><td>Yes, after completion</td></tr>
                            <tr><th>Support</th><td>Lifetime</td></tr>
                        </tbody>
                    </table>
                    <router-link :to="{ path: '/admission', query: { course: course.id } }" class="btn btn-amber" style="width:100%">
                        Apply for This Course
                    </router-link>
                    <p style="text-align:center; margin-top:14px; font-size:14px">
                        Or call <a :href="`tel:${s.phone}`"><strong>{{ s.phone }}</strong></a><template v-if="s.phone2">, <a :href="`tel:${s.phone2}`"><strong>{{ s.phone2 }}</strong></a></template>
                    </p>
                </aside>
            </div>
        </section>
    </template>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import api from '../api';
import CourseBanner from '../components/CourseBanner.vue';
import { store } from '../store';

const route = useRoute();
const s = computed(() => store.settings);
const course = ref(null);
const loading = ref(true);

async function loadCourse(slug) {
    loading.value = true;
    course.value = null;
    try {
        const { data } = await api.get(`/courses/${slug}`);
        course.value = data.data;
    } catch (e) { /* not found state */ }
    loading.value = false;
}

onMounted(() => loadCourse(route.params.slug));
watch(() => route.params.slug, (slug) => { if (slug) loadCourse(slug); });
</script>

<style scoped>
@media (max-width: 860px) {
    #course-layout { grid-template-columns: 1fr !important; }
}
</style>
