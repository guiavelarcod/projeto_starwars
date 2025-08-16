<?php
require_once __DIR__ . '/../Core/Funcoes.php';

class FilmeController {

    public function listarFilmes() {
        atualizarCache();
        $filmes = pegarFilmesCache();

        foreach ($filmes as &$filme) {
            if (!empty($filme['data_lancamento'])) {
                $filme['age'] = (int)date('Y') - (int)substr($filme['data_lancamento'], 0, 4);
            } else {
                $filme['age'] = null;
            }
        }

        // Ordena por idade (menor para maior)
        usort($filmes, function($a, $b) {
            return $a['age'] - $b['age'];
        });

        salvarLog("Listagem de filmes do cache");

        header('Content-Type: application/json');
        echo json_encode($filmes);
    }

}