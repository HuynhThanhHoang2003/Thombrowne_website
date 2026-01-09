// Custom JavaScript for Thom Browne website

// Update country display when selected
document.addEventListener('DOMContentLoaded', function() {
    // Handle country selection
    const countryLinks = document.querySelectorAll('#shippingModal a');
    const currentCountrySpan = document.getElementById('currentCountry');
    
    countryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            if (currentCountrySpan) {
                currentCountrySpan.textContent = this.textContent;
            }
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('shippingModal'));
            if (modal) {
                modal.hide();
            }
        });
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});

