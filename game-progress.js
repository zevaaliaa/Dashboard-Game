// Shared across all game pages. Requires window.GAME_SLUG to be set before this loads.
(function () {
    let sessionStart = null;

    window.GameProgress = {
        startSession() {
            sessionStart = performance.now();
        },
        // Call when a game round ends. Sends score + elapsed seconds since startSession().
        async submit(score) {
            const elapsed = sessionStart ? Math.max(1, Math.round((performance.now() - sessionStart) / 1000)) : 1;
            sessionStart = null;
            try {
                const res = await fetch((window.BASE_URL || '') + '/api/save_progress.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ slug: window.GAME_SLUG, score, seconds: elapsed }),
                });
                return await res.json();
            } catch (err) {
                console.error('Gagal menyimpan progress:', err);
                return { ok: false };
            }
        },
    };
})();
