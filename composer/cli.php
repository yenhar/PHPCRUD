<?php



require 'vendor/autoload.php';

use Ajran\testing\MyApp;

// use GuzzleHttp\Client;

// $client = new GuzzleHttp\Client(['verify' => false]);
// $response = $client->request('GET', 'https://jsonplaceholder.typicode.com/');
// $body = $response->getBody()->getContents();

// echo $body;

$app = new MyApp();

$app->run();
