<?php
// ============================================================
// events.php - Events Page
// Handles event registration form submission
// ============================================================
$pageTitle = "Events";
$basePath = "";

// Include database connection
include 'includes/db.php';

// Initialize variables for feedback messages
$success = "";
$error = "";

// ---- Process Form Submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_event'])) {

    // Sanitize inputs (remove extra spaces, prevent XSS)
    $full_name    = trim(htmlspecialchars($_POST['full_name'] ?? ''));
    $email        = trim(htmlspecialchars($_POST['email'] ?? ''));
    $phone        = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $company_name = trim(htmlspecialchars($_POST['company_name'] ?? ''));
    $country      = trim(htmlspecialchars($_POST['country'] ?? ''));
    $event_name   = trim(htmlspecialchars($_POST['event_name'] ?? ''));

    // Basic server-side validation
    if (empty($full_name) || empty($email) || empty($event_name)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Prepare SQL statement (prevents SQL injection)
        $stmt = $conn->prepare(
            "INSERT INTO event_registrations (full_name, email, phone, company_name, country, event_name)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssss", $full_name, $email, $phone, $company_name, $country, $event_name);

        if ($stmt->execute()) {
            $success = "Thank you, $full_name! Your registration has been submitted successfully.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Our Events</h1>
        <p>Join our AI-focused workshops, summits, and webinars — and register online.</p>
    </div>
</section>

<section class="section-pad" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-subtitle">Explore and register for our latest AI events.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>AI Innovation Summit </h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> August 15, 2026</span>
                            <span><i class="bi bi-geo-alt"></i> San Francisco, CA</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">A premier annual summit bringing together AI leaders, startups, investors, and enterprises to showcase cutting-edge innovations and discuss the future of AI.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>Machine Learning Workshop</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> September 3, 2026</span>
                            <span><i class="bi bi-geo-alt"></i> Online (Zoom)</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">A hands-on virtual workshop for developers and data scientists. Learn how to build, train, and deploy real machine learning models using Python and TensorFlow.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>Business AI Bootcamp</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> October 10–11, 2026</span>
                            <span><i class="bi bi-geo-alt"></i> New York, NY</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">A 2-day intensive bootcamp for business executives and managers to understand AI strategy, identify use cases, and learn how to implement AI in their organizations.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>NLP & Chatbot Masterclass</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> November 20, 2026</span>
                            <span><i class="bi bi-geo-alt"></i> Online (Teams)</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">Deep dive into Natural Language Processing and chatbot development. Learn to build AI assistants that understand human language and deliver intelligent responses.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>AI in Healthcare Conference</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> December 5, 2026</span>
                            <span><i class="bi bi-geo-alt"></i> Chicago, IL</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">Discover how AI is revolutionizing diagnostics, patient care, and hospital operations. Featuring talks by leading healthcare AI practitioners and researchers.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>Data Science Webinar Series</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> Monthly — 2025</span>
                            <span><i class="bi bi-geo-alt"></i> Online</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">Monthly free webinars covering trending topics in data science, AI tools, case studies, and career advice from industry experts. Open to all skill levels.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-card">
                    <h3><i class="bi bi-pencil-square me-2" style="color:var(--primary);"></i>Register for an Event</h3>
                    <p style="color:var(--text-muted);margin-bottom:24px;">Fill in the form below to register for your selected event. We'll send a confirmation to your email.</p>

                    <?php if ($success): ?>
                        <div class="alert-success-custom"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert-error-custom"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="events.php" data-validate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span style="color:red;">*</span></label>
                                <input type="text" name="full_name" class="form-control" required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span style="color:red;">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company_name" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <select name="country" class="form-select">
                                    <option value="">Select Country</option>
                                    <option>United States</option>
                                    <option>United Kingdom</option>
                                    <option>Canada</option>
                                    <option>Australia</option>
                                    <option>Germany</option>
                                    <option>India</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Select Event <span style="color:red;">*</span></label>
                                <select name="event_name" class="form-select" required>
                                    <option value="">-- Choose an Event --</option>
                                    <option>AI Innovation Summit 2025</option>
                                    <option>Machine Learning Workshop</option>
                                    <option>Business AI Bootcamp</option>
                                    <option>NLP & Chatbot Masterclass</option>
                                    <option>AI in Healthcare Conference</option>
                                    <option>Data Science Webinar Series</option>
                                </select>
                                <div class="invalid-feedback">Please select an event.</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" name="register_event" class="btn-submit">
                                <i class="bi bi-check-circle me-2"></i>Submit Registration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// ---- PHOTO CONFIGURATION ARRAY ----
// Simply replace the links below with your direct image URLs or local file paths.
$gallery_photos = [
    "image/event1.png",
    "image/event2.png",
    "image/event3.png",
    "image/event4.png",
    "image/event5.png",
    "image/event6.png"
];
?>

<section class="section-pad">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Event Gallery</h2>
            <p class="section-subtitle">Highlights from our past events.</p>
        </div>

        <style>
            /* Fixes dimensions uniformly across columns and ensures pristine rendering */
            .custom-gallery-wrapper {
                width: 100%;
                height: 250px; /* Forces identical visual block height */
                overflow: hidden;
                border-radius: 8px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s ease-in-out;
            }
            .custom-gallery-wrapper:hover {
                transform: translateY(-4px);
            }
            .custom-gallery-wrapper img {
                width: 100%;
                height: 100%;
                object-fit: cover; /* Auto-crops without squishing aspect ratios */
                object-position: center;
            }
        </style>

        <div class="row g-4">
            <?php foreach ($gallery_photos as $photo_url): ?>
                <div class="col-sm-6 col-md-4">
                    <div class="custom-gallery-wrapper">
                        <img src="<?php echo htmlspecialchars($photo_url); ?>" alt="Past Event Highlight Banner">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>