<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourseHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a href="<?= $router->pathFor('home') ?>" class="logo"><span>Course</span>Hub</a>
    <div id="menu-toggle" class="fas fa-bars"></div>
    <nav class="navbar">
        <a href="<?= $router->pathFor('home') ?>">Home</a>
        <a href="<?= $router->pathFor('programmes-list') ?>">Programmes</a>
        <a href="<?= $router->pathFor('search') ?>">Search</a>
        <a href="<?= $router->pathFor('register') ?>">Register</a>
        <a href="<?= $router->pathFor('login') ?>">Login</a>
    </nav>
</header>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menu-toggle");
    const navbar = document.querySelector(".navbar");

    menuToggle.addEventListener("click", function () {
        navbar.classList.toggle("active");
    });
});
</script>

</body>
</html>
