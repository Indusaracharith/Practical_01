<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NOSTRALIS PIZZA</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .hero {
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
  url("https://images.unsplash.com/photo-1559183533-ee5f4826d3db?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cGl6emElMjBpbmdyZWRpZW50c3xlbnwwfHwwfHx8MA%3D%3D");
  
  background-size: cover;
  background-position: center;

  height: 90vh;
  color: white;
  display: flex;
  align-items: center;
  text-align: center;
}

<style>

.navbar-brand{
    font-size: 40px;
    font-weight: bold;
    letter-spacing: 3px;
    color: white;
}

</style>

      height: 90vh;
      color: white;
      display: flex;
      align-items: center;
      text-align: center;
    }

    .section-title {
      font-weight: bold;
      margin-bottom: 30px;
    }

    .food-card img {
      height: 220px;
      object-fit: cover;
    }

    footer {
      background: #111;
      color: white;
      padding: 30px 0;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
   <a class="navbar-brand fw-bold" href="#" style="font-size:30px;">
    NOSTRALIS
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="container">
    <h1 class="display-3 fw-bold">Delicious Vegitarian and Vegan Pizza</h1>
    <p class="lead">Enjoy delicious pizza, pasta, wine and seafood in Negombo</p>
    <a href="#menu" class="btn btn-warning btn-lg mt-3">View Menu</a>
  </div>
</section>

<section id="about" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <img src="about.jpg" class="img-fluid rounded shadow" alt="Restaurant">
      </div>
      <div class="col-md-6">
        <h2 class="section-title">About Us</h2>
        <p>
          We’re Nostralis and we’ve been serving delicious wholemeal vegetarian pizza since 1981. Our bases are made with 100% organic wholemeal flour and we pride ourselves on only using the freshest ingredients.

But we haven’t stopped there. The cheese we use is made with vegetable rennet, and we’ve even extended our offering (by request) to include 100% soya cheese (Cheezly) and gluten-free, wheat-free bases so vegans and coeliac’s don’t miss out.

We have loyal customers who travel great distances to eat Nostralis
and we’re humbled by the amazing feedback they’ve left about our food.

So if you’re hungry, and want some mouth-watering guilt-free pizza,
check out our menu and place your order now!
        </p>
        <p>
          From wood-fired pizzas to creamy pasta dishes, we bring the taste of Italy
          to your table.
        </p>
      </div>
    </div>
  </div>
</section>

<section id="menu" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center section-title">Our Special Menu</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card food-card shadow">
          <img src="pizza.jpg" class="card-img-top" alt="Pizza">
          <div class="card-body">
            <h5 class="card-title">Italian Pizza</h5>
            <p class="card-text">Freshly baked pizza with cheese and toppings.</p>
            <p class="fw-bold">Rs. 2500</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card food-card shadow">
          <img src="pasta.jpg" class="card-img-top" alt="Pasta">
          <div class="card-body">
            <h5 class="card-title">Creamy Pasta</h5>
            <p class="card-text">Delicious pasta served with rich Italian sauce.</p>
            <p class="fw-bold">Rs. 2200</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card food-card shadow">
          <img src="seafood.jpg" class="card-img-top" alt="Seafood">
          <div class="card-body">
            <h5 class="card-title">Seafood Special</h5>
            <p class="card-text">Fresh seafood cooked with Italian flavours.</p>
            <p class="fw-bold">Rs. 3200</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="gallery" class="py-5">
  <div class="container">
    <h2 class="text-center section-title">Gallery</h2>

    <div class="row g-3">
      <div class="col-md-4"><img src="g1.jpg" class="img-fluid rounded shadow"></div>
      <div class="col-md-4"><img src="g2.jpg" class="img-fluid rounded shadow"></div>
      <div class="col-md-4"><img src="g3.jpg" class="img-fluid rounded shadow"></div>
    </div>
  </div>
</section>

<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center section-title">Contact Us</h2>

    <div class="row">
      <div class="col-md-6">
        <h5>Address</h5>
        <p>Negombo, Sri Lanka</p>

        <h5>Phone</h5>
        <p>031 222 5655</p>

        <h5>Opening Hours</h5>
        <p>Daily: 12.00 PM - 11.00 PM</p>
      </div>

      <div class="col-md-6">
        <form>
          <input type="text" class="form-control mb-3" placeholder="Your Name">
          <input type="email" class="form-control mb-3" placeholder="Your Email">
          <textarea class="form-control mb-3" rows="4" placeholder="Message"></textarea>
          <button class="btn btn-dark">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<footer class="text-center">
  <p class="mb-0">© 2026 Prego Restaurant. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>