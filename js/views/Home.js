import { CardGrid } from "../components/CardGrid.js";
import { Sidebar } from "../components/Sidebar.js";

export const Home = {
    components: { CardGrid, Sidebar },

    data() {
        return {
            recipes: [],
            categories: [],
            loading: true,
            error: null
        };
    },

    methods: {
        filterByCategory(category) {
            console.log("Selected category:", category)
            // TODO
        }
    },

    async mounted(){
        try {
            //this.recipes = await getRecipes();
            // TODO uncomment when implemented
        } catch(e) {
            console.error(e);
            this.error = "Cannot load recipes data";
        } finally {
            this.loading = false;
        }
    },

    template: 
    `
    <div class="flex items-stretch gap-6">

        <!-- Desktop sidebar -->
        <aside class="hidden lg:block w-56 shrink-0 bg-brand-900 text-brand-100 rounded-card p-4">
            <sidebar
                :categories="categories"
                @select-category="filterByCategory"
            />
        </aside>

        <!-- Main content -->
        <section class="flex-1 min-w-0">

            <h2 class="title mb-4 text-brand-900">
                Ricette rilevanti
            </h2>

            <!-- Mobile category button -->
            <button
                type="button"
                class="lg:hidden mb-4 px-4 py-2 rounded-full
                       bg-brand-100 text-brand-900 font-semibold"
            >
                Categorie
            </button>

            <!-- Recipes -->
            <p v-if="error" class="error">
                Errore nel caricamento delle ricette.
            </p>

            <p v-else-if="!loading && !recipes.length"
               class="current-state">
                Nessuna ricetta disponibile.
            </p>

            <card-grid
                v-else
                :recipes="recipes"
                :loading="loading"
            />

        </section>

    </div>
    `
}