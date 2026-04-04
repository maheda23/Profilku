<?php include 'header.php'; ?>

<style>
/* CONTACT FORM ULTRA MODERN 2.0 */
* {
    box-sizing: border-box;
}

.contact-hero {
    min-height: 100vh;
    background: linear-gradient(-45deg, 
        #667eea 0%, #764ba2 15%, 
        #f093fb 30%, #f5576c 45%, 
        #4facfe 60%, #00f2fe 75%, 
        #43e97b 90%, #667eea 100%);
    background-size: 600% 600%;
    animation: gradientFlow 15s ease infinite;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    perspective: 1000px;
}

@keyframes gradientFlow {
    0%, 100% { background-position: 0% 50%; }
    25% { background-position: 100% 50%; }
    50% { background-position: 100% 100%; }
    75% { background-position: 0% 100%; }
}

.contact-particles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
    z-index: 1;
}

.particle-contact {
    position: absolute;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, transparent 70%);
    animation: floatUp 10s infinite linear;
    box-shadow: 0 0 20px rgba(255,255,255,0.5);
}

@keyframes floatUp {
    0% {
        transform: translateY(100vh) translateX(0) rotate(0deg) scale(0);
        opacity: 0;
    }
    10% { opacity: 1; }
    50% {
        transform: translateY(50vh) translateX(20px) rotate(180deg) scale(1);
    }
    90% { opacity: 1; }
    100% {
        transform: translateY(-100px) translateX(-20px) rotate(360deg) scale(0.8);
        opacity: 0;
    }
}

.contact-mesh {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(255,255,255,0.05) 0%, transparent 50%);
    animation: meshFlow 20s linear infinite;
}

@keyframes meshFlow {
    0% { transform: translate(0, 0) rotateY(0deg); }
    100% { transform: translate(50px, 50px) rotateY(360deg); }
}

.contact-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: start;
    position: relative;
    z-index: 10;
}

.contact-info {
    color: white;
    transform-style: preserve-3d;
}

.contact-title {
    font-size: clamp(3.5rem, 7vw, 6rem);
    font-weight: 900;
    margin: 0 0 40px 0;
    background: linear-gradient(135deg, #fff 0%, #f0f0f0 30%, #ffd700 70%, #fff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    text-shadow: 0 0 30px rgba(255,255,255,0.5);
    animation: titleGlow 3s ease-in-out infinite alternate;
}

@keyframes titleGlow {
    from { filter: drop-shadow(0 0 20px rgba(255,255,255,0.5)); }
    to { filter: drop-shadow(0 0 40px rgba(255,255,255,0.8)); }
}

.contact-subtitle {
    font-size: 1.5rem;
    opacity: 0.95;
    margin-bottom: 60px;
    line-height: 1.7;
    backdrop-filter: blur(10px);
}

.contact-details {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 30px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(25px);
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.25);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
}

.contact-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.contact-item:hover::before {
    left: 100%;
}

.contact-item:hover {
    background: rgba(255,255,255,0.25);
    transform: translateX(20px) translateY(-10px) rotateX(5deg) rotateY(5deg);
    box-shadow: 
        0 30px 60px rgba(0,0,0,0.3),
        0 0 40px rgba(255,255,255,0.2);
}

.contact-icon {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(255,255,255,0.3), rgba(255,255,255,0.1));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    backdrop-filter: blur(20px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

.contact-item:hover .contact-icon {
    transform: scale(1.1) rotate(360deg);
    background: linear-gradient(135deg, rgba(255,215,0,0.4), rgba(255,255,255,0.3));
}

.contact-link {
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.2rem;
    position: relative;
}

.contact-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -5px;
    left: 0;
    background: linear-gradient(90deg, #ffd700, #fff);
    transition: width 0.3s ease;
}

.contact-link:hover::after {
    width: 100%;
}

.contact-link:hover {
    color: #ffd700;
    text-shadow: 0 0 20px rgba(255,215,0,0.5);
}

/* FORM ULTRA MODERN */
.contact-form-container {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(40px) saturate(180%);
    border-radius: 35px;
    padding: 70px;
    box-shadow: 
        0 35px 80px rgba(0,0,0,0.25),
        inset 0 1px 0 rgba(255,255,255,0.9),
        0 0 0 1px rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    position: relative;
    overflow: hidden;
    transform-style: preserve-3d;
    transition: all 0.5s ease;
}

.contact-form-container:hover {
    transform: translateY(-10px) rotateX(2deg);
}

.contact-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, 
        #ff6b6b, #4ecdc4, #45b7d1, 
        #f9ca24, #f093fb, #ff6b6b);
    background-size: 400% 400%;
    animation: borderGlow 4s linear infinite;
    border-radius: 35px 35px 0 0;
}

@keyframes borderGlow {
    0% { background-position: 0% 50%; }
    100% { background-position: 400% 50%; }
}

