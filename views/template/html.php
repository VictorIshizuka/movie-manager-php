<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>movie manager</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Rajdhani:wght@300;400;500;600;700&family=Rammetto+One&display=swap" rel="stylesheet">
  <link
    rel="stylesheet"
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
  <link
    rel="stylesheet"
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

  <style type="text/tailwindcss">
    @theme {
      --font-rammetto: "Rammetto One", cursive;
      --font-rajdhani: "Rajdhani", sans-serif;
      --font-nunito: "Nunito Sans", sans-serif;
    }
  </style>
</head>

<?php
$classActive = 'bg-gray-800 text-purple-400 font-bold rounded-sm';

$classAuth = 'hover:text-white transition';

if ($view == 'login') {
  $classLogin = $classActive;
}

if ($view == 'register') {
  $classRegister = $classActive;
}


$current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$auth_link = match ($current_path) {
  '/login'    => ['label' => 'Registre-se', 'path' => '/register'],
  '/register' => ['label' => 'Login',       'path' => '/login'],
  default     => ['label' => 'Login',       'path' => '/login'],
};

$errors = flash()->get("validations_{$view}") ?? [];

function get_error($errors, $field)
{
  if (isset($errors[$field])) {
    return is_array($errors[$field]) ? $errors[$field][0] : $errors[$field];
  }
  return null;
}

?>

<?php if (auth() ||  $view == 'index' || $view == 'movie' ): ?>

  <?php require "../views/template/app.php" ?>

<?php else: ?>

  <?php require "../views/template/auth.php" ?>

<?php endif; ?>

</html>