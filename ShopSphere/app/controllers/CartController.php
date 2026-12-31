<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Product;
class CartController extends Controller {
    public function index(): void { $this->view('cart/index',['cart'=>$_SESSION['cart'] ?? []]); }
    public function add(): void {
        $id=(int)($_POST['product_id'] ?? 0); $p=Product::find($id);
        if ($p && $p['stock']>0) { $_SESSION['cart'][$id]=min(99,($_SESSION['cart'][$id] ?? 0)+1); flash('success','Product added to cart.'); }
        $this->redirect('cart');
    }
    public function update(): void {
        foreach (($_POST['qty'] ?? []) as $id=>$qty) {
            $id=(int)$id; $qty=max(0,min(99,(int)$qty));
            if ($qty===0) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id]=$qty;
        }
        $this->redirect('cart');
    }
}