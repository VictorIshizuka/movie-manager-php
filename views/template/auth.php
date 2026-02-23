<body class=" max-w-screen min-h-screen bg-gray-950 p-6 flex">
  <div class="flex flex-1 max-h-screen">
    <div class="hidden md:flex flex-1 relative items-end justify-start p-12 overflow-hidden bg-gray-900 rounded-sm">
      <img src="https://images.unsplash.com/photo-1485846234645-a62644f84728?q=80&w=2059"
        class="absolute inset-0 w-full h-full object-cover opacity-40" alt="Cinema background">
      <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-transparent to-gray-950/50"></div>

      <div class="relative z-10 max-w-lg font-rammetto">
        <div class="text-gray-300 tracking-tighter text-md mb-2">ab filmes</div>
        <h1 class="text-2xl font-bold text-white leading-tight tracking-wide">
          O guia definitivo para os <br>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-700 to-purple-400">
            amantes do cinema
          </span>
        </h1>
        <p class="mt-4 text-gray-400 text-sm">Descubra, avalie e organize sua estante de obras favoritas.</p>
      </div>
    </div>

    <?php

    $errors = flash()->get("validations_{$view}") ?? [];
    // var_dump($erros);

    function get_error($errors, $field)
    {
      if (isset($errors[$field])) {
        return is_array($errors[$field]) ? $errors[$field][0] : $errors[$field];
      }
      return null;
    }
    ?>

    <div class="flex-1 flex items-start justify-center p-6 pt-24 bg-gray-950">
      <?php require "../views/{$view}.view.php" ?>
    </div>
  </div>

</body>