<?php
require_once 'config/database.php';
require_once 'config/config.php';

class AuthController
{
    public function login() {
        $db = Database::getInstance();
        $page_title = 'Login – Glow Beauty Salon';
        $page_description = 'Login to your account to manage appointments and services.';
        $page_keywords = 'login, sign in, account';
        $hide_navigation = true;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $user = $db->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
            if ($user && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_email'] = $user['email'];

                if (isset($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: " . $redirect);
                } else {
                    header("Location: home");
                }
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        }

        require_once 'views/header.php';
        require_once 'views/login_view.php';
        require_once 'views/footer.php';
    }

   /* public function register() {
        $db = Database::getInstance();
        $page_title = 'Register – Glow Beauty Salon';
        $page_description = 'Create a new account to book appointments and enjoy our beauty services.';
        $page_keywords = 'register, sign up, create account';
        $hide_navigation = true;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $role = isset($_POST['role']) ? $_POST['role'] : 'customer';
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

            if (empty($name) || empty($email) || empty($password)) {
                $error = "All fields are required.";
            } else {
                $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
                if ($existing) {
                    $error = "Email already registered.";
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $res = $db->query("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)",
                        [$name, $email, $hashed, $role, $phone]);
                    if ($res) {
                        $success = "Registration successful! You can now login.";
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }

        require_once 'views/header.php';
        require_once 'views/register_view.php';
        require_once 'views/footer.php';
    }*/
	
	public function register()
{
    $db = Database::getInstance();
    $page_title = 'Register – Glow Beauty Salon';
    $page_description = 'Create a new account to book appointments and enjoy our beauty services.';
    $page_keywords = 'register, sign up, create account';
    $hide_navigation = true;

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = 'customer'; // default role
       // $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
  $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        if (empty($name) || empty($email) || empty($password)) {
            $error = "All fields are required.";
        } else {
            $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
            if ($existing) {
                $error = "Email already registered.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $res = $db->query("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)",
                    [$name, $email, $hashed, $role, $phone]);
                if ($res) {
                    // Set a session message to show on home page
                    $_SESSION['registration_success'] = "Registration successful! Please login.";
                    header('Location: home');
                    exit;
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    }

    require_once 'views/header.php';
    require_once 'views/register_view.php';
    require_once 'views/footer.php';
}

    public function logout() {
        session_start();
        session_destroy();
        header("Location: home");
        exit;
    }
}