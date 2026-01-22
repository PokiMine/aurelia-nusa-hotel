<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rooms | Aurelia Nusa Hotel</title>

<style>
html { scroll-behavior: smooth; }

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
    background: url('/images/rooms-bg.jpg') center / cover no-repeat fixed;
}

/* ===== NAVBAR ===== */
.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    height: 70px;
    background: rgba(0,0,0,0.85);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 60px;
    z-index: 1000;
    backdrop-filter: blur(8px);
}

.nav-logo {
    font-size: 20px;
    letter-spacing: 2px;
    font-weight: 300;
}

.nav-menu {
    list-style: none;
    display: flex;
    gap: 35px;
    margin: 0;
    padding: 0;
}

.nav-menu a {
    color: #fff;
    text-decoration: none;
    font-size: 14px;
    letter-spacing: 1px;
    position: relative;
}

.nav-menu a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    background: #bfa76f;
    left: 0;
    bottom: -6px;
    transition: .3s;
}

.nav-menu a:hover::after { width: 100%; }

/* Overlay */
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    z-index: -1;
}

/* Title */
h1 {
    text-align: center;
    margin-top: 120px;
    font-weight: 300;
    letter-spacing: 2px;
}

/* ===== PENTAGON ===== */
.pentagon-container {
    position: relative;
    width: 420px;
    height: 420px;
    margin: 80px auto;
}

.pentagon-line {
    position: absolute;
    inset: 0;
    clip-path: polygon(50% 0%,100% 38%,82% 100%,18% 100%,0% 38%);
    border: 2px solid rgba(255,255,255,0.5);
}

.point {
    position: absolute;
    background: rgba(0,0,0,0.85);
    padding: 10px 18px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    transition: all .3s ease;
    border: 1px solid rgba(255,255,255,0.5);
}

.point:hover {
    background: #bfa76f;
    color: #000;
    transform: scale(1.1);
}

.presidential { top: -18px; left: 50%; transform: translateX(-50%); }
.deluxe { top: 130px; left: -30px; }
.premier { top: 130px; right: -30px; }
.junior { bottom: 30px; left: 40px; }
.executive { bottom: 30px; right: 40px; }

/* ===== ROOM DETAIL ===== */
.room-detail {
    max-width: 1100px;
    margin: 60px auto;
    background: rgba(255,255,255,0.95);
    color: #000;
    padding: 50px;
    display: none;
    animation: fade .4s ease;
}

@keyframes fade {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.prices {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.price-box {
    border: 1px solid #ddd;
    padding: 20px;
    text-align: center;
}

.price-box strong {
    display: block;
    margin-top: 10px;
    font-size: 18px;
}

/* ===== RESERVE BUTTON ===== */
.reserve-btn {
    display: inline-block;
    margin-top: 40px;
    padding: 14px 40px;
    background: #bfa76f;
    color: #000;
    text-decoration: none;
    letter-spacing: 1px;
}
.reserve-btn:hover { opacity: .85; }

</style>
</head>

<body>

<nav class="navbar">
    <div class="nav-logo">Aurelia Nusa Hotel</div>
    <ul class="nav-menu">
        <li><a href="/">Home</a></li>
        <li><a href="#rooms">Rooms</a></li>
    </ul>
</nav>

<div class="overlay"></div>

<section id="rooms">
<h1>Rooms & Suites</h1>

<div class="pentagon-container">
    <div class="pentagon-line"></div>
    <div class="point presidential" onclick="showRoom('presidential')">Presidential</div>
    <div class="point deluxe" onclick="showRoom('deluxe')">Deluxe</div>
    <div class="point premier" onclick="showRoom('premier')">Premier</div>
    <div class="point junior" onclick="showRoom('junior')">Junior</div>
    <div class="point executive" onclick="showRoom('executive')">Executive</div>
</div>
</section>

<!-- ===== DETAILS ===== -->

<div id="junior" class="room-detail">
    <h2>Junior Suite</h2>
    <p>Refined entry-level luxury suite.</p>
    <div class="prices">
        <div class="price-box">Essential<strong>IDR 6.500.000</strong></div>
        <div class="price-box">Comfort<strong>IDR 8.000.000</strong></div>
        <div class="price-box">Garden<strong>IDR 9.500.000</strong></div>
        <div class="price-box">Ocean<strong>IDR 11.000.000</strong></div>
        <div class="price-box">Signature<strong>IDR 13.000.000</strong></div>
    </div>
    <a href="{{ url('/reserve/Junior Suite') }}" class="reserve-btn">Reserve Junior Suite</a>
</div>

<div id="executive" class="room-detail">
    <h2>Executive Room</h2>
    <p>Business luxury with lounge access.</p>
    <div class="prices">
        <div class="price-box">Essential<strong>IDR 12.000.000</strong></div>
        <div class="price-box">Comfort<strong>IDR 15.000.000</strong></div>
        <div class="price-box">Lounge<strong>IDR 18.000.000</strong></div>
        <div class="price-box">Ocean<strong>IDR 21.000.000</strong></div>
        <div class="price-box">Signature<strong>IDR 25.000.000</strong></div>
    </div>
    <a href="{{ url('/reserve/Executive Room') }}" class="reserve-btn">Reserve Executive Room</a>
</div>

<div id="premier" class="room-detail">
    <h2>Premier Room</h2>
    <p>Premium elegance and panoramic views.</p>
    <div class="prices">
        <div class="price-box">Classic<strong>IDR 22.000.000</strong></div>
        <div class="price-box">Comfort<strong>IDR 28.000.000</strong></div>
        <div class="price-box">Garden<strong>IDR 35.000.000</strong></div>
        <div class="price-box">Ocean<strong>IDR 45.000.000</strong></div>
        <div class="price-box">Signature<strong>IDR 55.000.000</strong></div>
    </div>
    <a href="{{ url('/reserve/Premier Room') }}" class="reserve-btn">Reserve Premier Room</a>
</div>

<div id="deluxe" class="room-detail">
    <h2>Deluxe Room</h2>
    <p>European royal-inspired luxury.</p>
    <div class="prices">
        <div class="price-box">Classic<strong>IDR 50.000.000</strong></div>
        <div class="price-box">Comfort<strong>IDR 70.000.000</strong></div>
        <div class="price-box">Garden<strong>IDR 95.000.000</strong></div>
        <div class="price-box">Ocean<strong>IDR 130.000.000</strong></div>
        <div class="price-box">Signature<strong>IDR 180.000.000</strong></div>
    </div>
    <a href="{{ url('/reserve/Deluxe Room') }}" class="reserve-btn">Reserve Deluxe Room</a>
</div>

<div id="presidential" class="room-detail">
    <h2>Presidential Suite</h2>
    <p>Ultra-luxury Swiss royal-class residence.</p>
    <div class="prices">
        <div class="price-box">Classic<strong>IDR 250.000.000</strong></div>
        <div class="price-box">Elite<strong>IDR 380.000.000</strong></div>
        <div class="price-box">Royal<strong>IDR 520.000.000</strong></div>
        <div class="price-box">Imperial<strong>IDR 780.000.000</strong></div>
        <div class="price-box">Royal Legacy<strong>IDR 1.100.000.000</strong></div>
    </div>
    <a href="{{ url('/reserve/Presidential Suite') }}" class="reserve-btn">Reserve Presidential Suite</a>
</div>

<script>
function showRoom(id) {
    document.querySelectorAll('.room-detail').forEach(el => el.style.display = 'none');
    document.getElementById(id).style.display = 'block';
    window.scrollTo({ top: 720, behavior: 'smooth' });
}
</script>

</body>
</html>
