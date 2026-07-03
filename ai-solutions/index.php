<?php
// ============================================================
// index.php - Home Page
// ============================================================
$pageTitle = "Home";
$basePath = "";
include 'includes/header.php';
?>

<!-- Include Attractive Tech/Modern Fonts (Plus Jakarta Sans & Inter) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">

<style>
    /* Global Typography System Overrides */
    body, p, span, input, button, .feedback, .stat-label {
        font-family: 'Inter', sans-serif !important;
    }
    h1, h2, h3, h4, h5, h6, .section-title, .client-name, .event-card-header h5 {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 700;
    }
    /* Enhancing the main hero title specifically */
    .hero-section h1 {
        font-weight: 800;
        letter-spacing: -0.5px;
    }
</style>

<!-- ============================================================ -->
<!-- HERO SECTION                                                 -->
<!-- ============================================================ -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-5">
            <!-- Left: Text Content -->
            <div class="col-lg-6">
                <p class="text-uppercase mb-2" style="color:var(--accent);font-size:0.85rem;font-weight:700;letter-spacing:2px;">Welcome to AI-Solutions</p>
                <h1>Innovating the Future with <span>AI Solutions</span></h1>
                <p>We build intelligent AI-powered systems that help businesses automate processes, gain insights, and scale faster. Your trusted partner for digital transformation.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="services.php" class="btn-primary-custom">Explore Services</a>
                    <a href="contact.php" class="btn-outline-custom" style="color:#fff;border-color:rgba(255,255,255,0.4);">Contact Us</a>
                </div>
            </div>
            <!-- Right: AI Graphic -->
            <div class="col-lg-6">
                <div class="hero-ai-graphic">
                    <i class="bi bi-robot"></i>
                    <h5 style="color:#fff;margin-bottom:8px;">Powered by Artificial Intelligence</h5>
                    <p>Smart automation &bull; Real-time analytics &bull; Intelligent assistants</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- SERVICES SECTION                                              -->
<!-- ============================================================ -->
<section class="section-pad" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Core Services</h2>
            <p class="section-subtitle">We offer cutting-edge AI solutions tailored for modern businesses.</p>
        </div>
        <div class="row g-4">
            <!-- Service 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div class="icon-wrap"><i class="bi bi-chat-dots-fill"></i></div>
                    <h5>AI Virtual Assistant</h5>
                    <p>Intelligent chatbots and voice assistants that handle customer queries 24/7 with natural language understanding.</p>
                </div>
            </div>
            <!-- Service 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div class="icon-wrap"><i class="bi bi-gear-wide-connected"></i></div>
                    <h5>AI Automation</h5>
                    <p>Streamline repetitive tasks with smart workflow automation — saving time and reducing operational costs.</p>
                </div>
            </div>
            <!-- Service 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div class="icon-wrap"><i class="bi bi-cpu-fill"></i></div>
                    <h5>AI Prototyping</h5>
                    <p>Rapid development of AI-powered proof of concepts to validate your ideas before full-scale deployment.</p>
                </div>
            </div>
            <!-- Service 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div class="icon-wrap"><i class="bi bi-bar-chart-fill"></i></div>
                    <h5>Business Analytics</h5>
                    <p>Turn raw data into actionable insights with AI-driven dashboards and predictive analytics tools.</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="services.php" class="btn-primary-custom">View All Services</a>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- AI VIRTUAL ASSISTANT HIGHLIGHT SECTION                        -->
