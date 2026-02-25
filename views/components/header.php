<?php
$classActive = 'bg-gray-800 text-purple-400 font-bold rounded-sm';
$classDefault = 'hover:text-white transition';

$classExplorar = ($view == 'index') ? $classActive : $classDefault;
$classMyMovies = ($view == 'my-movies') ? $classActive : $classDefault;
?>

<header class="text-gray-400 border-b border-gray-300/20">
  <nav class="grid grid-cols-3 items-center px-6 py-4">

    <div class="flex justify-start">
      <img src="images/logo-ab.png" class="w-12" alt="logo ab" />
    </div>

    <div class="flex justify-center">
      <ul class="flex items-center gap-2 p-1">
        <li>
          <a href="/" class="flex items-center gap-2 px-4 py-2 text-sm <?= $classExplorar ?> transition-all">
            <i class="ph ph-popcorn"></i>
            Explorar
          </a>
        </li>
        <?php if (auth()): ?>
          <li>
            <a href="/my-movies" class="flex items-center gap-2 px-4 py-2 text-sm <?= $classMyMovies ?> transition-all">
              <i class="ph ph-film-slate"></i>
              Meus filmes
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="flex justify-end items-center">
      <ul class="flex items-center gap-4">
        <?php if (auth()): ?>
          <li class="text-sm border-r border-gray-800 pr-4 italic">
            Olá, <span class="text-white font-semibold"><?= strstr(auth()->name, ' ', true); ?></span>
          </li>
          <li>
            <a href="/logout" class="p-2 bg-gray-800 hover:bg-red-500/20 hover:text-red-500 rounded-sm transition-colors" title="Sair">
              <i class="ph ph-sign-out"></i>
            </a>
          </li>
        <?php else: ?>
          <li>
            <a href="<?= $auth_link['path'] ?>" class="text-sm font-bold uppercase tracking-widest hover:text-purple-400 transition-colors">
              <?= $auth_link['label'] ?>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

  </nav>
</header>