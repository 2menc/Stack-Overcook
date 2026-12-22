export const SearchBar = {
    props: {
        keyword: { type: String, default: "" }
    },

    emits: ["update:keyword", "search", "open-categories"],

    template: `
        <form class="flex gap-2 mb-4" @submit.prevent="$emit('search', keyword)">
            <input
                type="search"
                :value="keyword"
                placeholder="Cerca per titolo o ingrediente..."
                class="flex-1 rounded-btn px-3 py-2 bg-brand-100 text-brand-900"
                @input="$emit('update:keyword', $event.target.value)"
            />

            <button
                type="button"
                class="lg:hidden rounded-btn px-4 py-2 bg-brand-100 text-brand-900 font-semibold"
                @click="$emit('open-categories')"
            >
                Categorie
            </button>

            <button
                type="submit"
                class="hidden lg:block rounded-btn px-4 py-2 bg-brand-900 text-brand-100 font-semibold"
            >
                Cerca
            </button>
        </form>
    `
};
