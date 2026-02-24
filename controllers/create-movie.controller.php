<?php

if (! auth()) {

  abort(403);
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
  $categories = $database->query("SELECT * FROM categories")->fetchAll();
  view('create-movie', compact('categories'));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $user_id = auth()->id;

  $title = $_POST['title'];
  $description = $_POST['description'];
  $year_release = $_POST['year_release'];
  $category_id = $_POST['category_id'];
  // dd($_POST);
  $validation = Validation::validate(
    [
      'title' => ['required', 'min:3'],
      'description' => ['required'],
      'year_release' => ['required']
    ],
    $_POST
  );

  $category = $database->query(
    "SELECT * FROM  categories WHERE id = :category_id",
    Category::class,
    compact('category_id')
  )->fetch();

  if ($validation->isInvalid('create-movie')) {
    header('Location: /create-movie');
    exit();
  }

  if (!$category) {
    flash()->push('validation_create_movie', 'Categoria não existe no sistema.');
    header('Location: /create-movie');
    exit();
  }

  $fileName = md5(rand());

  $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

  $image = "images/$fileName.$extension";
  $destination = __DIR__ . "/../public/" . $image;

  if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {

    $database->query(
      "INSERT INTO movies ( title, description, year_release, user_id, category_id, image )
              VALUES ( :title, :description, :year_release, :user_id, :category_id, :image );",
      params: compact('title', 'description', 'year_release', 'user_id', 'category_id', 'image')
    );

    flash()->push('message', 'Filme cadastrado com sucesso!');
    header("Location: /my-movies");
    exit();
  } else {
    flash()->push('validation_create-movie', ['Falha ao salvar a capa do filme.']);
    header('Location: /create-movie');
    exit();
  }
}
