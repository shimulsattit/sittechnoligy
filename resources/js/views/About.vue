<template>
    <section class="page-hero">
        <div class="container">
            <h1>About Us</h1>
            <p>{{ s.tagline }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container" style="max-width:860px">
            <div class="prose">
                <p>{{ s.about_text }}</p>
            </div>

            <div class="director" style="margin-top:56px" v-if="s.director_message">
                <div class="director-photo" :class="{ 'has-photo': s.director_photo }">
                    <img v-if="s.director_photo" :src="s.director_photo" :alt="s.director_name" width="200" height="200" loading="lazy" decoding="async">
                    <template v-else>{{ directorInitials }}</template>
                </div>
                <div>
                    <blockquote>“{{ s.director_message }}”</blockquote>
                    <div class="who">{{ s.director_name }}<span>Director, {{ s.institute_name }}</span></div>
                </div>
            </div>

            <div class="grid grid-3" style="margin-top:56px">
                <div class="card" style="text-align:center">
                    <div class="facility-icon" style="margin:0 auto 14px">📍</div>
                    <h3>Our Address</h3>
                    <p>{{ s.address }}</p>
                </div>
                <div class="card" style="text-align:center">
                    <div class="facility-icon" style="margin:0 auto 14px">📞</div>
                    <h3>Call Us</h3>
                    <p><a :href="`tel:${s.phone}`">{{ s.phone }}</a><template v-if="s.phone2">, <a :href="`tel:${s.phone2}`">{{ s.phone2 }}</a></template></p>
                </div>
                <div class="card" style="text-align:center">
                    <div class="facility-icon" style="margin:0 auto 14px">✉️</div>
                    <h3>Email</h3>
                    <p><a :href="`mailto:${s.email}`">{{ s.email }}</a></p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import { store } from '../store';

const s = computed(() => store.settings);
const directorInitials = computed(() =>
    (s.value.director_name || 'D').split(' ').filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase()
);
</script>
