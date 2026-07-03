<?php
// ============================================================
// contact.php - Contact Page
// Handles contact form submission, reCAPTCHA validation, and saves to database
// ============================================================
$pageTitle = "Contact";
$basePath = "";

// Include database connection
include 'includes/db.php';

// Define reCAPTCHA Keys (Safely fall back to environment variables or config files)
define('RECAPTCHA_SITE_KEY', '6Leh350sAAAAAJfEBkM_FoZ71Q-3CTEIlEJwUWj6');
define('RECAPTCHA_SECRET_KEY', $_ENV['RECAPTCHA_SECRET_KEY'] ?? '6Leh350sAAAAAAkz1bt1tzynMUW-gwwXJCeFidN6');

// Initialize feedback variables
$success = "";
$error = "";

// ---- Process Contact Form Submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {

    // Sanitize all inputs to protect against Cross-Site Scripting (XSS)
    $full_name    = trim(htmlspecialchars($_POST['full_name'] ?? ''));
    $email        = trim(htmlspecialchars($_POST['email'] ?? ''));
    $phone        = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $company_name = trim(htmlspecialchars($_POST['company_name'] ?? ''));
    $country      = trim(htmlspecialchars($_POST['country'] ?? ''));
    $job_title    = trim(htmlspecialchars($_POST['job_title'] ?? ''));
    $job_details  = trim(htmlspecialchars($_POST['job_details'] ?? ''));
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

    // Server-side validation
    if (empty($full_name) || empty($email) || empty($job_details)) {
        $error = "Please fill in all required fields (Name, Email, and Job Details).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (empty($recaptcha_response)) {
        $error = "Please complete the reCAPTCHA verification.";
    } else {
        // Verify reCAPTCHA via cURL
        $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
        $verify_data = [
            'secret'   => RECAPTCHA_SECRET_KEY,
            'response' => $recaptcha_response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $verify_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($verify_data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // SECURE BY DEFAULT: Only bypass SSL verification on localhost environments
        if (in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        } else {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        }

        $verify_result = curl_exec($ch);
        curl_close($ch);

        $response_keys = json_decode($verify_result, true);

        if (!$response_keys["success"]) {
            $error = "reCAPTCHA verification failed. Please try again or verify your keys.";
        } else {
            // Prepared Statement to safely insert data (Prevents SQL Injection)
            $stmt = $conn->prepare(
                "INSERT INTO contact_inquiries (full_name, email, phone, company_name, country, job_title, job_details)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssssss", $full_name, $email, $phone, $company_name, $country, $job_title, $job_details);

            if ($stmt->execute()) {
                $success = "Thank you, $full_name! Your message has been sent. We'll get back to you within 24 hours.";
                // Clear values on successful submission
                $full_name = $email = $phone = $company_name = $country = $job_title = $job_details = "";
            } else {
                $error = "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
}

include 'includes/header.php';
?>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<style>
    /* Absolute White Minimalist Styling */
    body {
        background-color: #ffffff !important;
        color: #111111 !important;
    }

    :root {
        --mono-dark: #111111;
        --mono-muted: #666666;
        --border-clean: #e5e5e5;
    }

    .page-hero {
        padding: 5rem 0 3rem 0;
        background: #ffffff !important;
        border-bottom: 1px solid var(--border-clean);
    }
    .page-hero h1 {
        font-weight: 700;
        color: var(--mono-dark);
    }
    .page-hero p {
        color: var(--mono-muted);
    }

    .section-pad {
        padding: 5.5rem 0;
        background-color: #ffffff !important;
    }
    .section-pad-sm {
        padding: 3.5rem 0;
        background-color: #ffffff !important;
        border-top: 1px solid var(--border-clean);
    }

    /* Flat Layout Component Cards */
    .contact-info-card, .form-card {
        background: #ffffff !important;
        border: 1px solid var(--border-clean) !important;
        padding: 2.5rem !important;
        border-radius: 0px !important;
        box-shadow: none !important;
    }

    .contact-item {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        color: var(--mono-dark);
    }
    .contact-item i {
        font-size: 1.2rem;
        color: var(--mono-dark);
    }
    .contact-item p {
        margin: 0;
        color: var(--mono-muted);
    }

    /* Form Fields Clean Architecture */
    .form-control, .form-select {
        background-color: #ffffff !important;
        color: var(--mono-dark) !important;
        border: 1px solid var(--border-clean) !important;
        border-radius: 0px !important;
        padding: 0.6rem 0.75rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--mono-dark) !important;
        box-shadow: none !important;
    }
    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--mono-dark);
    }

    /* Flat Strict Typography Button */
    .btn-submit {
        display: inline-block;
        background-color: var(--mono-dark);
        color: #ffffff !important;
        border: 1px solid var(--mono-dark);
        padding: 0.75rem 2rem;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
        border-radius: 0px;
    }
    .btn-submit:hover {
        background-color: #ffffff;
        color: var(--mono-dark) !important;
    }

    /* System Feedback Layouts */
    .alert-success-custom {
        border: 1px solid #198754;
        color: #198754;
        padding: 1rem;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }
    .alert-error-custom {
        border: 1px solid #dc3545;
        color: #dc3545;
        padding: 1rem;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }

    /* Flat Minimalist Map Container */
    .map-wrapper {
        position: relative;
        width: 100%;
        height: 450px;
        border: 1px solid var(--border-clean);
    }
    .map-wrapper iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }
