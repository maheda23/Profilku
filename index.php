<?php include 'header.php'; ?>

<style>
/* HOMEPAGE MODERN & ELEGANT */
.hero-section {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1.5" fill="white" opacity="0.05"/><circle cx="50" cy="10" r="0.8" fill="white" opacity="0.08"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    animation: grain 8s steps(10) infinite;
}

@keyframes grain {
    0%, 100% { transform: translate(0, 0); }
    10% { transform: translate(-5%, 5%); }
    20% { transform: translate(-10%, 10%); }
    30% { transform: translate(5%, -5%); }
    40% { transform: translate(-5%, -10%); }
    50% { transform: translate(10%, 5%); }
    60% { transform: translate(5%, 10%); }
    70% { transform: translate(-10%, -5%); }
    80% { transform: translate(10%, -10%); }
    90% { transform: translate(-5%, 5%); }
}

.hero-content {
    max-width: 800px;
    padding: 0 20px;
    z-index: 2;
    position: relative;
}

.hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 800;
    margin: 0 0 20px 0;
    text-shadow: 0 10px 30px rgba(0,0,0,0.3);
    animation: slideInUp 1s ease-out;
}

.hero-subtitle {
    font-size: clamp(1.2rem, 3vw, 1.8rem);
    margin: 0 0 30px 0;
    opacity: 0.95;
    animation: slideInUp 1s ease-out 0.2s both;
}

.profile-showcase {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin: 50px 0;
    animation: slideInUp 1s ease-out 0.4s both;
}

.profile-img {
    width: 250px;
    height: 250px;
    border-radius: 50%;
    object-fit: cover;
    border: 8px solid rgba(255,255,255,0.2);
    box-shadow: 
        0 25px 50px rgba(0,0,0,0.3),
        0 0 0 1px rgba(255,255,255,0.2);
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.profile-img:hover {
    transform: scale(1.05) rotate(5deg);
    border-color: rgba(255,255,255,0.4);
    box-shadow: 
        0 35px 70px rgba(0,0,0,0.4),
        0 0 0 1px rgba(255,255,255,0.3);
}

.cta-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin-top: 40px;
}

.btn-primary, .btn-secondary {
    padding: 18px 40px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: rgba(255,255,255,0.2);
    color: white;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.3);
}

.btn-primary:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.btn-secondary {
    background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
    color: white;
    box-shadow: 0 10px 30px rgba(255,107,107,0.4);
}

.btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 40px rgba(255,107,107,0.5);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.features {
    padding: 80px 20px;
    background: #f8fafc;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.feature-card {
    background: white;
    padding: 40px 30px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border-top: 4px solid #667eea;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2em;
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Selamat Datang</h1>
        <p class="hero-subtitle">di Profil Digital <span style="font-weight: 800; color: #ffd700;">Wawang Maheda</span></p>
        
        <div class="profile-showcase">
            <img src="img/profile.jpg" alt="Wawang Maheda" class="profile-img">
        </div>
        
        <p style="font-size: 1.3em; margin: 30px 0; line-height: 1.6; max-width: 600px; margin-left: auto; margin-right: auto;">
            Halo! Saya <b>Wawang Maheda</b> - <span style="color: #ffd700;">Web Developer</span> & Mahasiswa penuh semangat yang menciptakan pengalaman digital modern dan menakjubkan.
        </p>
        
        <div class="cta-buttons">
            <a href="#about" class="btn-primary">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                Lihat Skills
            </a>
            <a href="contact.php" class="btn-secondary">
                Hubungi Saya
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="about">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5em; color: #333; margin-bottom: 60px;">
            Apa yang Saya Tawarkan
        </h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">💻</div>
                <h3>Web Development</h3>
                <p>Modern websites dengan HTML, CSS, JavaScript, dan PHP yang responsive dan cepat.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎨</div>
                <h3>UI/UX Design</h3>
                <p>Desain menarik dan user-friendly yang meningkatkan konversi dan pengalaman pengguna.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Performance</h3>
                <p>Optimasi kecepatan loading dan SEO friendly untuk ranking Google terbaik.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>