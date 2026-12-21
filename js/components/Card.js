export const Card = {
    props: {
        recipe: {
            required: true
        }
    },

    template:
    `
    <article class="w-full aspect-[173/200] md:aspect-[7/6] overflow-hidden rounded-card">

        <img :src="recipe.image"
             :alt="recipe.name"
             class="w-full h-2/3 object-cover">

        <div class="h-1/3 flex flex-col justify-center px-3 bg-brand-0'' text-brand-100">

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