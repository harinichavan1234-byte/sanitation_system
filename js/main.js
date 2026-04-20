// Generate animated background circles
function createBackgroundCircles() {
    const bgContainer = document.getElementById('bgAnimation');
    if (!bgContainer) return;
    
    for (let i = 0; i < 20; i++) {
        const circle = document.createElement('div');
        circle.classList.add('circle');
        const size = Math.random() * 250 + 50;
        circle.style.width = size + 'px';
        circle.style.height = size + 'px';
        circle.style.left = Math.random() * 100 + '%';
        circle.style.top = Math.random() * 100 + '%';
        circle.style.animationDelay = Math.random() * 10 + 's';
        circle.style.animationDuration = Math.random() * 20 + 15 + 's';
        bgContainer.appendChild(circle);
    }
}

// Scroll to top button
window.addEventListener('scroll', function() {
    const scrollBtn = document.getElementById('scrollTop');
    if (scrollBtn) {
        if (window.scrollY > 300) scrollBtn.classList.add('show');
        else scrollBtn.classList.remove('show');
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    createBackgroundCircles();
});