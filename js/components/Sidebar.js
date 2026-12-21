export const Sidebar = {
    props: {
        categories: {
            required: true
        }
    },

    emits: ['category-selection'],

    template: `
        <nav aria-label="Categorie">
            <h2 class="title mb-4 text-brand-100">Categorie</h2>

            <button
                v-for="category in categories"
                :key="category.categoryName"
                
                @click="$emit('select-category', category.categoryName)"
                class="block w-full rounded-btn p-3 text-left
                       hover:bg-brand-100"
            >
                {{ category.categoryName }}
            </button>
        </nav>
    `
};