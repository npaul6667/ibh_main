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
      <img src="<?php echo base_url(); ?>uploads/<?php echo $contact1['bg_img']; ?>" alt="">
    </div>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-md-10 col-12">
       <?php echo $contact1['header']; ?>
        <div class="img_sec">
          <img src="<?php echo base_url(); ?>uploads/<?php echo $contact1['video_thumb_img']; ?>" alt="">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Let's Chat -->
<section class="py_120">
  <?php echo $contact2['header']; ?>
</section>

<!-- Send a Message -->
<section class="send_message py_120">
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

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <div class="section_title mb">
          <h2 class="mb-3">Prefer to Send a Message?</h2>
          <p>
            Fill out this simple form - <br>
            Tell us who you are, what you do, and what you're struggling with. <br>
            <i>Our team will reach out within 24 business hours.</i>
          </p>
        </div>
        <form action="">
          <div class="form-group">
            <input type="text" class="form-control" autocomplete="off" required>
            <label for="">Full Name</label>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" autocomplete="off" required>
            <label for="">Business Name</label>
          </div>
          <div class="form-group">
            <input type="email" class="form-control" autocomplete="off" required>
            <label for="">Email Address</label>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" autocomplete="off" required>
            <label for="">Phone number / WhatsApp Number</label>
          </div>
          <div class="form-group">
            <select class="form-control" name="country" multiple="multiple" searchable>
              <option value="">What kind of help are you looking for?</option>
              <optgroup label="Marketing">
                <option value="1">SEO</option>
                <option value="2">SMO</option>
              </optgroup>
              <optgroup label="Design">
                <option value="3">Web Design</option>
                <option value="4">App Design</option>
              </optgroup>
            </select>
            <small class="fst-italic">(Example: Facebook Ads, Website, AI Chatbot, etc.)</small>
          </div>
          <div class="form-group">
            <textarea name="" id="" rows="6" class="form-control" autocomplete="off" required></textarea>
            <label for="">Tell us a little about your business goals</label>
          </div>
          <button class="btn_main">Get in touch</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Why People Love -->
<section class="py_120">
  <?php echo $contact3['header']; ?>
</section>

<!-- Reach Us -->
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

  <?php echo $contact4['header']; ?>
</section>

<!-- Small Note -->
<section class="py_120">
  <?php echo $contact5['header']; ?>
</section>

<!-- Working Hours -->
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

  <?php echo $contact6['header']; ?>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-12">
        <a href="./booking" class="cta_btn">
          <h3>Let's Build Something That Works</h3>
          <p>
            Whether you're just starting or already growing - <br>
            We'll help you get more leads, more customers, and more peace of mind.
          </p>
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'include/footer.php'; ?>