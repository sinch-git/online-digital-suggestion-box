<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Suggestion Box</title>
    <link rel="stylesheet" href="style.css">
   <style>
body{
   background: url('images/mit.jpg') no-repeat center center fixed;
    background-size: cover;
    background-blend-mode: lighten;
    background-color: rgba(212, 229, 232, 0.7);
    
}

</style>


</head>
<body>
<div class="navbar">
    <img src="images/logo.jpg" class="logo">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
    </ul>
</div>

<header>
    <h1 style="text-align:center;">Welcome to the Campus Suggestion Box</h1>

    <!-- ✅ Image Slider -->
    <div class="slider-container">
  <div class="slider-track" id="sliderTrack">
    <img src="images/slider1.jpg" alt="Slide 1">
    <img src="images/slider2.jpg" alt="Slide 2">
    <img src="images/slider3.jpg" alt="Slide 3">
  </div>
</div>
</header>

<div class="content" style="text-align:center; margin: 40px;">
    <h2>ONLINE DIGITAL SUGGESTION BOX FOR CAMPUS IMPROVEMENTS</h2>
    <p>Have ideas to improve our campus? Submit your suggestions online!</p>
    <a href="login.php" class="button">Get Started</a>
</div>

<!-- ✅ Slider Script -->
<script>
  const track = document.getElementById('sliderTrack');
  const slides = document.querySelectorAll('.slider-track img');
  let index = 0;

  setInterval(() => {
    index = (index + 1) % slides.length;
    track.style.transform = `translateX(-${index * 400}px)`;
  }, 4000); // Slide every 4 seconds
</script>

</body>
</html>
