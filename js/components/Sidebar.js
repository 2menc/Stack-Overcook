export const Sidebar = {
    props: {
        categories: {
            required: true
        },
        selectedCategory: {
            type: String,
            default: ''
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
                       hover:bg-brand-100 hover:text-brand-900"
                :class="selectedCategory === category.categoryName ? 'bg-brand-100 text-brand-900 font-semibold' : ''"
            >
                {{ category.categoryName }}
            </button>
        </nav>
    `
};
