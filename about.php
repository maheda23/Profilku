<?php include 'header.php'; ?>
<style>
/* CSS MODERN UNTUK ABOUT PAGE */
.about-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 20px;
    text-align: center;
    border-radius: 20px;
    margin: 20px 0;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.about-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.profile-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    text-align: center;
    position: relative;
    transition: all 0.3s ease;
}

.profile-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
}

.avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: white;
    font-weight: bold;
}

.skill-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    margin: 30px 0;
}

.skill-tag {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(102,126,234,0.3);
}

.skill-tag:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(102,126,234,0.4);
}

.btn-modern {
    display: inline-block;
    background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
    color: white;
    padding: 15px 40px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(255,107,107,0.4);
    margin-top: 20px;
}

.btn-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(255,107,107,0.6);
    color: white;
    text-decoration: none;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.stat-item {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
}

.stat-number {
    font-size: 2em;
    font-weight: bold;
    display: block;
}
</style>

<div class="container">
    <!-- Hero Section -->
    <div class="about-hero">
        <h1 style="font-size: 3em; margin: 0; font-weight: 700; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
            Tentang Saya
        </h1>
        <p style="font-size: 1.3em; margin: 10px 0 0 0; opacity: 0.95;">
            Web Developer & Mahasiswa Berbakat
        </p>
    </div>

    <!-- Profile Card -->
    <div class="profile-card">
        <div class="avatar">WM</div>
        
        <h2 style="color: #333; margin: 0 0 10px 0; font-size: 2.2em;">
            Wawang Maheda
        </h2>
        
        <div class="stats">
            <div class="stat-item">
                <span class="stat-number">🎓</span>
                <strong>Mahasiswa</strong>
            </div>
            <div class="stat-item">
                <span class="stat-number">💻</span>
                <strong>Web Developer</strong>
            </div>
            <div class="stat-item">
                <span class="stat-number">⭐</span>
                <strong>4.9 Rating</strong>
            </div>
        </div>

        <!-- Skills -->
        <div style="margin: 30px 0;">
            <h3 style="color: #667eea; margin: 0 0 20px 0;">Tech Stack</h3>
            <div class="skill-tags">
                <span class="skill-tag">HTML5</span>
                <span class="skill-tag">CSS3</span>
                <span class="skill-tag">JavaScript</span>
                <span class="skill-tag">PHP</span>
                <span class="skill-tag">Responsive</span>
                <span class="skill-tag">Modern UI</span>
            </div>
        </div>

        <a href="index.php" class="btn-modern">
            ← Kembali ke Home
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>