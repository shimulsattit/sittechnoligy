<template>
    <div class="topbar">
        <div class="container">
            <span>📍 {{ s.address || 'Bangladesh' }}</span>
            <span>
                📞 <a :href="`tel:${s.phone}`">{{ s.phone }}</a><template v-if="s.phone2">, <a :href="`tel:${s.phone2}`">{{ s.phone2 }}</a></template>
                &nbsp;·&nbsp; ✉️ <a :href="`mailto:${s.email}`">{{ s.email }}</a>
            </span>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <router-link to="/" class="brand" @click="menuOpen = false">
                <img v-if="s.logo" :src="s.logo" :alt="s.institute_name" width="50" height="50" fetchpriority="high" decoding="async">
                <span v-else class="brand-mark">{{ initials }}</span>
                <span>
                    <span class="brand-name">{{ s.institute_name || 'Institute' }}</span><br>
                    <span class="brand-tag">{{ s.tagline }}</span>
                </span>
            </router-link>

            <button class="nav-toggle" @click="menuOpen = !menuOpen" aria-label="Menu">☰</button>

            <nav class="main-nav" :class="{ open: menuOpen }">
                <router-link to="/" @click="menuOpen = false">Home</router-link>
                <router-link to="/about" @click="menuOpen = false">About</router-link>
                <router-link to="/courses" @click="menuOpen = false">Courses</router-link>
                <router-link to="/regional-center" @click="menuOpen = false">Regional Center</router-link>
                <router-link to="/result" @click="menuOpen = false">Student Result</router-link>
                <router-link to="/notices" @click="menuOpen = false">Notices</router-link>
                <router-link to="/contact" @click="menuOpen = false">Contact</router-link>
            </nav>
        </div>
    </header>
</template>

<script setup>
import { computed, ref } from 'vue';
import { store } from '../store';

const menuOpen = ref(false);
const s = computed(() => store.settings);
const initials = computed(() =>
    (s.value.institute_name || 'I')
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((w) => w[0])
        .join('')
        .toUpperCase()
);
</script>
