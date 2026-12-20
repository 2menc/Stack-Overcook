export const Card = {
    props: {
        recipe: {
            required: true
        }
    },

    template:
    `
    <article class="w-full aspect-[173/200] overflow-hidden rounded-card">

        <img :src="recipe.image"
             :alt="recipe.name"
             class="w-full h-[65%] object-cover">

        <div class="h-[35%] flex flex-col justify-center
                    gap-2 px-3 bg-white">

            <h3 class="font-semibold truncate">
                {{ recipe.name }}
            </h3>

            <p class="text-sm truncate">
                {{ recipe.categoryName }} · {{ recipe.creator }}
            </p>

        </div>
    </article>
    `
};