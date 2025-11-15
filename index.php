<?php

require_once './Controllers/utils/router.php';
require_once './Controllers/ContactController.php';

$router = new Router();

$router->get('/contactos', [ContactController::class, 'index']);
$router->post('/contactos', [ContactController::class, 'create']);
$router->put('/contactos/{id}', [ContactController::class, 'update']);
$router->delete('/contactos/{id}', [ContactController::class, 'delete']);
$router->get('/contactos/{id}', [ContactController::class, 'show']);

$router->run();
