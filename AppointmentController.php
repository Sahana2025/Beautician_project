<?php
require_once 'config/database.php';
require_once 'config/config.php';

class AppointmentController {
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /* public function book() {
       $db = Database::getInstance();
        $page_title = 'Book an Appointment – Glow Beauty Salon';
        $page_description = 'Schedule your next beauty treatment online. Choose a service, date, and time.';
        $page_keywords = 'book appointment, beauty booking, online appointment';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['user_id'])) {
                $_SESSION['redirect_after_login'] = 'book';
                header('Location: login');
                exit;
            }
            $customer_id = $_SESSION['user_id'];
            $service_id = $_POST['service_id'];
            $date = $_POST['date'];
            $time = $_POST['time'];
            $notes = $_POST['notes'] ?? '';

            $result = $db->query("INSERT INTO appointments (customer_id, service_id, appointment_date, appointment_time, notes) VALUES (?, ?, ?, ?, ?)",
                [$customer_id, $service_id, $date, $time, $notes]);

            if (!$result) {
                die("Insert failed: " . print_r($db->getConnection()->errorInfo(), true));
            }

            $_SESSION['booking_success'] = "Your appointment has been booked!";
            header('Location: appointments');
            exit;
        }

        $services = $db->fetchAll("SELECT id, name, duration_minutes, price FROM services WHERE is_active = 1");
        $selected_service = isset($_GET['service_id']) ? $_GET['service_id'] : '';

        require_once 'views/header.php';
        require_once 'views/book_appointment_view.php';
        require_once 'views/footer.php';
    }*/
	public function book() {
    $db = Database::getInstance();
    $page_title = 'Book an Appointment – Glow Beauty Salon';
    $page_description = 'Schedule your next beauty treatment online. Choose a service, date, and time.';
    $page_keywords = 'book appointment, beauty booking, online appointment';

    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = 'book';
            header('Location: login');
            exit;
        }

        $customer_id = $_SESSION['user_id'];
        $service_id = $_POST['service_id'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $notes = $_POST['notes'] ?? '';

        // ---- Apply claimed offer logic ----
        $offer_applied = false;
        $discount_percent = 0;
        $free_service_note = '';

        // Check if user has claimed the Summer Radiance Offer
        if (!empty($_SESSION['claimed_offer']) && $_SESSION['claimed_offer']['type'] == 'summer_radiance') {
            // Fetch service details to check if it's a facial
            $service = $db->fetchOne("SELECT id, name, price FROM services WHERE id = ?", [$service_id]);
            if ($service && stripos($service['name'], 'facial') !== false) {
                // This is a facial service – apply 20% discount
                $offer_applied = true;
                $discount_percent = $_SESSION['claimed_offer']['discount_percent'];
                $free_service_note = " + Free Express Manicure (from Summer Radiance Offer)";

                // Append discount info to notes
                $notes .= " [Offer Applied: 20% off on this facial. Free express manicure included.]";
                
                // Optional: Store the discounted price in session for later display
                $_SESSION['last_booking_discount'] = $discount_percent;
                $_SESSION['last_booking_free_service'] = 'Express Manicure';
                
                // Remove the claimed offer so it cannot be reused
                unset($_SESSION['claimed_offer']);
            } else {
                // Offer claimed but selected service is not a facial – notify user
                $_SESSION['flash_message'] = "⚠️ The Summer Radiance Offer applies only to your first facial. Please select a facial service to claim your 20% off + free manicure.";
                header("Location: book");
                exit;
            }
        }
        // ---- End offer logic ----

        // Insert appointment (you may want to add a discount_percent column later)
        $result = $db->query("INSERT INTO appointments (customer_id, service_id, appointment_date, appointment_time, notes) VALUES (?, ?, ?, ?, ?)",
            [$customer_id, $service_id, $date, $time, $notes]);

        if (!$result) {
            die("Insert failed: " . print_r($db->getConnection()->errorInfo(), true));
        }

        // Set success message
        if ($offer_applied) {
            $_SESSION['booking_success'] = "🎉 Appointment booked! Your facial is 20% off and you get a free express manicure.";
        } else {
            $_SESSION['booking_success'] = "Your appointment has been booked!";
        }

        header('Location: appointments');
        exit;
    }

    // GET request – show booking form
    $services = $db->fetchAll("SELECT id, name, duration_minutes, price FROM services WHERE is_active = 1");
    $selected_service = isset($_GET['service_id']) ? $_GET['service_id'] : '';

    // If there is a claimed offer, pass a flag to the view to highlight facial services
    $show_offer_badge = !empty($_SESSION['claimed_offer']) && $_SESSION['claimed_offer']['type'] == 'summer_radiance';

    require_once 'views/header.php';
    require_once 'views/book_appointment_view.php';
    require_once 'views/footer.php';
}

    public function list() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login');
            exit;
        }

        // Automatically update past appointments
        $this->updatePastAppointments();

        $db = Database::getInstance();
        $page_title = 'My Appointments – Glow Beauty Salon';
        $page_description = 'View and manage your upcoming beauty appointments.';
        $page_keywords = 'my appointments, appointment list';

        $isAdmin = ($_SESSION['role'] ?? '') == 'admin';
        if ($isAdmin) {
            $appointments = $db->fetchAll("
                SELECT a.*, u.name as customer_name, s.name as service_name, s.price 
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN services s ON a.service_id = s.id
                ORDER BY a.appointment_date DESC, a.appointment_time DESC");
        } else {
            $appointments = $db->fetchAll("
                SELECT a.*, s.name as service_name, s.price 
                FROM appointments a
                JOIN services s ON a.service_id = s.id
                WHERE a.customer_id = ?
                ORDER BY a.appointment_date DESC, a.appointment_time DESC", [$_SESSION['user_id']]);
        }

        require_once 'views/header.php';
        require_once 'views/appointment_list_view.php';
        require_once 'views/footer.php';
    }

    public function update() {
        $this->checkAdmin();
        if (isset($_POST['id']) && isset($_POST['status'])) {
            $db = Database::getInstance();
            $db->query("UPDATE appointments SET status = ? WHERE id = ?", [$_POST['status'], $_POST['id']]);
        }
        header('Location: appointments');
        exit;
    }

    public function cancel() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login');
            exit;
        }
        if (isset($_GET['id'])) {
            $db = Database::getInstance();
            $id = $_GET['id'];
            $appt = $db->fetchOne("SELECT customer_id FROM appointments WHERE id = ?", [$id]);
            if ($appt && ($appt['customer_id'] == $_SESSION['user_id'] || ($_SESSION['role'] ?? '') == 'admin')) {
                $db->query("UPDATE appointments SET status = 'cancelled' WHERE id = ?", [$id]);
            }
        }
        header('Location: appointments');
        exit;
    }

    /**
     * Automatically update status of past appointments
  /**
 * Automatically mark all past appointments as "completed"
 */
private function updatePastAppointments() {
    $db = Database::getInstance();

    // Build a full datetime from appointment_date and appointment_time
    // Compare with the current server datetime
    $sql = "UPDATE appointments 
            SET status = 'completed' 
            WHERE CONCAT(appointment_date, ' ', appointment_time) < NOW() 
              AND status != 'cancelled' 
              AND status != 'completed'";

    $db->query($sql);
}
    private function checkAdmin() {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') != 'admin') {
            header('Location: appointments');
            exit;
        }
    }
}