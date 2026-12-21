<?php 
    include 'add-on/header.php';
?>
<link rel="stylesheet" href="index.css">
<style>
  #ind{
    color:yellow !important;
    border-bottom: 1px solid white;
}
</style>
<div class="container-fluid p-0 card border-0">
    
    
    <img src="resources/imgi_1_hero-bg.jpg" class="w-100 vh-100 object-fit-cover" alt="Hero Image">

    
    <div class="card-img-overlay d-flex align-items-center">
        <div class="container">
            <div id="hero" class="carousel slide" data-bs-ride="carousel">
                
                
                <div class="carousel-inner pb-5">
                    
                    <div class="carousel-item active text-white">
                        <h1 class="display-4" style="font-family: 'Brush Script MT', cursive;">Fast Food Restaurant</h1>
                        <p class="col-md-6 my-3">
                           Experience the finest dining with our exquisite menu and exceptional service crafted to perfection. 
                        </p>
                        <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 mt-2">Order Now</a>
                    </div>

                    <div class="carousel-item text-white">
                        <h1 class="display-4" style="font-family: 'Brush Script MT', cursive;">Welcome to Saffron</h1>
                        <p class="col-md-6 my-3">
                            Experience the finest dining with our exquisite menu and exceptional service crafted to perfection.
                        </p>
                        <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 mt-2">Order Now</a>
                    </div>

                </div>

                
                <div class="carousel-indicators justify-content-start m-0">
                    <button type="button" data-bs-target="#hero" data-bs-slide-to="0" class="active rounded-circle" style="width: 12px; height: 12px;"></button>
                    <button type="button" data-bs-target="#hero" data-bs-slide-to="1" class="rounded-circle" style="width: 12px; height: 12px;"></button>
                </div>

            </div>
        </div>
    </div>

</div>
<section id="features" class="container my-5">
  <div class="row g-4">
    
    <div class="col-md-6">
      <div class="offer-box d-flex align-items-center p-4 rounded-2 text-white">
        <div class="img-box me-4">
          <img src="resources/imgi_2_o1.jpg" alt="Burger">
        </div>
        <div class="detail-box">
          <h5 class="offer-title mb-1">Tasty Thursdays</h5>
          <h6 class="offer-discount mb-3">
            <span class="display-5">20%</span> Off
          </h6>
          <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 offer-btn">
            Order Now <i class="fa-solid fa-cart-shopping ms-2"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="offer-box d-flex align-items-center p-4 rounded-2 text-white">
        <div class="img-box me-4">
          <img src="resources/imgi_3_o2.jpg" alt="Pizza Days">
        </div>
        <div class="detail-box">
          <h5 class="offer-title mb-1">Pizza Days</h5>
          <h6 class="offer-discount mb-3">
            <span class="display-5">15%</span> Off
          </h6>
          <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 offer-btn">
            Order Now <i class="fa-solid fa-cart-shopping ms-2"></i>
          </a>
        </div>
      </div>
    </div>

  </div>
</section>

