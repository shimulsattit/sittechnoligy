<template>
    <AdmissionPopup />

    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span v-if="s.admission_open == '1'" class="badge">🎓 Admission Open — New Batches Starting Soon</span>
                <h1>{{ s.hero_title || 'Build Your Career with Practical IT Training' }}</h1>
                <p class="lead">{{ s.hero_subtitle }}</p>
                <div class="hero-actions">
                    <router-link to="/admission" class="btn btn-amber">Apply for Admission</router-link>
                    <router-link to="/courses" class="btn btn-outline">View Courses</router-link>
                </div>
            </div>
            <div class="hero-card">
                <h3>Why students choose us</h3>
                <ul>
                    <li>Practical lab-based classes, not only theory</li>
                    <li>Recorded class videos for home practice</li>
                    <li>Review class for every batch</li>
                    <li>Lifetime support after course completion</li>
                    <li>Certificate and job/freelancing guidance</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Popular courses -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Our Courses</span>
                <h2>Popular Courses</h2>
                <p>Job-focused computer and IT courses with hands-on practice.</p>
            </div>
            <div v-if="loading" class="loading">Loading courses…</div>
            <div v-else class="grid grid-3">
                <article v-for="course in courses.slice(0, 6)" :key="course.id" class="card course-card">
                    <CourseBanner :course="course" />
                    <div class="body">
                        <h3>{{ course.title }}</h3>
                        <p v-if="course.short_description">{{ course.short_description }}</p>
                        <div class="course-meta">
                            <span v-if="course.course_code">🏷️ {{ course.course_code }}</span>
                            <span v-if="course.minimum_qualification">🎓 {{ course.minimum_qualification }}</span>
                            <span v-if="course.duration">🕒 {{ course.duration }}</span>
                            <span v-if="course.fee" class="fee">৳{{ Number(course.fee).toLocaleString() }}</span>
                        </div>
                        <router-link :to="`/courses/${course.slug}`" class="btn btn-ghost btn-sm" style="align-self:flex-start">
                            Course Details →
                        </router-link>
                    </div>
                </article>
            </div>
            <div style="text-align:center; margin-top:38px">
                <router-link to="/courses" class="btn btn-primary">See All Courses</router-link>
            </div>
        </div>
    </section>

    <!-- Facilities -->
    <section class="section section-soft">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Facilities</span>
                <h2>Everything You Need to Learn</h2>
            </div>
            <div class="grid grid-3">
                <div v-for="f in facilities" :key="f.title" class="card">
                    <div class="facility-icon">{{ f.icon }}</div>
                    <h3>{{ f.title }}</h3>
                    <p>{{ f.text }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Director message -->
    <section class="section" v-if="s.director_message">
        <div class="container">
            <div class="director">
                <div class="director-photo" :class="{ 'has-photo': s.director_photo }">
                    <img v-if="s.director_photo" :src="s.director_photo" :alt="s.director_name" width="200" height="200" loading="lazy" decoding="async">
                    <template v-else>{{ directorInitials }}</template>
                </div>
                <div>
                    <span class="kicker" style="color:var(--accent-dark); font-weight:700; letter-spacing:.12em; text-transform:uppercase; font-size:13px">
                        Director's Message
                    </span>
                    <blockquote style="margin-top:12px">“{{ s.director_message }}”</blockquote>
                    <div class="who">{{ s.director_name }}<span>Director, {{ s.institute_name }}</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest notices -->
    <section class="section section-soft" v-if="notices.length">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Notice Board</span>
                <h2>Latest Notices</h2>
            </div>
            <div class="grid" style="max-width:860px; margin:0 auto">
                <router-link v-for="notice in notices.slice(0, 4)" :key="notice.id"
                             :to="`/notices/${notice.slug}`" class="notice-item">
                    <span class="notice-date">
                        <span class="day">{{ dayOf(notice.notice_date) }}</span>
                        <span class="mon">{{ monthOf(notice.notice_date) }}</span>
                    </span>
                    <span>
                        <h3>{{ notice.title }}</h3>
                        <p>{{ excerpt(notice.body) }}</p>
                    </span>
                </router-link>
            </div>
            <div style="text-align:center; margin-top:34px">
                <router-link to="/notices" class="btn btn-ghost">All Notices</router-link>
            </div>
        </div>
    </section>

    <!-- Admission CTA -->
    <section class="section">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>Admission is going on!</h2>
                    <p>Apply online in 2 minutes, or call us at {{ s.phone }}<template v-if="s.phone2">, {{ s.phone2 }}</template>.</p>
                </div>
                <div style="display:flex; gap:12px; flex-wrap:wrap">
                    <router-link to="/admission" class="btn btn-amber">Apply Online</router-link>
                    <router-link to="/result" class="btn btn-outline">Check Student Result</router-link>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api from '../api';
import AdmissionPopup from '../components/AdmissionPopup.vue';
import CourseBanner from '../components/CourseBanner.vue';
import { store } from '../store';

const s = computed(() => store.settings);
const courses = ref([]);
const notices = ref([]);
const loading = ref(true);

const facilities = [
    { icon: '💻', title: 'Practice Lab Support', text: 'Extra lab practice for weak students, so no one is left behind.' },
    { icon: '🎥', title: 'Class Videos', text: 'Recorded lectures and practicals to practice again at home.' },
    { icon: '🔁', title: 'Review Classes', text: 'Every batch gets review classes to make each topic fully clear.' },
    { icon: '🛟', title: 'Lifetime Support', text: 'Our students get expert guidance for live projects, for life.' },
    { icon: '🧭', title: 'Career Counselling', text: 'Honest guidance to choose the right course and career path.' },
    { icon: '💼', title: 'Job & Freelancing', text: 'Help to start earning from local jobs and international marketplaces.' },
];

const directorInitials = computed(() =>
    (s.value.director_name || 'D').split(' ').filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase()
);

function dayOf(date) { return date ? new Date(date).getDate() : '—'; }
function monthOf(date) {
    return date ? new Date(date).toLocaleString('en', { month: 'short' }) : '';
}
function excerpt(text) {
    if (!text) return '';
    return text.length > 130 ? text.slice(0, 130) + '…' : text;
}

onMounted(async () => {
    try {
        const [c, n] = await Promise.all([api.get('/courses'), api.get('/notices')]);
        courses.value = Array.isArray(c.data.data) ? c.data.data : [];
        notices.value = Array.isArray(n.data.data) ? n.data.data : [];
    } catch (e) { /* sections simply stay empty */ }
    loading.value = false;
});
</script>
