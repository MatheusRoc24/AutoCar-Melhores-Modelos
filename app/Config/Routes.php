<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get("/", "Home::index");
$routes->get("catalogo", "Home::index");
$routes->get("Home", "Home::index");
$routes->get("admin", "Admin::index");
$routes->get("admin/login", "Admin::login");
$routes->post("admin/login", "Admin::autenticar");
$routes->get("adm/login", "Admin::login");
$routes->post("adm/login", "Admin::autenticar");
$routes->get("admin/primeiro-acesso", "Admin::primeiroAcesso");
$routes->post("admin/primeiro-acesso", "Admin::criarPrimeiroAdmin");
$routes->post("admin/sair", "Admin::sair");

$routes->group("admin", ["filter" => "adminAuth"], static function ($routes) {
    $routes->get("dashboard", "Admin::dashboard");
    $routes->get("veiculos", "Veiculos::index");
    $routes->get("veiculos/novo", "Veiculos::novo");
    $routes->get("veiculos/editar/(:num)", 'Veiculos::editar/$1');
    $routes->post("veiculos/salvar", "Veiculos::salvar");
    $routes->post("veiculos/excluir/(:num)", 'Veiculos::excluir/$1');
    $routes->get("marcas", "Marcas::index");
    $routes->post("marcas/salvar", "Marcas::salvar");
    $routes->post("marcas/excluir/(:num)", 'Marcas::excluir/$1');
    $routes->get("modelos", "Modelos::index");
    $routes->post("modelos/salvar", "Modelos::salvar");
    $routes->post("modelos/excluir/(:num)", 'Modelos::excluir/$1');
    $routes->get("usuarios", "Usuarios::index");
    $routes->post("usuarios/salvar", "Usuarios::salvar");
    $routes->post("usuarios/excluir/(:num)", 'Usuarios::excluir/$1');
});

// Compatibilidade com os endereços usados antes do painel administrativo.
$routes->get("Veiculos", "Veiculos::index", ["filter" => "adminAuth"]);
$routes->get("Veiculos/novo", "Veiculos::novo", ["filter" => "adminAuth"]);
$routes->post("veiculos/salvar", "Veiculos::salvar", ["filter" => "adminAuth"]);
