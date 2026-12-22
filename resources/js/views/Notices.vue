<template>
    <section class="page-hero">
        <div class="container">
            <h1>Notice Board</h1>
            <p>All official notices from {{ s.institute_name }}.</p>
        </div>
    </section>

    <section class="section">
        <div class="container" style="max-width:860px">
            <div v-if="loading" class="loading">Loading notices…</div>
            <div v-else-if="!notices.length" class="empty-state">No notices published yet.</div>
            <div v-else class="grid">
                <router-link v-for="notice in notices" :key="notice.id"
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
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api from '../api';
import { store } from '../store';

const s = computed(() => store.settings);
const notices = ref([]);
const loading = ref(true);

function dayOf(date) { return date ? new Date(date).getDate() : '—'; }
function monthOf(date) {
    return date ? new Date(date).toLocaleString('en', { month: 'short', year: 'numeric' }) : '';
}
function excerpt(text) {
    if (!text) return '';
    return text.length > 160 ? text.slice(0, 160) + '…' : text;
}

onMounted(async () => {
    try {
        const { data } = await api.get('/notices');
        notices.value = Array.isArray(data.data) ? data.data : [];
    } catch (e) { /* empty state */ }
    loading.value = false;
});
</script>
