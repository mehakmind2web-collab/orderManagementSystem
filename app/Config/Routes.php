<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


$routes->get('signUp','signUpController::register');
$routes->post('signUp','signUpController::signUpControllerFunction');

$routes->get('logIn','logInController::LogInControllerFunction');
$routes->post('logInSave','logInController::LogInControllerFunctionSave');



$routes->get('addStores','addStoreController::addStoreControllerFunction');
$routes->post('addStores','addStoreController::saveStore');

$routes->get('addProduct','addProductController::addProductControllerFunction');

$routes->post('addProduct','addProductController::saveProduct');














