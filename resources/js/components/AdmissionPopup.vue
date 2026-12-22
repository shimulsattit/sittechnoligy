<template>
    <Teleport to="body">
        <div
            v-if="visible"
            class="admission-popup-backdrop"
            @click.self="close"
        >
            <div
                class="admission-popup"
                role="dialog"
                aria-modal="true"
                aria-label="Admission banner"
            >
                <button
                    ref="closeButton"
                    type="button"
                    class="admission-popup-close"
                    aria-label="Close admission banner"
                    @click="close"
                >
                    &times;
                </button>
                <router-link to="/admission" class="admission-popup-link" @click="close">
                    <img
                        :src="bannerImage"
                        :alt="`${instituteName} admission banner`"
                        width="1200"
                        height="675"
                        decoding="async"
                        fetchpriority="low"
                    >
                </router-link>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { store } from '../store';

const SESSION_KEY = 'sit_admission_popup_shown';
const visible = ref(false);
const closeButton = ref(null);
let showTimer = null;

const bannerImage = computed(() => store.settings.popup_banner_image || '');
const instituteName = computed(() => store.settings.institute_name || 'Institute');
const popupEnabled = computed(() => String(store.settings.popup_enabled ?? '0') === '1');

function hasShownThisSession() {
    try {
        return sessionStorage.getItem(SESSION_KEY) === '1';
    } catch (e) {
        return false;
    }
}

function markShownThisSession() {
    try {
        sessionStorage.setItem(SESSION_KEY, '1');
    } catch (e) {
        // The popup still works if session storage is unavailable.
    }
}

async function show() {
    if (visible.value || hasShownThisSession()) return;
    markShownThisSession();
    visible.value = true;
    document.body.style.overflow = 'hidden';
    await nextTick();
    closeButton.value?.focus();
}

function close() {
    visible.value = false;
    document.body.style.overflow = '';
}

function onKeydown(event) {
    if (event.key === 'Escape' && visible.value) close();
}

watch(
    () => [store.settingsLoaded, popupEnabled.value, bannerImage.value],
    ([loaded, enabled, image]) => {
        if (!loaded || !enabled || !image || hasShownThisSession() || showTimer) return;
        showTimer = window.setTimeout(() => {
            showTimer = null;
            show();
        }, 600);
    },
    { immediate: true }
);

window.addEventListener('keydown', onKeydown);

onBeforeUnmount(() => {
    if (showTimer) window.clearTimeout(showTimer);
    window.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<style scoped>
.admission-popup-backdrop {
    position: fixed;
    inset: 0;
    z-index: 200;
    display: grid;
    place-items: center;
    padding: 16px;
    background: rgba(35, 4, 12, .78);
    backdrop-filter: blur(3px);
}

.admission-popup {
    position: relative;
    width: min(920px, calc(100vw - 32px));
    max-height: calc(100dvh - 32px);
}

.admission-popup-link {
    display: block;
    overflow: hidden;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 24px 70px rgba(0, 0, 0, .38);
}

.admission-popup-link img {
    display: block;
    width: 100%;
    height: auto;
    max-height: calc(100dvh - 32px);
    object-fit: contain;
}

.admission-popup-close {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 1;
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    padding: 0 0 3px;
    border: 2px solid rgba(255, 255, 255, .9);
    border-radius: 999px;
    background: var(--primary);
    color: #fff;
    box-shadow: 0 6px 18px rgba(0, 0, 0, .28);
    cursor: pointer;
    font: inherit;
    font-size: 30px;
    line-height: 1;
}

.admission-popup-close:hover,
.admission-popup-close:focus-visible {
    background: var(--primary-dark);
    outline: 3px solid rgba(255, 158, 0, .65);
    outline-offset: 2px;
}

@media (max-width: 560px) {
    .admission-popup-backdrop {
        padding: 10px;
    }

    .admission-popup {
        width: calc(100vw - 20px);
        max-height: calc(100dvh - 20px);
    }

    .admission-popup-link {
        border-radius: 12px;
    }

    .admission-popup-link img {
        max-height: calc(100dvh - 20px);
    }

    .admission-popup-close {
        top: 7px;
        right: 7px;
        width: 38px;
        height: 38px;
        font-size: 27px;
    }
}
</style>
