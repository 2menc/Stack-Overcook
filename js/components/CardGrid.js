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
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3
                gap-x-4 gap-y-2.5 mt-2"
         :aria-busy="loading">

        <template v-if="loading">
            <skeleton-card
                v-for="n in 12"
                :key="n"
                :class="{
                    'hidden md:block': n > 8 && n <= 9,
                    'hidden lg:block': n > 9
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