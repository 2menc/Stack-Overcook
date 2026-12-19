import { RecipesList } from "../components/RecipesList.js";

export const Home = {
    components: { RecipesList, /*CategoriesList*/ },

    data() {
        return {
            recipes: [],
            loading: true,
            error: null
        };
    },

    async mounted(){
        try {
            this.recipes /*= await get recipes*/ //TODO
        } catch(e) {
            console.error(e);
            this.error = "Cannot load recipes data";
        } finally {
            this.loading = false;
        }
    },

    template: 
    `
    <h2 class="title">Ricette rilevanti</h2>
    <p v-if="loading" class="current-state">Caricamento ricette...</p>
    <p v-else-if="error" class="loading-error">Errore nel caricamento delle ricette.</p>
    <p v-else-if="!recipes.length" class="current-state">Nessuna ricetta disponibile.</p>
    
    <recipes-list v-else :recipes="recipes"></recipes-list>
    `
}