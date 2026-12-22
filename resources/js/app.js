import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import { loadSettings } from './store';

// Note: stale-chunk recovery lives in router.onError (router.js), which
// knows the target URL. A vite:preloadError handler here would only know
// the current page and would reload the wrong place.

loadSettings();

createApp(App).use(router).mount('#app');
