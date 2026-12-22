<template>
    <h1>Site Settings</h1>
    <p class="sub">Change the institute name, logo, contact info and brand color here — the whole website updates. This is how you rebrand the site for another client.</p>

    <div v-if="loading" class="loading">Loading settings…</div>
    <form v-else @submit.prevent="save">
        <div class="panel">
            <h2>Branding</h2>
            <div class="form-grid">
                <div class="field">
                    <label>Institute Name</label>
                    <input v-model.trim="form.institute_name" required>
                </div>
                <div class="field">
                    <label>Tagline</label>
                    <input v-model.trim="form.tagline">
                </div>
                <div class="field">
                    <label>Logo</label>
                    <input type="file" accept="image/*" @change="onLogo">
                    <small v-if="currentLogo" style="color:var(--muted)">Current logo is set. Upload a new one to replace it.</small>
                </div>
                <div class="field">
                    <label>Hero Background Banner (optional)</label>
                    <input type="file" accept="image/*" @change="onHeroBg">
                    <small style="color:var(--muted)">Shown as a soft watermark behind the homepage hero and page headers. Wide image works best. Leave empty for plain gradient.</small>
                    <label v-if="currentHeroBg" style="display:flex;gap:8px;align-items:center;font-weight:400">
                        <input type="checkbox" v-model="removeHeroBg" style="width:auto"> Remove current banner
                    </label>
                </div>
                <div class="field">
                    <label>Admission Popup Banner (optional)</label>
                    <input type="file" accept="image/*" @change="onPopupBanner">
                    <small style="color:var(--muted)">Shown once per browser session when a visitor opens the homepage. Wide banner image works best.</small>
                    <label v-if="currentPopupBanner" style="display:flex;gap:8px;align-items:center;font-weight:400">
                        <input type="checkbox" v-model="removePopupBanner" style="width:auto"> Remove current popup banner
                    </label>
                    <label style="display:flex;gap:8px;align-items:center;font-weight:400">
                        <input type="checkbox" v-model="form.popup_enabled" true-value="1" false-value="0" style="width:auto">
                        Enable homepage popup
                    </label>
                </div>
                <div class="field">
                    <label>Primary Brand Color</label>
                    <div class="color-row">
                        <input type="color" v-model="form.primary_color">
                        <input v-model.trim="form.primary_color" style="flex:1">
                    </div>
                </div>
                <div class="field">
                    <label>Govt. Regd. No. (optional)</label>
                    <input v-model.trim="form.govt_reg_no" placeholder="e.g. 8373">
                    <small style="color:var(--muted)">Shown on the Regional Center page heading. Leave empty to hide.</small>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Contact Information</h2>
            <div class="form-grid">
                <div class="field">
                    <label>Phone</label>
                    <input v-model.trim="form.phone">
                </div>
                <div class="field">
                    <label>Phone 2 (optional)</label>
                    <input v-model.trim="form.phone2">
                </div>
                <div class="field">
                    <label>Email</label>
                    <input v-model.trim="form.email" type="email">
                </div>
                <div class="field">
                    <label>Address</label>
                    <input v-model.trim="form.address">
                </div>
                <div class="field">
                    <label>Facebook Page URL</label>
                    <input v-model.trim="form.facebook" placeholder="https://www.facebook.com/...">
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Homepage &amp; About Content</h2>
            <div class="form-grid">
                <div class="field full">
                    <label>Hero Title</label>
                    <input v-model.trim="form.hero_title">
                </div>
                <div class="field full">
                    <label>Hero Subtitle</label>
                    <textarea v-model.trim="form.hero_subtitle" rows="2"></textarea>
                </div>
                <div class="field">
                    <label>Admission Open Banner</label>
                    <select v-model="form.admission_open">
                        <option value="1">Show — Admission Open</option>
                        <option value="0">Hide</option>
                    </select>
                </div>
                <div class="field">
                    <label>Director Name</label>
                    <input v-model.trim="form.director_name">
                </div>
                <div class="field">
                    <label>Director Photo (optional)</label>
                    <input type="file" accept="image/*" @change="onDirectorPhoto">
                    <small style="color:var(--muted)">Shown in the Director's Message section. Square photo works best. Leave empty to show initials.</small>
                    <label v-if="currentDirectorPhoto" style="display:flex;gap:8px;align-items:center;font-weight:400">
                        <input type="checkbox" v-model="removeDirectorPhoto" style="width:auto"> Remove current photo
                    </label>
                </div>
                <div class="field full">
                    <label>Director's Message</label>
                    <textarea v-model.trim="form.director_message" rows="3"></textarea>
                </div>
                <div class="field full">
                    <label>About Text</label>
                    <textarea v-model.trim="form.about_text" rows="6"></textarea>
                </div>
                <div class="field full">
                    <label>Footer Text</label>
                    <input v-model.trim="form.footer_text">
                </div>
                <div class="field">
                    <label>Development By (footer credit name)</label>
                    <input v-model.trim="form.developed_by_name" placeholder="e.g. Cyber Haven IT">
                    <small style="color:var(--muted)">Shown in the footer bottom bar. Leave name or URL empty to hide the credit.</small>
                </div>
                <div class="field">
                    <label>Development By URL</label>
                    <input v-model.trim="form.developed_by_url" placeholder="https://cyberhavenit.com">
                </div>
            </div>
        </div>

        <div v-if="error" class="alert alert-error">{{ error }}</div>
        <button class="btn btn-primary" :disabled="saving">
            {{ saving ? 'Saving…' : '💾 Save Settings' }}
        </button>
    </form>

    <div class="panel" style="margin-top:28px">
        <h2>Change Admin Password</h2>
        <div v-if="pwError" class="alert alert-error">{{ pwError }}</div>
        <form @submit.prevent="changePassword">
            <div class="form-grid">
                <div class="field">
                    <label>Current Password</label>
                    <input v-model="pw.current_password" type="password" required autocomplete="current-password">
                </div>
                <div class="field">
                    <label>New Password (min 8 characters)</label>
                    <input v-model="pw.password" type="password" required autocomplete="new-password">
                </div>
                <div class="field">
                    <label>Confirm New Password</label>
                    <input v-model="pw.password_confirmation" type="password" required autocomplete="new-password">
                </div>
            </div>
            <button class="btn btn-ghost" style="margin-top:18px" :disabled="pwSaving">
                {{ pwSaving ? 'Changing…' : 'Change Password' }}
            </button>
        </form>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import api, { errorMessage } from '../../api';
