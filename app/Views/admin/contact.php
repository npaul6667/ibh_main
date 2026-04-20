<?php
$data['title'] = 'Admin Contact';
$data['page_title'] = 'Contact';
$data['current_page'] = 'contact';

echo view('admin/header', $data);
?>


<h2>Banner Section (Contact1)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="contact1">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($contact1['header']); ?></textarea>
        </div>

        <div class="row">

        <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Background Image</label>
            <input type="file" name="bg_img" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;" onchange="previewImage(this, 'bg_preview')">
            <div id="bg_preview" style="margin-top: 0.5rem;">
                <?php if (!empty($contact1['bg_img'])): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $contact1['bg_img']; ?>" alt="Background Image" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        </div>

         <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Video Thumbnail</label>
            <input type="file" name="video_thumb_img" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;" onchange="previewImage(this, 'thumb_preview')">
            <div id="thumb_preview" style="margin-top: 0.5rem;">
                <?php if (!empty($contact1['video_thumb_img'])): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $contact1['video_thumb_img']; ?>" alt="Video Thumbnail" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        </div>

        </div>        
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Contact Section 2 (Contact2)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="contact2">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($contact2['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Contact Section 3 (Contact3)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="contact3">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($contact3['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Contact Section 4 (Contact4)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="contact4">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($contact4['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Contact Section 5 (Contact5)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="contact5">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($contact5['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<h2>Contact Section 6 (Contact6)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="contact6">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php print_r($contact6['header']); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>

<?php echo view('admin/footer'); ?>
