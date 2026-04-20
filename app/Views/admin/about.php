<?php
$data['title'] = 'About Admin Panel';
$data['page_title'] = 'About';
$data['current_page'] = 'about';

echo view('admin/header', $data);
?>

<div class="welcome-message">
    <h3>About Admin Panel</h3>
    <p>Professional administration control panel built with modern web technologies.</p>
</div>

<h2>Banner Section (about1)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about1">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about1['header']); ?></textarea>
        </div>

        <div class="row">

        <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Background Image</label>
            <input type="file" name="bg_img" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;" onchange="previewImage(this, 'bg_preview')">
            <div id="bg_preview" style="margin-top: 0.5rem;">
                <?php if (!empty($about1['bg_img'])): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $about1['bg_img']; ?>" alt="Background Image" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        </div>

         <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Video Thumbnail</label>
            <input type="file" name="video_thumb_img" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;" onchange="previewImage(this, 'thumb_preview')">
            <div id="thumb_preview" style="margin-top: 0.5rem;">
                <?php if (!empty($about1['video_thumb_img'])): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $about1['video_thumb_img']; ?>" alt="Video Thumbnail" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        </div>

        <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Video URL</label>
            <input type="text" name="video_url" placeholder="Enter video URL" value="<?php echo isset($about1['video_url']) ? $about1['video_url'] : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
        </div>

        </div>        
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 2 (About2)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about2">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about2['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 3 (About3)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about3">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about3['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 4 (About4)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about4">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about4['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 5 (About5)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about5">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about5['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 6 (About6)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about6">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about6['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 7 (About7)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about7">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about7['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 8 (About8)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about8">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about8['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Section 9 (About9)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="about9">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($about9['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<?php
echo view('admin/footer');
?>
