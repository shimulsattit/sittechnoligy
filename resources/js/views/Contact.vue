<template>
    <section class="page-hero">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Visit our office or call us for admission and course information.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                <div class="card" style="text-align:center">
                    <div class="facility-icon" style="margin:0 auto 14px">📍</div>
                    <h3>Office Address</h3>
                    <p>{{ s.institute_name }}<br>{{ s.address }}</p>
                </div>
                <div class="card" style="text-align:center">
                    <div class="facility-icon" style="margin:0 auto 14px">📞</div>
                    <h3>Phone</h3>
                    <p><a :href="`tel:${s.phone}`" style="font-size:18px; font-weight:700">{{ s.phone }}</a><template v-if="s.phone2">, <a :href="`tel:${s.phone2}`" style="font-size:18px; font-weight:700">{{ s.phone2 }}</a></template></p>
                </div>
                <div class="card" style="text-align:center">
                    <div class="facility-icon" style="margin:0 auto 14px">✉️</div>
                    <h3>Email</h3>
                    <p><a :href="`mailto:${s.email}`">{{ s.email }}</a></p>
                    <p v-if="s.facebook" style="margin-top:8px">
                        <a :href="s.facebook" target="_blank" rel="noopener">Facebook Page →</a>
                    </p>
                </div>
            </div>

            <!-- Map placeholder: replace the iframe src with the institute's
                 Google Maps embed link when available. -->
            <div style="margin-top:40px; border-radius:16px; overflow:hidden; border:1px solid var(--line)">
                <iframe
                    :src="`https://www.google.com/maps?q=${encodeURIComponent((s.institute_name || '') + ' ' + (s.address || ''))}&output=embed`"
                    width="100%" height="380" style="border:0" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" title="Institute location map">
                </iframe>
            </div>

            <div class="cta-band" style="margin-top:40px">
                <div>
                    <h2>Want to join a course?</h2>
                    <p>Apply online now — it takes only 2 minutes.</p>
                </div>
                <router-link to="/admission" class="btn btn-amber">Apply for Admission</router-link>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import { store } from '../store';

const s = computed(() => store.settings);
</script>
