<?php include 'include/header.php'; ?>

<!-- Hero Section -->
<section class="hero_home hero_legal">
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
      <img src="images/hero/bg1.jpg" alt="">
    </div>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <?php echo $terms_condition1['header']; ?>
      </div>
    </div>
  </div>
</section>

<!-- Legal One -->
<section class="legal_one pt_120">
  <?php echo $terms_condition2['terms_conditions']; ?>
</section>


<?php include 'include/footer.php'; ?>