<?php
$movie = Movie::get($_GET['id']);

if (!$movie) {
  abort(404);
}

$reviews = Evaluation::allByMovie($movie->id);

view('movie', compact('movie', 'reviews'));
