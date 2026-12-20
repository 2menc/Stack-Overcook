import { RecipesList } from "../components/RecipesList.js";
import { SkeletonCard } from "../components/SkeletonCard.js";

export const Home = {
    components: { RecipesList, SkeletonCard, /*Sidebar*/ },

    data() {
        return {
            recipes: [],
            loading: true,
            error: null,
        };
    },

    async mounted(){
        try {
            this.recipes = await getRecipes();
        } catch(e) {
            console.error(e);
            this.error = "Cannot load recipes data";
        } finally {
            this.loading = true;
        }
    },

    template: 
    ` 
    <h2 class="title">Ricette rilevanti</h2>

    <!-- DESKTOP side bar -->
    <aside class="hiddem lg:block w-56 shrink-0">
        <sidebar/>
    </aside>

    <!-- MOBILE "side bar" (category button) -->


    <!-- GRID SECTION -->
    
    <!-- skeleton loading cards -->
    <div 
        v-if="loading" 
        class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-2.5 mt-2">

        <skeleton-card 
            v-if="loading" 
            
            v-for="n in 12" 
            :key="n"
            
            :class="{
                'hidden md:block': n>8 && n<=9,
                'hidden lg:block': n>9
            }"
        />
    </div>

    <p v-else-if="error" class="error">Errore nel caricamento delle ricette.</p>
    <p v-else-if="!recipes.length" class="current-state">Nessuna ricetta disponibile.</p>
    
    <recipes-list v-else :recipes="recipes"></recipes-list>
    `
}