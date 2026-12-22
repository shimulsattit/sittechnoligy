<template>
    <div v-if="loading" class="loading">Loading notice…</div>
    <div v-else-if="!notice" class="empty-state">
        <p>Notice not found.</p>
        <router-link to="/notices" class="btn btn-primary" style="margin-top:16px">All Notices</router-link>
    </div>
    <template v-else>
        <section class="page-hero">
            <div class="container">
                <h1>{{ notice.title }}</h1>
                <p>📅 {{ formatDate(notice.notice_date) }}</p>
            </div>
        </section>
        <section class="section">
            <div class="container" style="max-width:820px">
                <div class="prose"><p>{{ notice.body }}</p></div>
                <router-link to="/notices" class="btn btn-ghost" style="margin-top:20px">← All Notices</router-link>
            </div>
        </section>
    </template>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import api from '../api';

const route = useRoute();
const notice = ref(null);
const loading = ref(true);

function formatDate(date) {
    return date
        ? new Date(date).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' })
        : '';
}

onMounted(async () => {
    try {
        const { data } = await api.get(`/notices/${route.params.slug}`);
        notice.value = data.data;
    } catch (e) { /* not found */ }
    loading.value = false;
});
</script>
