<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$controller = $_GET['controller'] ?? 'livre';
$action = $_GET['action'] ?? 'index';

$controllerClass = ucfirst($controller) . 'Controller';
require_once __DIR__ . "/controller/$controllerClass.php";

$c = new $controllerClass();
$c->$action();
?>
</body>
</html>