<?php
declare(strict_types=1);
session_start();
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/core/helpers.php';
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\AccountController;
use App\Controllers\AdminController;
verify_csrf();
$path=trim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/');
$base='shopsphere';
if (str_starts_with($path,$base)) $path=trim(substr($path,strlen($base)),'/');
$routes=[
 ''=>[HomeController::class,'index'],
 'login'=>[AuthController::class,'login'],'register'=>[AuthController::class,'register'],'logout'=>[AuthController::class,'logout'],
 'cart'=>[CartController::class,'index'],'cart/add'=>[CartController::class,'add'],'cart/update'=>[CartController::class,'update'],
 'checkout'=>[CheckoutController::class,'index'],'account/orders'=>[AccountController::class,'orders'],
 'admin'=>[AdminController::class,'index'],'admin/product'=>[AdminController::class,'productForm'],
 'admin/product/delete'=>[AdminController::class,'deleteProduct'],'admin/orders'=>[AdminController::class,'orders'],'admin/order/update'=>[AdminController::class,'updateOrder']
];
if (!isset($routes[$path])) { http_response_code(404); $route=null; }
else $route=$routes[$path];
if (!$route) { require dirname(__DIR__).'/app/views/errors/404.php'; exit; }
[$class,$method]=$route; (new $class())->$method();