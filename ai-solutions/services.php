<?php
// ============================================================
// services.php - Services Page
// ============================================================
$pageTitle = "Services";
$basePath = "";
include 'includes/header.php';
?>

<!-- Page Hero Banner -->
<section class="page-hero">
    <div class="container">
        <h1>Our Services</h1>
        <p>Explore our full range of AI-powered services designed to transform your business.</p>
    </div>
</section>

<!-- ============================================================ -->
<!-- SERVICES CARDS                                                 -->
<!-- ============================================================ -->
<section class="section-pad" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What We Offer</h2>
            <p class="section-subtitle">Tailored AI solutions for every business need.</p>
        </div>
        <div class="row g-4">
            <!-- Service 1 -->
            <div class="col-md-6">
                <div class="service-card d-flex flex-column flex-sm-row gap-4 text-start" style="padding:28px;">
                    <div class="icon-wrap flex-shrink-0" style="width:60px;height:60px;border-radius:14px;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div>
                        <h5>AI Virtual Assistant</h5>
                        <p>Our intelligent chatbot solution handles customer queries around the clock. Powered by NLP, it understands intent, provides accurate answers, escalates complex issues, and integrates seamlessly with your CRM and helpdesk platforms.</p>
                        <span style="font-size:0.82rem;color:var(--accent2);font-weight:600;">✓ Multi-channel &nbsp;&bull;&nbsp; ✓ NLP-powered &nbsp;&bull;&nbsp; ✓ Custom branding</span>
                    </div>
                </div>
            </div>
            <!-- Service 2 -->
            <div class="col-md-6">
                <div class="service-card d-flex flex-column flex-sm-row gap-4 text-start" style="padding:28px;">
                    <div class="icon-wrap flex-shrink-0" style="width:60px;height:60px;border-radius:14px;">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <div>
                        <h5>AI Automation</h5>
                        <p>Automate repetitive tasks such as data entry, report generation, email classification, and invoice processing. Our automation solutions use RPA combined with AI to create smart, adaptive workflows that learn and improve over time.</p>
                        <span style="font-size:0.82rem;color:var(--accent2);font-weight:600;">✓ RPA + AI &nbsp;&bull;&nbsp; ✓ Cost reduction &nbsp;&bull;&nbsp; ✓ Error-free processing</span>
                    </div>
                </div>
            </div>
            <!-- Service 3 -->
            <div class="col-md-6">
                <div class="service-card d-flex flex-column flex-sm-row gap-4 text-start" style="padding:28px;">
                    <div class="icon-wrap flex-shrink-0" style="width:60px;height:60px;border-radius:14px;">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <div>
                        <h5>AI Prototyping</h5>
                        <p>Turn your AI ideas into working prototypes quickly. We design and build proof-of-concept models that validate your business hypothesis before committing to full-scale development, saving time and investment.</p>
                        <span style="font-size:0.82rem;color:var(--accent2);font-weight:600;">✓ Fast delivery &nbsp;&bull;&nbsp; ✓ Low risk &nbsp;&bull;&nbsp; ✓ Scalable foundation</span>
                    </div>
                </div>
            </div>
            <!-- Service 4 -->
            <div class="col-md-6">
                <div class="service-card d-flex flex-column flex-sm-row gap-4 text-start" style="padding:28px;">
                    <div class="icon-wrap flex-shrink-0" style="width:60px;height:60px;border-radius:14px;">
                        <i class="bi bi-bar-chart-fill"></i>
                    </div>
                    <div>
                        <h5>Business Analytics</h5>
                        <p>Unlock the power of your data with AI-driven analytics dashboards, forecasting models, and KPI tracking tools. Make smarter, faster business decisions backed by real data insights and predictive intelligence.</p>
                        <span style="font-size:0.82rem;color:var(--accent2);font-weight:600;">✓ Real-time dashboards &nbsp;&bull;&nbsp; ✓ Predictive models &nbsp;&bull;&nbsp; ✓ Custom reports</span>
                    </div>
                </div>
            </div>
            <!-- Service 5 -->
            <div class="col-md-6">
                <div class="service-card d-flex flex-column flex-sm-row gap-4 text-start" style="padding:28px;">
                    <div class="icon-wrap flex-shrink-0" style="width:60px;height:60px;border-radius:14px;">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <div>
                        <h5>Computer Vision</h5>
                        <p>Implement image recognition, object detection, facial analysis, and quality control systems. Our computer vision solutions are used in retail, manufacturing, healthcare, and security industries.</p>
                        <span style="font-size:0.82rem;color:var(--accent2);font-weight:600;">✓ Image recognition &nbsp;&bull;&nbsp; ✓ Object detection &nbsp;&bull;&nbsp; ✓ Real-time analysis</span>
                    </div>
                </div>
            </div>
            <!-- Service 6 -->
            <div class="col-md-6">
                <div class="service-card d-flex flex-column flex-sm-row gap-4 text-start" style="padding:28px;">
                    <div class="icon-wrap flex-shrink-0" style="width:60px;height:60px;border-radius:14px;">
                        <i class="bi bi-cloud-upload-fill"></i>
                    </div>
                    <div>
                        <h5>AI Consulting</h5>
                        <p>Not sure where to start with AI? Our expert consultants assess your current processes, identify high-impact AI opportunities, and create a practical AI adoption roadmap tailored to your industry and goals.</p>
                        <span style="font-size:0.82rem;color:var(--accent2);font-weight:600;">✓ Strategy &nbsp;&bull;&nbsp; ✓ Assessment &nbsp;&bull;&nbsp; ✓ Roadmap planning</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- HOW WE WORK - PROCESS SECTION                                  -->
<!-- ============================================================ -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Process</h2>
            <p class="section-subtitle">A simple, proven 3-step process from idea to deployment.</p>
        </div>
        <div class="row g-4">
            <!-- Step 1: Planning -->
            <div class="col-md-4">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <h4 style="color:var(--primary);margin-bottom:12px;">Planning</h4>
                    <p style="color:var(--text-muted);">We start by deeply understanding your business needs, goals, and challenges through discovery sessions. We then define the solution scope, timeline, and technology stack.</p>
                </div>
            </div>
            <!-- Step 2: Development -->
            <div class="col-md-4">
                <div class="process-step">
                    <div class="step-number">2</div>
                    <h4 style="color:var(--primary);margin-bottom:12px;">Development</h4>
                    <p style="color:var(--text-muted);">Our engineers and data scientists build your solution using agile sprints. You'll receive regular progress updates and demo sessions to ensure alignment throughout development.</p>
                </div>
            </div>
            <!-- Step 3: Deployment -->
            <div class="col-md-4">
                <div class="process-step">
                    <div class="step-number">3</div>
                    <h4 style="color:var(--primary);margin-bottom:12px;">Deployment</h4>
                    <p style="color:var(--text-muted);">We deploy your AI solution to production, provide team training, and offer ongoing support and monitoring to ensure your system performs at its best.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-pad-sm" style="background:linear-gradient(135deg,var(--dark),var(--primary));color:#fff;text-align:center;">
    <div class="container">
        <h2 style="font-size:2rem;margin-bottom:12px;">Ready to Get Started?</h2>
        <p style="opacity:0.8;margin-bottom:24px;">Let's discuss how AI can transform your business. Get in touch with our team today.</p>
        <a href="contact.php" class="btn-primary-custom" style="background:#fff;color:var(--primary);">Contact Us Now</a>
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