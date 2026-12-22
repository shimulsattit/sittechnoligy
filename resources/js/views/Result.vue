<template>
    <section class="page-hero">
        <div class="container">
            <h1>Student Result</h1>
            <p>Enter your registration number or roll number to see your result.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="result-search">
                <div class="result-tabs">
                    <button :class="{ active: mode === 'registration' }" @click="mode = 'registration'">
                        Registration Number
                    </button>
                    <button :class="{ active: mode === 'roll' }" @click="mode = 'roll'">
                        Roll Number
                    </button>
                </div>

                <form @submit.prevent="search">
                    <div class="field">
                        <label>{{ mode === 'registration' ? 'Registration Number' : 'Roll Number' }}</label>
                        <input v-model.trim="query" type="text" required
                               :placeholder="mode === 'registration' ? 'e.g. SIT-2026-0001' : 'e.g. 101'">
                    </div>
                    <button class="btn btn-primary" style="width:100%; margin-top:16px" :disabled="loading">
                        {{ loading ? 'Searching…' : '🔍 Search Result' }}
                    </button>
                </form>

                <div v-if="error" class="alert alert-error" style="margin-top:20px">{{ error }}</div>
            </div>

            <template v-if="results.length">
                <div v-for="result in results" :key="result.id" class="marksheet">
                    <div class="marksheet-head">
                        <div class="inst">{{ s.institute_name }}</div>
                        <div class="addr">{{ s.address }} · {{ s.phone }}<template v-if="s.phone2">, {{ s.phone2 }}</template></div>
                        <span class="title">STUDENT RESULT</span>
                    </div>
                    <table>
                        <tbody>
                            <tr><th>Student Name</th><td>{{ result.student_name }}</td></tr>
                            <tr><th>Father's Name</th><td>{{ result.father_name || '—' }}</td></tr>
                            <tr><th>Mother's Name</th><td>{{ result.mother_name || '—' }}</td></tr>
                            <tr><th>Registration Number</th><td>{{ result.registration_number }}</td></tr>
                            <tr><th>Roll Number</th><td>{{ result.roll_no || '—' }}</td></tr>
                            <tr><th>Course / Subject</th><td>{{ result.subject || '—' }}</td></tr>
                            <tr><th>Course Duration</th><td>{{ result.course_duration || '—' }}</td></tr>
                            <tr><th>Passing Year</th><td>{{ result.passing_year || '—' }}</td></tr>
                            <tr v-if="result.date_of_birth"><th>Date of Birth</th><td>{{ formatDate(result.date_of_birth) }}</td></tr>
                            <tr><th>CGPA</th><td class="cgpa">{{ result.cgpa || '—' }}</td></tr>
                        </tbody>
                    </table>
                    <div class="marksheet-foot">
                        <span>This is a computer-generated result from {{ s.institute_name }}.</span>
                        <span>{{ today }}</span>
                    </div>
                </div>

                <div style="text-align:center; margin-top:26px">
                    <button class="btn btn-accent" @click="printResult">🖨️ Print / Save as PDF</button>
                </div>

                <!-- Certificate: hidden on screen, shown only in print/PDF.
                     Teleported to <body> so print CSS can hide everything else. -->
                <Teleport to="body">
                    <div v-for="result in results" :key="'cert-' + result.id" class="certificate">
                        <div class="cert-frame">
                            <span class="cert-corner tl"></span><span class="cert-corner tr"></span>
                            <span class="cert-corner bl"></span><span class="cert-corner br"></span>
                            <div class="cert-head">
                                <img v-if="s.logo" :src="s.logo" alt="" class="cert-logo">
                                <div class="cert-inst">{{ s.institute_name }}</div>
                                <div class="cert-addr">
                                    {{ s.address }}<template v-if="s.phone"> · {{ s.phone }}</template><template v-if="s.phone2">, {{ s.phone2 }}</template>
                                </div>
                                <div v-if="s.govt_reg_no" class="cert-regd">Govt. Regd. No. {{ s.govt_reg_no }}</div>
                            </div>
                            <div class="cert-title">CERTIFICATE</div>
                            <div class="cert-subtitle">Student Result Certificate</div>
                            <div class="cert-rule"><span></span></div>
                            <p class="cert-body" v-html="certText(result)"></p>
                            <div class="cert-foot">
                                <div class="cert-date">
                                    <div class="cert-date-value">{{ today }}</div>
                                    <div class="cert-sign-line"></div>
                                    <div class="cert-sign-label">Date of Issue</div>
                                </div>
                                <div class="cert-sign">
                                    <div class="cert-sign-line"></div>
                                    <div class="cert-sign-label">Controller of Examinations</div>
                                </div>
                                <div class="cert-sign">
                                    <div class="cert-sign-line"></div>
                                    <div class="cert-sign-label">Director</div>
                                </div>
                            </div>
                            <div class="cert-note">
                                This is a computer-generated certificate from {{ s.institute_name }}.
                                Verify with Registration No. {{ result.registration_number }} at {{ siteHost }}.
                            </div>
                        </div>
                    </div>
                </Teleport>
            </template>
        </div>
    </section>
