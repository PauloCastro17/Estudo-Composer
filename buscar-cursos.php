<?php
require __DIR__.'/vendor/autoload.php';

use Paulocastro\BuscadorDeCursos\Buscador;
use Symfony\Component\DomCrawler\Crawler;
use \GuzzleHttp\Client;


$client = new Client(['base_uri' => 'https://www.alura.com.br/', 'verify'=>false]);
$crawler = new Crawler();


$buscador = new Buscador($client, $crawler);
$cursos = $buscador->buscar('/cursos-online-programacao/php');

var_dump($cursos);



