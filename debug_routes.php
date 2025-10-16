<?php
require_once 'app/Core/Autoloader.php';
require_once 'helpers.php';

$autoloader = new App\Core\Autoloader();
$autoloader->register();

$router = require_once 'routes.php';

echo "<h2>Registered Routes:</h2>";
echo "<pre>";

// Access protected property using reflection
$reflection = new ReflectionClass($router);
$routesProperty = $reflection->getProperty('routes');
$routesProperty->setAccessible(true);
$routes = $routesProperty->getValue($router);

foreach ($routes as $key => $route) {
    echo $key . " => " . $route['controller'] . "@" . $route['action'] . "\n";
}
echo "</pre>";
?>