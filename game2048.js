(function () {
    const boardEl = document.getElementById('board2048');
    const scoreEl = document.getElementById('hud-score');
    const highEl = document.getElementById('hud-high');
    const tileEl = document.getElementById('hud-tile');
    const msgEl = document.getElementById('play-msg');
    const btnStart = document.getElementById('btn-start');
    const btnRestart = document.getElementById('btn-restart');

    const SIZE = 4;
    const colors = {
        2: '#3a141c', 4: '#4a1420', 8: '#ff7a59', 16: '#ff6a4d',
        32: '#ff4d6d', 64: '#e0335a', 128: '#a78bfa', 256: '#8b5cf6',
        512: '#60a5fa', 1024: '#3b82f6', 2048: '#fbbf24',
    };

    let grid, score, high, running;

    function emptyGrid() {
        return Array.from({ length: SIZE }, () => Array(SIZE).fill(0));
    }

    function addRandomTile() {
        const empties = [];
        for (let r = 0; r < SIZE; r++) for (let c = 0; c < SIZE; c++) if (grid[r][c] === 0) empties.push([r, c]);
        if (!empties.length) return;
        const [r, c] = empties[Math.floor(Math.random() * empties.length)];
        grid[r][c] = Math.random() < 0.9 ? 2 : 4;
    }

    function render() {
        boardEl.innerHTML = '';
        let maxTile = 2;
        for (let r = 0; r < SIZE; r++) {
            for (let c = 0; c < SIZE; c++) {
                const v = grid[r][c];
                if (v > maxTile) maxTile = v;
                const cellDiv = document.createElement('div');
                cellDiv.style.cssText = `
                    display:flex;align-items:center;justify-content:center;
                    border-radius:10px;font-family:'Space Grotesk',sans-serif;font-weight:700;
                    font-size:${v >= 1024 ? 20 : 26}px;
                    background:${v ? (colors[v] || '#fbbf24') : 'rgba(255,255,255,0.04)'};
                    color:${v >= 8 ? '#fff' : '#f7ece9'};
                    transition: background .15s;
                `;
                cellDiv.textContent = v || '';
                boardEl.appendChild(cellDiv);
            }
        }
        scoreEl.textContent = score;
        tileEl.textContent = maxTile;
    }

    function slideRowLeft(row) {
        let arr = row.filter((v) => v !== 0);
        for (let i = 0; i < arr.length - 1; i++) {
            if (arr[i] === arr[i + 1]) {
                arr[i] *= 2;
                score += arr[i];
                arr.splice(i + 1, 1);
            }
        }
        while (arr.length < SIZE) arr.push(0);
        return arr;
    }

    function rotate(g) {
        const ng = emptyGrid();
        for (let r = 0; r < SIZE; r++) for (let c = 0; c < SIZE; c++) ng[c][SIZE - 1 - r] = g[r][c];
        return ng;
    }

    function move(direction) {
        if (!running) return;
        let g = grid;
        let rotations = { left: 0, up: 1, right: 2, down: 3 }[direction];
        for (let i = 0; i < rotations; i++) g = rotate(g);

        const before = JSON.stringify(g);
        g = g.map(slideRowLeft);
        const changed = before !== JSON.stringify(g);

        for (let i = 0; i < (4 - rotations) % 4; i++) g = rotate(g);
        grid = g;

        if (changed) {
            addRandomTile();
            render();
            if (score > high) { high = score; highEl.textContent = high; }
            if (isGameOver()) endGame();
        }
    }

    function isGameOver() {
        for (let r = 0; r < SIZE; r++) {
            for (let c = 0; c < SIZE; c++) {
                if (grid[r][c] === 0) return false;
                if (c < SIZE - 1 && grid[r][c] === grid[r][c + 1]) return false;
                if (r < SIZE - 1 && grid[r][c] === grid[r + 1][c]) return false;
            }
        }
        return true;
    }

    function endGame() {
        running = false;
        msgEl.textContent = `Papan penuh! Skor akhir: ${score}. Tekan Mulai untuk main lagi.`;
        window.GameProgress.submit(score);
    }

    function reset() {
        grid = emptyGrid();
        score = 0;
        high = parseInt(highEl.textContent, 10) || 0;
        addRandomTile();
        addRandomTile();
        render();
    }

    document.addEventListener('keydown', (e) => {
        const map = {
            ArrowLeft: 'left', a: 'left', A: 'left',
            ArrowRight: 'right', d: 'right', D: 'right',
            ArrowUp: 'up', w: 'up', W: 'up',
            ArrowDown: 'down', s: 'down', S: 'down',
        };
        if (map[e.key]) { e.preventDefault(); move(map[e.key]); }
    });

    // basic touch swipe support
    let touchStartX = 0, touchStartY = 0;
    boardEl.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
    });
    boardEl.addEventListener('touchend', (e) => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.max(Math.abs(dx), Math.abs(dy)) < 24) return;
        if (Math.abs(dx) > Math.abs(dy)) move(dx > 0 ? 'right' : 'left');
        else move(dy > 0 ? 'down' : 'up');
    });

    btnStart.addEventListener('click', () => {
        if (running) return;
        running = true;
        msgEl.textContent = 'Geser ubin dengan panah/WASD atau swipe di layar sentuh.';
        window.GameProgress.startSession();
    });

    btnRestart.addEventListener('click', () => {
        running = false;
        reset();
        msgEl.textContent = 'Tekan Mulai untuk main.';
    });

    reset();
})();
