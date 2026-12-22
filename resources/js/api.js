/**
 * Tiny fetch-based API client (replaces axios to keep the main bundle
 * small). Same call shape the views already use:
 *   const { data } = await api.get('/courses', { params })
 *   await api.post('/admin/courses', payload)   // object or FormData
 *   await api.put(url, payload); await api.delete(url)
 * Errors reject with { response: { status, data } } like axios did.
 */
async function request(method, url, body, config = {}) {
    let fullUrl = '/api' + url;
    if (config.params) {
        const qs = new URLSearchParams(
            Object.entries(config.params).filter(([, v]) => v !== undefined && v !== null && v !== '')
        ).toString();
        if (qs) fullUrl += (fullUrl.includes('?') ? '&' : '?') + qs;
    }

    const headers = { Accept: 'application/json' };
    const token = localStorage.getItem('admin_token');
    if (token) headers.Authorization = `Bearer ${token}`;

    const options = { method, headers };
    if (body !== undefined && body !== null) {
        if (body instanceof FormData) {
            options.body = body; // browser sets multipart boundary
        } else {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }
    }

    const response = await fetch(fullUrl, options);
    const text = await response.text();
    let data = null;
    if (text) {
        try { data = JSON.parse(text); } catch (e) { data = text; }
    }

    if (!response.ok) {
        // If the token expires, send the admin back to the login page.
        if (response.status === 401 && location.pathname.startsWith('/admin')) {
            localStorage.removeItem('admin_token');
            if (location.pathname !== '/admin/login') {
                location.href = '/admin/login';
            }
        }
        const error = new Error(data?.message || `Request failed (${response.status})`);
        error.response = { status: response.status, data };
        throw error;
    }

    return { data, status: response.status };
}

const api = {
    get: (url, config) => request('GET', url, null, config),
    post: (url, body, config) => request('POST', url, body, config),
    put: (url, body, config) => request('PUT', url, body, config),
    delete: (url, config) => request('DELETE', url, null, config),
};

export default api;

/** Turn an API error into a readable message. */
export function errorMessage(error, fallback = 'Something went wrong. Please try again.') {
    const data = error?.response?.data;
    if (data?.errors) {
        return Object.values(data.errors).flat().join(' ');
    }
    return data?.message || fallback;
}
