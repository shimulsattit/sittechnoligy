import { reactive } from 'vue';
import api from './api';

/**
 * Tiny global store: site settings (branding) + toast messages.
 * Settings come from Admin → Settings, so rebranding for another
 * client needs no code change.
 */
export const store = reactive({
    settings: {},
    settingsLoaded: false,
    toast: '',
});

let toastTimer = null;
export function showToast(message) {
    store.toast = message;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => (store.toast = ''), 3500);
}

// The Blade shell inlines settings as JSON, so branding is correct on
// first paint with no /api/settings round trip. Only a forced reload
// (after an admin save) goes back to the API, bypassing HTTP cache.
function inlineSettings() {
    try {
        const el = document.getElementById('site-settings');
        const parsed = el ? JSON.parse(el.textContent) : null;
        return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : null;
    } catch (e) {
        return null;
    }
}

export async function loadSettings(force = false) {
    if (store.settingsLoaded && !force) return store.settings;
    if (!force) {
        const inline = inlineSettings();
        if (inline && Object.keys(inline).length) {
            store.settings = inline;
            store.settingsLoaded = true;
            applyBranding();
            return store.settings;
        }
    }
    try {
        const { data } = await api.get('/settings', force ? { params: { fresh: Date.now() } } : undefined);
        store.settings = data.data || {};
        store.settingsLoaded = true;
        applyBranding();
    } catch (e) {
        // Keep defaults if the API is unreachable.
    }
    return store.settings;
}

function applyBranding() {
    const s = store.settings;
    if (s.primary_color) {
        document.documentElement.style.setProperty('--primary', s.primary_color);
    }
    if (s.hero_bg_image) {
        document.documentElement.style.setProperty('--hero-bg', `url("${s.hero_bg_image}")`);
    } else {
        document.documentElement.style.removeProperty('--hero-bg');
    }
    if (s.institute_name) {
        document.title = s.institute_name;
    }
}

export function isAdminLoggedIn() {
    return !!localStorage.getItem('admin_token');
}
