<?php
require_once 'config/database.php';
require_once 'config/config.php';

class ServiceController {
    public function list() {
        $db = Database::getInstance();
        $page_title = 'Our Services – Glow Beauty Salon';
        $page_description = 'Explore our range of professional beauty services: haircuts, facials, makeup, manicure, pedicure and more.';
        $page_keywords = 'beauty services, haircut, facial, makeup, manicure, pedicure';
        $services = $db->fetchAll("SELECT * FROM services WHERE is_active = 1 ORDER BY name");
      




	  require_once 'views/header.php';
        require_once 'views/service_list_view.php';
        require_once 'views/footer.php';
    }

    public function add() {
        $db = Database::getInstance();
        $page_title = 'Add New Service – Admin';
        $page_description = 'Add a new beauty service to the salon catalog.';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image = '';
            if (!empty($_FILES['image']['name'])) {
                $target_dir = IMAGE_FOLDER;
                $image = basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
            }
            $db->query("INSERT INTO services (name, description, price, duration_minutes, image) VALUES (?, ?, ?, ?, ?)",
                [$_POST['name'], $_POST['description'], $_POST['price'], $_POST['duration'], $image]);
            header('Location: services');
            exit;
        }
        require_once 'views/header.php';
        require_once 'views/addservice_view.php';
        require_once 'views/footer.php';
    }

    public function edit() {
        $db = Database::getInstance();
        if (!isset($_GET['id'])) {
            header('Location: services');
            exit;
        }
        $id = $_GET['id'];
        $page_title = 'Edit Service – Admin';
        $page_description = 'Update an existing beauty service.';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image = '';
            if (!empty($_FILES['image']['name'])) {
                $target_dir = IMAGE_FOLDER;
                $image = basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
                $db->query("UPDATE services SET name=?, description=?, price=?, duration_minutes=?, image=? WHERE id=?",
                    [$_POST['name'], $_POST['description'], $_POST['price'], $_POST['duration'], $image, $id]);
            } else {
                $db->query("UPDATE services SET name=?, description=?, price=?, duration_minutes=? WHERE id=?",
                    [$_POST['name'], $_POST['description'], $_POST['price'], $_POST['duration'], $id]);
            }
            header('Location: services');
            exit;
        }
        $service = $db->fetchOne("SELECT * FROM services WHERE id = ?", [$id]);
        if (!$service) {
            header('Location: services');
            exit;
        }
        require_once 'views/header.php';
        require_once 'views/editservice_view.php';
        require_once 'views/footer.php';
    }

    public function delete() {
        $db = Database::getInstance();
        if (isset($_GET['id'])) {
            $db->query("DELETE FROM services WHERE id = ?", [$_GET['id']]);
        }
        header('Location: services');
        exit;
    }
}