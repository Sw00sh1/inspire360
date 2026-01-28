<?php

$page = $_GET['page'] ?? 'home';



switch ($page) {

    case 'about':
        include __DIR__ . '/../pages/about.php';
        break;

    case 'trainings':
        include __DIR__ . '/../pages/trainings.php';
        break;

    case 'blog':
        include __DIR__ . '/../pages/blog.php';
        break;

    case 'contact':
        include __DIR__ . '/../pages/contact.php';
        break;

    case 'register':
        include __DIR__ . '/../pages/register.php';
        break;

    default:
        include __DIR__ . '/../pages/home.php';
        break;
}

include __DIR__ . '/../includes/footer.php';