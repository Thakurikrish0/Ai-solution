<?php
// admin/delete_entry.php - Securely Delete Inquiries or Events

session_start();

// Protect this page: redirect to login if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../includes/db.php';

// Validate tracking parameters
if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = (int)$_GET['id'];
    $type = $_GET['type'];
    
    // Switch between valid tables to prevent arbitrary table drops via URL manipulation
    if ($type === 'inquiry') {
        $stmt = $conn->prepare("DELETE FROM contact_inquiries WHERE id = ?");
        $redirect_section = 'inquiries';
    } elseif ($type === 'event') {
        $stmt = $conn->prepare("DELETE FROM event_registrations WHERE id = ?");
        $redirect_section = 'events';
    } else {
        // Invalid type received
        header('Location: dashboard.php');
        exit;
    }
    
    // Execute prepared query safely
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    
    // Redirect back to the active section with a success flag
    header("Location: dashboard.php?section=" . $redirect_section . "&deleted=true");
    exit;
} else {
    header('Location: dashboard.php');
    exit;
}
?>