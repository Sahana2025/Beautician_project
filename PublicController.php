<?php
require_once 'config/database.php';
require_once 'config/config.php';

class PublicController {
    public function home() {
        $db = Database::getInstance();
        $page_title = 'Glow Beauty Salon – Radiance & Elegance';
        $page_description = 'Experience the best beauty treatments in town.';
        $page_keywords = 'beauty salon, hair styling, makeup, facial';
        $featured_services = $db->fetchAll("SELECT id, name, description, price, duration_minutes, image FROM services WHERE is_active = 1 LIMIT 4");
        require_once 'views/header.php';
        require_once 'views/home_view.php';
        require_once 'views/footer.php';
    }

   
    public function about() {
        $page_title = 'About Us – Glow Beauty Salon';
        $page_description = 'Learn about Glow Beauty Salon – our story, mission, and the team behind your beauty transformations.';
        $page_keywords = 'about us, beauty salon story, our team, mission';
        require_once 'views/header.php';
        require_once 'views/about_view.php';
        require_once 'views/footer.php';
    }
	
	public function contact() {
    $page_title = 'Contact Us – Glow Beauty Salon';
    $page_description = 'Get in touch with Glow Beauty Salon. Visit us, call, or email for appointments and inquiries.';
    $page_keywords = 'contact us, salon address, phone number, email, beauty salon contact';
    require_once 'views/header.php';
    require_once 'views/contact_view.php';
    require_once 'views/footer.php';
}



public function claimDeal() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['claimed_offer'] = [
        'type' => 'summer_radiance',
        'discount_percent' => 20,
        'free_service' => 'express manicure',
        'applies_to' => 'first_facial'
    ];

   
    $db = Database::getInstance();
    $facial = $db->fetchOne("SELECT id FROM services WHERE name LIKE '%facial%' AND is_active = 1 LIMIT 1");
    $facial_id = $facial ? $facial['id'] : 1; // fallback to 1 if no facial found

    if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer') {
        $_SESSION['flash_message'] = " Offer claimed! Get 20% off your first facial + free express manicure.";
       
        header("Location: /Beautician/book?service_id=" . $facial_id);
        exit;
    } else {
        $_SESSION['redirect_after_login'] = "/Beautician/book?service_id=" . $facial_id;
        $_SESSION['flash_message'] = "Please login or register to claim your 20% off + free manicure!";
      
        header("Location: /Beautician/register");
        exit;
    }
}









}
?>