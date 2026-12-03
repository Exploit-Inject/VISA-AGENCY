/**
 * AeroVisa & Travels - Custom Frontend JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Sticky Navbar on Scroll
    const navbar = document.querySelector('.navbar-custom');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 2. Hero Banner Slider Loop
    const slides = document.querySelectorAll('.hero-slide');
    if (slides.length > 0) {
        let currentSlide = 0;
        const slideInterval = 6000; // 6 seconds

        function showSlide(index) {
            slides[currentSlide].classList.remove('active');
            currentSlide = (index + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        // Auto transition
        let autoSlide = setInterval(nextSlide, slideInterval);

        // Control buttons
        const nextBtn = document.querySelector('.hero-ctrl-btn.next');
        const prevBtn = document.querySelector('.hero-ctrl-btn.prev');

        if (nextBtn && prevBtn) {
            nextBtn.addEventListener('click', function () {
                clearInterval(autoSlide);
                nextSlide();
                autoSlide = setInterval(nextSlide, slideInterval);
            });

            prevBtn.addEventListener('click', function () {
                clearInterval(autoSlide);
                prevSlide();
                autoSlide = setInterval(nextSlide, slideInterval);
            });
        }
    }

    // 3. Search Widget Tab Switching
    const tabBtns = document.querySelectorAll('.search-tab-btn');
    const tabContents = document.querySelectorAll('.search-tab-content');

    if (tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const target = this.getAttribute('data-tab');

                // Remove active classes
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));

                // Add active classes to current tab and content
                this.classList.add('active');
                const content = document.getElementById(target + '-tab-content');
                if (content) content.classList.add('active');
            });
        });
    }

    // 4. AJAX Form Submissions & WhatsApp Redirects
    setupAjaxForm('visa-apply-form', 'ajax/submit-visa.php');
    setupAjaxForm('flight-booking-form', 'ajax/submit-flight.php');
    setupAjaxForm('hotel-booking-form', 'ajax/submit-hotel.php');
    setupAjaxForm('contact-form', 'ajax/submit-contact.php');
    setupAjaxForm('search-flight-form', 'ajax/submit-flight.php');
    setupAjaxForm('search-hotel-form', 'ajax/submit-hotel.php');

    function setupAjaxForm(formId, submitUrl) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = form.querySelector('[type="submit"]');
            const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Submit';
            
            // Show loading state
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...';
            }

            const formData = new FormData(form);

            fetch(submitUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }

                if (data.status === 'success') {
                    // Reset form
                    form.reset();

                    // Show success popup modal
                    showSuccessModal(data.message, data.whatsapp_url);
                } else {
                    // Show error alert
                    showErrorAlert(form, data.message);
                }
            })
            .catch(error => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
                console.error('Error submitting form:', error);
                showErrorAlert(form, 'Something went wrong. Please try again later.');
            });
        });
    }

    // Render custom success modal
    function showSuccessModal(message, whatsappUrl) {
        // Remove existing modal if any
        const existingModal = document.getElementById('ajaxSuccessModal');
        if (existingModal) existingModal.remove();

        const modalHtml = `
            <div class="modal fade" id="ajaxSuccessModal" tabindex="-1" aria-labelledby="ajaxSuccessModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                        <div class="modal-body text-center p-5">
                            <div class="mx-auto mb-4 d-flex align-items-center justify-content-center bg-green rounded-circle" style="width: 80px; height: 80px; color: #25d366;">
                                <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                            </div>
                            <h4 class="mb-3" style="font-weight: 700;">Submission Received!</h4>
                            <p class="text-muted mb-4">${message}</p>
                            <div class="d-grid gap-2">
                                <a href="${whatsappUrl}" target="_blank" class="btn btn-success py-3" style="border-radius: 12px; font-weight: 600; background-color: #25d366; border: none; box-shadow: 0 4px 15px rgba(37,211,102,0.3);">
                                    <i class="bi bi-whatsapp me-2"></i>Continue on WhatsApp
                                </a>
                                <button type="button" class="btn btn-light py-2" data-bs-dismiss="modal" style="border-radius: 12px;">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const myModal = new bootstrap.Modal(document.getElementById('ajaxSuccessModal'));
        myModal.show();

        // Optional auto-redirect to WhatsApp after 2.5 seconds
        setTimeout(function() {
            const redirectBtn = document.querySelector('#ajaxSuccessModal a');
            if (redirectBtn) {
                window.open(whatsappUrl, '_blank');
            }
        }, 2500);
    }

    // Helper to display error messages inside the form container
    function showErrorAlert(form, message) {
        // Remove existing alerts
        const existingAlerts = form.querySelectorAll('.alert-custom-error');
        existingAlerts.forEach(a => a.remove());

        const alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show alert-custom-error mb-4" role="alert" style="border-radius: 12px; font-size: 0.9rem;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        form.insertAdjacentHTML('afterbegin', alertHtml);
        form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // 5. Dynamic Filtering System on VISA Page
    const visaFilterForm = document.getElementById('visa-filter-form');
    if (visaFilterForm) {
        const countrySearchInput = document.getElementById('filter-search');
        const visaTypeSelect = document.getElementById('filter-type');
        const visaPriceSelect = document.getElementById('filter-price');
        const visaCards = document.querySelectorAll('.visa-item-card');

        function filterVisas() {
            const query = countrySearchInput.value.toLowerCase().trim();
            const type = visaTypeSelect.value.toLowerCase();
            const priceRange = visaPriceSelect.value;

            visaCards.forEach(card => {
                const cardCountry = card.getAttribute('data-country').toLowerCase();
                const cardType = card.getAttribute('data-type').toLowerCase();
                const cardPrice = parseFloat(card.getAttribute('data-price'));

                let matchQuery = cardCountry.includes(query);
                let matchType = (type === '' || cardType === type);
                
                let matchPrice = true;
                if (priceRange !== '') {
                    const [min, max] = priceRange.split('-').map(Number);
                    if (max) {
                        matchPrice = (cardPrice >= min && cardPrice <= max);
                    } else {
                        matchPrice = (cardPrice >= min); // Over max limit (e.g. 200+)
                    }
                }

                if (matchQuery && matchType && matchPrice) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            // Show 'No Results' message if all hidden
            const visibleCards = Array.from(visaCards).filter(c => c.style.display !== 'none');
            const noResultsMsg = document.getElementById('no-visas-message');
            if (visibleCards.length === 0) {
                if (noResultsMsg) noResultsMsg.classList.remove('d-none');
            } else {
                if (noResultsMsg) noResultsMsg.classList.add('d-none');
            }
        }

        // Hook listeners
        if (countrySearchInput) countrySearchInput.addEventListener('input', filterVisas);
        if (visaTypeSelect) visaTypeSelect.addEventListener('change', filterVisas);
        if (visaPriceSelect) visaPriceSelect.addEventListener('change', filterVisas);
    }
});
