(function () {
    const gridEl = document.getElementById('memory-grid');
    const scoreEl = document.getElementById('hud-score');
    const highEl = document.getElementById('hud-high');
    const movesEl = document.getElementById('hud-moves');
    const msgEl = document.getElementById('play-msg');
    const btnStart = document.getElementById('btn-start');
    const btnRestart = document.getElementById('btn-restart');

    const symbols = ['🎮', '🕹️', '👾', '🏆', '⚡', '💎', '🚀', '🔥'];

    let cards, flipped, matchedCount, moves, score, high, locked, running;

    function buildDeck() {
        const deck = [...symbols, ...symbols]
            .map((s, i) => ({ id: i, symbol: s, flipped: false, matched: false }));
        for (let i = deck.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [deck[i], deck[j]] = [deck[j], deck[i]];
        }
        return deck;
    }

    function render() {
        gridEl.innerHTML = '';
        cards.forEach((card) => {
            const el = document.createElement('div');
            const shown = card.flipped || card.matched;
            el.style.cssText = `
                height:90px; border-radius:12px; display:flex; align-items:center; justify-content:center;
                font-size:32px; cursor:pointer; user-select:none;
                background:${shown ? (card.matched ? 'rgba(74,222,128,0.18)' : '#4a1420') : 'rgba(255,255,255,0.05)'};
                border: 1px solid ${card.matched ? '#4ade80' : 'var(--border, rgba(255,255,255,0.08))'};
                transition: transform .25s, background .2s;
                transform: ${shown ? 'rotateY(0deg)' : 'rotateY(0deg)'};
            `;
            el.textContent = shown ? card.symbol : '❔';
            el.addEventListener('click', () => flipCard(card.id));
            gridEl.appendChild(el);
        });
        movesEl.textContent = moves;
        scoreEl.textContent = score;
    }

    function flipCard(id) {
        if (!running || locked) return;
        const card = cards.find((c) => c.id === id);
        if (!card || card.flipped || card.matched) return;

        card.flipped = true;
        flipped.push(card);
        render();

        if (flipped.length === 2) {
            moves++;
            locked = true;
            const [a, b] = flipped;
            if (a.symbol === b.symbol) {
                a.matched = true;
                b.matched = true;
                matchedCount += 2;
                score += 50;
                if (score > high) { high = score; highEl.textContent = high; }
                flipped = [];
                locked = false;
                render();
                if (matchedCount === cards.length) endGame(true);
            } else {
                setTimeout(() => {
                    a.flipped = false;
                    b.flipped = false;
                    flipped = [];
                    locked = false;
                    render();
                }, 700);
            }
        }
    }

    function endGame(won) {
        running = false;
        msgEl.textContent = won
            ? `Selesai dalam ${moves} langkah! Skor: ${score}. Tekan Mulai untuk main lagi.`
            : 'Permainan dihentikan.';
        window.GameProgress.submit(score);
    }

    function reset() {
        cards = buildDeck();
        flipped = [];
        matchedCount = 0;
        moves = 0;
        score = 0;
        locked = false;
        high = parseInt(highEl.textContent, 10) || 0;
        render();
    }

    btnStart.addEventListener('click', () => {
        if (running) return;
        running = true;
        msgEl.textContent = 'Klik kartu untuk membuka. Cocokkan sepasang simbol yang sama!';
        window.GameProgress.startSession();
    });

    btnRestart.addEventListener('click', () => {
        running = false;
        reset();
        msgEl.textContent = 'Tekan Mulai untuk main.';
    });

    reset();
})();
