<?php
$id = $_GET['id'];


$movie = Movie::get($id);
$reviews = $database->query(
  "SELECT e.*, u.name as name_user_comment 
     FROM evaluation e 
     LEFT JOIN users u ON u.id = e.user_id 
     WHERE e.movie_id = :id 
     ",
     Evaluation::class,
  ['id' => $id]
)->fetchAll();
view('movie', compact('movie', 'reviews'));
