<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Best Astrologer in Australia - Advanced Navigation</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<!-- <link rel="stylesheet" href="/assets/css/main.css"> -->


<style>
/* ================= RESET ================= */
:root {
    /* Define color variables for easier theming */
    --primary-color: #E2852E; /* Navbar background (Orange) */
    --secondary-color: #ff9c5b; /* CTA button (Lighter Orange) */
    --accent-color: #f7b500; /* Top bar link (Gold/Yellow) */
    --text-light: #fff;
    --text-dark: #000;
}

*{margin:0;padding:0;box-sizing:border-box}
body{
    font-family:'Open Sans',sans-serif;
    /* padding-top:110px; */
    background-color: #f8f8f8;
}

/* ================= TOPBAR ================= */
.topbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    min-height:38px;
    background:linear-gradient(90deg,#000,#111);
    color:var(--text-light);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:6px 30px;
    font-size:14px;
    z-index:10002;
    /* Advanced Easing for smoother transform */
    transition:transform .4s cubic-bezier(0.25, 0.46, 0.45, 0.94); 
}
.topbar.hide{transform:translateY(-100%)}

.top-link{
    color:var(--accent-color);
    text-decoration:none;
    font-weight:600;
    transition:color .2s;
}
.top-link:hover {color: #fff;}

/* ================= NAVBAR ================= */
.navbar{
    position:fixed;
    top:38px;
    left:0;
    width:100%;
    background:var(--primary-color);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 30px;
    z-index:10001;
    /* Animate padding, box-shadow, and transform */
    transition:padding .3s ease, box-shadow .3s ease, transform .3s ease;
}
.navbar.sticky{
    top:0;
    /* More pronounced shadow for "lift" effect */
    box-shadow:0 10px 30px rgba(0,0,0,.4);
    padding:8px 30px; /* Slightly shrink the navbar */
}

/* ================= LOGO ================= */
.logo img{
    max-width:150px;
    display:block;
    transition:transform .3s ease;
}
/* Small pulse/press effect on scroll */
.navbar.sticky .logo img {
    transform: scale(0.98); 
}

/* ================= LINKS ================= */
.nav-links{
    list-style:none;
    display:flex;
    align-items:center;
    gap:26px;
}
.nav-links a{
    color:var(--text-light);
    text-decoration:none;
    font-weight:600;
    font-size:15px;
    position:relative;
}

/* Advanced Underline Hover Effect */
.nav-links a::after {
    content: '';
    position: absolute;
    width: 100%;
    transform: scaleX(0); /* Start hidden */
    height: 2px;
    bottom: -5px;
    left: 0;
    background-color: var(--accent-color);
    transform-origin: bottom right; /* Animate from right to left */
    transition: transform 0.3s ease-out;
}
.nav-links a:hover::after {
    transform: scaleX(1); /* Reveal on hover */
    transform-origin: bottom left;
}

/* ================= DROPDOWN (Desktop) ================= */
.dropdown {
    position: relative;
}
.dropdown-menu{
    /* Use visibility/opacity for blur/fade transition */
    display:block; 
    visibility: hidden;
    opacity: 0;
    transform: translateY(10px);
    transition: all .3s ease-out;

    position:absolute;
    background:#222;
    margin-top:10px;
    min-width:220px;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 10px 20px rgba(0,0,0,.3);
}
.dropdown.open .dropdown-menu{
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
}
.dropdown-menu li a {
    padding: 10px 15px;
    display: block;
    width: 100%;
    transition: background-color .2s, color .2s;
}
.dropdown-menu li a:hover {
    background-color: var(--accent-color);
    color: var(--text-dark);
}
/* Disable hover underline inside dropdown */
.dropdown-menu a::after {
    display: none;
}


/* ================= CTA ================= */
.quote-btn{
    background:var(--secondary-color);
    padding:10px 22px;
    border-radius:6px;
    color:var(--text-dark);
    font-weight:700;
    text-decoration:none;
    /* More satisfying press/lift effect */
    transition:transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 4px 0px rgba(0,0,0,0.2);
}
.quote-btn:hover{
    transform:translateY(-2px);
    box-shadow: 0 6px 0px rgba(0,0,0,0.25);
}
.quote-btn:active{
    transform:translateY(2px);
    box-shadow: 0 2px 0px rgba(0,0,0,0.1);
}

/* ================= HAMBURGER ================= */
.menu-toggle{
    display:none;
    font-size:30px;
    cursor:pointer;
    color:var(--text-light);
    z-index:10003; 
    position:relative;
    /* Icon change animation */
    transition:transform .3s ease;
}
.menu-toggle.active {
    transform: rotate(90deg);
}

/* ================= OVERLAY ================= */
.nav-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.7); 
    z-index:10000;
    /* Opacity transition for the overlay */
    opacity: 0;
    transition: opacity .4s ease;
}
.nav-overlay.active{
    display:block;
    opacity: 1;
}

