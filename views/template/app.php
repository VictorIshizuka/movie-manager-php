<body class="bg-gray-950">

  <?php require "../views/components/header.php" ?>

  <main class="text-gray-400 p-12">

    <?php if ($view == 'my-movies' || $view == 'index'): ?>
      <div class="w-full flex justify-between items-center px-20">
        <div class="text-2xl font-bold font-rammetto text-white">Explorar</div>
        <div class="mb-1 flex space-x-2">
          <form class=" <?= $view == 'my-movies' ? 'border-r border-gray-400/20 pr-2' : '' ?>">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="ph ph-magnifying-glass"></i>
              </div>
              <input type="search" name="search" placeholder="Pesquisar filme" value="<?= $searchValue ?? '' ?>"
                class="w-full pl-10 pr-4 py-2 rounded-sm bg-transparent border border-gray-400/40 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
            </div>
          </form>

          <?php if ($view == 'my-movies'): ?>
            <a href="/create-movie"
              class=" p-2 bg-purple-700 flex items-center gap-2 hover:bg-purple-600 text-white text-sm font-semibold rounded-sm transition-all shadow-lg shadow-purple-900/40 tracking-widest">
              <i class="ph ph-plus"></i> <span>Novo</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($validacao = flash()->get("validation_{$view}")): ?>
      <div class="border-red-500/80 bg-red-500/40 text-red-500/80 px-4 py-1 rounded-md border-2 text-sm font-bold  w-full max-w-4xl mx-auto">
        <?= $validacao[0] ?>
      </div>
    <?php endif; ?>
    <?php if ($message = flash()->get('message')): ?>

      <div class="border-green-500/80 bg-green-500/40 text-green-500/80 px-4 py-1 rounded-md border-2 text-sm font-bold w-full max-w-4xl mx-auto mb-4">

        <?= $message ?>

      </div>

    <?php endif; ?>
    <?php require "../views/{$view}.view.php" ?>
  </main>

  <script>
    function previewImage(event) {
      const input = event.target;
      const preview = document.getElementById('preview');
      const placeholder = document.getElementById('placeholder');

      if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.classList.remove('hidden');
          placeholder.classList.add('hidden');
        }

        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>

</body>