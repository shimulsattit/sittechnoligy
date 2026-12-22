<template>
    <div v-if="isAdminArea">
        <router-view />
    </div>
    <div v-else>
        <SiteHeader />
        <main>
            <router-view />
        </main>
        <SiteFooter />
    </div>
    <div v-if="store.toast" class="toast">{{ store.toast }}</div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import SiteHeader from './components/SiteHeader.vue';
import SiteFooter from './components/SiteFooter.vue';
import { store } from './store';

const route = useRoute();
const isAdminArea = computed(() => route.path.startsWith('/admin'));
</script>