/* ================= MOBILE ================= */
@media (max-width:768px){

    /* ================= TOPBAR ================= */
    .topbar{
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        text-align: center;
        gap: 4px;
        flex-direction: column;
        padding: 6px 12px;
        min-height: 56px; /* important */
        z-index: 10002;
    }

    /* ================= NAVBAR ================= */
    .navbar{
        position: fixed;
        top: 56px; /* MUST match .topbar min-height */
        left: 0;
        width: 100%;
        z-index: 10001;
    }

    /* Logo safety (prevents collision) */
    .navbar .logo img{
        max-height: 42px;
        width: auto;
        object-fit: contain;
    }

    /* ================= BODY OFFSET ================= */
    body{
        padding-top: 112px; /* topbar (56) + navbar (~56) */
    }

    /* ================= MENU TOGGLE ================= */
    .menu-toggle{
        display: block;
    }

    /* ================= MOBILE MENU ================= */
    .nav-links{
        position: fixed;
        top: 0;
        right: 0;
        width: 250px;
        height: 100vh;
        background: #000;
        flex-direction: column;
        padding: 90px 20px;
        gap: 18px;
        z-index: 10003;

        transform: translateX(100%);
        transition: transform .5s cubic-bezier(0.86, 0, 0.07, 1);
        perspective: 1000px;
    }

    .nav-links.active{
        transform: translateX(0);
    }

    /* ================= STAGGERED LINKS ================= */
    @keyframes slideIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .nav-links.active li{
        opacity: 0;
        animation: slideIn 0.4s ease forwards;
    }

    .nav-links.active li:nth-child(1){ animation-delay: 0.1s; }
    .nav-links.active li:nth-child(2){ animation-delay: 0.2s; }
    .nav-links.active li:nth-child(3){ animation-delay: 0.3s; }
    .nav-links.active li:nth-child(4){ animation-delay: 0.4s; }
    .nav-links.active li:nth-child(5){ animation-delay: 0.5s; }

    /* ================= CTA ================= */
    .navbar .quote-btn{
        display: none;
    }

    .nav-links li:last-child .quote-btn{
        display: block;
        margin-top: 20px;
        width: 100%;
        text-align: center;
    }

    /* ================= DROPDOWN ================= */
    .dropdown-menu{
        position: static;
        background: #111;
        opacity: 1;
        visibility: visible;
        transform: none;
        margin-top: 5px;
        display: none;
    }

    .dropdown.open .dropdown-menu{
        display: block;
        padding-top: 5px;
        padding-bottom: 5px;
    }
}

</style>
</head>

<body>

<div class="topbar" id="topbar">
    <a href="tel:+61437603882" class="top-link">📞 +61 437 603 882</a>
    <a href="#" class="top-link">📍 Melbourne, Australia</a>
</div>