</template>

<script setup>
import { computed, ref } from 'vue';
import api, { errorMessage } from '../api';
import { store } from '../store';

const s = computed(() => store.settings);
const mode = ref('registration');
const query = ref('');
const results = ref([]);
const error = ref('');
const loading = ref(false);
const today = new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });

async function search() {
    error.value = '';
    results.value = [];
    loading.value = true;
    try {
        const params = mode.value === 'registration'
            ? { registration_number: query.value }
            : { roll_no: query.value };
        const { data } = await api.get('/results/search', { params });
        results.value = Array.isArray(data.data) ? data.data : [];
    } catch (e) {
        error.value = errorMessage(e, 'No result found. Please check the number and try again.');
    }
    loading.value = false;
}

function formatDate(date) {
    return new Date(date).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
}

function printResult() {
    window.print();
}

const siteHost = window.location.host;

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[c]));
}

// "4.00 Grade- A" / "4.00 Grade: A" → "CGPA 4.00 (Grade A)";
// plain numbers get the CGPA prefix, anything else is shown as-is.
function cgpaText(raw) {
    const text = String(raw || '').trim();
    if (!text) return '';
    const m = text.match(/^([\d.]+)\s*grade\s*[-:]?\s*(.+)$/i);
    if (m) return `CGPA <strong>${esc(m[1])}</strong> (Grade <strong>${esc(m[2].trim())}</strong>)`;
    if (/^[\d.]+$/.test(text)) return `CGPA <strong>${esc(text)}</strong>`;
    return /cgpa/i.test(text) ? `<strong>${esc(text)}</strong>` : `CGPA <strong>${esc(text)}</strong>`;
}

// Certificate sentence built only from fields present in the record —
// missing father/mother/duration/year/CGPA clauses are omitted entirely.
function certText(r) {
    const parents = [r.father_name, r.mother_name].filter(Boolean);
    let text = `This is to certify that <span class="cert-name">${esc(r.student_name)}</span>`;
    if (parents.length) {
        text += `, son/daughter of ${parents.map((p) => `<strong>${esc(p)}</strong>`).join(' and ')}`;
    }
    text += `, Registration No. <strong>${esc(r.registration_number)}</strong>`;
    if (r.roll_no) text += `, Roll No. <strong>${esc(r.roll_no)}</strong>`;
    if (r.subject) {
        text += `, has successfully completed the <strong>${esc(r.subject)}</strong> course`;
        if (r.course_duration) text += ` (Duration: ${esc(r.course_duration)})`;
    } else {
        text += ', has successfully completed the course';
        if (r.course_duration) text += ` (Duration: ${esc(r.course_duration)})`;
    }
    if (r.passing_year) text += ` in the year <strong>${esc(r.passing_year)}</strong>`;
    const cgpa = cgpaText(r.cgpa);
    if (cgpa) text += ` and obtained ${cgpa}`;
    return text + '.';
}
</script>
