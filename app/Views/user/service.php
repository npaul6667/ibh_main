<?php include 'include/header.php'; ?>

<!-- Hero Section -->
<section class="hero_home">
  <div class="stripes">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
  </div>

  <div class="bg_img">
    <div>
      <img src="<?php echo base_url(); ?>uploads/<?php echo $service1['bg_img']; ?>" alt="">
    </div>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-md-10 col-12">
       <?php echo $service1['header']; ?>
        <div class="img_sec">
          <img src="<?php echo base_url(); ?>uploads/<?php echo $service1['video_thumb_img']; ?>" alt="">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="service_one py_120">
  <?php echo $service2['header']; ?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            We’ll build your personalized plan to bring in real customers — week after week.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="service_one py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

  <?php echo $service3['header']; ?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            We’ll build your personalized plan to bring in real customers — week after week.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="service_one py_120">
  <?php echo $service4['header']; ?>
</section>

<!-- Why Choose -->
<section class="py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span class="no_bg"></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>
 <?php echo $service5['header']; ?>
</section>

<!-- Ready to Grow -->
<section class="py_120">
  <?php echo $service6['header']; ?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            We’ll build your personalized plan to bring in real customers — week after week.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'include/footer.php'; ?>