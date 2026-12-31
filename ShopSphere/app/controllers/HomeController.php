<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Product;
use App\Models\Category;
class HomeController extends Controller {
    public function index(): void {
        $this->view('home/index',['products'=>Product::all($_GET['q'] ?? ''),'categories'=>Category::all()]);
    }
}