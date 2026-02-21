// Sunnah Heaven Custom JavaScript Interactions

document.addEventListener('DOMContentLoaded', function () {

    // Category filter functionality
    document.querySelectorAll('.btn-group .btn').forEach(button => {
        button.addEventListener('click', function () {
            // Remove active class from all buttons
            document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            // Here you would typically filter products based on category
            console.log('Filter by:', this.textContent);
        });
    });

    // Search functionality
    const searchBtn = document.querySelector('.sv-search-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function () {
            const searchInput = document.querySelector('.sv-search-input');
            if (searchInput) {
                const searchTerm = searchInput.value;
                console.log('Search for:', searchTerm);
                // Implement search logic here
            }
        });
    }

    // Add to cart functionality
    document.querySelectorAll('.sv-order-btn').forEach(button => {
        button.addEventListener('click', function () {
            // Add smooth animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);

            console.log('Product added to cart');
            // Implement add to cart logic here
        });
    });

    // Newsletter subscription
    const ctaBtn = document.querySelector('.sv-cta-btn');
    if (ctaBtn) {
        ctaBtn.addEventListener('click', function () {
            const emailInput = document.querySelector('input[type="email"]');
            if (emailInput) {
                const email = emailInput.value;
                if (email) {
                    alert('Thank you for subscribing!');
                    emailInput.value = '';
                } else {
                    alert('Please enter a valid email address.');
                }
            }
        });
    }

    // Hero Slider functionality
    let currentSlide = 0;
    const slides = document.querySelectorAll('.sv-hero-slide');
    const totalSlides = slides.length;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            if (i === index) {
                slide.classList.add('active');
            }
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(currentSlide);
    }

    // Auto slide functionality
    if (totalSlides > 1) {
        setInterval(nextSlide, 5000); // Change slide every 5 seconds

        // Add navigation dots
        const heroContent = document.querySelector('.sv-hero-content');
        if (heroContent) {
            const dotsContainer = document.createElement('div');
            dotsContainer.className = 'sv-hero-dots';
            dotsContainer.style.cssText = `
                position: absolute;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 10;
                display: flex;
                gap: 10px;
            `;

            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('button');
                dot.className = `sv-hero-dot ${i === 0 ? 'active' : ''}`;
                dot.style.cssText = `
                    width: 12px;
                    height: 12px;
                    border-radius: 50%;
                    border: none;
                    background-color: rgba(255, 255, 255, 0.5);
                    cursor: pointer;
                    transition: background-color 0.3s ease;
                `;

                dot.addEventListener('click', () => {
                    currentSlide = i;
                    showSlide(currentSlide);
                    document.querySelectorAll('.sv-hero-dot').forEach((d, index) => {
                        d.classList.toggle('active', index === i);
                        d.style.backgroundColor = index === i ? '#f4c430' : 'rgba(255, 255, 255, 0.5)';
                    });
                });

                if (i === 0) {
                    dot.style.backgroundColor = '#f4c430';
                }

                dotsContainer.appendChild(dot);
            }

            heroContent.appendChild(dotsContainer);
        }
    }

    // Hero CTA Button functionality
    const heroCtaBtns = document.querySelectorAll('.sv-hero-cta');
    heroCtaBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href && href !== '#') {
                // If it's a valid link, let it navigate normally
                return;
            }

            e.preventDefault();
            // Scroll to products section or redirect to shop page
            const productsSection = document.querySelector('.homeproduct');
            if (productsSection) {
                productsSection.scrollIntoView({
                    behavior: 'smooth'
                });
            } else {
                // Redirect to shop page if no products section found
                window.location.href = '/products';
            }
        });
    });

    // Enhanced hover effects for product cards
    document.querySelectorAll('.product_item').forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'transform 0.3s ease';
        });

        card.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0)';
        });
    });

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading animation for buttons
    document.querySelectorAll('button, .btn').forEach(button => {
        button.addEventListener('click', function () {
            if (!this.disabled) {
                const originalText = this.textContent;
                this.textContent = 'Loading...';
                this.disabled = true;

                setTimeout(() => {
                    this.textContent = originalText;
                    this.disabled = false;
                }, 2000);
            }
        });
    });

    // Enhanced cart count animation
    function animateCartCount() {
        const cartCount = document.querySelector('.modern-cart-count');
        if (cartCount) {
            cartCount.style.transform = 'scale(1.2)';
            setTimeout(() => {
                cartCount.style.transform = 'scale(1)';
            }, 200);
        }
    }

    // Initialize animations on page load
    setTimeout(() => {
        document.querySelectorAll('.sv-hero-content').forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';

            setTimeout(() => {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }, 100);
        });
    }, 100);

    // Mobile menu enhancements
    const mobileMenuToggle = document.querySelector('.toggle');
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function () {
            document.body.classList.toggle('menu-open');
        });
    }

    // Add parallax effect to hero section
    window.addEventListener('scroll', function () {
        const scrolled = window.pageYOffset;
        const heroImage = document.querySelector('.sv-hero-image');
        if (heroImage) {
            heroImage.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });

    // Boss style add to cart functionality
    document.querySelectorAll('.sv-boss-add-to-cart').forEach(button => {
        button.addEventListener('click', function (e) {
            // Animation effect
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check me-2"></i>ADDED TO CART';
            this.style.backgroundColor = '#4caf50';

            // Update cart count if exists
            const cartCount = document.querySelector('.cart-count, .sv-cart-count, .modern-cart-count');
            if (cartCount) {
                cartCount.textContent = parseInt(cartCount.textContent) + 1;
                animateCartCount();
            }

            // Reset button after delay
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.backgroundColor = '';
            }, 2000);

            // Let the form submit naturally to cart.store route
        });
    });

    // Boss style buy now functionality
    document.querySelectorAll('.sv-boss-buy-now').forEach(button => {
        button.addEventListener('click', function (e) {
            // Animation effect
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check me-2"></i>PROCEEDING TO CHECKOUT';
            this.style.backgroundColor = '#2e5e3f';

            // Update cart count if exists
            const cartCount = document.querySelector('.cart-count, .sv-cart-count, .modern-cart-count');
            if (cartCount) {
                cartCount.textContent = parseInt(cartCount.textContent) + 1;
                animateCartCount();
            }

            // Let the form submit naturally to cart.store.buy route
            // The form will redirect to checkout page
        });
    });

    // Boss style action buttons functionality
    document.querySelectorAll('.sv-boss-action-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            const action = this.getAttribute('data-action');
            const productId = this.getAttribute('data-product-id');

            if (action === 'wishlist') {
                e.preventDefault();
                const icon = this.querySelector('i');

                // Wishlist functionality
                if (icon && icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.style.color = '#e74c3c';

                    setTimeout(() => {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        this.style.color = '';
                    }, 2000);
                }
            } else if (action === 'buy-now') {
                console.log('Buy Now clicked for product:', productId);

                // Buy now functionality - let form submit naturally
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i>';
                this.style.backgroundColor = '#4caf50';
                this.style.color = 'white';

                // Update cart count if exists
                const cartCount = document.querySelector('.cart-count, .sv-cart-count, .modern-cart-count');
                if (cartCount) {
                    cartCount.textContent = parseInt(cartCount.textContent) + 1;
                    animateCartCount();
                }

                // Reset after delay
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                    this.style.backgroundColor = '';
                    this.style.color = '';
                }, 2000);

                // Let the form submit naturally to cart.store.buy route
                console.log('Form will submit to cart.store.buy');
            }
        });
    });

    console.log('Sunnah Heaven interactions loaded successfully!');
});
