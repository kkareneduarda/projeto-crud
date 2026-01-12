<?php

function chamarAPI($metodo, $endpoint, $dados = null) {
    $url = "http://localhost:3001" . $endpoint;
    
    $opcoes = [
        'http' => [
            'method' => $metodo,
            'header' => 'Content-Type: application/json',

        ]
    ];
    
    if ($dados !== null) {
        $opcoes['http']['content'] = json_encode($dados);
    }
    
    $contexto = stream_context_create($opcoes);
    $resposta = file_get_contents($url, false, $contexto);
    
    return json_decode($resposta, true);
}

?>