<!-- ============================================================ -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="ai-assist-section">
                    <div class="ai-assist-icon">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 style="color:var(--primary);margin-bottom:12px;">AI Virtual Assistant</h3>
                    <p style="color:var(--text-muted);">Our AI Virtual Assistant is designed to understand, respond, and assist your customers around the clock. Powered by advanced natural language processing (NLP), it handles FAQs, routes inquiries, collects data, and improves customer satisfaction — all without human intervention.</p>
                    <a href="services.php" class="btn-primary-custom mt-3">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="section-title">Why Choose Our AI Assistant?</h2>
                <ul class="mt-3" style="list-style:none;padding:0;">
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-check-circle-fill" style="color:var(--accent2);font-size:1.3rem;flex-shrink:0;margin-top:2px;"></i>
                        <div><strong>24/7 Availability</strong><br><span style="color:var(--text-muted);font-size:0.93rem;">Never miss a customer inquiry, day or night.</span></div>
                    </li>
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-check-circle-fill" style="color:var(--accent2);font-size:1.3rem;flex-shrink:0;margin-top:2px;"></i>
                        <div><strong>Instant Responses</strong><br><span style="color:var(--text-muted);font-size:0.93rem;">Respond to customers in milliseconds with accurate answers.</span></div>
                    </li>
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-check-circle-fill" style="color:var(--accent2);font-size:1.3rem;flex-shrink:0;margin-top:2px;"></i>
                        <div><strong>Fully Customizable</strong><br><span style="color:var(--text-muted);font-size:0.93rem;">Tailor the assistant to match your brand voice and workflows.</span></div>
                    </li>
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-check-circle-fill" style="color:var(--accent2);font-size:1.3rem;flex-shrink:0;margin-top:2px;"></i>
                        <div><strong>Multi-platform Support</strong><br><span style="color:var(--text-muted);font-size:0.93rem;">Deploy on web, WhatsApp, Slack, and more.</span></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- STATISTICS SECTION                                             -->
<!-- ============================================================ -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="stat-number" data-target="500" data-suffix="+">0+</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="stat-number" data-target="50" data-suffix="+">0+</div>
                    <div class="stat-label">Events Hosted</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="stat-number" data-target="99" data-suffix="%">0%</div>
                    <div class="stat-label">Customer Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- TESTIMONIALS PREVIEW                                           -->
<!-- ============================================================ -->
<section class="section-pad" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Real feedback from real businesses we've helped transform.</p>
        </div>
        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="feedback">"AI Solutions transformed our customer service. The virtual assistant handles over 80% of our inquiries automatically!"</p>
                    <div class="client-info">
                        <div class="client-avatar">D</div>
                        <div>
                            <div class="client-name">David</div>
                            <div class="client-company">TechCorp Inc.</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Testimonial 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="feedback">"The business analytics dashboard gave us insights we never had before. Revenue increased by 35% in 6 months."</p>
                    <div class="client-info">
                        <div class="client-avatar">R</div>
                        <div>
                            <div class="client-name">Romas</div>
                            <div class="client-company">DataFlow Ltd.</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Testimonial 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
                    <p class="feedback">"Their AI automation solution cut our processing time in half. The team was professional and delivered on time."</p>
                    <div class="client-info">
                        <div class="client-avatar">S</div>
                        <div>
                            <div class="client-name">Sudip</div>
                            <div class="client-company">Velocity Group</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="testimonials.php" class="btn-primary-custom">Read All Testimonials</a>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- UPCOMING EVENTS PREVIEW                                        -->
<!-- ============================================================ -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-subtitle">Join our AI workshops, webinars, and conferences.</p>
        </div>
        <div class="row g-4">
            <!-- Event 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>AI Innovation Summit 2025</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> Aug 15, 2025</span>
                            <span><i class="bi bi-geo-alt"></i> San Francisco, CA</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">A premier event bringing together AI leaders, startups, and enterprises to showcase the latest innovations.</p>
                        <a href="events.php" class="btn-primary-custom mt-2" style="padding:8px 20px;font-size:0.9rem;">Register Now</a>
                    </div>
                </div>
            </div>
            <!-- Event 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>Machine Learning Workshop</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> Sep 3, 2025</span>
                            <span><i class="bi bi-geo-alt"></i> Online</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">Hands-on workshop for developers and data scientists to build real ML models from scratch.</p>
                        <a href="events.php" class="btn-primary-custom mt-2" style="padding:8px 20px;font-size:0.9rem;">Register Now</a>
                    </div>
                </div>
            </div>
            <!-- Event 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-card-header">
                        <h5>Business AI Bootcamp</h5>
                    </div>
                    <div class="event-card-body">
                        <div class="event-meta">
                            <span><i class="bi bi-calendar3"></i> Oct 10, 2025</span>
                            <span><i class="bi bi-geo-alt"></i> New York, NY</span>
                        </div>
                        <p style="font-size:0.9rem;color:var(--text-muted);">A 2-day intensive bootcamp for business executives to understand and implement AI strategies.</p>
                        <a href="events.php" class="btn-primary-custom mt-2" style="padding:8px 20px;font-size:0.9rem;">Register Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="events.php" class="btn-outline-custom">View All Events</a>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- FLOATING CHAT HEAD & OVERLAY CONSOLE FRAMEWORK               -->
