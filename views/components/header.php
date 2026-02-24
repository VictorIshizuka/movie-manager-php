<?php

$classActive = 'bg-gray-800 text-purple-400 font-bold rounded-sm';

$classDefault = 'hover:text-white transition';

if ($view == 'index') {
  $classExplorar = $classActive;
}

if ($view == 'my-movies') {
  $classMyMovies = $classActive;
}

?>

<header class="text-gray-400 border-b border-gray-300/20">
  <nav class="flex justify-between items-center px-6 py-4">
    <img src="images/logo-ab.png" class="w-12" alt="logo ab" />
    <ul class="flex items-center gap-4 text-gray-400 p-1">
      <li class="">
        <a href="/" class="flex-1 gap-2 flex items-center <?= $classExplorar ?? $classDefault ?> p-2 text-center transition-all">
          <i class="ph ph-popcorn"></i>
          Explorar
        </a>
      </li>
      <?php if (auth()): ?>
        <li class="">
          <a href="/my-movies" class="flex-1  flex gap-2 items-center  <?= $classMyMovies ?? $classDefault  ?> p-2 text-center transition-all">
            <i class="ph ph-film-slate"></i>
            Meus filmes
          </a>
        </li>
      <?php endif; ?>
    </ul>
    <ul class="flex space-x-4">
      <?php if (auth()): ?>
        <li class="border-r border-gray-500/20 px-2">Ola, <?= strstr(auth()->name, ' ', true); ?></li>
        <li>
          <a href="/logout" class="p-1 bg-gray-500/20 rounded-sm text-md">
            <i class="ph ph-sign-out"></i>
          </a>
        </li>
      <?php else: ?>
        <li>
          <a href="<?= $auth_link['path'] ?>" class="hover:underline">
            <?= $auth_link['label'] ?>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</header>