<template>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h4>{{ s.institute_name || 'Institute' }}</h4>
                    <p style="font-size:14.5px">{{ s.tagline }}</p>
                    <p style="font-size:14.5px; margin-top:12px">{{ s.footer_text }}</p>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <ul>
                        <li><router-link to="/about">About Us</router-link></li>
                        <li><router-link to="/courses">All Courses</router-link></li>
                        <li><router-link to="/result">Student Result</router-link></li>
                        <li><router-link to="/admission">Online Admission</router-link></li>
                        <li><router-link to="/notices">Notices</router-link></li>
                    </ul>
                </div>
                <div>
                    <h4>Popular Courses</h4>
                    <ul>
                        <li v-for="course in courses.slice(0, 5)" :key="course.id">
                            <router-link :to="`/courses/${course.slug}`">{{ course.title }}</router-link>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4>Contact</h4>
                    <ul>
                        <li>📍 {{ s.address }}</li>
                        <li>📞 <a :href="`tel:${s.phone}`">{{ s.phone }}</a><template v-if="s.phone2">, <a :href="`tel:${s.phone2}`">{{ s.phone2 }}</a></template></li>
                        <li>✉️ <a :href="`mailto:${s.email}`">{{ s.email }}</a></li>
                        <li v-if="s.facebook">🌐 <a :href="s.facebook" target="_blank" rel="noopener">Facebook Page</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ year }} {{ s.institute_name }}. All rights reserved.</span>
                <span v-if="s.developed_by_name && s.developed_by_url" class="footer-credit">
                    Development By
                    <a :href="s.developed_by_url" target="_blank" rel="noopener">{{ s.developed_by_name }}</a>
                </span>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api from '../api';
import { store } from '../store';

const s = computed(() => store.settings);
const year = new Date().getFullYear();
const courses = ref([]);

onMounted(async () => {
    try {
        const { data } = await api.get('/courses');
        courses.value = Array.isArray(data.data) ? data.data : [];
    } catch (e) { /* footer links are optional */ }
});
</script>
