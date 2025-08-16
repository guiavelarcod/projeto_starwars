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

    public function detalhes($episodio) {
        global $pdo;

        if (empty($episodio)) {
            salvarLog("Erro: ID do filme não informado na tela de detalhes");
            echo json_encode(['error' => 'ID do filme não informado']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM filmes_cache WHERE episodio = ?");
        $stmt->execute([$episodio]);
        $filme = $stmt->fetch();

        if (!$filme) {
            salvarLog("Filme ID $episodio não encontrado no cache");
            echo json_encode(['error' => 'Filme não encontrado']);
            exit;
        }

        // Calcular idade
        $anoLancamento = (int)substr($filme['data_lancamento'], 0, 4);
        $anoAtual = (int)date('Y');
        $filme['idade'] = $anoAtual - $anoLancamento;

        // Transformar personagens em array
        $filme['personagens'] = isset($filme['personagens']) ? explode(", ", $filme['personagens']) : [];

        salvarLog("Detalhes do filme ID $episodio carregado do cache");

        header('Content-Type: application/json');
        echo json_encode($filme);
    }

}