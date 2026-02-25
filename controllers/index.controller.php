<?php

$searchValue = $_REQUEST['search'] ?? '';
$movies = Movie::search(filter:$searchValue);
view('index', compact('movies', 'searchValue'));
