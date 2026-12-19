export const RecipesList = {
    props: { recipes: {type: Array, required: true} },
    
    methods: {
        get(id) {
            for(r in recipes) {
                if(r.id === id) return r;
            }
        }
    },

    /**
     * generic recipes list template div
     */
    template:
    `
    <div class="recipes-list">
        <article v-for="recipe in recipes" : key="recipe.id">
            <img :src="recipe.image" alt="">
            <h3>({ recipe.name })</h3>
            <p>({ recipe.categoryName }) · ({ recipe.creator })</p>
        </article>    
    </div>
    `
}