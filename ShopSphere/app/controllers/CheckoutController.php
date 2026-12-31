<?php
namespace App\Controllers;
use Core\Controller;
use Core\Database;
use App\Models\Product;
class CheckoutController extends Controller {
    public function index(): void {
        if (!is_logged_in()) { flash('error','Please log in before checkout.'); $this->redirect('login'); }
        $cart=$_SESSION['cart'] ?? [];
        if (!$cart) { $this->redirect('cart'); }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $name=trim($_POST['full_name'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $address=trim($_POST['address'] ?? '');
            if ($name==='' || $phone==='' || $address==='') flash('error','Please complete all delivery details.');
            else {
                $db=Database::connection(); $db->beginTransaction();
                try {
                    $total=0; $lines=[];
                    foreach ($cart as $id=>$qty) {
                        $s=$db->prepare("SELECT * FROM products WHERE id=? FOR UPDATE"); $s->execute([(int)$id]); $p=$s->fetch();
                        if (!$p || $p['stock'] < $qty) throw new \RuntimeException('Insufficient stock for '.($p['name'] ?? 'a product'));
                        $total += $p['price']*$qty; $lines[]=[$p,$qty];
                    }
                    $s=$db->prepare("INSERT INTO orders(user_id,total_amount,status,payment_method,full_name,phone,address) VALUES(?,?,'Placed','Cash on Delivery',?,?,?)");
                    $s->execute([$_SESSION['user']['id'],$total,$name,$phone,$address]); $orderId=(int)$db->lastInsertId();
                    foreach ($lines as [$p,$qty]) {
                        $db->prepare("INSERT INTO order_items(order_id,product_id,product_name,price,quantity) VALUES(?,?,?,?,?)")->execute([$orderId,$p['id'],$p['name'],$p['price'],$qty]);
                        $db->prepare("UPDATE products SET stock=stock-? WHERE id=?")->execute([$qty,$p['id']]);
                    }
                    $db->commit(); unset($_SESSION['cart']); $this->view('checkout/success',['orderId'=>$orderId]); return;
                } catch (\Throwable $e) { $db->rollBack(); flash('error',$e->getMessage()); }
            }
        }
        $this->view('checkout/index',['cart'=>$cart]);
    }
}