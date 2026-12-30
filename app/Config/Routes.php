<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


$routes->get('signUp','signUpController::register');
$routes->post('signUp','signUpController::registerUser');

$routes->get('logIn','logInController::loginDashboard');
$routes->post('logInSave','logInController::loginVerification');

$routes->get('dashboard','dashboardController::dashboardShow');





$routes->get('products','productController::productdashboard');

$routes->get('products/addProduct','productController::addProductForm');

$routes->post('products/addProduct','productController::insertProductDetails');



$routes->get('orders','orderController::orderdashboard');
$routes->get('orders/addOrder','orderController::addOrderForm');
$routes->post('orders/placeOrder','orderController::insertPlacedOrderData');















// $routes->get('addStores','addStoreController::addStoreControllerFunction');
// $routes->post('addStores','addStoreController::saveStore');

// $routes->get('addProduct','addProductController::addProductControllerFunction');

// $routes->post('addProduct','addProductController::saveProduct');














