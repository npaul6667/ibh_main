</main>
        </div>
    </div>
    
    <footer class="footer">
        <style>
            .footer {
                background: #1a3b5d;
                color: white;
                padding: 2rem;
                margin-top: 3rem;
                border-top: 3px solid #0066cc;
            }
            
            .footer-content {
                max-width: 1200px;
                margin: 0 auto;
                text-align: center;
            }
            
            .footer p {
                margin-bottom: 0.5rem;
                opacity: 0.8;
            }
            
            .footer-links {
                display: flex;
                justify-content: center;
                gap: 2rem;
                margin-top: 1rem;
            }
            
            .footer-links a {
                color: white;
                text-decoration: none;
                opacity: 0.8;
                transition: opacity 0.2s;
            }
            
            .footer-links a:hover {
                opacity: 1;
            }
        </style>
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> Admin Panel. All rights reserved.</p>
            <div class="footer-links">
                <a href="<?= site_url('/admin/settings') ?>">Settings</a>
                <a href="<?= site_url('/admin/help') ?>">Help</a>
                <a href="<?= site_url('/admin/about') ?>">About</a>
            </div>
        </div>
    </footer>
    
    <!-- Include Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Include BarnamenevisEditor CSS -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/BarnamenevisEditor/css/BarnamenevisEditor.css">

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Include BarnamenevisEditor JavaScript -->
<script src="<?php echo base_url(); ?>assets/BarnamenevisEditor/js/BarnamenevisEditor.js"></script>
<script src="<?php echo base_url(); ?>assets/BarnamenevisEditor/js/lang/en.js"></script>

<script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.overlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        // Close sidebar when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.overlay');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target) && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Real-time image preview function
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer;" onclick="removePreview(\'' + previewId + '\')">';
                };
                
                reader.readAsDataURL(input.files[0]);
            } else {
                // Clear preview if no file selected
                preview.innerHTML = '';
            }
        }

        // Remove preview image
        function removePreview(previewId) {
            const preview = document.getElementById(previewId);
            preview.innerHTML = '';
        }
    </script>


<script>
    $('.myEditor').barnamenevisEditor({
  height: '400px',
  theme: 'bootstrap', // bootstrap, dark, light
  toolbar: 'full', // full, basic, minimal, or custom array
  language: 'en', // Default language
  fontSizes: [1, 2, 3, 4, 5, 6, 7],
  fontFamilies: [
    'Arial',
    'Courier New',
    'Georgia',
    'Times New Roman',
    'Trebuchet MS',
    'Verdana',
    'Comic Sans MS',
    'Impact',
    // You can also use objects with displayName and value:
    // { displayName: 'میخک (Mikhak)', value: 'Mikhak, Tahoma, sans-serif' },
    // { displayName: 'My Custom Font', value: 'CustomFont, Arial, sans-serif' }
  ],
  colors: [
    '#000000', '#424242', '#636363', '#9C9C94', '#CEC6CE', '#EFEFEF', '#F7F7F7', '#FFFFFF',
    '#FF0000', '#FF9C00', '#FFFF00', '#00FF00', '#00FFFF', '#0000FF', '#9C00FF', '#FF00FF',
    '#F7C6CE', '#FFE7CE', '#FFEFC6', '#D6EFD6', '#CEDEE7', '#CEE7F7', '#D6D6E7', '#E7D6DE',
    '#E79C9C', '#FFC69C', '#FFE79C', '#B5D6A5', '#A5C6CE', '#9CC6EF', '#B5A5D6', '#D6A5BD',
    '#E76363', '#F7AD6B', '#FFD663', '#94BD7B', '#73A5AD', '#6BADDE', '#8C7BC6', '#C67BA5',
    '#CE0000', '#E79439', '#EFC631', '#6BA54A', '#4A7B8C', '#3984C6', '#634AA5', '#A54A7B',
    '#9C0000', '#B56308', '#BD9400', '#397B21', '#104A5A', '#085294', '#311873', '#731842',
    '#630000', '#7B3900', '#846300', '#295218', '#083139', '#003163', '#21104A', '#4A1031'
  ],
  onChange: null,
  onInit: null,
  showStatusBar: true,
  placeholder: null // Will be set from language file
});
</script>


</body>
</html>