import { loadSettings, showToast } from '../../store';

const loading = ref(true);
const saving = ref(false);
const error = ref('');
const currentLogo = ref('');
const logoFile = ref(null);
const currentHeroBg = ref('');
const heroBgFile = ref(null);
const removeHeroBg = ref(false);
const currentDirectorPhoto = ref('');
const directorPhotoFile = ref(null);
const removeDirectorPhoto = ref(false);
const currentPopupBanner = ref('');
const popupBannerFile = ref(null);
const removePopupBanner = ref(false);

const form = reactive({
    institute_name: '', tagline: '', phone: '', phone2: '', email: '', address: '',
    facebook: '', primary_color: '#c8102e', govt_reg_no: '', hero_title: '', hero_subtitle: '',
    about_text: '', director_name: '', director_message: '',
    admission_open: '1', popup_enabled: '0', footer_text: '',
    developed_by_name: '', developed_by_url: '',
});

const pw = reactive({ current_password: '', password: '', password_confirmation: '' });
const pwError = ref('');
const pwSaving = ref(false);

function onLogo(event) {
    logoFile.value = event.target.files[0] || null;
}

function onHeroBg(event) {
    heroBgFile.value = event.target.files[0] || null;
    if (heroBgFile.value) removeHeroBg.value = false;
}

function onDirectorPhoto(event) {
    directorPhotoFile.value = event.target.files[0] || null;
    if (directorPhotoFile.value) removeDirectorPhoto.value = false;
}

function onPopupBanner(event) {
    popupBannerFile.value = event.target.files[0] || null;
    if (popupBannerFile.value) removePopupBanner.value = false;
}

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/settings');
        Object.assign(form, data.data);
        delete form.logo;
        delete form.hero_bg_image;
        delete form.director_photo;
        delete form.popup_banner_image;
        currentLogo.value = data.data.logo || '';
        currentHeroBg.value = data.data.hero_bg_image || '';
        currentDirectorPhoto.value = data.data.director_photo || '';
        currentPopupBanner.value = data.data.popup_banner_image || '';
        form.popup_enabled = String(data.data.popup_enabled ?? '0');
        if (!form.primary_color) form.primary_color = '#c8102e';
    } catch (e) {
        error.value = errorMessage(e);
    }
    loading.value = false;
});

async function save() {
    saving.value = true;
    error.value = '';
    try {
        const payload = new FormData();
        Object.entries(form).forEach(([key, value]) => payload.append(key, value ?? ''));
        if (logoFile.value) payload.append('logo', logoFile.value);
        if (heroBgFile.value) payload.append('hero_bg_image', heroBgFile.value);
        else if (removeHeroBg.value) payload.append('hero_bg_image_remove', '1');
        if (directorPhotoFile.value) payload.append('director_photo', directorPhotoFile.value);
        else if (removeDirectorPhoto.value) payload.append('director_photo_remove', '1');
        if (popupBannerFile.value) payload.append('popup_banner_image', popupBannerFile.value);
        else if (removePopupBanner.value) payload.append('popup_banner_image_remove', '1');
        const { data } = await api.post('/admin/settings', payload);
        currentLogo.value = data.data.logo || '';
        currentHeroBg.value = data.data.hero_bg_image || '';
        currentDirectorPhoto.value = data.data.director_photo || '';
        currentPopupBanner.value = data.data.popup_banner_image || '';
        form.popup_enabled = String(data.data.popup_enabled ?? '0');
        logoFile.value = null;
        heroBgFile.value = null;
        removeHeroBg.value = false;
        directorPhotoFile.value = null;
        removeDirectorPhoto.value = false;
        popupBannerFile.value = null;
        removePopupBanner.value = false;
        await loadSettings(true);
        showToast('Settings saved. Website updated.');
    } catch (e) {
        error.value = errorMessage(e);
    }
    saving.value = false;
}

async function changePassword() {
    pwSaving.value = true;
    pwError.value = '';
    try {
        await api.post('/admin/change-password', pw);
        Object.assign(pw, { current_password: '', password: '', password_confirmation: '' });
        showToast('Password changed successfully.');
    } catch (e) {
        pwError.value = errorMessage(e);
    }
    pwSaving.value = false;
}
</script>