</style>

<section class="section-pad">
    <div class="container">
        <div class="row g-4 align-items-start">

            <div class="col-lg-4">
                <div class="contact-info-card">
                    <h3 style="font-weight:700; margin-bottom:1rem;">Get in Touch</h3>
                    <p style="color:var(--mono-muted); margin-bottom:28px; font-size:0.95rem;">We're here to answer your questions and help you get started with AI.</p>
                    
                    <div class="contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <p>Tinkune, Gairigaon<br>Kathmandu, Nepal</p>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <p>+977 98*******0</p>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <p>ai-solutions.com</p>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-clock-fill"></i>
                        <p>Monday – Friday<br>9:00 AM – 6:00 PM (PST)</p>
                    </div>
                    
                    <div class="d-flex gap-3 mt-4 pt-2" style="border-top: 1px solid var(--border-clean);">
                        <a href="#" style="color:var(--mono-dark); font-size:1.2rem;"><i class="bi bi-linkedin"></i></a>
                        <a href="#" style="color:var(--mono-dark); font-size:1.2rem;"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" style="color:var(--mono-dark); font-size:1.2rem;"><i class="bi bi-facebook"></i></a>
                        <a href="#" style="color:var(--mono-dark); font-size:1.2rem;"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="form-card">
                    <h3 style="font-weight:700;"><i class="bi bi-envelope me-2"></i>Send Us a Message</h3>
                    <p style="color:var(--mono-muted); margin-bottom:24px;">Fill in the form below and our team will respond within 24 hours.</p>

                    <?php if ($success): ?>
                        <div class="alert-success-custom"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert-error-custom"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="contact.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name <span style="color:red;">*</span></label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span style="color:red;">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="<?php echo isset($company_name) ? htmlspecialchars($company_name) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <select name="country" class="form-select">
                                    <option value="">Select Country</option>
                                    <option <?php echo (isset($country) && $country == 'United States') ? 'selected' : ''; ?>>United States</option>
                                    <option <?php echo (isset($country) && $country == 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom</option>
                                    <option <?php echo (isset($country) && $country == 'Canada') ? 'selected' : ''; ?>>Canada</option>
                                    <option <?php echo (isset($country) && $country == 'Australia') ? 'selected' : ''; ?>>Australia</option>
                                    <option <?php echo (isset($country) && $country == 'Germany') ? 'selected' : ''; ?>>Germany</option>
                                    <option <?php echo (isset($country) && $country == 'India') ? 'selected' : ''; ?>>India</option>
                                    <option <?php echo (isset($country) && $country == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Job Title</label>
                                <input type="text" name="job_title" class="form-control" value="<?php echo isset($job_title) ? htmlspecialchars($job_title) : ''; ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Job Details <span style="color:red;">*</span></label>
                                <textarea name="job_details" class="form-control" rows="5" required><?php echo isset($job_details) ? htmlspecialchars($job_details) : ''; ?></textarea>
                            </div>
                            
                            <div class="col-12 mt-3">
                                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" name="send_message" class="btn-submit">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad-sm">
    <div class="container">
        <h4 style="color:var(--mono-dark); margin-bottom:20px; text-align:center; font-weight:700;">Our Location</h4>
        <div class="map-wrapper">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.029929288151!2d85.34215447614059!3d27.685458026131433!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb199187ffffff%3A0x6b0934988017c6b4!2sISMT%20College!5e0!3m2!1sen!2snp!4v1713500000000!5m2!1sen!2snp" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<div id="floatingChatHead" onclick="toggleOverlayChat()" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background: #111215; border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 8px 32px rgba(0,0,0,0.2); z-index: 9999; transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
    <i class="bi bi-robot" style="color: #fff; font-size: 1.6rem;"></i>
    <span style="position: absolute; top: 2px; right: 2px; width: 12px; height: 12px; background: #007bff; border-radius: 50%; border: 2px solid #111215;"></span>
</div>

<div id="overlayChatContainer" style="position: fixed; bottom: 105px; right: 30px; width: 380px; max-width: calc(100vw - 60px); height: 500px; background: #faf9f5; border: 1px solid #e5e4de; border-radius: 12px; box-shadow: 0 15px 45px rgba(0,0,0,0.1); display: none; flex-direction: column; overflow: hidden; z-index: 9999; transform: translateY(20px); opacity: 0; transition: transform 0.3s ease, opacity 0.3s ease;">
    
    <div style="background: #111215; color: #f4f4f0; padding: 15px 20px; font-weight: 600; font-size: 0.85rem; letter-spacing: 1px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.05);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="bi bi-robot" style="color: #007bff; font-size: 1.1rem;"></i>
            <span>SYSTEM CONSOLE</span>
        </div>
        <i class="bi bi-xlg" onclick="toggleOverlayChat()" style="cursor: pointer; font-size: 0.9rem; transition: color 0.2s;" onmouseover="this.style.color='#007bff'" onmouseout="this.style.color='#f4f4f0'"></i>
    </div>

    <div id="overlayChatBox" style="flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; background: #faf9f5;">
        <div style="padding: 12px 16px; border-radius: 4px 14px 14px 14px; max-width: 85%; background: #f0eee6; color: #2d2d2a; align-self: flex-start; font-size: 0.85rem; line-height: 1.5; border: 1px solid #e1dfd5;">
            Connection live. Ask me any configuration or automation sequence query.
        </div>
    </div>

    <div style="display: flex; padding: 14px; background: #faf9f5; border-top: 1px solid #e5e4de; align-items: center; gap: 8px;">
        <input type="text" id="overlayUserInput" placeholder="Execute command query..." onkeypress="checkOverlayKeyPress(event)" style="flex: 1; padding: 10px 14px; border: 1px solid #dcdad0; border-radius: 6px; background: #ffffff; color: #111215; outline: none; font-size: 0.85rem; transition: border 0.2s ease;" onfocus="this.style.borderColor='#111215'" onblur="this.style.borderColor='#dcdad0'">
        <button onclick="sendOverlayMessage()" style="background: #111215; color: #f4f4f0; border: none; padding: 10px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; transition: background 0.2s; text-transform: uppercase;" onmouseover="this.style.background='#2d2d2a'" onmouseout="this.style.background='#111215'">Run</button>
    </div>
</div>

<script>
function toggleOverlayChat() {
    const chat = document.getElementById('overlayChatContainer');
    const head = document.getElementById('floatingChatHead');
    
    if (chat.style.display === 'none' || chat.style.display === '') {
        chat.style.display = 'flex';
        setTimeout(() => {
            chat.style.transform = 'translateY(0)';
            chat.style.opacity = '1';
        }, 10);
        head.style.transform = 'scale(0.9) rotate(90deg)';
    } else {
        chat.style.transform = 'translateY(20px)';
        chat.style.opacity = '0';
        head.style.transform = 'scale(1) rotate(0deg)';
        setTimeout(() => {
            chat.style.display = 'none';
        }, 300);
    }
}

function checkOverlayKeyPress(e) {
    if (e.key === 'Enter') sendOverlayMessage();
}

function sendOverlayMessage() {
    const input = document.getElementById('overlayUserInput');
    const text = input.value.trim();
    if (!text) return;

    const box = document.getElementById('overlayChatBox');

    // 1. Render User Content Node
    const userMsg = document.createElement('div');
    userMsg.setAttribute('style', 'padding: 12px 16px; border-radius: 14px 14px 4px 14px; max-width: 85%; background: #111215; color: #f4f4f0; align-self: flex-end; font-size: 0.85rem; line-height: 1.5; word-wrap: break-word;');
    userMsg.textContent = text;
    box.appendChild(userMsg);
    input.value = '';
    box.scrollTop = box.scrollHeight;

    // 2. Render Processing Dynamic Placeholder
    const botMsg = document.createElement('div');
    botMsg.setAttribute('style', 'padding: 12px 16px; border-radius: 4px 14px 14px 14px; max-width: 85%; background: #f0eee6; color: #8a8880; align-self: flex-start; font-size: 0.85rem; font-style: italic; border: 1px solid #e1dfd5;');
    botMsg.textContent = "Processing execution query...";
    box.appendChild(botMsg);
    box.scrollTop = box.scrollHeight;

    // 3. Dispatch Target Core REST Request to chat.php
    fetch('chat.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'message=' + encodeURIComponent(text)
    })
    .then(res => res.json())
    .then(data => {
        botMsg.style.color = "#2d2d2a";
        botMsg.style.fontStyle = "normal";
        botMsg.textContent = data.reply || "Error compiling pipeline string matrix context.";
        box.scrollTop = box.scrollHeight;
    })
    .catch(err => {
        botMsg.textContent = "Pipeline Error: Communication breakdown with chat.php processor backend module.";
        console.error('Error:', err);
    });
}
</script>

<?php include 'includes/footer.php'; ?>