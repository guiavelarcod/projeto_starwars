<?php
require_once __DIR__ . '/../../app/Controllers/detalhes.php';

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID do filme não informado']);
    exit;
}

$episodio = intval($_GET['id']);
$controller = new FilmeController();
$controller->detalhes($episodio);