<?php

use Slim\Http\Request;
use Slim\Http\Response;
use App\Models\Produto;

/*
ORM -> Object Relational Mapper (Mapeador de objeto relacional)
Illuminate -> é o motor da base de dados do Laravel sem o Laravel
Eloquent ORM
*/

// Rotas para produtos
$app->group('/api/v1', function () {
    // Lista produtos
    $this->get('/produtos/lista', function ($request, $response) {
        $produtos = Produto::get();
        return $response->withJson($produtos);
    });

    // Adiciona produtos
    $this->post('/produtos/adiciona', function ($request, $response) {
        $dados = $request->getParsedBody();

        // Validar 
        $produto = Produto::create($dados);
        return $response->withJson($produto);
    });

    // Recupera produto para um determinado ID
    $this->get('/produtos/lista/{id}', function ($request, $response, $args) {
        $produto = Produto::findOrFail($args['id']);
        return $response->withJson($produto);
    });

    // Atualiza produto para um determinado ID
    $this->put('/produtos/atualiza/{id}', function ($request, $response, $args) {

        $dados = $request->getParsedBody();
        $produto = Produto::findOrFail($args['id']);
        $produto->update($dados);
        return $response->withJson($produto);
    });

    // Remove produto para um determinado ID
    $this->delete('/produtos/remove/{id}', function ($request, $response, $args) {
        $produto = Produto::findOrFail($args['id']);
        $produto->delete();
        return $response->withJson($produto);
    });
});
