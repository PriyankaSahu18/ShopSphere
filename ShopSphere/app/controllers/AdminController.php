<?php
namespace App\Controllers;
use Core\Controller;
use Core\Database;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
class AdminController extends Controller {
    private function guard(): void { if (!is_admin()) { http_response_code(403); exit('Admin access only.'); } }
    public function index(): void {
        $this->guard();
        $db=Database::connection();
        $stats=['products'=>$db->query("SELECT COUNT(*) FROM products")->fetchColumn(),'orders'=>$db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),'customers'=>$db->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn()];
        $this->view('admin/index',['stats'=>$stats,'products'=>Product::all()]);
    }
    public function productForm(): void {
        $this->guard(); $id=(int)($_GET['id'] ?? 0); $product=$id?Product::find($id):null;
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $d=['category_id'=>(int)($_POST['category_id'] ?? 0),'name'=>trim($_POST['name'] ?? ''),'description'=>trim($_POST['description'] ?? ''),'price'=>(float)($_POST['price'] ?? 0),'stock'=>(int)($_POST['stock'] ?? 0),'image'=>trim($_POST['image'] ?? '')];
            if ($d['name']==='' || $d['price']<0 || $d['stock']<0) flash('error','Please enter valid product details.');
            else { if ($id) Product::update($id,$d); else Product::create($d); $this->redirect('admin'); }
        }
        $this->view('admin/product-form',['product'=>$product,'categories'=>Category::all()]);
    }
    public function deleteProduct(): void {
        $this->guard(); if ($_SERVER['REQUEST_METHOD']==='POST') Product::delete((int)($_POST['id'] ?? 0)); $this->redirect('admin');
    }
    public function orders(): void { $this->guard(); $this->view('admin/orders',['orders'=>Order::all()]); }
    public function updateOrder(): void {
        $this->guard(); if ($_SERVER['REQUEST_METHOD']==='POST') {
            $status=$_POST['status'] ?? 'Placed';
            if (in_array($status,['Placed','Processing','Shipped','Delivered','Cancelled'],true)) {
                $s=Database::connection()->prepare("UPDATE orders SET status=? WHERE id=?"); $s->execute([$status,(int)$_POST['id']]);
            }
        } $this->redirect('admin/orders');
    }
}