<?php
if (PHP_SAPI != 'cli') {

    exit("Rodar via CLI");
}

require __DIR__ . '/vendor/autoload.php';

// Instantiate the app
$settings = require __DIR__ . '/src/settings.php';
$app = new \Slim\App($settings);

// Set up dependencies
require __DIR__ . '/src/dependencies.php';
$db = $container->get('db');

$schema = $db->schema();
$tabela = 'produtos';

$schema->dropIfExists($tabela);

// Cria a tabela produtos
$schema->create($tabela, function ($table) {
    $table->increments('id');
    $table->string('titulo', 100);
    $table->text('descricao');
    $table->decimal('preco', 11, 2);
    $table->string('fabricante');
    $table->timestamps();
});

// Preenche a tabela
$db->table($tabela)->insert([
    'titulo' => "Guitarra Memphis MG 230",
    'descricao' => "Guitarra preta de 24 trastes HSS",
    'preco' => "500",
    'fabricante' => "Tagima",
    'created_at' => "2021-01-01",
    'updated_at' => "2023-01-01",
]);

$db->table($tabela)->insert([
    'titulo' => "Placa de Vídeo RX6600",
    'descricao' => "Placa de vídeo AMD",
    'preco' => "1400",
    'fabricante' => "AsRock",
    'created_at' => "2022-01-01",
    'updated_at' => "2023-01-01",

]);
