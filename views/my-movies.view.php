
<section class="w-full grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 mt-8 px-20">
  <?php if (count($myMovies) > 0): ?>
    <?php foreach ($myMovies as $movie): ?>

      <div class="group relative aspect-[2/3] overflow-hidden rounded-md bg-gray-900 border border-gray-800 transition-transform hover:scale-105 duration-300 shadow-lg">

        <img src="<?= $movie->image ?>"
          class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:opacity-50 transition-opacity"
          alt="<?= $movie->title ?>">

        <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-transparent to-transparent"></div>

        <div class="absolute bottom-0 left-0 right-0 p-4">

          <div class="flex items-center gap-1 text-yellow-500 text-xs font-bold mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 fill-current" viewBox="0 0 20 20">
              <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg>
            <span><?= $movie->count_note ?></span>
          </div>

          <h3 class="text-lg font-bold text-white font-rammetto leading-tight truncate">
            <?= $movie->title ?>
          </h3>

          <p class="text-gray-400 text-xs mt-1 font-sans">
            <?= $movie->year_release ?> • <?= $movie->category_name ?>
          </p>
        </div>

        <!-- <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
          <button class="bg-purple-600 text-white p-2 rounded-full shadow-xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </button>
        </div> -->

      </div>

    <?php endforeach; ?>
  <?php endif; ?>
</section>