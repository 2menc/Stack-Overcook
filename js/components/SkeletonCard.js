export const SkeletonCard = {
    template: 
    `
    <article class="w-full aspect-[173/200] md:aspect-[7/6] overflow-hidden
        rounded-card motion-safe:animate-pulse"
        aria-hidden="true">

        <!-- Image -->
        <div class="h-2/3 bg-neutral-200"></div>

        <!-- Recipe information -->
        <div class="h-1/3 flex flex-col justify-center
                    gap-2 px-3 bg-neutral-300">

            <!-- recipe name -->
            <div class="h-4 w-4/5 rounded bg-neutral-400"></div>

            <!-- category and creator -->
            <div class="h-3 w-3/5 rounded bg-neutral-400"></div>
        </div>

    </article>
    `
};