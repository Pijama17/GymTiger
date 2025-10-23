<?php
require_once __DIR__.'/includes/init.php';
$pageTitle = 'Gym Tiger | High-Performance Athletic Apparel';
require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gym Tiger – premium training apparel built for strength, speed, and endurance.">
  <meta name="keywords" content="gym wear, sportswear, athletic apparel, training gear, performance clothing">

  <title>Gym Tiger | Performance Apparel</title>
  <link rel="icon" type="image/png" href="/images/favicon-32x32.png">
  <link rel="stylesheet" href="styles/main.css">
</head>

<body>
  <!-- Hero -->
  <section class="hero-banner">
    <h1>Train Hard. <span>Perform Harder.</span></h1>
    <!-- Orange shiny line under heading -->
    <span class="hero-line"></span>

    <!-- Dark gray content box -->
    <div class="hero-content-box">
      <p>High-performance athletic wear designed for athletes who live and breathe the gym.</p>
      <a href="products.php" class="btn btn-primary">Shop the Collection</a>
      <a href="#tech" class="btn btn-outline">How Our Fabric Works</a>
    </div>
  </section>

  <!-- Technology --> 
  <main>
    <section class="section" id="tech">
      <h2>Engineered for Results</h2>
      <div class="text-box">
        Our apparel combines innovation, comfort, and endurance — built to move as hard as you do.
      </div> 

      <div class="tech-grid">
        <div class="tech-card">
          <h3>Breathable Performance</h3>
          <p>Lightweight, sweat-wicking materials keep your body cool and dry through every workout.</p>
        </div>
        <div class="tech-card">
          <h3>Natural Feel</h3>
          <p>Soft, organic-inspired fibers deliver comfort without losing strength or stretch.</p>
        </div>
        <div class="tech-card">
          <h3>Durable by Design</h3>
          <p>Our fabrics resist wear, wash after wash, so your gear performs as hard as you do.</p>
        </div>
      </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
