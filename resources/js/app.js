import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import { loadSettings } from './store';

loadSettings();

createApp(App).use(router).mount('#app');
