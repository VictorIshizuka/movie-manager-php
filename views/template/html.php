<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>movie manager</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<?php if (auth()): ?>

  <?php require "../views/template/app.php" ?>

<?php else: ?>

  <?php require "../views/template/auth.php" ?>

<?php endif; ?>

</html>