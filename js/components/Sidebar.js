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

            <div class="pt-3 mt-3 border-t border-brand-100/20 shrink-0">
                <button
                    type="button"
                    :disabled="!selectedCategory"
                    class="w-full rounded-btn px-3 py-2 text-left text-sm font-semibold
                           bg-brand-100 text-brand-900
                           disabled:opacity-40 disabled:cursor-not-allowed"
                    @click="$emit('select-category', '')"
                >
                    Mostra tutte
                </button>
            </div>
        </nav>
    `
};
