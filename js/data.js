/**
 * Sends an HTTP request to the API and handles the response.
 * Manages HTTP 204 responses and HTTP errors.
 */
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

/**
 * Creates the options for an HTTP request with a JSON body.
 */
export function jsonOptions(method, data) {
    return { method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) };
}

/**
 * Converts an API recipe object into the format used by the frontend.
 */
export function adaptRecipe(r) {
    return {
        id: Number(r.recipeId),
        name: r.name,
        image: './' + (r.image),
        categoryName: r.categoryName,
        creator: r.username
    };
}

/**
 * Converts a complete API recipe object into the format used by the frontend.
 * Extends the basic recipe object with ingredients, steps and tags.
 */
export function adaptRecipeDetails(r) {
    return {
        ...adaptRecipe(r),
        ingredients: r.ingredients,
        steps: r.steps,
        tags: r.tags
    };
}

/**
 * Retrieves all recipes, optionally limiting the number of results.
 */
export async function getRecipes({ limit = null, cat = "", kw = "" } = {}) {
    const params = new URLSearchParams();

    if (limit !== null) params.set("limit", limit);
    if (cat) params.set("cat", cat);
    if (kw) params.set("kw", kw);

    const query = params.toString();
    const path = query ? `recipes?${query}` : "recipes";

    return (await apiRequest(path)).map(adaptRecipe);
}

/**
 * Retrieves all recipes belonging to the specified category.
 * The category comparison is case-insensitive.
 */
export async function recipesByCategory(category) {
    return (await getRecipes()).filter(
        r => r.categoryName?.toLowerCase() === category.toLowerCase()
    );
}

/**
 * Retrieves a specific recipe by its ID.
 * Returns null if the recipe is not found.
 */
export async function getRecipe(id) {
    try {
        return adaptRecipeDetails(await apiRequest('recipes/' + id));
    } catch (e) {
        if (e.status === 404) return null;
        throw e;
    }
}

/**
 * Retrieves all available recipe categories.
 */
export async function getCategories() {
    return await apiRequest('categories');
}
