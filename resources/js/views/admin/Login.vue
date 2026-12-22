<template>
    <div class="login-wrap">
        <div class="login-card">
            <h1>Admin Login</h1>
            <p>{{ s.institute_name || 'Institute' }} — website management</p>

            <div v-if="error" class="alert alert-error">{{ error }}</div>

            <form @submit.prevent="login">
                <div class="field" style="margin-bottom:16px">
                    <label>Email</label>
                    <input v-model.trim="form.email" type="email" required autocomplete="username">
                </div>
                <div class="field" style="margin-bottom:22px">
                    <label>Password</label>
                    <input v-model="form.password" type="password" required autocomplete="current-password">
                </div>
                <button class="btn btn-primary" style="width:100%" :disabled="loading">
                    {{ loading ? 'Logging in…' : 'Login' }}
                </button>
            </form>

            <p style="text-align:center; margin-top:20px">
                <router-link to="/">← Back to website</router-link>
            </p>
        </div>
    </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import api, { errorMessage } from '../../api';
import { store } from '../../store';

const router = useRouter();
const s = computed(() => store.settings);
const form = reactive({ email: '', password: '' });
const error = ref('');
const loading = ref(false);

async function login() {
    loading.value = true;
    error.value = '';
    try {
        const { data } = await api.post('/admin/login', form);
        localStorage.setItem('admin_token', data.token);
        router.push({ name: 'admin-dashboard' });
    } catch (e) {
        error.value = errorMessage(e, 'Login failed.');
    }
    loading.value = false;
}
</script>
