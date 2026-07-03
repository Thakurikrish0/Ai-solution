<?php
// ============================================================
// about.php - About Page
// ============================================================
$pageTitle = "About Us";
$basePath = "";
include 'includes/header.php';
?>

<!-- Page Hero Banner -->
<section class="page-hero">
    <div class="container">
        <h1>About AI-Solutions</h1>
        <p>Learn more about who we are, what we believe, and the team driving innovation.</p>
    </div>
</section>

<!-- ============================================================ -->
<!-- COMPANY OVERVIEW                                               -->
<!-- ============================================================ -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <h2 class="section-title">Who We Are</h2>
                <div style="width:60px;height:4px;background:var(--accent2);border-radius:4px;margin-bottom:20px;"></div>
                <p>AI-Solutions is a leading technology company specializing in artificial intelligence, machine learning, and intelligent automation. Founded in 2018, we have helped over 500 businesses worldwide leverage the power of AI to transform their operations and achieve measurable results.</p>
                <p class="mt-3">Our team of engineers, data scientists, and AI researchers is passionate about building practical, scalable, and ethical AI solutions tailored to each client's unique needs.</p>
                <div class="row g-3 mt-3">
                    <div class="col-6">
                        <div style="background:var(--light-bg);border-radius:10px;padding:20px;text-align:center;">
                            <h4 style="color:var(--primary);font-size:1.8rem;margin:0;">2018</h4>
                            <p style="margin:0;font-size:0.88rem;color:var(--text-muted);">Year Founded</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:var(--light-bg);border-radius:10px;padding:20px;text-align:center;">
                            <h4 style="color:var(--primary);font-size:1.8rem;margin:0;">40+</h4>
                            <p style="margin:0;font-size:0.88rem;color:var(--text-muted);">Team Members</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div style="background:linear-gradient(135deg,var(--primary),var(--accent2));border-radius:20px;padding:50px;text-align:center;color:#fff;">
                    <i class="bi bi-cpu-fill" style="font-size:5rem;display:block;margin-bottom:20px;"></i>
                    <h3>Innovating Since 2018</h3>
                    <p style="opacity:0.85;margin:0;">Building intelligent solutions that power the businesses of tomorrow.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- MISSION AND VISION                                             -->
<!-- ============================================================ -->
<section class="section-pad" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Mission & Vision</h2>
            <p class="section-subtitle">Guiding principles that shape everything we do.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--card-shadow);padding:36px;height:100%;border-top:4px solid var(--accent2);">
                    <div style="width:60px;height:60px;background:linear-gradient(135deg,var(--primary),var(--accent2));border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                        <i class="bi bi-bullseye" style="color:#fff;font-size:1.6rem;"></i>
                    </div>
                    <h4 style="color:var(--primary);">Our Mission</h4>
                    <p style="color:var(--text-muted);margin-top:12px;">To democratize artificial intelligence by making powerful AI tools accessible, affordable, and easy to implement for businesses of all sizes — empowering them to compete and thrive in the digital economy.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--card-shadow);padding:36px;height:100%;border-top:4px solid var(--primary);">
                    <div style="width:60px;height:60px;background:linear-gradient(135deg,var(--accent2),var(--primary));border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                        <i class="bi bi-eye-fill" style="color:#fff;font-size:1.6rem;"></i>
                    </div>
                    <h4 style="color:var(--primary);">Our Vision</h4>
                    <p style="color:var(--text-muted);margin-top:12px;">To be the world's most trusted AI solutions provider — building a future where intelligent technology enhances human potential, drives sustainable growth, and creates positive impact across industries.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- CORE VALUES                                                    -->
<!-- ============================================================ -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Core Values</h2>
            <p class="section-subtitle">The values that define our culture and guide our decisions.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-lightbulb-fill"></i>
                    <h5>Innovation</h5>
                    <p>We constantly push boundaries and explore new ideas to stay ahead in the fast-evolving AI landscape.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-shield-check-fill"></i>
                    <h5>Integrity</h5>
                    <p>We build with transparency and ethics, ensuring our AI solutions are responsible and unbiased.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-people-fill"></i>
                    <p>We work closely with our clients as true partners, co-creating solutions that deliver real impact.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="bi bi-award-fill"></i>
                    <h5>Excellence</h5>
                    <p>We hold ourselves to the highest standards in code quality, design, and customer service delivery.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- TEAM MEMBERS                                                   -->
<!-- ============================================================ -->
<section class="section-pad" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Meet Our Team</h2>
            <p class="section-subtitle">The talented people behind AI-Solutions.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-avatar">JD</div>
                    <h5>James Donovan</h5>
                    <p>CEO & Co-Founder</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-avatar">AL</div>
                    <h5>Alice Lee</h5>
                    <p>Chief AI Officer</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-avatar">RP</div>
                    <h5>Ryan Patel</h5>
                    <p>Lead ML Engineer</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-avatar">KM</div>
                    <h5>Kim Martinez</h5>
                    <p>Head of Design</p>
                </div>
            </div>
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