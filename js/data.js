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

export function adaptRecipe(r) {
    return {
        id: Number(r.recipeId),
        name: r.name,
        image: './img/' + encodeURIComponent(r.image),
        categoryName: r.categoryName,
        creator: r.username
    };
}

export function adaptRecipeDetails(r) {
    return {
        ...adaptRecipe(r),
        ingredients: r.ingredients,
        steps: r.steps,
        tags: r.tags
    };
}

export async function getRecipes() {
    return (await apiRequest('recipes')).map(adaptRecipe);
}

export async function getLatestRecipes(n = 2) {
    return (await getRecipes()).slice(0, n);
}

export async function recipesByCategory(category) {
    return (await getRecipes()).filter(
        r => r.categoryName?.toLowerCase() === category.toLowerCase()
    );
}

export async function getRecipe(id) {
    try {
        return adaptRecipeDetails(await apiRequest('recipes/' + id));
    } catch (e) {
        if (e.status === 404) return null;
        throw e;
    }
}

export async function getCategories() {
    return await apiRequest('categories');
}
