<?php include 'include/header.php';

// Extract portfolio1 specific data
$portfolio1_header = !empty($portfolio1['header']) ? $portfolio1['header'] : '';
$portfolio1_background_img = !empty($portfolio1['background_img']) ? $portfolio1['background_img'] : '';
$portfolio1_video_thumbnail = !empty($portfolio1['video_thumbnail']) ? $portfolio1['video_thumbnail'] : '';
$portfolio1_video_url = !empty($portfolio1['video_url']) ? $portfolio1['video_url'] : '';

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
      <img src="<?php echo !empty($portfolio1_background_img) ? base_url('uploads/'.$portfolio1_background_img) : base_url('assets/user/images/hero/bg1.jpg'); ?>" alt="">
    </div>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        
            <?php echo !empty($portfolio1_header) ? $portfolio1_header : ''; ?>
          
        <div class="img_sec">
          <img src="<?php echo !empty($portfolio1_video_thumbnail) ? base_url('uploads/'.$portfolio1_video_thumbnail) : base_url('assets/user/images/hero/1.jpg'); ?>" alt="">

          <div class="play_icon pulse_anim">
            <em class="fa fa-play"></em>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Portfolio -->
<section class="py_120">
  <div class="container">
    <div class="row justify-content-center popup_gallery">
        <?php 

        
        if (!empty($images)) : ?>
                    <?php foreach ($images as $img) : ?>
                        

                    <div class="col-lg-4 col-md-6 col-12">
                        <a href="<?= base_url('uploads/portfolio/' . $img['image']) ?>" class="gallery_item_one item_large">
                        <img src="<?= base_url('uploads/portfolio/' . $img['image']) ?>" alt="">
                        <div class="overlay">
                            <h6><?= $img['text1'] ?></h6>
                        </div>
                        </a>
                    </div>


                    <?php endforeach; ?>
                <?php endif; ?>
      
    </div>
  </div>
</section>

<?php include 'include/footer.php'; ?>