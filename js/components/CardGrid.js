import { Card } from "./Card.js";
import { SkeletonCard } from "./SkeletonCard.js";

export const CardGrid = {
    components: { Card, SkeletonCard },

    props: {
        recipes: {
            type: Array,
            required: true
        },
        loading: {
            type: Boolean,
            required: true
        }
    },

    template:
    `
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4" :aria-busy="loading">

        <template v-if="loading">
            <skeleton-card
                v-for="n in 9"
                :key="n"
                }"
            />
        </template>

        <template v-else>
            <card
                v-for="recipe in recipes"
                :key="recipe.id"
                :recipe="recipe"
            />
        </template>

    </div>
    `
};