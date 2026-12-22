<template>
    <section class="page-hero">
        <div class="container">
            <h1>Our Courses</h1>
            <p>All diploma and certificate courses offered by the institute.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div v-if="loading" class="loading">Loading courses…</div>
            <div v-else-if="!courses.length" class="empty-state">No courses published yet.</div>
            <template v-else>
                <div class="course-toolbar">
                    <input v-model.trim="query" type="search" class="course-search"
                           placeholder="Search by course name or code…">
                    <span class="course-count">{{ filtered.length }} of {{ courses.length }} course(s)</span>
                </div>

                <div v-if="!filtered.length" class="empty-state">
                    No course matches “{{ query }}”.
                </div>
                <div v-else class="course-table-wrap">
                    <table class="course-table">
                        <thead>
                            <tr>
                                <th class="col-sl">#</th>
                                <th class="col-code">Course Code</th>
                                <th>Course Name</th>
                                <th class="col-qual">Minimum Qualification</th>
                                <th class="col-link"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(course, i) in filtered" :key="course.id">
                                <td class="col-sl">{{ i + 1 }}</td>
                                <td class="col-code">
                                    <span v-if="course.course_code" class="code-badge">{{ course.course_code }}</span>
                                    <span v-else>—</span>
                                </td>
                                <td class="col-name">
                                    <router-link :to="`/courses/${course.slug}`">{{ course.title }}</router-link>
                                    <small v-if="course.duration || course.fee">
                                        <span v-if="course.duration">🕒 {{ course.duration }}</span>
                                        <span v-if="course.fee"> · ৳{{ Number(course.fee).toLocaleString() }}</span>
                                    </small>
                                </td>
                                <td class="col-qual">{{ course.minimum_qualification || '—' }}</td>
                                <td class="col-link">
                                    <router-link :to="`/courses/${course.slug}`" class="btn btn-ghost btn-sm">Details →</router-link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </template>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import api from '../api';

const courses = ref([]);
const loading = ref(true);
const query = ref('');

const filtered = computed(() => {
    const q = query.value.toLowerCase();
    if (!q) return courses.value;
    return courses.value.filter((c) =>
        (c.title || '').toLowerCase().includes(q) ||
        (c.course_code || '').toLowerCase().includes(q) ||
        (c.minimum_qualification || '').toLowerCase().includes(q)
    );
});

onMounted(async () => {
    try {
        const { data } = await api.get('/courses');
        courses.value = Array.isArray(data.data) ? data.data : [];
    } catch (e) { /* empty state shows */ }
    loading.value = false;
});
</script>

<style scoped>
.course-toolbar {
    display: flex; justify-content: space-between; align-items: center;
    gap: 14px; flex-wrap: wrap; margin-bottom: 18px;
}
.course-search {
    flex: 1 1 280px; max-width: 420px; padding: 11px 16px;
    border: 1px solid var(--line); border-radius: 999px;
    font-family: inherit; font-size: 15px; color: var(--ink); background: #fff;
}
.course-search:focus { outline: 2px solid var(--accent); border-color: transparent; }
.course-count { color: var(--muted); font-size: 14px; }

.course-table-wrap {
    overflow-x: auto; border: 1px solid var(--line);
    border-radius: var(--radius); box-shadow: var(--shadow); background: #fff;
}
.course-table { width: 100%; border-collapse: collapse; font-size: 15px; min-width: 640px; }
.course-table th, .course-table td {
    padding: 12px 16px; text-align: left; vertical-align: middle;
    border-bottom: 1px solid var(--line);
}
.course-table thead th {
    position: sticky; top: 0; z-index: 1;
    background: var(--primary); color: #fff;
    font-size: 13px; text-transform: uppercase; letter-spacing: .05em;
    white-space: nowrap;
}
.course-table tbody tr:nth-child(even) { background: var(--bg-soft); }
.course-table tbody tr:hover { background: #fdecea; }
.course-table tbody tr:last-child td { border-bottom: 0; }
.col-sl { width: 52px; color: var(--muted); text-align: center; }
th.col-sl { text-align: center; }
.col-code { width: 120px; white-space: nowrap; }
.code-badge {
    display: inline-block; padding: 2px 10px; border-radius: 999px;
    background: #fce9e2; color: var(--accent-dark);
    font-size: 13px; font-weight: 700; letter-spacing: .03em;
}
.col-name a { font-weight: 600; color: var(--primary); }
.col-name a:hover { color: var(--accent-dark); }
.col-name small { display: block; color: var(--muted); font-size: 13px; margin-top: 2px; }
.col-qual { width: 190px; white-space: nowrap; }
.col-link { width: 120px; text-align: right; white-space: nowrap; }

@media (max-width: 640px) {
    .course-table { font-size: 14px; min-width: 560px; }
    .course-table th, .course-table td { padding: 10px 12px; }
    .course-search { max-width: none; }
}
</style>
