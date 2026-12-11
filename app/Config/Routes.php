<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->set404Override('App\Controllers\NewsController::notFound');

$routes->get('/', 'NewsController::index');
$routes->get('latest', 'NewsController::latest');
$routes->get('category/(:segment)', 'NewsController::category/$1');
$routes->get('article/(:segment)', 'NewsController::show/$1');
$routes->get('search', 'NewsController::search');

$routes->get('register', 'NewsController::register');
$routes->post('register', 'NewsController::attemptRegister');
$routes->get('login', 'NewsController::login');
$routes->post('login', 'NewsController::attemptLogin');
$routes->post('logout', 'NewsController::logout', ['filter' => 'auth']);

$routes->get('profile', 'NewsController::profile', ['filter' => 'auth']);
$routes->post('profile/update', 'NewsController::updateProfile', ['filter' => 'auth']);
$routes->post('profile/password', 'NewsController::updatePassword', ['filter' => 'auth']);

$routes->group('admin', ['filter' => 'auth:admin,editor,reporter'], static function ($routes): void {
    $routes->get('/', 'NewsController::admin');
    $routes->get('articles', 'NewsController::adminArticles');
    $routes->get('articles/create', 'NewsController::createArticle');
    $routes->post('articles/store', 'NewsController::storeArticle');
    $routes->get('articles/edit/(:num)', 'NewsController::editArticle/$1');
    $routes->post('articles/update/(:num)', 'NewsController::updateArticle/$1');
    $routes->post('articles/delete/(:num)', 'NewsController::deleteArticle/$1');

    $routes->group('categories', ['filter' => 'auth:admin,editor'], static function ($routes): void {
        $routes->get('/', 'NewsController::adminCategories');
        $routes->get('create', 'NewsController::createCategory');
        $routes->post('store', 'NewsController::storeCategory');
        $routes->get('edit/(:num)', 'NewsController::editCategory/$1');
        $routes->post('update/(:num)', 'NewsController::updateCategory/$1');
        $routes->post('delete/(:num)', 'NewsController::deleteCategory/$1');
    });

    $routes->group('users', ['filter' => 'auth:admin'], static function ($routes): void {
        $routes->get('/', 'NewsController::adminUsers');
        $routes->post('role/(:num)', 'NewsController::updateUserRole/$1');
    });
});
