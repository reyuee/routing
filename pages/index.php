
<?php

$routes = [
    'home'     => 'pages/home.php',
    'about'    => 'pages/about.php',
    'products' => 'pages/products.php',
    'contact'  => 'pages/contact.php'
];

echo "Hello world!";

$page = $_GET['page'] ?? 'home';

if (is_string($page) && isset($routes[$page])) {
    require $routes[$page];
} else {
    http_response_code(404);
    require 'pages/404.php';
}

?>
