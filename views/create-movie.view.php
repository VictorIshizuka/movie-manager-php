<form action="/create-movie" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-8 w-full max-w-4xl mx-auto p-8">

  <div class="flex-none w-full md:w-64">
    <label for="image-upload" class="relative cursor-pointer group block aspect-[2/3] w-full bg-gray-900 border-2 border-dashed border-gray-800 rounded-lg overflow-hidden hover:border-purple-600 transition-all">
      <img id="preview" class="absolute inset-0 w-full h-full object-cover hidden" src="" />

      <div id="placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-600 group-hover:text-purple-500 transition-colors text-5xl">
        <i class="ph ph-upload-simple"></i>
        <span class="text-xs tracking-widest font-bold">Fazer Upload</span>
      </div>

      <input id="image-upload" name="image" type="file" class="hidden" accept="image/*" onchange="previewImage(event)" />
    </label>
    <div class="h-5 mt-1">
      <?php if ($error = get_error($errors, 'image')): ?>
        <p class="text-red-500 text-[10px] italic leading-none"><?= $error ?></p>
      <?php endif; ?>
    </div>
  </div>

  <div class="flex-1 space-y-4">
    <h2 class="text-1xl font-bold text-white font-nunito">Novo Filme</h2>

    <div class="mb-1">
      <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
          <i class="ph ph-film-slate"></i>
        </div>
        <input type="text" name="title" placeholder="Título" class="w-full pl-10 pr-4 py-3 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
      </div>
      <div class="h-5 mt-1">
        <?php if ($error = get_error($errors, 'title')): ?>
          <p class="text-red-500 text-[10px] ml-1 animate-pulse italic leading-none">
            <?= $error ?>
          </p>
        <?php endif; ?>
      </div>
    </div>

    <div class="flex gap-4">

      <div class="mb-1">
        <div class="flex-1 relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
            <i class="ph ph-calendar-blank"></i>
          </div>
          <input type="number" name="year_release" placeholder="Ano" min="1900" max="2100" step="1" class="w-full pl-10 pr-4 py-3 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600">
        </div>
        <div class="h-5 mt-1">
          <?php if ($error = get_error($errors, 'year_release')): ?>
            <p class="text-red-500 text-[10px] ml-1 animate-pulse italic leading-none">
              <?= $error ?>
            </p>
          <?php endif; ?>
        </div>
      </div>

      <div class="mb-1">
        <div class="flex-1 relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-600">
            <i class="ph ph-tag"></i>
          </div>
          <select name="category_id" class="w-full pl-10 pr-4 py-3 rounded-sm bg-gray-950 border border-gray-800 text-gray-400 focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all appearance-none cursor-pointer">
            <option value="" selected disabled>Categoria</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
            <?php endforeach; ?>
          </select>
          <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-600">
            <i class="ph ph-caret-down"></i>
          </div>
        </div>
        <div class="h-5 mt-1">
          <?php if ($error = get_error($errors, 'category_id')): ?>
            <p class="text-red-500 text-[10px] ml-1 animate-pulse italic leading-none">
              <?= $error ?>
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="mb-1">
      <div class="relative">
        <textarea name="description" rows="5" placeholder="Descrição" class="w-full p-4 rounded-sm bg-transparent border border-gray-800 text-white focus:outline-none focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition-all placeholder:text-gray-600 resize-none"></textarea>
      </div>
      <div class="h-5 mt-1">
        <?php if ($error = get_error($errors, 'description')): ?>
          <p class="text-red-500 text-[10px] ml-1 animate-pulse italic leading-none">
            <?= $error ?>
          </p>
        <?php endif; ?>
      </div>
    </div>

    <div class="flex items-center justify-end gap-6">
      <a href="/my-movies" class="text-gray-400 hover:text-white transition-colors uppercase text-xs font-bold tracking-widest">Cancelar</a>
      <button type="submit" class="py-2 px-4 bg-purple-700 hover:bg-purple-600 text-white font-semibold rounded-sm transition-all shadow-lg shadow-purple-900/40 uppercase tracking-widest">
        Salvar
      </button>
    </div>
  </div>
</form>