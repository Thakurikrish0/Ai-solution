<?php
// ============================================================
// admin/dashboard.php - Admin Dashboard
// ============================================================

// Start session
session_start();

// Protect this page: redirect to login if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../includes/db.php';

// ---- Fetch Summary Counts ----

// Total contact inquiries
$inquiryCount = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM contact_inquiries");
if ($result) {
    $inquiryCount = $result->fetch_assoc()['total'];
}

// Total event registrations
$eventCount = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM event_registrations");
if ($result) {
    $eventCount = $result->fetch_assoc()['total'];
}

// Total admin users
$userCount = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM admin_users");
if ($result) {
    $userCount = $result->fetch_assoc()['total'];
}

// Determine which section to show (default: dashboard)
$section = $_GET['section'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | AI Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Small internal style sheet fix to prevent massive text boxes from warping tables */
        .details-cell {
            max-width: 250px;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 0.85rem;
            color: #555;
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            <i class="bi bi-cpu-fill me-2"></i>AI<span>Solutions</span>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php?section=dashboard" class="<?php echo $section === 'dashboard' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="dashboard.php?section=inquiries" class="<?php echo $section === 'inquiries' ? 'active' : ''; ?>">
                <i class="bi bi-envelope-fill"></i> Inquiries
            </a>
            <a href="dashboard.php?section=events" class="<?php echo $section === 'events' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-event-fill"></i> Events
            </a>
            <a href="logout.php" style="margin-top:auto;border-top:1px solid rgba(255,255,255,0.08);">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </nav>
        <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,0.08);margin-top:20px;">
            <p style="font-size:0.82rem;color:rgba(255,255,255,0.5);margin:0;">Logged in as</p>
            <p style="font-size:0.95rem;color:#fff;margin:0;font-weight:600;"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
        </div>
    </aside>

    <main class="admin-main">

        <div class="admin-topbar">
            <h2>
                <?php
                // Show page title based on section
                if ($section === 'inquiries') echo 'Contact Inquiries';
                elseif ($section === 'events') echo 'Event Registrations';
                else echo 'Dashboard Overview';
                ?>
            </h2>
            <span style="font-size:0.88rem;color:var(--text-muted);">
                <i class="bi bi-calendar3 me-1"></i><?php echo date('l, F j, Y'); ?>
            </span>
        </div>

        <!-- System Message: Pop up dynamic confirmation notice if an entity got deleted -->
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'true'): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Record successfully deleted from database.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($section === 'dashboard'): ?>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon" style="background:linear-gradient(135deg,#0a2463,#3e92cc);">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div>
                        <div class="summary-number"><?php echo $inquiryCount; ?></div>
                        <div class="summary-label">Total Inquiries</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon" style="background:linear-gradient(135deg,#3e92cc,#00c6ff);">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <div>
                        <div class="summary-number"><?php echo $eventCount; ?></div>
                        <div class="summary-label">Event Registrations</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon" style="background:linear-gradient(135deg,#0d1b2a,#0a2463);">
                        <i class="bi bi-person-fill-gear"></i>
                    </div>
                    <div>
                        <div class="summary-number"><?php echo $userCount; ?></div>
                        <div class="summary-label">Admin Users</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--card-shadow);padding:20px;">
                    <h6 style="color:var(--primary);margin-bottom:12px;"><i class="bi bi-lightning-charge-fill me-2" style="color:var(--accent2);"></i>Quick Actions</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="dashboard.php?section=inquiries" style="color:var(--accent2);font-size:0.9rem;"><i class="bi bi-arrow-right-circle me-1"></i>View all inquiries</a>
                        <a href="dashboard.php?section=events" style="color:var(--accent2);font-size:0.9rem;"><i class="bi bi-arrow-right-circle me-1"></i>View event registrations</a>
                        <a href="../contact.php" target="_blank" style="color:var(--accent2);font-size:0.9rem;"><i class="bi bi-arrow-right-circle me-1"></i>Open contact page</a>
                        <a href="../events.php" target="_blank" style="color:var(--accent2);font-size:0.9rem;"><i class="bi bi-arrow-right-circle me-1"></i>Open events page</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--card-shadow);padding:20px;">
                    <h6 style="color:var(--primary);margin-bottom:12px;"><i class="bi bi-info-circle-fill me-2" style="color:var(--accent2);"></i>System Info</h6>
                    <p style="font-size:0.88rem;color:var(--text-muted);margin:0;">
                        <strong>Project:</strong> AI Solutions Website<br>
                        <strong>Platform:</strong> PHP + MySQL (XAMPP)<br>
                        <strong>Admin:</strong> <?php echo htmlspecialchars($_SESSION['admin_username']); ?><br>
                        <strong>Date:</strong> <?php echo date('Y-m-d H:i'); ?>
                    </p>
                </div>
            </div>
        </div>

        <?php elseif ($section === 'inquiries'): ?>
        <div class="admin-table-card">
            <div class="table-header d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <i class="bi bi-envelope-fill me-2" style="color:var(--accent2);"></i>
                    Contact Inquiries
                    <span style="font-size:0.85rem;color:var(--text-muted);font-weight:400;margin-left:8px;">(<?php echo $inquiryCount; ?> total)</span>
                </div>
                <div>
                    <a href="export_inquiries.php" class="btn btn-sm btn-success shadow-sm">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export to CSV
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name / Phone</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Job Title</th>
                            <th>Country</th>
                            <th>Job Details</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM contact_inquiries ORDER BY submitted_at DESC");
                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                                <?php if(!empty($row['phone'])): ?>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($row['phone']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['company_name'] ?: '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['job_title'] ?: '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['country'] ?: '—'); ?></td>
                            <td>
                                <div class="details-cell"><?php echo htmlspecialchars($row['job_details']); ?></div>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['submitted_at'])); ?></td>
                            <td class="text-center">
                                <a href="delete_entry.php?id=<?php echo $row['id']; ?>&type=inquiry" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you absolutely sure you want to permanently delete this inquiry? This cannot be undone.');">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="9" style="text-align:center;color:var(--text-muted);padding:30px;">No inquiries yet.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php elseif ($section === 'events'): ?>
        <div class="admin-table-card">
            <div class="table-header">
                <i class="bi bi-calendar-event-fill me-2" style="color:var(--accent2);"></i>
                Event Registrations
                <span style="font-size:0.85rem;color:var(--text-muted);font-weight:400;margin-left:8px;">(<?php echo $eventCount; ?> total)</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Event Name</th>
                            <th>Company</th>
                            <th>Country</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM event_registrations ORDER BY registered_at DESC");
                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['company_name'] ?: '—'); ?></td>
                            <td><?php echo htmlspecialchars($row['country'] ?: '—'); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['registered_at'])); ?></td>
                            <td class="text-center">
                                <a href="delete_entry.php?id=<?php echo $row['id']; ?>&type=event" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you absolutely sure you want to permanently delete this registration? This cannot be undone.');">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px;">No event registrations yet.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>