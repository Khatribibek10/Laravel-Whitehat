/* Animation Scripts for WhiteHat Website */

/* === Scroll Reveal with Intersection Observer === */
document.addEventListener('DOMContentLoaded', function() {
    var revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
    
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });
        
        revealElements.forEach(function(el) {
            observer.observe(el);
        });
    } else {
        revealElements.forEach(function(el) {
            el.classList.add('active');
        });
    }
});

/* === Stagger Children Reveal === */
document.addEventListener('DOMContentLoaded', function() {
    var staggerContainers = document.querySelectorAll('.stagger-children');
    
    if ('IntersectionObserver' in window && staggerContainers.length > 0) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        
        staggerContainers.forEach(function(el) {
            observer.observe(el);
        });
    } else {
        staggerContainers.forEach(function(el) {
            el.classList.add('active');
        });
    }
});

/* === Text Slide Up === */
document.addEventListener('DOMContentLoaded', function() {
    var textElements = document.querySelectorAll('.text-slide-up');
    
    if ('IntersectionObserver' in window && textElements.length > 0) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        
        textElements.forEach(function(el) {
            observer.observe(el);
        });
    } else {
        textElements.forEach(function(el) {
            el.classList.add('active');
        });
    }
});

/* === Image Fade-in on Load === */
document.addEventListener('DOMContentLoaded', function() {
    var images = document.querySelectorAll('.img-fade-in');
    
    images.forEach(function(img) {
        if (img.complete) {
            img.classList.add('loaded');
        } else {
            img.addEventListener('load', function() {
                img.classList.add('loaded');
            });
            img.addEventListener('error', function() {
                img.classList.add('loaded');
            });
        }
    });
});

/* === Smooth Scroll for Anchor Links === */
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            var targetId = this.getAttribute('href');
            if (targetId !== '#') {
                var targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
});

/* === Counter Animation for Stats === */
document.addEventListener('DOMContentLoaded', function() {
    var counters = document.querySelectorAll('.stats-bw__number.counter');
    if (counters.length === 0) return;
    
    var countersAnimated = false;
    
    function animateCounter(element) {
        var target = parseInt(element.textContent) || 0;
        if (target === 0) return;
        
        var duration = 1800;
        var startTime = performance.now();
        
        function updateCounter(currentTime) {
            var elapsed = currentTime - startTime;
            var progress = Math.min(elapsed / duration, 1);
            var easeOut = 1 - Math.pow(1 - progress, 3);
            var currentValue = Math.floor(easeOut * target);
            
            element.textContent = currentValue;
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        }
        
        requestAnimationFrame(updateCounter);
    }
    
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting && !countersAnimated) {
                    countersAnimated = true;
                    counters.forEach(function(counter) {
                        animateCounter(counter);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        
        observer.observe(counters[0]);
    }
});
