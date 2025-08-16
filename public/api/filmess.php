<?php
require_once __DIR__ . '/../../app/Controllers/Filmes.php';

$controller = new FilmeController();
$controller->listarFilmes();