.form-title {
    text-align: center;
    color: #1a202c;
    font-size: 2.5rem;
    font-weight: 900;
    margin: 0 0 50px 0;
    position: relative;
}

.form-title::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.form-group {
    position: relative;
    margin-bottom: 40px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 25px 30px;
    border: 2px solid #e2e8f0;
    border-radius: 20px;
    font-size: 16px;
    font-family: inherit;
    background: linear-gradient(145deg, #f8fafc, #ffffff);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-sizing: border-box;
    position: relative;
    z-index: 2;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    background: linear-gradient(145deg, #ffffff, #f0f9ff);
    box-shadow: 
        0 0 0 4px rgba(102,126,234,0.15),
        0 20px 40px rgba(102,126,234,0.1);
    transform: translateY(-5px) scale(1.02);
}

.form-group textarea {
    height: 160px;
    resize: vertical;
    font-family: inherit;
}

.form-group label {
    position: absolute;
    left: 30px;
    top: 25px;
    color: #64748b;
    font-weight: 600;
    pointer-events: none;
    transition: all 0.4s ease;
    font-size: 16px;
    z-index: 1;
}

.form-group:focus-within label,
.form-group input:not(:placeholder-shown) + label,
.form-group textarea:not(:placeholder-shown) + label {
    top: -12px;
    left: 25px;
    font-size: 13px;
    color: #667eea;
    background: linear-gradient(145deg, #ffffff, #f0f9ff);
    padding: 0 12px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.submit-btn {
    width: 100%;
    padding: 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    color: white;
    border: none;
    border-radius: 20px;
    font-size: 18px;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 2px;
    box-shadow: 0 15px 35px rgba(102,126,234,0.4);
}

.submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}

.submit-btn:hover::before {
    left: 100%;
}

.submit-btn:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 25px 60px rgba(102,126,234,0.5);
}

.submit-btn:active {
    transform: translateY(-4px) scale(1.02);
}

.success-message {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    margin-bottom: 40px;
    font-weight: 700;
    animation: slideInUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 20px 50px rgba(16,185,129,0.4);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .contact-container {
        grid-template-columns: 1fr;
        gap: 50px;
        padding: 0 15px;
    }
    
    .contact-form-container {
        padding: 50px 35px;
    }
    
    .contact-title {
        font-size: 3rem;
    }
}

@media (max-width: 480px) {
    .contact-item {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
}
</style>

<!-- Contact Hero -->
<section class="contact-hero">
    <div class="contact-mesh"></div>
    <div class="contact-particles" id="particles"></div>
    
    <div class="contact-container">
        <!-- Contact Info -->
        <div class="contact-info">
            <h3 class="contact-title">Hubungi Saya</h3>
            <p class="contact-subtitle">
                Punya proyek keren? Mari kita wujudkan bersama! 
                Saya siap bantu dari desain hingga deployment dengan teknologi terkini.
            </p>
            
            <div class="contact-details">
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <a href="mailto:wawangmaheda@gmail.com" class="contact-link">
                        wawangmaheda@gmail.com
                    </a>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">📱</div>
                    <a href="https://wa.me/6281234567890" class="contact-link">
                        WhatsApp +62 856-9113-5233
                    </a>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">💼</div>
                    <a href="#portfolio" class="contact-link">
                        Portfolio & Proyek
                    </a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-container">
            <h2 class="form-title">Kirim Pesan</h2>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                echo '<div class="success-message">
                        <svg width="36" height="36" style="margin-bottom: 15px; display: block; margin: 0 auto;">
                            <circle cx="18" cy="18" r="18" fill="#059669"/>
                            <polyline points="11,18 15,22 25,14" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        </svg>
                        Pesan berhasil dikirim! 🚀<br>
                        <small>Saya akan balas dalam 24 jam</small>
                      </div>';
            }
            ?>

            <form method="post" id="contactForm">
                <div class="form-group">
                    <input type="text" name="nama" id="nama" placeholder=" " required>
                    <label for="nama">Nama Lengkap</label>
                </div>
                
                <div class="form-group">
                    <input type="email" name="email" id="email" placeholder=" " required>
                    <label for="email">Email</label>
                </div>
                
                <div class="form-group">
                    <textarea name="pesan" id="pesan" placeholder=" " required></textarea>
                    <label for="pesan">Ceritakan proyek impian Anda...</label>
                </div>
                
                <button type="submit" class="submit-btn">
                    🚀 Kirim Pesan Saya
                </button>
            </form>
        </div>
    </div>
</section>

<script>
// Enhanced Floating Particles
function createContactParticles() {
    const container = document.getElementById('particles');
    for (let i = 0; i < 60; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle-contact';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.width = particle.style.height = (Math.random() * 10 + 2) + 'px';
        particle.style.animationDuration = (