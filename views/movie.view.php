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
          <i class="ph-fill ph-star"></i>
        <?php elseif ($movie->note_movie > ($i - 1) && $movie->note_movie < $i): ?>
          <i class="ph-fill ph-star-half"></i>
        <?php else: ?>
          <i class="ph ph-star text-gray-600"></i>
        <?php endif; ?>
      <?php endfor; ?>
      <span class="text-xs text-gray-400 ml-1 font-sans">
        (<?= $movie->count_note == 1 ? $movie->count_note . " Avaliação" : $movie->count_note ?? 0 . " Avaliações" ?> )
      </span>

      <!-- <button class="bg-purple-700 hover:bg-purple-600 px-6 py-3 rounded-sm font-bold text-white uppercase tracking-widest transition-all">
        Assistir Trailer
      </button>
      <button class="border border-gray-800 hover:bg-gray-800 px-6 py-3 rounded-sm font-bold text-gray-400 transition-all">
        Favoritar
      </button> -->
    </div>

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

<div class="w-full flex justify-between items-center">

  <h2 class="text-xl font-bold text-white mb-6">Avaliações</h2>
  <a href="?id=<?= $movie->id ?>&avaliar=true"
    class="flex gap-2 items-center bg-purple-700 hover:bg-purple-600 px-4 py-2 rounded-sm font-semibold text-white tracking-widest transition-all">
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
              <?= strtoupper(substr($review->user_name, 0, 1)) ?>
            </div>
            <div>
              <h4 class="text-white font-semibold leading-none"><?= $review->user_name ?></h4>
              <div class="flex text-yellow-500 text-xs mt-2 gap-0.5">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="<?= $i <= $review->note ? 'ph-fill' : 'ph' ?> ph-star"></i>
                <?php endfor; ?>
              </div>
            </div>
          </div>
          <span class="text-gray-600 text-xs italic font-sans"><?= $review->created_at ?></span>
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

<!-- modal -->
<?php if (isset($_GET['avaliar'])): ?>
  <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/80 backdrop-blur-sm">
    <div class="bg-gray-900 border border-gray-800 w-full max-w-lg rounded-md overflow-hidden shadow-2xl">

      <div class="p-6 border-b border-gray-800 flex justify-between items-start">
        <div class="flex gap-4">
          <img src="<?= $movie->image ?>" class="w-16 aspect-[2/3] object-cover rounded-sm shadow-lg">
          <div>
            <h3 class="text-white font-bold text-lg leading-tight"><?= $movie->title ?></h3>
            <p class="text-purple-400 font-semibold mt-2">
              <?= $movie->year_release ?> • <?= $movie->category_name ?>
            </p>
          </div>
        </div>
        <a href="?id=<?= $movie->id ?>" class="text-gray-500 hover:text-white transition-colors">
          <i class="ph ph-x text-2xl"></i>
        </a>
      </div>

      <form action="/create-evaluation" method="POST" class="p-6 space-y-6">
        <input type="hidden" name="movie_id" value="<?= $movie->id ?>">

        <div>
          <label class="text-gray-400 text-xs uppercase font-semibold tracking-widest block mb-3">Sua Avaliação:</label>
          <div class="flex flex-row-reverse justify-end gap-2">
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <input type="radio" name="rating" value="<?= $i ?>" id="star-<?= $i ?>" class="hidden peer">
              <label for="star-<?= $i ?>" class="ph ph-star text-2xl cursor-pointer text-gray-700 peer-checked:text-purple-500 peer-checked:ph-fill hover:text-purple-500 hover:ph-fill transition-all"></label>
            <?php endfor; ?>
          </div>
        </div>

        <div>
          <label class="text-gray-400 text-xs uppercase font-bold tracking-widest block mb-2">Comentário</label>
          <textarea name="comment" rows="4" placeholder="O que você achou do filme?"
            class="w-full bg-gray-950 border border-gray-800 rounded-sm p-3 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all resize-none"></textarea>
        </div>

        <div class="flex justify-end items-center gap-4 text-xs">
          <a href="?id=<?= $movie->id ?>" class="p-2 text-gray-400 hover:text-white transition-colors font-semibold tracking-widest">Cancelar</a>
          <button type="submit" class="bg-purple-700 hover:bg-purple-600 p-2 rounded-sm font-semibold text-white tracking-widest transition-all">
            Publicar
          </button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>