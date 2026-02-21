// Component loading function
function loadComponent(elementId, filePath) {
    fetch(filePath)
        .then(response => response.text())
        .then(data => {
            document.getElementById(elementId).innerHTML = data;
        })
        .catch(error => {
            console.error('Error loading component:', error);
            document.getElementById(elementId).innerHTML = '<p>Component loading failed.</p>';
        });
}

// Card component generator
function createCard(title, description, icon, color, link) {
    const colorClasses = {
        'blue': 'text-blue-500 hover:text-blue-700',
        'green': 'text-green-500 hover:text-green-700',
        'purple': 'text-purple-500 hover:text-purple-700',
        'yellow': 'text-yellow-600 hover:text-yellow-800',
        'red': 'text-red-500 hover:text-red-700',
        'indigo': 'text-indigo-500 hover:text-indigo-700'
    };
    
    const bgClasses = {
        'blue': 'bg-blue-500',
        'green': 'bg-green-500',
        'purple': 'bg-purple-500',
        'yellow': 'bg-yellow-500',
        'red': 'bg-red-500',
        'indigo': 'bg-indigo-500'
    };
    
    return `
        <div class="bg-white rounded-lg shadow-md p-6 card-hover">
            <div class="${colorClasses[color]} text-3xl mb-4">
                <i class="${icon}"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">${title}</h3>
            <p class="text-gray-600 mb-4">${description}</p>
            <a href="${link}" class="${colorClasses[color]} font-semibold">
                বিস্তারিত <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    `;
}

// Feature card generator
function createFeatureCard(title, items, icon) {
    return `
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <div class="flex items-center mb-4">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg p-3 mr-4">
                    <i class="${icon} text-white text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800">${title}</h3>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                ${items.map(item => `
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-700">${item.title}</h4>
                            <p class="text-gray-600 text-sm">${item.description}</p>
                        </div>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
}

// Code block generator
function createCodeBlock(code, language = 'bash') {
    return `
        <div class="bg-gray-900 rounded-lg p-4 overflow-x-auto mb-6">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-400 text-sm">${language}</span>
                <button onclick="copyToClipboard(this)" class="text-gray-400 hover:text-white text-sm">
                    <i class="fas fa-copy mr-1"></i>কপি করুন
                </button>
            </div>
            <pre class="text-green-400 font-mono text-sm"><code>${code}</code></pre>
        </div>
    `;
}

// Copy to clipboard function
function copyToClipboard(button) {
    const codeBlock = button.closest('.bg-gray-900').querySelector('code');
    const text = codeBlock.textContent;
    
    navigator.clipboard.writeText(text).then(() => {
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check mr-1"></i>কপি হয়েছে!';
        button.classList.add('text-green-400');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('text-green-400');
        }, 2000);
    });
}

// Table of contents generator
function generateTableOfContents() {
    const headings = document.querySelectorAll('h2, h3');
    const toc = document.getElementById('table-of-contents');
    
    if (!toc) return;
    
    let tocHTML = '<nav class="bg-white rounded-lg shadow-md p-6 mb-8"><h3 class="text-lg font-bold mb-4">সূচিপত্র</h3><ul class="space-y-2">';
    
    headings.forEach((heading, index) => {
        const id = heading.id || `heading-${index}`;
        heading.id = id;
        
        const level = parseInt(heading.tagName.substring(1));
        const indent = level > 2 ? 'ml-4' : '';
        
        tocHTML += `
            <li class="${indent}">
                <a href="#${id}" class="text-gray-700 hover:text-blue-500 transition">
                    ${heading.textContent}
                </a>
            </li>
        `;
    });
    
    tocHTML += '</ul></nav>';
    toc.innerHTML = tocHTML;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    generateTableOfContents();
    
    // Add smooth scrolling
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
    
    // Add active state to navigation
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a[href^="#"]');
    
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (scrollY >= (sectionTop - 200)) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('text-blue-500', 'font-bold');
            if (link.getAttribute('href').slice(1) === current) {
                link.classList.add('text-blue-500', 'font-bold');
            }
        });
    });
});
