<?php
$data['title'] = 'Admin client';
$data['page_title'] = 'client';
$data['current_page'] = 'client';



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


<h2 class="mb-4">Our Clients</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="post" action="<?php echo site_url('/admin/client_image_save'); ?>" enctype="multipart/form-data">

            <input type="hidden" name="table" value="client2">

            <!-- IMAGE CONTAINER -->
            <div id="imageContainer" class="row g-3">

    <?php if (!empty($images)) : ?>
                    <?php foreach ($images as $img) : ?>
                        <div class="col-md-3 image-box">
                            <div class="card h-100 text-center">

                                <div class="card-body">

                                    <div class="preview mb-2">
                                        <img src="<?= base_url('uploads/client/' . $img['img']) ?>" width="100%">
                                        <br>
                                        <b><?= $img['text1'] ?></b>
                                    </div>

                                    <input type="hidden" name="old_img[]" value="<?= $img['img'] ?>">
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

    fetch("<?= site_url('admin/client_delete_image') ?>/" + id)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                btn.closest('.col-md-3').remove();
            }
        });
}


</script>