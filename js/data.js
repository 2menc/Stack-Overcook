export async function apiRequest(path, options = {}) {
    const response = await fetch('./api/' + path, { cache: 'no-store', ...options });
    if (response.status === 204) return null;
    const data = await response.json();
    if (!response.ok) {
        const error = new Error(data.error || 'HTTP error: ' + response.status);
        error.status = response.status;
        throw error;
    }
    return data;
}

export function jsonOptions(method, data) {
    return { method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) };
}
// TODO
/*
    getRecipes()
    getCategories()
*/
