<?php

if (!auth()) abort(403);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $movie_id = $_POST['movie_id'];

  $validation = Validation::validate([
    'comment' => ['required'],
    'note' => ['required'],
  ], $_POST);
  
  if ($validation->isInvalid('movie')) {
    header('Location: /movie?id=' . $movie_id.'&avaliar=true');
    exit();
  }

  Evaluation::create([
    'comment' => $_POST['comment'],
    'note' => $_POST['note'],
    'user_id' => auth()->id,
    'movie_id' => $movie_id
  ]);

  flash()->push('message', 'Avaliação enviada!');
  header("Location: /movie?id=" . $movie_id);
  exit();
}
