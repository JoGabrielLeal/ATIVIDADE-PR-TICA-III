<?php

if (!isset($_GET['pais']) || empty($_GET['pais'])) {
    header("Location: index.php");
    exit;
}

$pais = urlencode($_GET['pais']);
$url = "https://restcountries.com/v3.1/name/{$pais}?fullText=true";

$response = @file_get_contents($url);

if ($response === FALSE) {
    die("Erro ao buscar dados da API. <a href='index.php'>Voltar</a>");
}

$data = json_decode($response, true);


if (!is_array($data) || isset($data['status'])) {
    die("País não encontrado. <a href='index.php'>Tentar novamente</a>");
}


$country = $data[0];


$nome = $country['name']['common'] ?? 'Desconhecido';
$capital = $country['capital'][0] ?? 'Desconhecida';
$populacao = number_format($country['population'] ?? 0, 0, ',', '.');
$bandeira = $country['flags']['png'] ?? '';
$regiao = $country['region'] ?? '';
$subregiao = $country['subregion'] ?? '';
$moedas = isset($country['currencies']) ? implode(', ', array_keys($country['currencies'])) : 'N/A';


session_start();
$_SESSION['dados_pais'] = [
    'nome' => $nome,
    'capital' => $capital,
    'populacao' => $populacao,
    'bandeira' => $bandeira,
    'regiao' => $regiao,
    'subregiao' => $subregiao,
    'moedas' => $moedas
];

header("Location: resultado.php");

exit;