<div class="container my-5">
  <div>
    <h3 class="mb-4 fw-bold text-center display-5" style="font-family: 'Brush Script MT', cursive; margin-top:100px;">Our Menu</h3>

    
    <ul class="nav nav-pills justify-content-center flex-wrap gap-2 mb-5" id="menu-tabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link active rounded-pill px-4" id="all-tab" data-bs-toggle="pill" data-bs-target="#tab-all" type="button">All</button>
      </li>
      <li class="nav-item">
        <button class="nav-link rounded-pill px-4" id="burger-tab" data-bs-toggle="pill" data-bs-target="#tab-burger" type="button">Burger</button>
      </li>
      <li class="nav-item">
        <button class="nav-link rounded-pill px-4" id="pizza-tab" data-bs-toggle="pill" data-bs-target="#tab-pizza" type="button">Pizza</button>
      </li>
      <li class="nav-item">
        <button class="nav-link rounded-pill px-4" id="pasta-tab" data-bs-toggle="pill" data-bs-target="#tab-pasta" type="button">Pasta</button>
      </li>
    </ul>

   
    <div class="tab-content " id="menu-tabsContent">
    <div class="mt-5"></div>
      
      <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
        <div class="row g-4">
          
         
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_10_f7.png" alt="Burger image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Burger</h5>
                <p class="card-text text-light small">Delicious Burger</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

         
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_7_f4.png" alt="Pasta image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pasta</h5>
                <p class="card-text text-light small">Delicious Pasta</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_4_f1.png" alt="Pizza image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pizza</h5>
                <p class="card-text text-light small">Delicious Pizza</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_5_f2.png" alt="Burger image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Burger</h5>
                <p class="card-text text-light small">Delicious Burger</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_9_f6.png" alt="Pizza image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pizza</h5>
                <p class="card-text text-light small">Delicious Pizza</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_12_f9.png" alt="Pasta image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pasta</h5>
                <p class="card-text text-light small">Delicious Pasta</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    
      <div class="tab-pane fade" id="tab-burger" role="tabpanel">
        <div class="row g-4">
          
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_10_f7.png" alt="Burger image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Burger</h5>
                <p class="card-text text-light small">Delicious Burger</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_5_f2.png" alt="Burger image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Burger</h5>
                <p class="card-text text-light small">Delicious Burger</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

     
      <div class="tab-pane fade" id="tab-pizza" role="tabpanel">
        <div class="row g-4">
          
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_4_f1.png" alt="Pizza image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pizza</h5>
                <p class="card-text text-light small">Delicious Pizza</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_9_f6.png" alt="Pizza image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pizza</h5>
                <p class="card-text text-light small">Delicious Pizza</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

     
      <div class="tab-pane fade" id="tab-pasta" role="tabpanel">
        <div class="row g-4">
          
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_7_f4.png" alt="Pasta image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pasta</h5>
                <p class="card-text text-light small">Delicious Pasta</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 menu-card">
              <div class="menu-img-box">
                <img src="resources/imgi_12_f9.png" alt="Pasta image">
              </div>
              <div class="card-body text-white d-flex flex-column p-4">
                <h5 class="card-title fw-bold">Pasta</h5>
                <p class="card-text text-light small">Delicious Pasta</p>
                <div class="mt-auto pt-2">
                  <a href="menu.php" class="btn btn-warning text-white rounded-pill px-4 py-2 float-end">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>


    </div>

    <div class="text-center my-4">
      <a href="menu.php" class="btn btn-warning text-white rounded-pill view-full-menu" style="font-family: 'Trebuchet MS', sans-serif;">
        View Full Menu
      </a>
    </div>
  </div>
</div>
<section id="about" class="about-section py-5 text-white" style="margin-top:50px;">
  <div class="container py-4">
    <div class="row align-items-center g-5">
      
    
      <div class="col-md-6 text-center">
        <div class="img-box">
          <img src="resources/imgi_13_about-img.png" alt="We Are Feane Burger" class="img-fluid">
        </div>
      </div>

      
      <div class="col-md-6">
        <div class="detail-box">
          <h2 class="about-title mb-3">We Are Saffron</h2>
          <p class="mb-4 text-light">
            There are many variations of passages of available, but the
            majority have suffered alteration in some form, by injected humour, or
            randomised words which don't look even slightly believable. If you are
            going to use a passage of, you need to be sure there isn't
            anything embarrassing hidden in the middle of text. All
          </p>
          <a href="#" class="btn btn-warning text-white rounded-pill px-5 py-2 about-btn">
            Read More
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5" style="margin-top: 80px;">
  <div class="container">
    <div class="row align-items-center g-4">
      
      
      <div class="col-md-6">
        <h2 class="mb-4" style="font-family: 'Brush Script MT', cursive;">Book A Table</h2>
        <form action="#" method="GET">
  <div class="mb-3">
    <input type="text" id="name" name="name" placeholder="Your Name" class="form-control" oninput="this.value = this.value.replace(/^\s+/, '');" required>
  </div>

  <div class="mb-3">
    <input type="tel" id="phone" name="phone" placeholder="Phone Number" class="form-control" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" pattern="[0-9]{10}" title="Enter 10 digits" required>
  </div>

  <div class="mb-3">
    <input type="email" id="email" name="email" placeholder="Your Email" class="form-control" oninput="this.value = this.value.replace(/\s/g, '');" required>
  </div>

  <div class="mb-3">
    <select id="selt" name="selt" class="form-select" required>
      <option value="" selected disabled>How many persons?</option>
      <option value="1">1</option>
      <option value="2">2</option>
      <option value="3">3</option>
      <option value="4">4</option>
    </select>
  </div>

  <div class="mb-3">
    <input type="date" id="date" name="date" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-warning text-white rounded-pill px-4 py-2 mt-2" style="font-family: 'Trebuchet MS', sans-serif;">
    Book Table
  </button>
