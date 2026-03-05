<?php

declare(strict_types=1);

/** Public routes */
$router->get('/', 'HomeController@index');
$router->get('/categories', 'CategoryController@index');
$router->get('/category/{slug}', 'CategoryController@show');
$router->get('/category/{slug}/add-question', 'CategoryController@addQuestion');
$router->post('/category/{slug}/add-question', 'CategoryController@storeQuestion');
$router->get('/create', 'GameController@create');
$router->post('/create', 'GameController@store');
$router->get('/play/{token}', 'GameController@play');
$router->post('/play/{token}', 'GameController@submit');
$router->get('/results/{token}', 'GameController@results');
$router->get('/confession', 'ConfessionController@index');
$router->post('/confession', 'ConfessionController@index');
$router->get('/confession/{slug}', 'ConfessionController@inbox');
$router->post('/confession/{slug}', 'ConfessionController@inbox');
$router->get('/privacy', 'PageController@privacy');
$router->get('/terms', 'PageController@terms');

/** Auth */
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->post('/logout', 'AuthController@logout');

/** User dashboard */
$router->get('/dashboard', 'DashboardController@index');

/** Admin */
$router->get('/admin', 'Admin\DashboardController@index');
$router->get('/admin/login', 'Admin\AuthController@loginForm');
$router->post('/admin/login', 'Admin\AuthController@login');
$router->post('/admin/logout', 'Admin\AuthController@logout');
$router->get('/admin/settings', 'Admin\SettingsController@index');
$router->post('/admin/settings', 'Admin\SettingsController@save');
$router->get('/admin/categories', 'Admin\CategoryController@index');
$router->get('/admin/categories/new', 'Admin\CategoryController@create');
$router->post('/admin/categories', 'Admin\CategoryController@store');
$router->get('/admin/categories/{id}', 'Admin\CategoryController@edit');
$router->post('/admin/categories/{id}', 'Admin\CategoryController@update');
$router->post('/admin/categories/{id}/delete', 'Admin\CategoryController@delete');
$router->get('/admin/questions', 'Admin\QuestionController@index');
$router->get('/admin/questions/new', 'Admin\QuestionController@create');
$router->post('/admin/questions', 'Admin\QuestionController@store');
$router->get('/admin/questions/{id}', 'Admin\QuestionController@edit');
$router->post('/admin/questions/{id}', 'Admin\QuestionController@update');
$router->post('/admin/questions/{id}/delete', 'Admin\QuestionController@delete');
$router->get('/admin/confessions', 'Admin\ConfessionController@index');
$router->post('/admin/confessions/{id}/approve', 'Admin\ConfessionController@approve');
$router->post('/admin/confessions/{id}/delete', 'Admin\ConfessionController@delete');
$router->get('/admin/analytics', 'Admin\AnalyticsController@index');
