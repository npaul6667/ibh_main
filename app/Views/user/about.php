
<?php 

// Extract about1 specific data
$about1_header = !empty($about1['header']) ? $about1['header'] : '';
$about1_background_img = !empty($about1['background_img']) ? $about1['background_img'] : '';
$about1_video_thumbnail = !empty($about1['video_thumbnail']) ? $about1['video_thumbnail'] : '';
$about1_video_url = !empty($about1['video_url']) ? $about1['video_url'] : '';


include 'include/header.php'; ?>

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
      <img src="<?php echo !empty($about1_background_img) ? base_url('uploads/'.$about1_background_img) : base_url('assets/user/images/hero/bg1.jpg'); ?>" alt="">
    </div>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        
            <?php echo !empty($about1_header) ? $about1_header : ''; ?>
          
        <div class="img_sec">
          <img src="<?php echo !empty($about1_video_thumbnail) ? base_url('uploads/'.$about1_video_thumbnail) : base_url('assets/user/images/hero/1.jpg'); ?>" alt="">

          <div class="play_icon pulse_anim">
            <em class="fa fa-play"></em>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Who We Are -->
<section class="py_120">
  <?php echo $about2['header'];?>
</section>

<!-- What We Do -->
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

<?php echo $about3['header'];?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>No jargon. No pressure. Just clarity.</h3>
          <p>
            If you’re tired of uncertainty and ready to take control of your business growth, <br>
            let’s sit down for a quick chat.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Mission -->
<section class="py_120">
  <?php echo $about4['header'];?>
</section>

<!-- Promise -->
<section class="py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span></span>
    <span></span>
    <span class="no_bg"></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

  <?php echo $about5['header'];?>
</section>

<!-- Who We Help -->
<section class="py_120">
  <?php echo $about2['header'];?>
</section>

<!-- Why Trust -->
<section class="py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
    <span></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

  <?php echo $about7['header'];?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book Your Free Strategy Call</h3>
          <p>
            Let’s build a system that finally brings you the customers you deserve.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Final Line -->
<section class="py_120">
  <?php echo $about8['header'];?>
</section>

<!-- Founder -->
<section class="founder_one py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
    <span></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

  <?php echo $about9['header'];?>
</section>

<?php include 'include/footer.php'; ?>