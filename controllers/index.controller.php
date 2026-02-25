<?php

$movies = Movie::all($_POST['search'] ?? '');
view('index', compact('movies'));
