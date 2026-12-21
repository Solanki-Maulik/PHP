<?php
    include 'add-on/header.php';
?>
<link rel="stylesheet" href="index.css">
<style>
  #bok{
    color:yellow !important;
    border-bottom: 1px solid white;
}



</style>


<section class="py-5" style="margin-top: 80px;">
  <div class="container">
    <div class="row g-4">
      
      
      <div class="col-12 col-md-6">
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

<?php 
    include "add-on/footer.php";
?>
