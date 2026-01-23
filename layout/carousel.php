<!----<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hostel Carousel</title>

  
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  --->
<div id="carouselExampleIndicators" class="carousel slide">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
  </div>

  <!---.img-fluid. This applies max-width: 100%; and 350px height: auto <div class="carousel-inner">--->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="/STUDENT_HOSTEL_MANAGEMENT/assets/hero-section.jpg" class="d-block w-100"
        style="height:500px; object-fit:cover;">
    </div>
    <div class="carousel-item">
      <img src="/STUDENT_HOSTEL_MANAGEMENT/assets/image1.jpg" class="d-block w-100"
        style="height:500px; object-fit:cover;">
    </div>

    <div class="carousel-item">
      <img src="/STUDENT_HOSTEL_MANAGEMENT/assets/hostel3.jpg" class="d-block w-100"
        style="height:450px; object-fit:cover;">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Bootstrap JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>