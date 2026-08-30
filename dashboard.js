// Small shared interactions for the dashboard shell.

// Animate any element with data-count-to from 0 to target value.
document.querySelectorAll('[data-count-to]').forEach((el) => {
    const target = parseFloat(el.dataset.countTo);
    const suffix = el.dataset.suffix || '';
    const decimals = el.dataset.decimals ? parseInt(el.dataset.decimals, 10) : 0;
    const duration = 900;
    const start = performance.now();

    function tick(now) {
        const p = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - p, 3);
        const value = target * eased;
        el.textContent = value.toFixed(decimals) + suffix;
        if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
});

// Simple client-side filter for the search bar (matches game/card titles on the page).
const searchInput = document.querySelector('.search input');
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('[data-search-name]').forEach((card) => {
            const name = card.dataset.searchName.toLowerCase();
            card.style.display = !q || name.includes(q) ? '' : 'none';
        });
    });
}

// Subtle tilt on mini cards following pointer position.
document.querySelectorAll('.game-card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        card.style.transform = `translateY(-6px) rotateX(${(-y * 8).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg)`;
    });
    card.addEventListener('mouseleave', () => {
        card.style.transform = '';
    });
});
