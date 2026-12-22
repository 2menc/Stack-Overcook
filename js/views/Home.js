import { CardGrid } from "../components/CardGrid.js";
import { Sidebar } from "../components/Sidebar.js";
import { SearchBar } from "../components/SearchBar.js";
import { CategorySheet } from "../components/CategorySheet.js";
import { getCategories, getRecipes } from "../data.js"

export const Home = {
    components: { CardGrid, Sidebar, SearchBar, CategorySheet},

    data() {
        return {
            recipes: [],
            categories: [],
            keyword: "",
            selectedCategory: "",
            sheetOpen: false,
            loading: true,
            error: null
        };
    },

    methods: {
        async filterByCategory(category) {
            this.selectedCategory = category;
            await this.queryRecipes();
            console.log("Selected category:", category);
        },
        async searchRecipes(kw) {
            await this.queryRecipes();
            console.log("Search keyword:", kw);
        },
        async resetFilters() {
            this.selectedCategory = "";
            this.keyword = "";
            await this.queryRecipes();
        },
        async queryRecipes() {
            this.loading = true;
            this.error = null;
            try {
                this.recipes = await getRecipes({
                    cat: this.selectedCategory,
                    kw: this.keyword.trim()
                });
            } catch (e) {
                console.error(e);
                this.error = "Cannot load recipes data";
            } finally {
                this.loading = false;
            }
      }
    },

    async mounted(){
        try {
            this.recipes = await getRecipes();
            this.categories = await getCategories();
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
        <div class="sticky top-24 self-start h-fit hidden lg:block
            w-56 shrink-0 min-h-46
            bg-brand-900 text-brand-100 rounded-card p-4">

            <sidebar
                :categories="categories"
                :selected-category="selectedCategory"
                @select-category="filterByCategory"
            />
        </div>

        <!-- Main content -->
        <section class="flex-1 min-w-0">

            <h2 class="title mb-4 text-brand-900">
                Ricette rilevanti
            </h2>

            <search-bar
                v-model:keyword="keyword"
                @search="searchRecipes"
                @open-categories="sheetOpen = true"
            />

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

        <category-sheet
            :open="sheetOpen"
            :categories="categories"
            :selected-category="selectedCategory"
            :results-count="recipes.length"
            @close="sheetOpen = false"
            @select-category="filterByCategory"
            @reset="resetFilters"
        />

    </div>
`
}
