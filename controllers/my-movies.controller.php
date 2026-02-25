<?php

$myMovies = Movie::search(auth()->id, $_REQUEST['search']?? '');

view('my-movies', compact('myMovies'));