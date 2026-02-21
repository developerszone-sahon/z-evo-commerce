// Component Loading System
function loadComponent(elementId, componentPath) {
    fetch(componentPath)
        .then(response => response.text())
        .then(html => {
            const element = document.getElementById(elementId);
            if (element) {
                element.innerHTML = html;
                // Re-initialize any JavaScript that depends on the loaded component
                initializeComponentScripts(elementId);
            }
        })
        .catch(error => {
            console.error('Error loading component:', error);
            // Fallback: show error message in the element
            const element = document.getElementById(elementId);
            if (element) {
                element.innerHTML = `<div class="alert alert-danger">Failed to load ${componentPath}</div>`;
            }
        });
}

// Initialize component-specific scripts
function initializeComponentScripts(componentId) {
    switch(componentId) {
        case 'header':
            initializeHeaderScripts();
            break;
        case 'footer':
            initializeFooterScripts();
            break;
    }
}

// Header-specific initialization
function initializeHeaderScripts() {
    // Re-initialize dropdowns
    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    dropdowns.forEach(dropdown => {
        if (window.bootstrap) {
            new window.bootstrap.Dropdown(dropdown);
        }
    });
    
    // Re-initialize search functionality
    initializeSearch();
    
    // Re-initialize mobile menu
    initializeMobileMenu();
}

// Footer-specific initialization
function initializeFooterScripts() {
    // Re-initialize newsletter form
    const newsletterForm = document.querySelector('.subscribe-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', handleNewsletterSubmit);
    }
}

// Search functionality
function initializeSearch() {
    const searchForm = document.querySelector('.header-search-form');
    const searchBtn = document.querySelector('.header-search-btn');
    const closeBtn = document.querySelector('.search-close-btn');
    
    if (searchBtn && searchForm) {
        searchBtn.addEventListener('click', () => {
            searchForm.classList.toggle('active');
        });
    }
    
    if (closeBtn && searchForm) {
        closeBtn.addEventListener('click', () => {
            searchForm.classList.remove('active');
        });
    }
}

// Mobile menu functionality
function initializeMobileMenu() {
    const menuBtn = document.querySelector('.primary-menu-button');
    const mobileMenu = document.querySelector('.mobile-menu-wrapper');
    
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            menuBtn.classList.toggle('active');
        });
    }
}

// Newsletter form handler
function handleNewsletterSubmit(e) {
    e.preventDefault();
    const email = e.target.querySelector('input[type="email"]').value;
    
    // Show loading state
    const submitBtn = e.target.querySelector('.subscribe-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span>Subscribing...</span> <i class="las la-spinner la-spin"></i>';
    submitBtn.disabled = true;
    
    // Simulate API call (replace with actual implementation)
    setTimeout(() => {
        submitBtn.innerHTML = '<span>Subscribed!</span> <i class="las la-check"></i>';
        
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            e.target.reset();
        }, 2000);
    }, 1000);
}

// Utility function to load multiple components
function loadComponents(components) {
    components.forEach(({id, path}) => {
        loadComponent(id, path);
    });
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Auto-load components if data attributes are present
    const elements = document.querySelectorAll('[data-component]');
    elements.forEach(element => {
        const componentPath = element.getAttribute('data-component');
        loadComponent(element.id, componentPath);
    });
});