<div class="navbar" id="navbar">
    <div class="logo">
        <img src="images/logo1.jpeg" alt="Pandit Balaji"> 
    </div>

    <div class="menu-toggle" id="menuToggle" onclick="toggleMenu()">☰</div>

    <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="about-us.php">About Us</a></li>

        <li class="dropdown">
            <a href="#" class="dropdown-toggle">Services ▾</a>
            <ul class="dropdown-menu">
                <li><a href="palm-reading.php">Palm Reading</a></li>

                <li><a href="love-problem.php">Love Problem</a></li>
                <li><a href="health-problem.php">Health Problem</a></li>
                <li><a href="Negative-Energy.php">Negative Energy Removal</a></li>
<li><a href="business-problem.php">Business Problem</a></li>
<li><a href="childless-couple.php">Childless Problem</a></li>
<li><a href="spiritualhealing.php">Spiritual Healing</a></li>
<li><a href="black-magic.php">Black Magic Removal</a></li>
<li><a href="Clairvoyantreading.php">Clairvoyant Reading</a></li>


            </ul>
        </li>

        <li><a href="contact-us.php">Contact</a></li>
        <li><a href="privacy.php">Terms & Conditions</a></li>
        <li><a href="blog.php">Blog</a></li>

        <li><a href="contact-us.php" class="quote-btn">Booking</a></li>
    </ul>
</div>

<div class="nav-overlay" id="navOverlay" onclick="closeMenu()"></div>

<script>
const topbar = document.getElementById("topbar");
const navbar = document.getElementById("navbar");
const navLinks = document.getElementById("navLinks");
const navOverlay = document.getElementById("navOverlay");
const menuToggle = document.getElementById("menuToggle"); 

/* Scroll Logic */
window.addEventListener("scroll",()=>{
    if(window.scrollY>80){
        topbar.classList.add("hide");
        navbar.classList.add("sticky");
    }else{
        topbar.classList.remove("hide");
        navbar.classList.remove("sticky");
    }
});

/* Menu Toggle Logic */
function toggleMenu(){
    navLinks.classList.toggle("active");
    navOverlay.classList.toggle("active");
    
    const isActive = navLinks.classList.contains("active");
    if (isActive) {
        menuToggle.innerHTML = "✖"; // Close icon
        menuToggle.classList.add("active");
    } else {
        menuToggle.innerHTML = "☰"; // Hamburger icon
        menuToggle.classList.remove("active");
        // Ensure all dropdowns are closed when the main menu closes
        document.querySelectorAll(".dropdown").forEach(d => d.classList.remove("open"));
    }
}

function closeMenu(){
    navLinks.classList.remove("active");
    navOverlay.classList.remove("active");
    
    menuToggle.innerHTML = "☰";
    menuToggle.classList.remove("active");
    // Close all dropdowns when the main menu closes
    document.querySelectorAll(".dropdown").forEach(d => d.classList.remove("open"));
}

/* Dropdown Logic (Handles both Desktop and Mobile) */
document.querySelectorAll(".dropdown-toggle").forEach(t=>{
    t.onclick=e=>{
        e.preventDefault();
        
        const parentDropdown = t.parentElement;
        
        // Close other open dropdowns
        document.querySelectorAll(".dropdown").forEach(dropdown => {
            if (dropdown !== parentDropdown && dropdown.classList.contains("open")) {
                dropdown.classList.remove("open");
            }
        });
        
        // Toggle the current dropdown
        parentDropdown.classList.toggle("open");
    }
});

/* Close menu when a link is clicked on mobile (and it's not a dropdown) */
document.querySelectorAll("#navLinks a").forEach(link => {
    link.addEventListener('click', (e) => {
        // If the click is on a final service link, close the menu completely
        if (!link.classList.contains('dropdown-toggle')) {
            // Give a tiny delay to allow navigation to occur before close animation
            setTimeout(closeMenu, 100); 
        }
    });
});
</script>

</body>
</html>