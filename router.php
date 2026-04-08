<?php
class Router
{
    public function route($url)
    {
        switch ($url) {
            case '':
            case 'home':
                require_once 'controllers/PublicController.php';
                $controller = new PublicController();
                $controller->home();
                break;

            case 'about':
                require_once 'controllers/PublicController.php';
                $controller = new PublicController();
                $controller->about();
                break;

            case 'contact':
                require_once 'controllers/PublicController.php';
                $controller = new PublicController();
                $controller->contact();
                break;

            case 'services':
                require_once 'controllers/ServiceController.php';
                $controller = new ServiceController();
                $controller->list();
                break;

            case 'addservice':
                $this->checkLogin();
                require_once 'controllers/ServiceController.php';
                $controller = new ServiceController();
                $controller->add();
                break;

            case 'editservice':
                $this->checkLogin();
                require_once 'controllers/ServiceController.php';
                $controller = new ServiceController();
                $controller->edit();
                break;

            case 'deleteservice':
                $this->checkLogin();
                require_once 'controllers/ServiceController.php';
                $controller = new ServiceController();
                $controller->delete();
                break;

            case 'book':
                require_once 'controllers/AppointmentController.php';
                $controller = new AppointmentController();
                $controller->book();
                break;

            case 'appointments':
                $this->checkLogin();
                require_once 'controllers/AppointmentController.php';
                $controller = new AppointmentController();
                $controller->list();
                break;

            case 'updateappointment':
                $this->checkLogin();
                require_once 'controllers/AppointmentController.php';
                $controller = new AppointmentController();
                $controller->update();
                break;

            case 'cancelappointment':
                $this->checkLogin();
                require_once 'controllers/AppointmentController.php';
                $controller = new AppointmentController();
                $controller->cancel();
                break;

            case 'login':
                require_once 'controllers/AuthController.php';
                $controller = new AuthController();
                $controller->login();
                break;

            case 'register':
                require_once 'controllers/AuthController.php';
                $controller = new AuthController();
                $controller->register();
                break;

            case 'logout':
                require_once 'controllers/AuthController.php';
                $controller = new AuthController();
                $controller->logout();
                break;

            case 'dashboard':
                $this->checkLogin();
                require_once 'controllers/DashboardController.php';
                $controller = new DashboardController();
                $controller->index();
                break;

case 'claim-deal':
    require_once 'controllers/PublicController.php';
    $controller = new PublicController();
    $controller->claimDeal();
    break;
	
            default:
                header("Location: home");
                break;
        }
    }

    public static function checkLogin()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: login");
            exit();
        }
    }
}
?>