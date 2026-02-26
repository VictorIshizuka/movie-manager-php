<?php

$movie = Movie::get($_GET['id']);
view('movie', compact('movie'));