<?php
// PHP variables
$institute_name = "Shri Vithal Education & Research Institute";
$college_name = "College of Engineering (Polytechnic), Pandharpur";
$address = "P.B.No.54 Gopalpur-Ranjani Road, Pandharpur-413304, Dist: Solapur, Maharashtra, India.";
$contact = "Phone No.+917767003372, Email: cod@sveri.ac.in";
$welcome_message = "Welcome To Learn And Earn Website";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SVERI Polytechnic</title>
  <style>
    /* ========== INTRO ANIMATION STYLES ========== */
    #intro {
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        background: #e67e22;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: bold;
        z-index: 9999;
        animation: fadeOut 2s ease-in-out 2.5s forwards;
    }

    @keyframes fadeOut {
        to {
            opacity: 0;
            visibility: hidden;
        }
    }

    /* ========== REST OF YOUR STYLE ========== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
    }

    header {
      background: #f4f4f4;
      padding: 20px;
      border-bottom: 3px solid #e67e22;
      display: flex;
      align-items: center;
      justify-content: flex-start;
    }

    .logo {
      width: 120px;
      height: auto;
      margin-right: 20px;
    }

    .header-info {
      text-align: left;
    }

    .header-info .institute-name {
      font-size: 28px;
      font-weight: bold;
      text-transform: uppercase;
    }

    .header-info .college-name {
      font-size: 24px;
      font-weight: bold;
      color: #333;
    }

    .header-info p {
      font-size: 16px;
      margin: 5px 0;
    }

    nav {
      background: #e67e22;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px;
    }

    .nav-links {
      display: flex;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      margin-left: 15px;
      font-weight: bold;
      font-size: 18px;
    }

    .nav-links a:hover {
      text-decoration: underline;
    }

    .hero {
      color: #060404;
      font-size: 24px;
      font-weight: bold;
      flex-grow: 1;
      text-align: center;
    }

    .slider {
      position: relative;
      max-width: 100%;
      height: 600px;
      overflow: hidden;
    }

    .slides {
      display: flex;
      transition: transform 0.5s ease-in-out;
    }

    .slides img {
      width: 100%;
      height: 600px;
      flex-shrink: 0;
    }

    .slider-buttons {
      position: absolute;
      top: 50%;
      width: 100%;
      display: flex;
      justify-content: space-between;
      transform: translateY(-50%);
    }

    .slider-buttons button {
      background-color: rgba(0, 0, 0, 0.5);
      color: #fff;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
    }

    .slider-buttons button:hover {
      background-color: rgba(0, 0, 0, 0.8);
    }

    .container {
      padding: 20px;
      max-width: 1200px;
      margin: 20px auto 0;
      text-align: center;
      background: #f9f9f9;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .container h2,
    .container h3 {
      text-align: left;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .container p,
    .container li {
      text-align: justify;
      margin-bottom: 15px;
    }

    .container ul {
      margin-left: 20px;
    }

    .join-section {
      text-align: center;
      margin: 30px 0;
      padding: 20px;
    }

    .join-section p {
      font-weight: bold;
      color: red;
      font-size: 20px;
    }
  </style>
</head>
<body>

<!-- INTRO ANIMATION SECTION -->
<div id="intro">Welcome to Learn & Earn</div>

<!-- MAIN PAGE START -->
<header>
  <img src="https://coe.sveri.ac.in/wp-content/themes/SVERICoE/images/sverilogo.png" alt="SVERI Logo" class="logo">
  <div class="header-info">
    <div class="institute-name"><?php echo $institute_name; ?></div>
    <div class="college-name"><?php echo $college_name; ?></div>
    <p>Approved by AICTE, New Delhi and Affiliated to MSBTE, Mumbai, NBA Accreditation for all 5 applied programs</p>
    <p><?php echo $address; ?></p>
    <p><?php echo $contact; ?></p>
  </div>
</header>

<nav>
  <div class="nav-links">
    <a href="#"><strong>Home</strong></a>
    <a href="login.php"><strong>Login</strong></a>
  </div>
  <section class="hero"><?php echo $welcome_message; ?></section>
</nav>

<div class="slider">
  <div class="slides" id="slides">
    <img src="e4.jpg" alt="Slide 1">
    <img src="e2.jpg" alt="Slide 2">
    <img src="e1.jpg" alt="Slide 3">
    <img src="e3.jpg" alt="Slide 4">
  </div>
  <div class="slider-buttons">
    <button onclick="prevSlide()">&#10094;</button>
    <button onclick="nextSlide()">&#10095;</button>
  </div>
</div>

<div class="container" style="background: #f9f9f9; padding: 20px; margin-top: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: left; font-weight: bold; margin-bottom: 15px;">About Learn and Earn Website:-</h2>
        <p style="text-align: justify; margin-bottom: 15px;">The "Learn and Earn Website" is a comprehensive online platform designed to streamline the
            management of the "Learn and Earn" scheme at SVERI Institute, Pandharpur. This initiative
            aims to bridge the gap between education and practical work experience by allowing students
            to gain hands-on experience in various workplaces while pursuing their academic studies. The
            website acts as a central hub for students, administrators, and coordinators to manage and
            track various aspects of the scheme in an efficient and organized manner.</p>
    
        <p style="text-align: justify; margin-bottom: 15px;">The Learn and Earn Scheme is primarily targeted towards students who are part of a structured
            program where they are assigned part-time work in different departments or workplaces. This
            work provides them with a stipend while also contributing to their academic development.
            The program is beneficial as it allows students to gain practical knowledge that complements
            their academic coursework.</p>
    
        <p style="text-align: justify; margin-bottom: 20px;">To manage such a program effectively, there is a need for an integrated system that can handle
            multiple responsibilities, including attendance tracking, department assignments, stipend
            distribution, and the overall administration of the scheme. The Learn and Earn Website has
            been designed with these specific needs in mind, ensuring that both students and
            administrators can navigate the various tasks related to the scheme seamlessly.</p>
    
        <h3 style="text-align: left; font-weight: bold; margin-top: 25px; margin-bottom: 15px;">Features</h3>
        <ul style="text-align: justify; margin-left: 20px; margin-bottom: 15px;">
            <li style="margin-bottom: 10px;">Easy to handle whole activity of Learn and Earn scheme.</li>
            <li style="margin-bottom: 10px;">Security maintenance.</li>
            <li style="margin-bottom: 10px;">Detail information of Learn and Earn students is stored in this website.</li>
            <li style="margin-bottom: 10px;">Administrator or main coordinator of department can easily find count and attendance of Learn and Earn students.</li>
            <li style="margin-bottom: 10px;">Changing or modifying for administrator and main coordinator is easy.</li>
        </ul>
        
    </div>

<div class="join-section">
  
</div>

<script>
  let currentSlide = 0;
  const slides = document.getElementById('slides');
  const totalSlides = slides.children.length;

  function showSlide(index) {
    if (index >= totalSlides) {
      currentSlide = 0;
    } else if (index < 0) {
      currentSlide = totalSlides - 1;
    } else {
      currentSlide = index;
    }
    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
  }

  function nextSlide() {
    showSlide(currentSlide + 1);
  }

  function prevSlide() {
    showSlide(currentSlide - 1);
  }

  setInterval(nextSlide, 5000);
</script>

</body>
</html>

