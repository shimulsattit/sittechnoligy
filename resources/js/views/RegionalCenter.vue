<template>
    <section class="page-hero">
        <div class="container">
            <h1>Regional Center</h1>
            <p>Our regional centers across Bangladesh.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="rc-heading">
                List of the Regional Centers of {{ s.institute_name || 'the Institute' }}<template v-if="s.govt_reg_no"> (Govt. Regd. No. {{ s.govt_reg_no }})</template>
            </h2>

            <div v-if="loading" class="loading">Loading regional centers…</div>
            <div v-else-if="!centers.length" class="empty-state">No regional centers published yet.</div>
            <div v-else class="rc-table-wrap">
                <table class="rc-table">
                    <thead>
                        <tr>
                            <th class="col-sl">SN</th>
                            <th>RC Director Name</th>
                            <th>RC Name</th>
                            <th>Address</th>
                            <th class="col-rcno">RC No</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(center, i) in centers" :key="center.id">
                            <td class="col-sl">{{ String(i + 1).padStart(2, '0') }}</td>
                            <td>{{ center.director_name || '—' }}</td>
                            <td class="col-name">{{ center.name }}</td>
                            <td>{{ center.address || '—' }}</td>
                            <td class="col-rcno">
                                <span v-if="center.rc_no" class="rc-badge">{{ center.rc_no }}</span>
                                <span v-else>—</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api from '../api';
import { store } from '../store';

const centers = ref([]);
const loading = ref(true);
const s = computed(() => store.settings);

onMounted(async () => {
    try {
        const { data } = await api.get('/regional-centers');
        centers.value = Array.isArray(data.data) ? data.data : [];
    } catch (e) { /* empty state shows */ }
    loading.value = false;
});
</script>

<style scoped>
.rc-heading {
    text-align: center; color: var(--primary);
    font-size: clamp(20px, 3vw, 27px); line-height: 1.35;
    margin-bottom: 26px;
}
.rc-table-wrap {
    overflow-x: auto; border: 1px solid var(--line);
    border-radius: var(--radius); box-shadow: var(--shadow); background: #fff;
}
.rc-table { width: 100%; border-collapse: collapse; font-size: 15px; min-width: 680px; }
.rc-table th, .rc-table td {
    padding: 12px 16px; text-align: left; vertical-align: middle;
    border-bottom: 1px solid var(--line);
}
.rc-table thead th {
    background: var(--primary); color: #fff;
    font-size: 13px; text-transform: uppercase; letter-spacing: .05em;
    white-space: nowrap;
}
.rc-table tbody tr:nth-child(even) { background: var(--bg-soft); }
.rc-table tbody tr:hover { background: #fdecea; }
.rc-table tbody tr:last-child td { border-bottom: 0; }
.col-sl { width: 56px; color: var(--muted); text-align: center; }
th.col-sl { text-align: center; }
.col-name { font-weight: 600; color: var(--primary); }
.col-rcno { width: 110px; white-space: nowrap; }
.rc-badge {
    display: inline-block; padding: 2px 10px; border-radius: 999px;
    background: #fce9e2; color: var(--accent-dark);
    font-size: 13px; font-weight: 700; letter-spacing: .03em;
}

@media (max-width: 640px) {
    .rc-table { font-size: 14px; min-width: 600px; }
    .rc-table th, .rc-table td { padding: 10px 12px; }
}
</style>
