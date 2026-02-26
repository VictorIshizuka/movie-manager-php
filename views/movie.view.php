<section class="flex flex-col md:flex-row gap-12">
  <div class="flex-none w-full md:w-1/3">
    <img src="<?= $movie->image ?>"
      class="w-full aspect-[2/3] object-cover rounded-lg"
      alt="<?= $movie->title ?>">
  </div>

  <div class="flex-1 space-y-6">
    <header>
      <h1 class="text-4xl font-bold text-white font-rammetto leading-tight">
        <?= $movie->title ?>
      </h1>
      <p class="text-purple-400 font-semibold mt-2">
        <?= $movie->year_release ?> • <?= $movie->category_name ?>
      </p>
    </header>

    <div class="flex gap-2">
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <?php if ($movie->note_movie >= $i): ?>
          <i class="ph-fill ph-star text-purple-600"></i>
        <?php elseif ($movie->note_movie > ($i - 1) && $movie->note_movie < $i): ?>
          <i class="ph-fill ph-star-half text-purple-600"></i>
        <?php else: ?>
          <i class="ph ph-star text-gray-600"></i>
        <?php endif; ?>
      <?php endfor; ?>
      <span class="text-xs text-gray-400 ml-1 font-sans">
        (<?= ($movie->count_note == 1) ? $movie->count_note . " Avaliação" : ($movie->count_note ?? 0) . " Avaliações" ?> )
      </span>

    </div>

    <!-- <button  class="bg-purple-700 hover:bg-purple-600 px-4 py-2 rounded-sm font-bold text-white uppercase tracking-widest transition-all">
      Assistir Trailer
    </button> -->

    <div class="prose prose-invert">
      <h3 class="text-gray-400 uppercase tracking-widest text-xs font-bold">Sinopse</h3>
      <p class="text-gray-300 leading-relaxed mt-2">
        <?= $movie->description ?>
      </p>
    </div>
  </div>

</section>


<?php if (!empty($moviesCategoryEqual)): ?>
  <section class="mt-20">
    <h2 class="text-xl font-bold text-white mb-6">Filmes Similares</h2>

    <?php foreach ($moviesCategoryEqual as $movie): ?>

      <?php require '../views/components/card-movie.php' ?>

    <?php endforeach; ?>
  </section>

<?php endif; ?>

<div class="w-full flex justify-between items-center mt-6">

  <h2 class="text-xl font-bold text-white">Avaliações</h2>
  <a href="<?= auth() ? "?id=$movie->id&avaliar=true" : '/login'  ?>"
    class=" flex gap-2 items-center bg-purple-700 hover:bg-purple-600 px-4 py-2 rounded-sm font-semibold text-white tracking-widest transition-all">
    <i class="ph-fill ph-star"></i> Avaliar Filme
  </a>
</div>

<section class="mt-12 space-y-8 w-full">
  <?php if (!empty($reviews)): ?>
    <?php foreach ($reviews as $review): ?>
      <div class="bg-gray-900/40 border border-gray-800 p-6 rounded-sm">
        <div class="flex justify-between items-start mb-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-900/50 rounded-full flex items-center justify-center text-purple-400 font-bold">
              <?= strtoupper(substr($review->name_user_comment, 0, 1)) ?>
            </div>
            <div>
              <h4 class="text-white font-semibold leading-none"><?= $review->name_user_comment ?></h4>
              <div class="flex text-purple-500 text-xs mt-2 gap-0.5">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="<?= $i <= $review->note ? 'ph-fill' : 'ph' ?> ph-star"></i>
                <?php endfor; ?>
              </div>
            </div>
          </div>
        </div>

        <p class="text-gray-400 text-sm leading-relaxed italic">
          "<?= $review->comment ?>"
        </p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="text-gray-600 italic">Nenhuma avaliação ainda. Seja o primeiro a avaliar!</p>
  <?php endif; ?>
</section>

<!-- modal create evaluation -->
<?php require "../views/components/modal-create-evaluation.php" ?>