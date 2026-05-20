/* Animation Scripts for WhiteHat Website */

/* Intersection Observer for Scroll Reveals */
document.addEventListener('DOMContentLoaded', function() {
    const revealElements = document.querySelectorAll('.reveal');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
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

/* Text Slide Up with Intersection Observer */
document.addEventListener('DOMContentLoaded', function() {
    const textElements = document.querySelectorAll('.text-slide-up');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.2
        });
        
        textElements.forEach(function(el) {
            observer.observe(el);
        });
    } else {
        textElements.forEach(function(el) {
            el.classList.add('active');
        });
    }
});

/* Smooth Scroll for Anchor Links */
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

/* Counter Animation for Stats */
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
        }, {
            threshold: 0.3
        });
        
        observer.observe(counters[0]);
    }
});
