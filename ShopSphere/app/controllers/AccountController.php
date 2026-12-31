<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\Order;
class AccountController extends Controller {
    public function orders(): void {
        if (!is_logged_in()) $this->redirect('login');
        $this->view('account/orders',['orders'=>Order::forUser((int)$_SESSION['user']['id'])]);
    }
}