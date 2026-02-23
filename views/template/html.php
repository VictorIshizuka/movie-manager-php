<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>movie manager</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Rajdhani:wght@300;400;500;600;700&family=Rammetto+One&display=swap" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @theme {
      --font-rammetto: "Rammetto One", cursive;
      --font-rajdhani: "Rajdhani", sans-serif;
      --font-nunito: "Nunito Sans", sans-serif;
    }
  </style>
</head>

<?php if (auth() ||  $view == 'index'): ?>

  <?php require "../views/template/app.php" ?>

<?php else: ?>

  <?php require "../views/template/auth.php" ?>

<?php endif; ?>

</html>