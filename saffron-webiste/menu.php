<?php include 'add-on/header.php'; ?>
<link rel="stylesheet" href="index.css">

<style>
  #meu {
    color: yellow !important;
    border-bottom: 1px solid white;
  }


</style>

<div class="container my-5">
  <div>
    <h3 class="mb-4 fw-bold text-center display-5" style="font-family: 'Brush Script MT', cursive; margin-top:100px;">Our Menu</h3>

    
    <ul class="nav nav-pills justify-content-center flex-wrap gap-2 mb-5" id="menu-tabs">
      <li class="nav-item">
        <button class="nav-link active rounded-pill px-4 " id="all-tab" data-bs-toggle="pill" data-bs-target="#tab-all" type="button">All</button>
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

   
    <div class="tab-content" id="menu-tabsContent">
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

     
      <div class="tab-pane fade" id="tab-fries" role="tabpanel">
        <div class="row g-4">
          <div class="col-12 text-center text-muted py-4">
            <p>Fries items coming soon!</p>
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

<?php include 'add-on/footer.php'; ?>