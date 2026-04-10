// Housing Website - Main Interactive Features (script.js)
// No emojis used, clean professional interactions

(function() {
    'use strict';

    // ========== 1. MOBILE NAVIGATION TOGGLE (for responsive menu) ==========
    // Create a mobile menu button if nav-links overflow on small screens
    function initMobileMenu() {
        const navWrapper = document.querySelector('.nav-wrapper');
        const navLinks = document.querySelector('.nav-links');
        
        if (!navWrapper || !navLinks) return;
        
        // Check if we already added toggle button
        if (document.querySelector('.mobile-menu-btn')) return;
        
        const createMenuButton = () => {
            const existingBtn = document.querySelector('.mobile-menu-btn');
            if (existingBtn) existingBtn.remove();
            
            const menuBtn = document.createElement('button');
            menuBtn.className = 'mobile-menu-btn';
            menuBtn.setAttribute('aria-label', 'Menu');
            menuBtn.style.background = 'none';
            menuBtn.style.border = 'none';
            menuBtn.style.fontSize = '1.8rem';
            menuBtn.style.cursor = 'pointer';
            menuBtn.style.display = 'none';
            menuBtn.style.padding = '8px';
            menuBtn.style.color = '#2C5F2D';
            menuBtn.innerHTML = '☰';
            
            menuBtn.addEventListener('click', () => {
                const links = document.querySelector('.nav-links');
                if (links) {
                    const isExpanded = links.style.display === 'flex';
                    links.style.display = isExpanded ? 'none' : 'flex';
                    links.style.flexDirection = 'column';
                    links.style.gap = '16px';
                    links.style.padding = '20px 0';
                }
            });
            
            const logoDiv = document.querySelector('.logo');
            if (logoDiv && navWrapper) {
                navWrapper.insertBefore(menuBtn, logoDiv.nextSibling);
            }
            return menuBtn;
        };
        
        const checkScreenSize = () => {
            const menuBtn = document.querySelector('.mobile-menu-btn');
            if (!menuBtn) return;
            
            if (window.innerWidth <= 768) {
                menuBtn.style.display = 'block';
                navLinks.style.display = 'none';
                navLinks.style.flexDirection = 'column';
                navLinks.style.width = '100%';
                navLinks.style.textAlign = 'center';
            } else {
                menuBtn.style.display = 'none';
                navLinks.style.display = 'flex';
                navLinks.style.flexDirection = 'row';
                navLinks.style.width = 'auto';
            }
        };
        
        const btn = createMenuButton();
        checkScreenSize();
        window.addEventListener('resize', checkScreenSize);
    }
    
    // ========== 2. SMOOTH SCROLLING FOR ANCHOR LINKS ==========
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    // ========== 3. DYNAMIC YEAR IN FOOTER COPYRIGHT ==========
    function updateCopyrightYear() {
        const copyrightElements = document.querySelectorAll('.copyright');
        const currentYear = new Date().getFullYear();
        copyrightElements.forEach(el => {
            let text = el.innerHTML;
            if (text.includes('2026')) {
                text = text.replace('2026', currentYear);
                el.innerHTML = text;
            } else if (text.includes('2025')) {
                text = text.replace('2025', currentYear);
                el.innerHTML = text;
            } else if (!text.includes(currentYear)) {
                el.innerHTML = `&copy; ${currentYear} Harbor Housing. All rights reserved.`;
            }
        });
    }
    
    // ========== 4. FORM VALIDATION ENHANCEMENT (contact page) ==========
    function enhanceContactForm() {
        const contactForm = document.getElementById('contactForm');
        if (!contactForm) return;
        
        // Add real-time validation styling
        const inputs = contactForm.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#D9534F';
                    this.style.backgroundColor = '#FFF8F8';
                } else {
                    this.style.borderColor = '#DDD9CF';
                    this.style.backgroundColor = '#FFFFFF';
                }
            });
            
            input.addEventListener('input', function() {
                if (this.style.borderColor === '#D9534F' && this.value.trim()) {
                    this.style.borderColor = '#2C5F2D';
                    this.style.backgroundColor = '#FFFFFF';
                }
            });
        });
        
        // Additional submit handler with better feedback
        const originalSubmit = contactForm.onsubmit;
        contactForm.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = contactForm.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#D9534F';
                    field.style.backgroundColor = '#FFF8F8';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showTemporaryMessage('Please fill all required fields before submitting.', '#D9534F');
                return false;
            }
        });
    }
    
    // Helper: show temporary floating message
    function showTemporaryMessage(msg, bgColor = '#2C5F2D') {
        let msgDiv = document.querySelector('.temp-notification');
        if (msgDiv) msgDiv.remove();
        
        msgDiv = document.createElement('div');
        msgDiv.className = 'temp-notification';
        msgDiv.textContent = msg;
        msgDiv.style.position = 'fixed';
        msgDiv.style.bottom = '30px';
        msgDiv.style.left = '50%';
        msgDiv.style.transform = 'translateX(-50%)';
        msgDiv.style.backgroundColor = bgColor;
        msgDiv.style.color = 'white';
        msgDiv.style.padding = '12px 28px';
        msgDiv.style.borderRadius = '50px';
        msgDiv.style.fontWeight = '500';
        msgDiv.style.zIndex = '1000';
        msgDiv.style.fontFamily = "'Inter', sans-serif";
        msgDiv.style.boxShadow = '0 4px 15px rgba(0,0,0,0.2)';
        msgDiv.style.fontSize = '0.9rem';
        document.body.appendChild(msgDiv);
        
        setTimeout(() => {
            msgDiv.style.opacity = '0';
            setTimeout(() => msgDiv.remove(), 300);
        }, 3500);
    }
    
    // ========== 5. INTERACTIVE STATS COUNTER (for any .stat-number elements) ==========
    function initCounters() {
        const counters = document.querySelectorAll('.stat-number:not(.counted)');
        if (!counters.length) return;
        
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const animateNumber = (element, targetValue) => {
            let current = 0;
            const increment = targetValue / 40;
            const updateCounter = () => {
                current += increment;
                if (current < targetValue) {
                    if (targetValue > 1000) {
                        element.textContent = Math.floor(current).toLocaleString();
                    } else if (Number.isInteger(targetValue)) {
                        element.textContent = Math.floor(current);
                    } else {
                        element.textContent = current.toFixed(1);
                    }
                    requestAnimationFrame(updateCounter);
                } else {
                    if (targetValue > 1000) {
                        element.textContent = targetValue.toLocaleString();
                    } else if (Number.isInteger(targetValue)) {
                        element.textContent = targetValue;
                    } else {
                        element.textContent = targetValue;
                    }
                }
            };
            updateCounter();
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const rawText = element.innerText;
                    let targetNumber = parseFloat(rawText.replace(/[^0-9.-]+/g, ''));
                    if (isNaN(targetNumber)) return;
                    
                    element.classList.add('counted');
                    const originalText = element.innerText;
                    const hasPercent = originalText.includes('%');
                    const hasPlus = originalText.includes('+');
                    const hasK = originalText.includes('K') || originalText.toLowerCase().includes('k');
                    
                    if (hasK && targetNumber < 1000) targetNumber = targetNumber * 1000;
                    
                    element.innerText = hasPercent ? '0%' : (hasPlus ? '0+' : '0');
                    animateNumber(element, targetNumber);
                    
                    observer.unobserve(element);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => observer.observe(counter));
    }
    
    // ========== 6. BACK TO TOP BUTTON ==========
    function initBackToTop() {
        let btn = document.getElementById('backToTopBtn');
        if (!btn) {
            btn = document.createElement('button');
            btn.id = 'backToTopBtn';
            btn.innerHTML = '↑';
            btn.setAttribute('aria-label', 'Back to top');
            btn.style.position = 'fixed';
            btn.style.bottom = '30px';
            btn.style.right = '30px';
            btn.style.width = '48px';
            btn.style.height = '48px';
            btn.style.borderRadius = '50%';
            btn.style.backgroundColor = '#2C5F2D';
            btn.style.color = 'white';
            btn.style.border = 'none';
            btn.style.cursor = 'pointer';
            btn.style.fontSize = '1.6rem';
            btn.style.fontWeight = 'bold';
            btn.style.display = 'none';
            btn.style.alignItems = 'center';
            btn.style.justifyContent = 'center';
            btn.style.zIndex = '999';
            btn.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
            btn.style.transition = 'opacity 0.2s';
            document.body.appendChild(btn);
            
            btn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 500) {
                btn.style.display = 'flex';
            } else {
                btn.style.display = 'none';
            }
        });
    }
    
    // ========== 7. ANIMATE ON SCROLL (Fade up effect) ==========
    function initScrollReveal() {
        const elements = document.querySelectorAll('.feature-card, .listing-item, .testimonial-card, .challenge-card, .solution-card, .team-member, .value-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
        
        elements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(18px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    }
    
    // ========== 8. NEWSLETTER / CTA SUBSCRIPTION SIMULATION ==========
    function initNewsletterDummy() {
        const ctaButtons = document.querySelectorAll('.cta-section .btn-primary, .cta-about .btn-primary');
        ctaButtons.forEach(btn => {
            if (btn.closest('.cta-section') || btn.closest('.cta-about')) {
                btn.addEventListener('click', (e) => {
                    const isContactLink = btn.getAttribute('href') === 'contact.html';
                    if (!isContactLink && !btn.closest('form')) {
                        e.preventDefault();
                        showTemporaryMessage('Visit our contact page to get in touch with our team.', '#2C5F2D');
                    }
                });
            }
        });
        
        // Simulate any "Subscribe" if exists (not required but safe)
        const subscribeForms = document.querySelectorAll('.subscribe-form');
        subscribeForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const emailInput = form.querySelector('input[type="email"]');
                if (emailInput && emailInput.value.trim()) {
                    showTemporaryMessage('Thank you for your interest. We will keep you updated.', '#2C5F2D');
                    emailInput.value = '';
                } else {
                    showTemporaryMessage('Please enter a valid email address.', '#D9534F');
                }
            });
        });
    }
    
    // ========== 9. ACTIVE NAVIGATION HIGHLIGHT (based on current page) ==========
    function highlightCurrentPage() {
        const currentPath = window.location.pathname.split('/').pop() || 'index.html';
        const navLinks = document.querySelectorAll('.nav-links a');
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPath) {
                link.classList.add('active');
            } else if (currentPath === '' && href === 'index.html') {
                link.classList.add('active');
            }
        });
    }
    
    // ========== 10. INITIALIZE ALL ==========
    function init() {
        highlightCurrentPage();
        initMobileMenu();
        initSmoothScroll();
        updateCopyrightYear();
        enhanceContactForm();
        initCounters();
        initBackToTop();
        initScrollReveal();
        initNewsletterDummy();
        
        // Additional: make stat cards interactive on home/challenges
        console.log('Harbor Housing website scripts loaded successfully');
    }
    
    // Run after DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();