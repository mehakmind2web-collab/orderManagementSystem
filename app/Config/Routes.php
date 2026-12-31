<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


$routes->get('signUp','SignUpController::register');
$routes->post('signUp','SignUpController::registerUser');

$routes->get('logIn','LogInController::loginDashboard');
$routes->post('logInSave','LogInController::loginVerification');

$routes->get('dashboard','DashboardController::dashboardShow');





$routes->get('products','ProductController::productdashboard');

$routes->get('products/addProduct','ProductController::addProductForm');

$routes->post('products/addProduct','ProductController::insertProductDetails');



$routes->get('orders','OrderController::orderdashboard');
$routes->get('orders/addOrder','OrderController::addOrderForm');
$routes->post('orders/placeOrder','OrderController::insertPlacedOrderData');
$routes->post('orders/fetchOrderDetails', 'OrderController::fetchOrderDetails');



















