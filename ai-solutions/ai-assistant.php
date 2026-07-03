<?php
// ============================================================
// ai-assistant.php - Dedicated AI Chat Assistant Page
// ============================================================
$pageTitle = "AI Assistant Support";
$basePath = "";
include 'includes/header.php';
?>

<!-- ============================================================ -->
<!-- BREADCRUMB / HERO SUB HEADER                                 -->
<!-- ============================================================ -->
<section style="background: var(--dark-bg, #111215); padding: 40px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <p class="text-uppercase mb-2" style="color:var(--accent, #a3a29e); font-size:0.8rem; font-weight:700; letter-spacing:2px;">Core Interface</p>
                <h2 style="color: #fff; margin: 0; font-weight: 600;">Interactive <span style="color: var(--accent2, #007bff);">AI Assistant</span></h2>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- MAIN INTERFACE CANVAS                                        -->
<!-- ============================================================ -->
<section style="background: #fdfdfb; padding: 60px 0; min-height: 70vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                
                <!-- Minimalist Cyber Framework Container -->
                <div style="background: #faf9f5; border: 1px solid #e5e4de; border-radius: 12px; box-shadow: 0 15px 45px rgba(0,0,0,0.05); display: flex; flex-direction: column; height: 600px; overflow: hidden;">
                    
                    <!-- Top Window bar -->
                    <div style="background: #111215; color: #f4f4f0; padding: 18px 25px; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <i class="bi bi-robot" style="color: #a3a29e; font-size: 1.2rem;"></i>
                        <span>SYSTEM INTEGRATION CONSOLE</span>
                    </div>

                    <!-- Chat Feed Message Field -->
                    <div id="mainChatBoxContainer" style="flex: 1; padding: 25px; overflow-y: auto; display: flex; flex-direction: column; gap: 16px; background: #faf9f5;">
                        <!-- Initial Greeting from Bot -->
                        <div style="padding: 14px 18px; border-radius: 4px 14px 14px 14px; max-width: 80%; background: #f0eee6; color: #2d2d2a; align-self: flex-start; font-size: 0.9rem; line-height: 1.5; border: 1px solid #e1dfd5;">
                            Connection established. I am your specialized machine intelligence assistant. Ask me anything about our workflows, automation setups, or technical configurations.
                        </div>
                    </div>

                    <!-- Input Tray Element -->
                    <div style="display: flex; padding: 18px; background: #faf9f5; border-top: 1px solid #e5e4de; align-items: center; gap: 12px;">
                        <input type="text" id="pageUserInput" placeholder="Enter processing query command..." onkeypress="checkPageKeyPress(event)" style="flex: 1; padding: 12px 18px; border: 1px solid #dcdad0; border-radius: 6px; background: #ffffff; color: #111215; outline: none; font-size: 0.9rem; transition: border 0.2s ease;" onfocus="this.style.borderColor='#111215'" onblur="this.style.borderColor='#dcdad0'">
                        <button onclick="sendPageMessage()" style="background: #111215; color: #f4f4f0; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.85rem; letter-spacing: 0.5px; transition: background 0.2s; text-transform: uppercase;" onmouseover="this.style.background='#2d2d2a'" onmouseout="this.style.background='#111215'">Execute</button>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- AJAX RUNTIME COMMUNICATION CONTROLLER                        -->
<!-- ============================================================ -->
<script>
function checkPageKeyPress(e) {
    if (e.key === 'Enter') sendPageMessage();
}

function sendPageMessage() {
    const input = document.getElementById('pageUserInput');
    const text = input.value.trim();
    if (!text) return;

    const box = document.getElementById('mainChatBoxContainer');

    // 1. Render User Message Node
    const userMsg = document.createElement('div');
    userMsg.setAttribute('style', 'padding: 14px 18px; border-radius: 14px 14px 4px 14px; max-width: 80%; background: #111215; color: #f4f4f0; align-self: flex-end; font-size: 0.9rem; line-height: 1.5; word-wrap: break-word;');
    userMsg.textContent = text;
    box.appendChild(userMsg);
    input.value = '';
    box.scrollTop = box.scrollHeight;

    // 2. Render Processing Interface Placeholder
    const botMsg = document.createElement('div');
    botMsg.setAttribute('style', 'padding: 14px 18px; border-radius: 4px 14px 14px 14px; max-width: 80%; background: #f0eee6; color: #8a8880; align-self: flex-start; font-size: 0.9rem; font-style: italic; border: 1px solid #e1dfd5;');
    botMsg.textContent = "Processing runtime queries...";
    box.appendChild(botMsg);
    box.scrollTop = box.scrollHeight;

    // 3. Dispatch Background Pipeline Request
    fetch('chat.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'message=' + encodeURIComponent(text)
    })
    .then(res => res.json())
    .then(data => {
        // Swap loading indicator with structural text data fields 
        botMsg.style.color = "#2d2d2a";
        botMsg.style.fontStyle = "normal";
        botMsg.textContent = data.reply || "Error compiling streaming context values.";
        box.scrollTop = box.scrollHeight;
    })
    .catch(err => {
        botMsg.textContent = "Server configuration error: Communication pipeline broken.";
        console.error('Error:', err);
    });
}
</script>

<?php include 'includes/footer.php'; ?>