<!-- ============================================================ -->

<!-- 1. Floating Chat Head Trigger Button -->
<div id="floatingChatHead" onclick="toggleOverlayChat()" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background: #111215; border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 8px 32px rgba(0,0,0,0.2); z-index: 9999; transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
    <i class="bi bi-robot" style="color: #fff; font-size: 1.6rem;"></i>
    <!-- Unread Dot Indicator -->
    <span style="position: absolute; top: 2px; right: 2px; width: 12px; height: 12px; background: var(--accent2, #007bff); border-radius: 50%; border: 2px solid #111215;"></span>
</div>

<!-- 2. Compact Pop-up Chat Canvas Container -->
<div id="overlayChatContainer" style="position: fixed; bottom: 105px; right: 30px; width: 380px; max-width: calc(100vw - 60px); height: 500px; background: #faf9f5; border: 1px solid #e5e4de; border-radius: 12px; box-shadow: 0 15px 45px rgba(0,0,0,0.1); display: none; flex-direction: column; overflow: hidden; z-index: 9999; transform: translateY(20px); opacity: 0; transition: transform 0.3s ease, opacity 0.3s ease;">
    
    <!-- Top Window Header Bar -->
    <div style="background: #111215; color: #f4f4f0; padding: 15px 20px; font-weight: 600; font-size: 0.85rem; letter-spacing: 1px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.05);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="bi bi-robot" style="color: var(--accent2, #007bff); font-size: 1.1rem;"></i>
            <span>SYSTEM CONSOLE</span>
        </div>
        <!-- Close Window Cross Button -->
        <i class="bi bi-xlg" onclick="toggleOverlayChat()" style="cursor: pointer; font-size: 0.9rem; transition: color 0.2s;" onmouseover="this.style.color='var(--accent2, #007bff)'" onmouseout="this.style.color='#f4f4f0'"></i>
    </div>

    <!-- Live Chat Feed Message Box -->
    <div id="overlayChatBox" style="flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; background: #faf9f5;">
        <!-- Bot Greeting -->
        <div style="padding: 12px 16px; border-radius: 4px 14px 14px 14px; max-width: 85%; background: #f0eee6; color: #2d2d2a; align-self: flex-start; font-size: 0.85rem; line-height: 1.5; border: 1px solid #e1dfd5;">
            Connection live. Ask me any configuration or automation sequence query.
        </div>
    </div>

    <!-- Input Tray Elements -->
    <div style="display: flex; padding: 14px; background: #faf9f5; border-top: 1px solid #e5e4de; align-items: center; gap: 8px;">
        <input type="text" id="overlayUserInput" placeholder="Execute command query..." onkeypress="checkOverlayKeyPress(event)" style="flex: 1; padding: 10px 14px; border: 1px solid #dcdad0; border-radius: 6px; background: #ffffff; color: #111215; outline: none; font-size: 0.85rem; transition: border 0.2s ease;" onfocus="this.style.borderColor='#111215'" onblur="this.style.borderColor='#dcdad0'">
        <button onclick="sendOverlayMessage()" style="background: #111215; color: #f4f4f0; border: none; padding: 10px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; transition: background 0.2s; text-transform: uppercase;" onmouseover="this.style.background='#2d2d2a'" onmouseout="this.style.background='#111215'">Run</button>
    </div>
</div>

<!-- ============================================================ -->
<!-- RUNTIME INTERFACE CONTROLLER SCRIPT                          -->
<!-- ============================================================ -->
<script>
function toggleOverlayChat() {
    const chat = document.getElementById('overlayChatContainer');
    const head = document.getElementById('floatingChatHead');
    
    if (chat.style.display === 'none' || chat.style.display === '') {
        chat.style.display = 'flex';
        // Minor animation frame timeout to allow browser layout calculation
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
        // Swap loading details context out with live returned string values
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