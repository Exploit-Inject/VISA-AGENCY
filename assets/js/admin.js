/**
 * AeroVisa & Travels - Admin Dashboard Interactions Javascript
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Sidebar Toggle on Mobile
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (e) {
        if (sidebar && sidebar.classList.contains('show') && toggleBtn && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    });

    // 2. Slug Auto-generation for Blog Form
    const blogTitleInput = document.getElementById('blog-title');
    const blogSlugInput = document.getElementById('blog-slug');
    if (blogTitleInput && blogSlugInput) {
        blogTitleInput.addEventListener('input', function () {
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')     // remove non-alphanumeric characters
                .replace(/[\s_-]+/g, '-')       // replace spaces and underscores with -
                .replace(/^-+|-+$/g, '');       // trim dashes from ends
            blogSlugInput.value = slug;
        });
    }

    // 3. File Input Image Preview Utilities
    const imgInputs = document.querySelectorAll('.image-preview-trigger');
    imgInputs.forEach(input => {
        input.addEventListener('change', function () {
            const previewId = this.getAttribute('data-preview-id');
            const previewImg = document.getElementById(previewId);
            if (previewImg && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
});
