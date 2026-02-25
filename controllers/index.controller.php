<?php

$movies = Movie::search(filter:$_REQUEST['search'] ?? '');
view('index', compact('movies'));
