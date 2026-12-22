<template>
    <div
        class="course-banner"
        :class="{ 'course-banner--large': large }"
        :data-code="displayCode"
        role="img"
        :aria-label="`${course.title || 'Course'} banner`"
    >
        <div class="course-banner__brand">
            <span class="course-banner__logo">
                <img v-if="s.logo" :src="s.logo" :alt="s.institute_name || 'Institute logo'" width="50" height="50" loading="lazy" decoding="async">
                <span v-else>{{ instituteInitials }}</span>
            </span>
            <span class="course-banner__institute">{{ instituteInitials }} · {{ courseType }}</span>
        </div>

        <div class="course-banner__code-wrap">
            <span class="course-banner__label">Course Code</span>
            <strong class="course-banner__code" :class="{ 'course-banner__code--long': displayCode.length > 4 }">
                {{ displayCode }}
            </strong>
            <span class="course-banner__rule" aria-hidden="true"></span>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { store } from '../store';

const props = defineProps({
    course: { type: Object, required: true },
    large: { type: Boolean, default: false },
});

const s = computed(() => store.settings);

const displayCode = computed(() => {
    if (props.course.course_code) return String(props.course.course_code).toUpperCase();

    const initials = (props.course.title || 'Course')
        .split(/\s+/)
        .filter((word) => word && !['in', 'of', 'and', 'the', '&'].includes(word.toLowerCase()))
        .slice(0, 3)
        .map((word) => word[0])
        .join('')
        .toUpperCase();

    return initials || 'COURSE';
});

const instituteInitials = computed(() => {
    const initials = (s.value.institute_name || 'Institute')
        .split(/\s+/)
        .filter((word) => word && !['in', 'of', 'and', 'the', '&'].includes(word.toLowerCase()))
        .slice(0, 3)
        .map((word) => word[0])
        .join('')
        .toUpperCase();

    return initials || 'I';
});

const courseType = computed(() => {
    const title = (props.course.title || '').toLowerCase();
    if (title.startsWith('diploma')) return 'Diploma Course';
    if (title.startsWith('certificate')) return 'Certificate Course';
    return 'Professional Course';
});
</script>

<style scoped>
.course-banner {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    flex: none;
    height: 168px;
    padding: 18px 22px 20px;
    color: #fff;
    background:
        radial-gradient(340px 190px at 92% -28%, rgba(255, 158, 0, .48), transparent 62%),
        radial-gradient(300px 210px at -12% 112%, rgba(255, 255, 255, .16), transparent 58%),
        repeating-linear-gradient(115deg, rgba(255,255,255,.055) 0 1px, transparent 1px 18px),
        linear-gradient(122deg, var(--primary-dark) 0%, var(--primary) 52%, var(--accent) 100%);
}

.course-banner::before,
.course-banner::after {
    position: absolute;
    content: '';
    pointer-events: none;
}

.course-banner::before {
    z-index: -1;
    width: 250px;
    height: 250px;
    right: -92px;
    bottom: -142px;
    border: 34px solid rgba(255, 255, 255, .10);
    border-radius: 50%;
}

.course-banner::after {
    z-index: -1;
    content: attr(data-code);
    right: 8px;
    bottom: -24px;
    color: transparent;
    font-size: 104px;
    font-weight: 900;
    line-height: 1;
    letter-spacing: -.06em;
    -webkit-text-stroke: 1px rgba(255, 255, 255, .18);
    transform: rotate(-4deg);
}

.course-banner__brand {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.course-banner__logo {
    display: grid;
    place-items: center;
    flex: none;
    width: 42px;
    height: 42px;
    overflow: hidden;
    border: 2px solid rgba(255, 255, 255, .78);
    border-radius: 50%;
    background: #fff;
    color: var(--primary);
    font-size: 13px;
    font-weight: 900;
    box-shadow: 0 5px 16px rgba(70, 0, 12, .24);
}

.course-banner__logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 2px;
}

.course-banner__institute {
    overflow: hidden;
    color: rgba(255, 255, 255, .92);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .14em;
    line-height: 1.35;
    text-overflow: ellipsis;
    text-transform: uppercase;
    white-space: nowrap;
}

.course-banner__code-wrap {
    position: absolute;
    left: 22px;
    bottom: 18px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.course-banner__label {
    margin-bottom: 2px;
    color: rgba(255, 255, 255, .78);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .18em;
    text-transform: uppercase;
}

.course-banner__code {
    font-size: 54px;
    font-weight: 900;
    line-height: .95;
    letter-spacing: -.035em;
    text-shadow: 0 4px 18px rgba(70, 0, 12, .28);
}

.course-banner__code--long {
    font-size: 43px;
    letter-spacing: -.025em;
}

.course-banner__rule {
    width: 58px;
    height: 5px;
    margin-top: 10px;
    border-radius: 999px;
    background: var(--amber);
    box-shadow: 0 2px 10px rgba(70, 0, 12, .22);
}

.course-banner--large {
    height: 282px;
    padding: 28px 34px 32px;
    border-radius: 16px;
    box-shadow: var(--shadow);
}

.course-banner--large::after {
    right: 22px;
    bottom: -34px;
    font-size: 178px;
}

.course-banner--large .course-banner__logo {
    width: 58px;
    height: 58px;
    font-size: 17px;
}

.course-banner--large .course-banner__institute {
    font-size: 13px;
}

.course-banner--large .course-banner__code-wrap {
    left: 34px;
    bottom: 30px;
}

.course-banner--large .course-banner__label {
    font-size: 12px;
}

.course-banner--large .course-banner__code {
    font-size: 92px;
}

.course-banner--large .course-banner__code--long {
    font-size: 72px;
}

.course-banner--large .course-banner__rule {
    width: 82px;
    height: 7px;
    margin-top: 14px;
}

@media (max-width: 560px) {
    .course-banner--large {
        height: 230px;
        padding: 22px;
    }

    .course-banner--large .course-banner__code-wrap {
        left: 22px;
        bottom: 22px;
    }

    .course-banner--large .course-banner__code {
        font-size: 68px;
    }

    .course-banner--large .course-banner__code--long {
        font-size: 54px;
    }
}
</style>
