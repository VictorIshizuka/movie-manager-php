<?php


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location:/movie?id=" .  $_POST['movie_id']);
  exit();
}

if (!auth()) {
  abort(403);
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $comment = $_POST['comment'];
  $note = $_POST['rating'];
  $user_id = auth()->id;
  $movie_id = $_POST['movie_id'];

  $validation = Validation::validate([
    'comment' => ['required'],
    'note' => ['required'],
  ], $POST);

  if ($validation->isInvalid('evaluation')) {
    header('Location:/movie?id=' . $movie_id);
  }

  $database->query(
    "INSERT INTO evaluation ( comment, note, user_id, movie_id )
              VALUES ( :comment, :note, :user_id, :movie_id);",
    params: compact('comment', 'note', 'user_id', 'movie_id')
  );

  flash()->push('message', 'Avaliação enviada com sucesso!');
  header("Location:/movie?id=" .  $_POST['movie_id']);
}
