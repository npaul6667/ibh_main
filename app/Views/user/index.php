<?php 


// Extract home1 specific data
$home1_header = !empty($home1['header']) ? $home1['header'] : '';
$home1_background_img = !empty($home1['background_img']) ? $home1['background_img'] : '';
$home1_video_thumbnail = !empty($home1['video_thumbnail']) ? $home1['video_thumbnail'] : '';
$home1_video_url = !empty($home1['video_url']) ? $home1['video_url'] : '';

include 'include/header.php'; 
?>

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
      <img src="<?php echo !empty($home1_background_img) ? base_url('uploads/'.$home1_background_img) : base_url('assets/user/images/hero/bg1.jpg'); ?>" alt="">
    </div>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        
            <?php echo !empty($home1_header) ? $home1_header : ''; ?>
          
        <div class="img_sec">
          <img src="<?php echo !empty($home1_video_thumbnail) ? base_url('uploads/'.$home1_video_thumbnail) : base_url('assets/user/images/hero/1.jpg'); ?>" alt="">

          <div class="play_icon pulse_anim">
            <em class="fa fa-play"></em>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Press Release -->
<section class="press_release py_120">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <div class="swiper press_slider">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/1.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/2.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/3.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/4.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/5.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/6.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/7.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/8.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/9.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/10.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/11.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/12.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/13.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/14.png'); ?>" alt="">
              </div>
            </div>
            <div class="swiper-slide">
              <div class="img_sec">
                <img src="<?php echo site_url('assets/user/images/clients/15.png'); ?>" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            Let's build your client acquisition system together.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Benefits -->
<section class="benefits_one py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

  <?php print_r($home2['header']); ?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            Let's build your client acquisition system together.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Honest -->
<section class="honest_one py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
    <span></span>
  </div>

  

  <div class="container">
    <div class="row justify-content-center">
      <?php print_r($home3['header']); ?>
    </div>
    <div class="row">
      <div class="col-lg-6 col-12">
        <div class="img_sec">
          <img src="uploads/<?php echo $home3['home3_img']; ?>" alt="">
        </div>
      </div>
      <?php print_r($home3['rightSection']); ?>
    </div>
  </div>
</section>

<!-- Alone One -->
<section class="alone_one py_120">
  <?php echo $home4['header']; ?>
</section>

<!-- Story -->
<section class="story_one py_120">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-12">
        <?php echo $home5['header']; ?>
      </div>
      <div class="col-lg-6 col-12">
        <div class="img_sec">
          <img src="uploads/<?php echo $home5['home5_img']; ?>" alt="">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            Let's build your client acquisition system together.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- System -->
<section class="system_one py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

  <?php echo $home6['header']; ?>
</section>

<!-- Steps -->
<section class="steps_one py_120">
  <?php print_r($home7['header']); ?>
</section>

<!-- Before & After -->
<section class="before_one py_120">
  <div class="stripes">
    <span></span>
    <span></span>
    <span class="no_bg"></span>
    <span></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
    <span class="no_bg"></span>
  </div>

  <div class="bg_img" style="background-color: #f8ffee;"></div>

 <?php print_r($home8['header']); ?>
</section>

<!-- Imagine -->
<section class="imagine_one py_120">
  <div class="stripes"></div>

  <div class="bg_img"></div>

  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-12">
        <div class="img_sec">
          <img src="uploads/<?php echo $home9['leftSite_img']; ?>" alt="">
        </div>
      </div>
      <div class="col-lg-6 col-12">
       <?php echo $home9['header']; ?>
      </div>
    </div>
  </div>
</section>

<!-- Faq -->
<section class="faq_one py_120">
 <?php echo $home10['header']; ?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Book a Free Strategy Call</h3>
          <p>
            Let's make your business grow — the smart, simple, and steady way.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'include/footer.php'; ?>