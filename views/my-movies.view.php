<section class="w-full grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 mt-8 px-20">
  <?php if (count($myMovies) > 0): ?>
    <?php foreach ($myMovies as $movie): ?>

      <?php require '../views/components/card-movie.php' ?>

    <?php endforeach; ?>
  <?php elseif (!empty($searchValue)): ?>

    <div class="absolute inset-0 flex flex-col items-center justify-center ">
      <i class="ph ph-film-slate" style="font-size:32px;"></i>
      <div class="flex items-center flex-col">
        <p>Nenhum filme encontrado com "<?= $searchValue ?>"</p>
        <p>Que tal tentar outra busca?</p>
      </div>
      <a href="/my-movies" class=" p-2  shadow-xl hover:underline">
        X Limpar filtro
      </a>
    </div>
  <?php else: ?>
    <div class="absolute inset-0 flex flex-col items-center justify-center gap-4">
      <i class="ph ph-film-slate" style="font-size:32px;"></i>
      <p>Desculpe! Não há filmes para explorar no momento</p>
      <p>Adicione um novo filme em seu catálogo.</p>
      <a href="/my-movies" class=" p-2  shadow-xl hover:underline">
        + Novo Filme
      </a>
    </div>
  <?php endif; ?>
</section>