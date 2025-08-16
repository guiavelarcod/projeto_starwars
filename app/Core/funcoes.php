<?php
require_once 'db.php';


function salvarLog($acao)
{
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO logs (data_hora, solicitacao) VALUES (NOW(), ?)");
    $stmt->execute([$acao]);
}


function consumirApi($url)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $resposta = curl_exec($ch);
    curl_close($ch);
    return json_decode($resposta, true);
}


function salvarFilmeCache($filme)
{
    global $pdo;

    
    $personagens = [];
    if (isset($filme['personagens']) && is_array($filme['personagens'])) {
        $personagens = array_slice($filme['personagens'], 0, 5);
    }
    $personagensStr = implode(", ", $personagens);

    
    $stmt = $pdo->prepare("SELECT id FROM filmes_cache WHERE episodio = ?");
    $stmt->execute([$filme['episode_id']]);
    $existe = $stmt->fetch();

    if ($existe) {
        
        $stmt = $pdo->prepare("
            UPDATE filmes_cache SET
                titulo = ?, sinopse = ?, data_lancamento = ?, diretor = ?, produtores = ?, personagens = ?, ultima_atualizacao = NOW()
            WHERE episodio = ?
        ");
        $stmt->execute([
            $filme['title'],
            $filme['opening_crawl'],
            $filme['release_date'],
            $filme['director'],
            $filme['producer'],
            $personagensStr,
            $filme['episode_id']
        ]);
    } else {
        
        $stmt = $pdo->prepare("
            INSERT INTO filmes_cache (titulo, episodio, sinopse, data_lancamento, diretor, produtores, personagens, ultima_atualizacao)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $filme['title'],
            $filme['episode_id'],
            $filme['opening_crawl'],
            $filme['release_date'],
            $filme['director'],
            $filme['producer'],
            $personagensStr
        ]);
    }
}


function pegarFilmesCache()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM filmes_cache ORDER BY data_lancamento DESC");
    return $stmt->fetchAll();
}


function atualizarCache()
{
    $dados = consumirApi("https://swapi.dev/api/films/");
    if (isset($dados['results'])) {
        foreach ($dados['results'] as $filme) {
          
            $personagens = [];
            foreach (array_slice($filme['characters'], 0, 5) as $url) {
                $p = consumirApi($url);
                if (isset($p['name'])) $personagens[] = $p['name'];
            }
            $filme['personagens'] = $personagens;

            salvarFilmeCache($filme);
        }
        salvarLog("Cache atualizado a partir da SWAPI");
    }
}
