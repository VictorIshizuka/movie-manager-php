<?php


$searchValue = $_REQUEST['search'] ?? '';
$myMovies = Movie::search(auth()->id, $searchValue);
view('my-movies', compact('myMovies', 'searchValue'));
