<?php

if (!auth()) abort(403);

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $categories = Category::all();
  view('create-movie', compact('categories'));
  exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $validation = Validation::validate([
    'title' => ['required', 'min:3'],
    'description' => ['required'],
    'year_release' => ['required'],
    'category_id' => ['required']
  ], $_POST);

  if ($validation->isInvalid('create-movie')) {
    header('Location: /create-movie');
    exit();
  }

  $fileName = md5(rand());
  $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
  $image = "images/$fileName.$extension";
  $destination = __DIR__ . "/../public/" . $image;

  if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {

    Movie::create([
      'title' => $_POST['title'],
      'description' => $_POST['description'],
      'year_release' => $_POST['year_release'],
      'user_id' => auth()->id,
      'category_id' => $_POST['category_id'],
      'image' => $imagePath
    ]);

    flash()->push('message', 'Filme cadastrado com sucesso!');
    header("Location: /my-movies");
  } else {
    flash()->push('validation_create-movie', ['Falha ao salvar a capa do filme.']);
    header('Location: /create-movie');
  }
  exit();
}
