<?php
include("database.php"); // Make sure this file creates $conn

// Fetch unique exams safely
$exams = [];
try {
    $stmt = $conn->prepare("SELECT DISTINCT exam_name FROM mock_exam");
    $stmt->execute();
    $exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // Optional: handle error
    $exams = [];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wise School</title>
<style>
:root{
    --primary:#f97316;
    --dark:#111827;
    --gray:#6b7280;
    --light:#ffffff;

    /* Default theme */
    --color-primary: #0075ff;
    --color-bg: #111111;
    --color-bg-secondary: #1a1a1a;
    --color-text: #ffffff;
}

/* ===== Light Theme ===== */
.light-theme {
    --color-primary: #0075ff;
    --color-bg: #ffffff;
    --color-bg-secondary: #f2f2f2;
    --color-text: #111111;
}

/* ===== Dark Theme ===== */
.dark-theme {
    --color-primary: #00c3ff;
    --color-bg: #111111;
    --color-bg-secondary: #1e1e1e;
    --color-text: #ffffff;
}

/* ===== Blue Theme ===== */
.blue-theme {
    --color-primary: #00bfff;
    --color-bg: #001f3f;
    --color-bg-secondary: #003366;
    --color-text: #ffffff;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI', sans-serif;
    background: var(--color-bg);
    color: var(--color-text);
    transition: background 0.5s ease, color 0.5s ease;
}

/* ================= NAVBAR ================= */
.navbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:1rem 2rem;
    background: var(--color-bg);
    transition: background 0.5s ease, color 0.5s ease;
    position: sticky;
    top:0;
    z-index:100;
}

.logo{
    font-size:22px;
    font-weight:600;
    color:var(--color-text);
}
.logo span{
    color:var(--primary);
}

.nav-links{
    list-style:none;
    display:flex;
    align-items:center;
    gap:35px;
}

.nav-links li{
    position:relative;
}

.nav-links > li > a{
    text-decoration:none;
    color:var(--color-text);
    font-size:16px;
    font-weight:500;
    transition:0.3s ease;
}

.nav-links > li > a:hover{
    color:var(--color-primary);
}

/* ================= DROPDOWN ================= */
.dropdown{
    position:absolute;
    top:40px;
    left:0;
    background:var(--color-bg-secondary);
    min-width:220px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    border-radius:12px;
    padding:15px;
    display:none;
    animation:fadeIn 0.25s ease forwards;
}

.dropdown-item.active .dropdown{
    display:block;
}

.dropdown li{
    list-style:none;
    margin-bottom:10px;
}

.dropdown li:last-child{
    margin-bottom:0;
}

.dropdown li a{
    display:block;
    padding:10px 15px;
    background:var(--color-bg);
    border-radius:8px;
    font-size:14px;
    font-weight:500;
    text-decoration:none;
    color:var(--color-text);
    transition:0.3s ease, transform 0.3s ease;
}

.dropdown li a:hover{
    background:var(--color-primary);
    color:white;
    transform:translateX(5px);
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

/* Profile Button */
.profile-btn{
    width:40px;
    height:40px;
    border-radius:50%;
    border:2px solid var(--primary);
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--primary);
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
.profile-btn:hover{
    background:var(--primary);
    color:white;
}

/* Hero Section */
.home-hero{
    padding:4rem 2rem;
    text-align:center;
}

.hero-content .logo-circle{
    width:80px;
    height:80px;
    border-radius:50%;
    background: var(--primary);
    color:white;
    font-size:32px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 1rem;
}

.hero-content h1{
    font-size:2rem;
    margin-bottom:1rem;
}

.hero-content p{
    font-size:1rem;
    color:var(--gray);
}

/* Footer */
footer{
    padding:1rem;
    text-align:center;
    background:var(--color-bg-secondary);
    color:var(--color-text);
    transition: background 0.5s ease, color 0.5s ease;
}
</style>
</head>
<body>

<header class="navbar">
  <ul class="nav-links" id="navLinks">
    <li><a href="#">Home</a></li>

  <li class="dropdown-item">
    <a href="#" class="dropdown-toggle">Mock Exams ▾</a>
    <ul class="dropdown">
        <?php if(!empty($exams)): ?>
            <?php foreach($exams as $exam): ?>
                <li>
                    <a href="take_mock.php?exam=<?php echo urlencode($exam['exam_name']); ?>">
                        <?php echo htmlspecialchars($exam['exam_name']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li><a href="#">No exams available</a></li>
        <?php endif; ?>
    </ul>
</li>

   <li class="dropdown-item">
       <a href="#" class="dropdown-toggle">Themes ▾</a>
       <ul class="dropdown">
           <li><a href="#" onclick="setTheme('light-theme')">Light</a></li>
           <li><a href="#" onclick="setTheme('dark-theme')">Dark</a></li>
           <li><a href="#" onclick="setTheme('blue-theme')">Blue</a></li>
       </ul>
   </li>

    <li class="dropdown-item">
        <a href="#" class="dropdown-toggle">Login ▾</a>
        <ul class="dropdown">
            <li><a href="admin_login.php">Admin Login</a></li>
            <li><a href="student_login.php">Student Login</a></li>
            <li><a href="student_register.php">Register</a></li>
        </ul>
    </li>
  </ul>

  <div class="profile-btn">W</div>
</header>

<section class="home-hero">
    <div class="hero-content">
        <div class="logo-circle">W</div>
        <h1>WISE School Exam <br> Management System</h1>
        <p>A seamless platform to create, manage, and analyze exams efficiently.</p>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2026 Solomon Wendimu Tola | Developer of School Exam System</p>
</footer>

<script>
// Dropdown toggle
const toggles = document.querySelectorAll(".dropdown-toggle");
toggles.forEach(toggle => {
    toggle.addEventListener("click", function(e){
        e.preventDefault();
        const parent = this.parentElement;
        document.querySelectorAll(".dropdown-item").forEach(item => {
            if(item !== parent) item.classList.remove("active");
        });
        parent.classList.toggle("active");
    });
});

// Close dropdown if clicking outside
document.addEventListener("click", function(e){
    if(!e.target.closest(".dropdown-item")){
        document.querySelectorAll(".dropdown-item").forEach(item => {
            item.classList.remove("active");
        });
    }
});

// Theme switching
function setTheme(themeName){
    document.body.className = themeName;
    localStorage.setItem("selectedTheme", themeName);
}

// Load saved theme
window.onload = function(){
    const savedTheme = localStorage.getItem("selectedTheme");
    if(savedTheme) document.body.className = savedTheme;
};
</script>
</body>
</html>