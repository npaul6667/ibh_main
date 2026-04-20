<?php
$data['title'] = 'Admin Portfolio';
$data['page_title'] = 'Portfolio';
$data['current_page'] = 'portfolio';



echo view('admin/header', $data);
?>

<style>
.border-dashed {
    border: 2px dashed #ddd;
    transition: 0.3s;
}

.border-dashed:hover {
    border-color: #0d6efd;
    background: #f8f9fa;
}

.image-box img {
    max-width: 100%;
    max-height: 120px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ddd;
}

.image-box {
    transition: transform 0.2s ease;
}

.image-box:hover {
    transform: translateY(-3px);
}
</style>

<h2>Banner Section (Portfolio1)</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form method="post" action="<?php echo site_url('/admin/home/save'); ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <input type="hidden" name="table" value="portfolio1">

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Header</label>
            <textarea id="myEditor" class="myEditor" name="header" rows="5" placeholder="Enter your code here..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 14px; resize: vertical;"><?php echo isset($portfolio1['header']) ? $portfolio1['header'] : ''; ?></textarea>
        </div>

        <div class="row">

        <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Background Image</label>
            <input type="file" name="bg_img" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;" onchange="previewImage(this, 'bg_preview')">
            <div id="bg_preview" style="margin-top: 0.5rem;">
                <?php if (isset($portfolio1['bg_img']) && !empty($portfolio1['bg_img'])): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $portfolio1['bg_img']; ?>" alt="Background Image" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        </div>

         <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Video Thumbnail</label>
            <input type="file" name="video_thumb_img" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;" onchange="previewImage(this, 'thumb_preview')">
            <div id="thumb_preview" style="margin-top: 0.5rem;">
                <?php if (isset($portfolio1['video_thumb_img']) && !empty($portfolio1['video_thumb_img'])): ?>
                    <img src="<?php echo base_url(); ?>uploads/<?php echo $portfolio1['video_thumb_img']; ?>" alt="Video Thumbnail" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                <?php endif; ?>
            </div>
        </div>

        <div class="col-6">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Video URL</label>
            <input type="text" name="video_url" placeholder="Enter video URL" value="<?php echo isset($portfolio1['video_url']) ? $portfolio1['video_url'] : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
        </div>

        </div>        
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 30px rgba(0,102,204,0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 20px rgba(0,102,204,0.1)'">
                Update Data
            </button>
        </div>
    </form>
</div>
<h2 class="mb-4">Section 2 (Portfolio2)</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="post" action="<?php echo site_url('/admin/portfolio_image_save'); ?>" enctype="multipart/form-data">

            <input type="hidden" name="table" value="portfolio2">

            <!-- IMAGE CONTAINER -->
            <div id="imageContainer" class="row g-3">

                <?php if (!empty($images)) : ?>
                    <?php foreach ($images as $img) : ?>
                        <div class="col-md-3 image-box">
                            <div class="card h-100 text-center">

                                <div class="card-body">

                                    <div class="preview mb-2">
                                        <img src="<?= base_url('uploads/portfolio/' . $img['image']) ?>" width="100%">
                                        <br>
                                        <b><?= $img['text1'] ?></b>
                                    </div>

                                    <input type="hidden" name="old_img[]" value="<?= $img['image'] ?>">
                                    <input type="hidden" name="img_id[]" value="<?= $img['id'] ?>">
                                    <input type="hidden" name="text1[]" value="<?= $img['text1'] ?>">


                                    <input style="display: none;" type="file" name="dynamic_img[]" class="form-control form-control-sm mb-2">

                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeExisting(this, <?= $img['id'] ?>)">
                                        Delete
                                    </button>

                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <!-- ADD BUTTON -->
            <div class="mt-3">
                <button type="button" onclick="addMoreImages()" class="btn btn-success">
                    + Add Image
                </button>
            </div>

            <!-- SUBMIT -->
            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    Save Changes
                </button>
            </div>

        </form>

    </div>
</div>

<?php echo view('admin/footer'); ?>


<script>
function addMoreImages() {
    const container = document.getElementById('imageContainer');

    const col = document.createElement('div');
    col.className = 'col-md-3 image-box';

    col.innerHTML = `
        <div class="card h-100 text-center border-dashed">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">

                <div class="preview mb-2"></div>

                <input type="file" name="dynamic_img[]" accept="image/*" class="form-control form-control-sm mb-2">
                <input type="text" name="text1[]" class="form-control form-control-sm mb-2" placeholder="Name">


                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeField(this)">
                    Remove
                </button>

            </div>
        </div>
    `;

    const input = col.querySelector('input');
    input.addEventListener('change', function () {
        previewImage_dynamic(this);
    });

    container.appendChild(col);
}


// PREVIEW IMAGE
function previewImage_dynamic(input) {
    const preview = input.closest('.image-box').querySelector('.preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            preview.innerHTML = `<img src="${e.target.result}">`;
        };

        reader.readAsDataURL(input.files[0]);
    }
}


// REMOVE FIELD
function removeField(btn) {
    const box = btn.closest('.col-md-3');
    if (box) {
        box.remove();
    }
}

function removeExisting(btn, id) {

    if (!confirm('Delete this image?')) return;

    fetch("<?= site_url('admin/portfolio_delete_image') ?>/" + id)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                btn.closest('.col-md-3').remove();
            }
        });
}


</script>