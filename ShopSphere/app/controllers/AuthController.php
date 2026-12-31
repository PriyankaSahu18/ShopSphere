<?php
namespace App\Controllers;
use Core\Controller;
use App\Models\User;
class AuthController extends Controller {
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $user=User::findByEmail(trim($_POST['email'] ?? ''));
            if ($user && password_verify($_POST['password'] ?? '',$user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user']=['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
                $this->redirect(''); 
            }
            flash('error','Incorrect email or password.');
        }
        $this->view('auth/login');
    }
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? ''); $pass=$_POST['password'] ?? '';
            if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) flash('error','Enter a name, valid email and password of at least 8 characters.');
            elseif (User::findByEmail($email)) flash('error','That email is already registered.');
            else { User::create($name,$email,$pass); flash('success','Account created. Please log in.'); $this->redirect('login'); }
        }
        $this->view('auth/register');
    }
    public function logout(): void { $_SESSION=[]; session_regenerate_id(true); $this->redirect(''); }
}