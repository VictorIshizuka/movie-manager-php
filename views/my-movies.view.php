<section class="w-full grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 mt-8 px-20">
  <?php if (count($myMovies) > 0): ?>
    <?php foreach ($myMovies as $movie): ?>

      <?php require '../views/components/card-movie.php' ?>

    <?php endforeach; ?>
  <?php endif; ?>
</section>