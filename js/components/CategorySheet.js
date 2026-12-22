export const CategorySheet = {
    props: {
        open: { type: Boolean, default: false },
        categories: { type: Array, required: true },
        selectedCategory: { type: String, default: "" },
        resultsCount: { type: Number, default: 0 }
    },

    emits: ["close", "select-category", "reset"],

    template: `
        <div
            v-if="open"
            class="fixed inset-0 z-50 lg:hidden bg-brand-950/50 flex items-end"
            @click.self="$emit('close')"
        >
            <div class="w-full rounded-t-card bg-brand-25 text-brand-900 p-4">
                <div class="w-10 h-1 rounded-full bg-brand-200 mx-auto mb-3"></div>

                <div class="flex justify-between items-center mb-3">
                    <h2 class="title">Categorie</h2>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-full bg-brand-100 text-brand-900 font-semibold"
                        @click="$emit('close')"
                    >
                        ✕
                    </button>
                </div>

                <div class="flex flex-wrap gap-2 mb-4">
                    <button
                        v-for="category in categories"
                        :key="category.categoryName"
                        type="button"
                        class="rounded-full px-3.5 py-1.5 text-sm font-semibold border"
                        :class="selectedCategory === category.categoryName
                            ? 'bg-brand-900 text-brand-25 border-brand-900'
                            : 'bg-brand-100 text-brand-900 border-brand-200'"
                        @click="$emit('select-category', category.categoryName)"
                    >
                        {{ selectedCategory === category.categoryName ? '✓ ' + category.categoryName : category.categoryName }}
                    </button>
                </div>

                <div class="flex gap-2">
                    <button
                        type="button"
                        class="rounded-btn px-4 py-2.5 bg-brand-100 text-brand-900 font-semibold"
                        @click="$emit('reset'); $emit('close')"
                    >
                        Azzera
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-btn px-4 py-2.5 bg-brand-900 text-brand-25 font-semibold"
                        @click="$emit('close')"
                    >
                        Mostra {{ resultsCount }} ricette
                    </button>
                </div>
            </div>
        </div>
    `
};

