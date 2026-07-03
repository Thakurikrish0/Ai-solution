<?php
// admin/export_inquiries.php - Export Inquiries to CSV

// Start session
session_start();

// Protect this page: redirect to login if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../includes/db.php';

// Fetch all inquiries
$result = $conn->query("SELECT * FROM contact_inquiries ORDER BY submitted_at DESC");

if ($result) {
    // Set headers to force download the file as a CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=contact_inquiries_' . date('Y-m-d') . '.csv');
    
    // Open the output stream
    $output = fopen('php://output', 'w');
    
    // Output the column headings (matches your table headers)
    fputcsv($output, array('ID', 'Full Name', 'Phone', 'Email', 'Company Name', 'Job Title', 'Country', 'Job Details', 'Submitted At'));
    
    // Fetch and output the data rows
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, array(
            $row['id'],
            $row['full_name'],
            $row['phone'],
            $row['email'],
            $row['company_name'],
            $row['job_title'],
            $row['country'],
            $row['job_details'],
            $row['submitted_at']
        ));
    }
    
    fclose($output);
    exit;
} else {
    echo "Error generating CSV file.";
}
?>