</form>

      </div>

      
      <div class="col-12 col-md-6">
      <div class="position-relative h-100 rounded-4 overflow-hidden shadow-sm" style="min-height: 350px;">
      <iframe 
      
      src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d14769.163636846308!2d70.81464110484109!3d22.266967485565047!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sRestaurants!5e0!3m2!1sen!2sin!4v1797602064292!5m2!1sen!2sin" 
      style="position: absolute !important; top: 0 !important; left: 0 !important; width: 100% !important; height: 100% !important; max-width: none !important; max-height: none !important; border: 0 !important;"
      allowfullscreen="" 
      loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

    </div>
  </div>
</section>

<section class="py-5 tester">
  <div class="container">
    <h2 class="text-center mb-5 tester-heading">What Says Our Customers</h2>

    <div id="customerCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

       
        <div class="carousel-item active">
          <div class="row g-4">
            
          
            <div class="col-md-6">
              <div class="tester-card">
                <p class="mb-3">Delicious</p>
                <h5 class="fw-bold mb-1">Raju</h5>
                <p class="mb-0 small text-light">Regular Guest</p>
              </div>
              <div class="tester-avatar">
                <img src="resources/imgi_16_client2.jpg" alt="Raju">
              </div>
            </div>

            
            <div class="col-md-6">
              <div class="tester-card">
                <p class="mb-3">Tasty!</p>
                <h5 class="fw-bold mb-1">Champa</h5>
                <p class="mb-0 small text-light">Food Lover</p>
              </div>
              <div class="tester-avatar">
                <img src="resources/imgi_15_client1.jpg" alt="Champa">
              </div>
            </div>

          </div>
        </div>

       
        <div class="carousel-item">
          <div class="row g-4">
            
        
            <div class="col-md-6">
              <div class="tester-card">
                <p class="mb-3">Nice!</p>
                <h5 class="fw-bold mb-1">Rekha</h5>
                <p class="mb-0 small text-light">Verified Diner</p>
              </div>
              <div class="tester-avatar">
                <img src="resources/imgi_15_client1.jpg" alt="Rekha">
              </div>
            </div>

          
            <div class="col-md-6">
              <div class="tester-card">
                <p class="mb-3">Good!</p>
                <h5 class="fw-bold mb-1">Pushpa</h5>
                <p class="mb-0 small text-light">Food Blogger</p>
              </div>
              <div class="tester-avatar">
                <img src="resources/imgi_16_client2.jpg" alt="Pushpa">
              </div>
            </div>

          </div>
        </div>

      </div>

      <div class="tester-controls">
        <button class="btn-nav" type="button" data-bs-target="#customerCarousel" data-bs-slide="prev">
          &lsaquo;
        </button>
        <button class="btn-nav" type="button" data-bs-target="#customerCarousel" data-bs-slide="next">
          &rsaquo;
        </button>
      </div>

    </div>
  </div>
</section>


<?php 
    include 'add-on/footer.php';
?>
