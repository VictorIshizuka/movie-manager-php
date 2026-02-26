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
              <input type="radio" name="note" value="<?= $i ?>" id="star-<?= $i ?>"  class="hidden peer">
              <label for="star-<?= $i ?>" class="ph ph-star text-2xl cursor-pointer text-gray-700 peer-checked:text-purple-500 peer-checked:ph-fill hover:text-purple-500 hover:ph-fill transition-all"></label>
            <?php endfor; ?>
          </div>
          <div class="h-5 mt-1">
            <?php if ($error = get_error($errors, 'note')): ?>
              <p class="text-red-500 text-[10px] ml-1 animate-pulse italic leading-none">
                <?= $error ?>
              </p>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <label class="text-gray-400 text-xs uppercase font-bold tracking-widest block mb-2">Comentário</label>
          <textarea name="comment" rows="4" placeholder="O que você achou do filme?"
            class="<?= get_error($errors, 'comment') ? 'border-red-500' : 'border-gray-800' ?> w-full bg-gray-950 border border-gray-800 rounded-sm p-3 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all resize-none"></textarea>
          <div class="h-5 mt-1">
            <?php if ($error = get_error($errors, 'comment')): ?>
              <p class="text-red-500 text-[10px] ml-1 animate-pulse italic leading-none">
                <?= $error ?>
              </p>
            <?php endif; ?>
          </div>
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