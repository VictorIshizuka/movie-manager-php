<body class="bg-gray-950 h-screen overflow-hidden font-nunito p-6">

  <div class="flex h-full w-full">

    <div class="hidden md:flex flex-1 relative items-end justify-start p-12 overflow-hidden bg-gray-900">
      <img src="https://images.unsplash.com/photo-1485846234645-a62644f84728?q=80&w=2059"
        class="absolute inset-0 w-full h-full object-cover opacity-40 rounded-md" alt="Cinema background">
      <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-transparent to-gray-950/50"></div>

      <div class="relative z-10 max-w-lg font-rammetto">
        <div class="text-gray-400 tracking-tighter text-md mb-2">ab filmes</div>
        <h1 class="text-2xl font-bold text-white leading-tight tracking-wide">
          O guia definitivo para os <br>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-700 to-purple-400">
            amantes do cinema
          </span>
        </h1>
        <p class="mt-4 text-gray-400 text-sm font-sans">Descubra, avalie e organize sua estante de obras favoritas.</p>
      </div>
    </div>

    <div class="flex-1 flex justify-center overflow-y-auto pt-24 px-6">
      <div class="w-full max-w-sm">

        <div class="mb-8 flex items-center text-gray-400 bg-gray-900 border border-gray-800 rounded-sm p-1">
          <a href="/login" class="flex-1 <?= $view === 'login' ? 'bg-gray-800 text-purple-400 font-bold' : 'hover:text-white' ?> py-2 text-center transition-all rounded-sm">Login</a>
          <a href="/register" class="flex-1 <?= $view === 'register' ? 'bg-gray-800 text-purple-400 font-bold' : 'hover:text-white' ?> py-2 text-center transition-all rounded-sm">Cadastro</a>
        </div>

        <div class="h-10 flex flex-col justify-center mb-2">
          <h2 class="text-2xl font-bold text-white font-rammetto leading-none">
            <?= $view == 'login' ? 'Acesse sua conta' : 'Crie sua conta' ?>
          </h2>
          <p class="<?= $view == 'register' ? 'invisible' : '' ?> text-gray-500 text-sm mt-2">
            Preencha seus dados para continuar.
          </p>
        </div>

        <div class="min-h-[50px]">
          <?php if ($validacao = flash()->get("validation_{$view}")): ?>
            <div class="border-red-500/80 bg-red-500/40 text-red-500/80 px-4 py-1 rounded-md border-2 text-sm font-bold">
              <?= $validacao[0] ?>
            </div>
          <?php endif; ?>
          <?php if ($message = flash()->get('message')): ?>

            <div class="border-green-500/80 bg-green-500/40 text-green-500/80 px-4 py-1 rounded-md border-2 text-sm font-bold">

              <?= $message ?>

            </div>

          <?php endif; ?>
        </div>

        <?php require "../views/{$view}.view.php" ?>
      </div>
    </div>
  </div>

</body>