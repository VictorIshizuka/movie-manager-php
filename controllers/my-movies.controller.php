<?php

$myMovies = Movie::myMovies(auth()->id);

view('my-movies', compact('myMovies'));