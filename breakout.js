(function () {
    const canvas = document.getElementById('game-canvas');
    const ctx = canvas.getContext('2d');
    const scoreEl = document.getElementById('hud-score');
    const highEl = document.getElementById('hud-high');
    const livesEl = document.getElementById('hud-lives');
    const msgEl = document.getElementById('play-msg');
    const btnStart = document.getElementById('btn-start');
    const btnRestart = document.getElementById('btn-restart');

    const W = canvas.width, H = canvas.height;
    const paddleW = 90, paddleH = 12;
    const ballR = 7;
    const rows = 5, cols = 8;
    const brickW = 52, brickH = 18, brickGap = 6, brickTop = 40, brickLeft = (W - (cols * (brickW + brickGap) - brickGap)) / 2;
    const brickColors = ['#ff4d6d', '#ff7a59', '#fbbf24', '#4ade80', '#60a5fa'];

    let paddleX, ballX, ballY, ballVX, ballVY, bricks, score, high, lives, running, rafId;

    function buildBricks() {
        const arr = [];
        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                arr.push({ x: brickLeft + c * (brickW + brickGap), y: brickTop + r * (brickH + brickGap), alive: true, color: brickColors[r % brickColors.length] });
            }
        }
        return arr;
    }

    function reset() {
        paddleX = W / 2 - paddleW / 2;
        ballX = W / 2; ballY = H - 40;
        ballVX = 3.2; ballVY = -3.6;
        bricks = buildBricks();
        score = 0;
        lives = 3;
        high = parseInt(highEl.textContent, 10) || 0;
        scoreEl.textContent = 0;
        livesEl.textContent = lives;
        draw();
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);
        ctx.fillStyle = '#140508';
        ctx.fillRect(0, 0, W, H);

        bricks.forEach((b) => {
            if (!b.alive) return;
            ctx.fillStyle = b.color;
            ctx.shadowColor = b.color;
            ctx.shadowBlur = 6;
            ctx.fillRect(b.x, b.y, brickW, brickH);
            ctx.shadowBlur = 0;
        });

        ctx.fillStyle = '#ffb199';
        ctx.shadowColor = '#ff7a59';
        ctx.shadowBlur = 8;
        ctx.fillRect(paddleX, H - 22, paddleW, paddleH);
        ctx.shadowBlur = 0;

        ctx.beginPath();
        ctx.arc(ballX, ballY, ballR, 0, Math.PI * 2);
        ctx.fillStyle = '#ffffff';
        ctx.shadowColor = '#ffffff';
        ctx.shadowBlur = 10;
        ctx.fill();
        ctx.shadowBlur = 0;
    }

    function loop() {
        if (!running) return;
        ballX += ballVX;
        ballY += ballVY;

        if (ballX - ballR < 0 || ballX + ballR > W) ballVX *= -1;
        if (ballY - ballR < 0) ballVY *= -1;

        // paddle collision
        if (ballY + ballR >= H - 22 && ballY + ballR <= H - 10 && ballX >= paddleX && ballX <= paddleX + paddleW) {
            const hitPos = (ballX - (paddleX + paddleW / 2)) / (paddleW / 2);
            ballVX = hitPos * 4.5;
            ballVY = -Math.abs(ballVY);
        }

        // brick collision
        for (const b of bricks) {
            if (!b.alive) continue;
            if (ballX + ballR > b.x && ballX - ballR < b.x + brickW && ballY + ballR > b.y && ballY - ballR < b.y + brickH) {
                b.alive = false;
                ballVY *= -1;
                score += 10;
                scoreEl.textContent = score;
                if (score > high) { high = score; highEl.textContent = high; }
                break;
            }
        }

        // lose ball
        if (ballY - ballR > H) {
            lives--;
            livesEl.textContent = lives;
            if (lives <= 0) {
                endGame(false);
                return;
            }
            ballX = W / 2; ballY = H - 40;
            ballVX = 3.2; ballVY = -3.6;
        }

        // win
        if (bricks.every((b) => !b.alive)) {
            endGame(true);
            return;
        }

        draw();
        rafId = requestAnimationFrame(loop);
    }

    function endGame(won) {
        running = false;
        cancelAnimationFrame(rafId);
        msgEl.textContent = won
            ? `Semua balok hancur! Skor: ${score}. Tekan Mulai untuk main lagi.`
            : `Game over! Skor akhir: ${score}. Tekan Mulai untuk coba lagi.`;
        window.GameProgress.submit(score);
    }

    function movePaddleTo(clientX) {
        const rect = canvas.getBoundingClientRect();
        const scale = W / rect.width;
        const x = (clientX - rect.left) * scale - paddleW / 2;
        paddleX = Math.max(0, Math.min(W - paddleW, x));
    }

    canvas.addEventListener('mousemove', (e) => { if (running) movePaddleTo(e.clientX); });
    canvas.addEventListener('touchmove', (e) => { if (running) { movePaddleTo(e.touches[0].clientX); e.preventDefault(); } }, { passive: false });

    document.addEventListener('keydown', (e) => {
        if (!running) return;
        if (e.key === 'ArrowLeft') paddleX = Math.max(0, paddleX - 24);
        if (e.key === 'ArrowRight') paddleX = Math.min(W - paddleW, paddleX + 24);
    });

    btnStart.addEventListener('click', () => {
        if (running) return;
        running = true;
        msgEl.textContent = 'Pantulkan bola dan hancurkan semua balok!';
        window.GameProgress.startSession();
        rafId = requestAnimationFrame(loop);
    });

    btnRestart.addEventListener('click', () => {
        running = false;
        cancelAnimationFrame(rafId);
        reset();
        msgEl.textContent = 'Tekan Mulai untuk main.';
    });

    reset();
})();
