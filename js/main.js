// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Change navbar background on scroll
window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
        document.querySelector('.navbar').style.backgroundColor = '#004d00';
    } else {
        document.querySelector('.navbar').style.backgroundColor = '#006400';
    }
});

// Active link highlighting
const sections = document.querySelectorAll('section');
const navLinks = document.querySelectorAll('.nav-link');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (pageYOffset >= sectionTop - 60) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href').substring(1) === current) {
            link.classList.add('active');
        }
    });
});

// Initialize Swiper for hero slider if available
if (typeof Swiper !== 'undefined') {
    try {
        const mainSwiper = new Swiper('.main-swiper', {
            loop: true,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            effect: 'fade',
            fadeEffect: { crossFade: true }
        });
    } catch (e) {
        console.warn('Swiper init failed', e);
    }
}
// Testimonials swiper (uses same stub) 
try{
    if(typeof Swiper !== 'undefined'){
        var testi = new Swiper('.testi-swiper', { loop: true, autoplay: { delay: 4500, disableOnInteraction: false }, pagination: { el: '.testimonials .swiper-pagination', clickable: true }, navigation: { nextEl: '.testimonials .swiper-button-next', prevEl: '.testimonials .swiper-button-prev' } });
    }
}catch(e){ console.warn('Testimonials swiper failed', e); }


// Initialize AOS if available
if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 700, once: true, offset: 100 });
}

// Add scroll-to-top button
document.addEventListener('DOMContentLoaded', function() {
    // Create scroll-to-top button
    const scrollTopBtn = document.createElement('button');
    scrollTopBtn.id = 'scrollToTop';
    scrollTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollTopBtn.className = 'scroll-to-top-btn';
    scrollTopBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--gradient-green);
        color: white;
        border: none;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 9998;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-size: 18px;
    `;
    document.body.appendChild(scrollTopBtn);

    // Show/hide button based on scroll position
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollTopBtn.style.opacity = '1';
            scrollTopBtn.style.visibility = 'visible';
        } else {
            scrollTopBtn.style.opacity = '0';
            scrollTopBtn.style.visibility = 'hidden';
        }
    });

    // Scroll to top functionality
    scrollTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Hover effects
    scrollTopBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
        this.style.boxShadow = '0 6px 20px rgba(0,0,0,0.2)';
    });

    scrollTopBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    });

    // Create WhatsApp floating button
    const whatsappBtn = document.createElement('a');
    whatsappBtn.href = 'https://api.whatsapp.com/send?phone=%2B250789707089&context=AfeChxpBaIAIIxjI3H_6hoPOixt4v6l-iGffa_020vFqjz0-iGLc_3IVASaLcaYIuHBMqt9di1K7_4_9p1ececFLJZ7ap8TFGiiLJOjbCtza9IHp-jLMmd3dU4goEzGAyVSC1Hmf_DuHeTxif6jwhMyQgw&source=FB_Page&app=facebook&entry_point=page_cta&fbclid=IwY2xjawNunP5leHRuA2FlbQIxMABicmlkETFOV0Y0bW9vYlhHUlJHU21pAR6_NbZlTLVs_SK0yq2byoCEhFBRUwHqSXtrGWTkwq3CdKNgzCiqPiPA73jGsA_aem_YmDJOwCTylRF9EaK4VTqaw';
    whatsappBtn.target = '_blank';
    whatsappBtn.innerHTML = '<i class="fab fa-whatsapp"></i>';
    whatsappBtn.className = 'whatsapp-float-btn';
    whatsappBtn.style.cssText = `
        position: fixed;
        bottom: 90px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #25D366;
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    `;
    document.body.appendChild(whatsappBtn);

    // WhatsApp button hover effects
    whatsappBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
        this.style.boxShadow = '0 6px 20px rgba(0,0,0,0.2)';
    });

    whatsappBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    });
});

// Modern card animations
document.addEventListener('DOMContentLoaded', function() {
    // Add stagger animation to cards
    const cards = document.querySelectorAll('.program-card, .blog-card, .partner-card, .impact-card, .testi-card, .contact .card, .join-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Enhanced hover effects
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
            this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.15)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '';
        });
    });

    // Pulse animation for call-to-action buttons
    const ctaButtons = document.querySelectorAll('.btn-primary, .btn-volunteer, .btn-modern');
    ctaButtons.forEach(button => {
        button.classList.add('animate-pulse');
    });

    // Smooth reveal animation for sections
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Apply to all sections
    document.querySelectorAll('section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'all 0.8s ease';
        observer.observe(section);
    });

    // Floating animation for icons
    const icons = document.querySelectorAll('.program-card i, .contact .icon-circle i');
    icons.forEach(icon => {
        icon.style.animation = 'float 3s ease-in-out infinite';
    });
});

// Add floating keyframe animation
const style = document.createElement('style');
style.textContent = `
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }
        50% {
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.6);
        }
    }

    .pulse-glow {
        animation: pulse-glow 2s infinite;
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .slide-in-left {
        animation: slideInLeft 0.8s ease-out;
    }

    .slide-in-right {
        animation: slideInRight 0.8s ease-out;
    }
`;
document.head.appendChild(style);

// Enhanced animations for modern interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Add slide-in animations to cards
    const cards = document.querySelectorAll('.card, .vision-card, .program-card, .impact-card');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    if (index % 2 === 0) {
                        entry.target.classList.add('slide-in-left');
                    } else {
                        entry.target.classList.add('slide-in-right');
                    }
                    entry.target.style.opacity = '1';
                }, index * 100);
            }
        });
    }, observerOptions);

    cards.forEach(card => {
        card.style.opacity = '0';
        observer.observe(card);
    });

    // Add pulse glow to important buttons
    const importantButtons = document.querySelectorAll('.btn-volunteer, .btn-primary');
    importantButtons.forEach(button => {
        button.classList.add('pulse-glow');
    });

    // Enhanced hover effects for interactive elements
    const interactiveElements = document.querySelectorAll('.program-link, .objective-item, .social-link');
    interactiveElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02) translateY(-2px)';
        });

        element.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) translateY(0)';
        });
    });

    // Smooth scroll for program navigation
    document.querySelectorAll('.program-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Hamburger menu toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    if (navbarToggler && navbarCollapse) {
        // Ensure menu starts hidden on mobile
        navbarCollapse.classList.remove('show');

        navbarToggler.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            navbarCollapse.classList.toggle('show');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!navbarToggler.contains(event.target) && !navbarCollapse.contains(event.target)) {
                navbarCollapse.classList.remove('show');
            }
        });

        // Close menu when clicking on a nav link
        const navLinks = navbarCollapse.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navbarCollapse.classList.remove('show');
            });
        });

        // Prevent menu from closing when clicking inside the menu
        navbarCollapse.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
});