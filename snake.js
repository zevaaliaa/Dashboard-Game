(function () {
    const canvas = document.getElementById('game-canvas');
    const ctx = canvas.getContext('2d');
    const cell = 20;
    const cols = canvas.width / cell;
    const rows = canvas.height / cell;

    const scoreEl = document.getElementById('hud-score');
    const highEl = document.getElementById('hud-high');
    const speedEl = document.getElementById('hud-speed');
    const msgEl = document.getElementById('play-msg');
    const btnStart = document.getElementById('btn-start');
    const btnRestart = document.getElementById('btn-restart');

    let snake, dir, nextDir, food, score, high, speedMs, loopId, running;

    function reset() {
        snake = [{ x: 8, y: 12 }, { x: 7, y: 12 }, { x: 6, y: 12 }];
        dir = { x: 1, y: 0 };
        nextDir = dir;
        score = 0;
        speedMs = 130;
        placeFood();
        draw();
        scoreEl.textContent = '0';
        speedEl.textContent = '1x';
        high = parseInt(highEl.textContent, 10) || 0;
    }

    function placeFood() {
        do {
            food = { x: Math.floor(Math.random() * cols), y: Math.floor(Math.random() * rows) };
        } while (snake.some((s) => s.x === food.x && s.y === food.y));
    }

    function draw() {
        ctx.fillStyle = '#140508';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // food glow
        ctx.shadowColor = '#4ade80';
        ctx.shadowBlur = 14;
        ctx.fillStyle = '#4ade80';
        ctx.fillRect(food.x * cell + 3, food.y * cell + 3, cell - 6, cell - 6);
        ctx.shadowBlur = 0;

        snake.forEach((seg, i) => {
            const t = i / snake.length;
            ctx.fillStyle = i === 0 ? '#ffb199' : `rgba(255,122,89,${1 - t * 0.6})`;
            ctx.shadowColor = '#ff7a59';
            ctx.shadowBlur = i === 0 ? 10 : 0;
            ctx.fillRect(seg.x * cell + 1, seg.y * cell + 1, cell - 2, cell - 2);
            ctx.shadowBlur = 0;
        });
    }

    function step() {
        dir = nextDir;
        const head = { x: snake[0].x + dir.x, y: snake[0].y + dir.y };

        if (head.x < 0 || head.x >= cols || head.y < 0 || head.y >= rows || snake.some((s) => s.x === head.x && s.y === head.y)) {
            gameOver();
            return;
        }

        snake.unshift(head);

        if (head.x === food.x && head.y === food.y) {
            score += 10;
            scoreEl.textContent = score;
            if (score % 50 === 0 && speedMs > 60) {
                speedMs -= 10;
                speedEl.textContent = (130 / speedMs).toFixed(1) + 'x';
                restartLoop();
            }
            placeFood();
        } else {
            snake.pop();
        }

        draw();
    }

    function restartLoop() {
        clearInterval(loopId);
        loopId = setInterval(step, speedMs);
    }

    function gameOver() {
        running = false;
        clearInterval(loopId);
        if (score > high) {
            high = score;
            highEl.textContent = high;
        }
        msgEl.textContent = `Game over! Skor kamu: ${score}. Tekan Mulai untuk main lagi.`;
        window.GameProgress.submit(score);
    }

    document.addEventListener('keydown', (e) => {
        const map = {
            ArrowUp: { x: 0, y: -1 }, w: { x: 0, y: -1 }, W: { x: 0, y: -1 },
            ArrowDown: { x: 0, y: 1 }, s: { x: 0, y: 1 }, S: { x: 0, y: 1 },
            ArrowLeft: { x: -1, y: 0 }, a: { x: -1, y: 0 }, A: { x: -1, y: 0 },
            ArrowRight: { x: 1, y: 0 }, d: { x: 1, y: 0 }, D: { x: 1, y: 0 },
        };
        const nd = map[e.key];
        if (!nd) return;
        e.preventDefault();
        if (nd.x === -dir.x && nd.y === -dir.y) return; // no 180 turns
        nextDir = nd;
    });

    btnStart.addEventListener('click', () => {
        if (running) return;
        running = true;
        msgEl.textContent = 'Semangat! Jangan tabrak dinding atau badan sendiri.';
        window.GameProgress.startSession();
        restartLoop();
    });

    btnRestart.addEventListener('click', () => {
        clearInterval(loopId);
        running = false;
        reset();
        msgEl.textContent = 'Tekan Mulai untuk main.';
    });

    reset();
})();
