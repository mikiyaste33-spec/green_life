document.addEventListener('DOMContentLoaded', () => {
    // 1. LOADER LOGIC
    const loader = document.getElementById('loader');
    setTimeout(() => {
        loader.classList.add('loader-hidden');
    }, 2500);

    // 2. CURSOR GLOW TRAIL
    const glow = document.getElementById('cursorGlow');
    window.addEventListener('mousemove', (e) => {
        window.requestAnimationFrame(() => {
            glow.style.left = e.clientX + 'px';
            glow.style.top = e.clientY + 'px';
        });
    });

    // 3. 3D TILT EFFECT FOR CARDS
    const cards = document.querySelectorAll('.glass-card');
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - (rect.left + rect.width / 2)) / (rect.width / 2);
            const y = (e.clientY - (rect.top + rect.height / 2)) / (rect.height / 2);
            card.style.transform = `perspective(1000px) rotateX(${y * -8}deg) rotateY(${x * 8}deg) scale3d(1.02, 1.02, 1.02)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
        });
    });

    // 4. THEME TOGGLE
    const themeBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    themeBtn.addEventListener('click', () => {
        document.body.classList.toggle('light-mode');
        themeIcon.innerText = document.body.classList.contains('light-mode') ? '☀️' : '🌙';
    });

    // 5. SCROLL TO TOP
    const scrollBtn = document.getElementById('scrollTopBtn');
    window.onscroll = () => {
        scrollBtn.style.display = (window.scrollY > 500) ? 'flex' : 'none';
    };
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
