<!DOCTYPE html>
<html lang="en">
<head>
  <title>Modern Bootstrap Showcase</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

 
  <nav class="navbar navbar-expand-lg bg-danger sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">WebStudio</a>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
       
        <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#myOffcanvas">
          Menu Sidebar
        </button>
      </div>
    </div>
  </nav>


  <div id="hero" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#hero" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#hero" data-bs-slide-to="1"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="../resources/Spiderman2.jpg" class="d-block w-100" style="height: 400px;" alt="Spiderman 2">
      </div>
      <div class="carousel-item">
        <img src="../resources/Spiderman3.jpg" class="d-block w-100" style="height: 400px;" alt="Spiderman 3">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#hero" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#hero" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  
  <div class="container mt-4">
    <ul class="nav nav-pills justify-content-center bg-white p-2 rounded-3 shadow-sm">
      <li class="nav-item"><a href="page1.php" class="nav-link active">Page 1</a></li>
      <li class="nav-item"><a href="page1.php" class="nav-link">Page 2</a></li>
      <li class="nav-item"><a href="page1.php" class="nav-link">Page 3</a></li>
    </ul>
  </div>


  <section id="features" class="container my-5">
    <h3 class="mb-4 fw-bold text-center">Featured Highlights</h3>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-4 bg-danger text-white rounded-3">
          <h5>Feature One</h5>
          <p class="mb-0">This is a collection of sample data structured neatly inside a responsive Bootstrap column.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-dark text-white rounded-3">
          <h5>Feature Two</h5>
          <p class="mb-0">This is a collection of sample data structured neatly inside a responsive Bootstrap column.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-primary text-white rounded-3">
          <h5>Feature Three</h5>
          <p class="mb-0">This is a collection of sample data structured neatly inside a responsive Bootstrap column.</p>
        </div>
      </div>
    </div>
  </section>

 
  <section class="container my-5">
    <div class="row g-4 align-items-start">
      
      
      <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
          <img src="../resources/Spiderman1.jpg" class="card-img-top" style="height: 220px;" alt="Card image">
          <div class="card-body">
            <h5 class="card-title fw-bold">Peter Parker</h5>
            <p class="card-text text-muted">Some example profile text explaining the card subject clearly.</p>
            <a href="#" class="btn btn-primary w-100">See Profile</a>
          </div>
        </div>
      </div>

      
      <div class="col-md-8">
        <div class="bg-white p-4 rounded-3 shadow-sm">
          <h4 class="fw-bold mb-3">UI Elements & Typography</h4>
          <p class="lead">Lead text stands out nicely at the top of a content block.</p>
          <div class="row text-muted small mb-3">
            <div class="col-sm-4"><p class="text-uppercase mb-1">Uppercase example text</p></div>
            <div class="col-sm-4"><p class="text-lowercase mb-1">LOWERCASE EXAMPLE TEXT</p></div>
            <div class="col-sm-4"><p class="text-capitalize mb-1">capitalized example text</p></div>
          </div>

          <label class="form-label fw-semibold">Completion Status</label>
          <div class="progress mb-4" style="height: 20px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 50%">50%</div>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
            <button type="button" class="btn btn-primary">Action Button</button>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#myModal">
              Open Modal
            </button>
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>

          
          <nav aria-label="Page navigation">
            <ul class="pagination mb-0">
              <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
              <li class="page-item active"><a class="page-link" href="#">1</a></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
          </nav>
        </div>
      </div>

    </div>
  </section>


  <section id="contact" class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm">
          <h3 class="fw-bold mb-3 text-center">Contact Us</h3>
          <p class="text-muted text-center mb-4">Have a question? Send us a quick message below.</p>
          <form class="was-validated">
            <div class="mb-3">
              <label for="name" class="form-label fw-semibold">Name</label>
              <input type="text" class="form-control" id="name" placeholder="Enter your name" name="name" required>
              <!-- <div class="invalid-feedback">Please provide your name.</div> -->
              <!-- <div class="valid-feedback">Looks good!</div> -->
            </div>
            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">Email</label>
              <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email" required>
              <!-- <div class="invalid-feedback">Please provide a valid email address.</div> -->
              <!-- <div class="valid-feedback">Looks good!</div> -->
            </div>
            <div class="mb-4">
              <label for="message" class="form-label fw-semibold">Message</label>
              <textarea class="form-control" id="message" rows="4" placeholder="Write your message here..." name="message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
      <small class="text-white-50">&copy; 2026 WebStudio Bootstrap Example. All rights reserved.</small>
    </div>
  </footer>


  <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Modal Heading</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          This is a centered modal dialog with a smooth fade animation.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

 
  <div class="offcanvas offcanvas-start" tabindex="-1" id="myOffcanvas" aria-labelledby="offcanvasLabel">
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title fw-bold" id="offcanvasLabel">Quick Menu</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="list-group list-group-flush">
        <li class="list-group-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
        <li class="list-group-item"><a href="#" class="text-decoration-none">Profile</a></li>
        <li class="list-group-item"><a href="#" class="text-decoration-none">Settings</a></li>
        <li class="list-group-item"><a href="#" class="text-decoration-none">Help</a></li>
      </ul>
    </div>
  </div>





   </body>
   </html>