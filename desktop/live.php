<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCSR Ranked | Live</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="desktop.css">
</head>
<body class="desktop-body">
    <div class="desktop-shell">
        <header class="desktop-topbar">
            <a class="desktop-brand" href="index.php" aria-label="MCSR Ranked home">
                <span>RANK</span>
                <span>ED</span>
            </a>

            <nav class="desktop-nav" aria-label="Main desktop navigation">
                <a class="desktop-nav-item" href="index.php">Home</a>
                <a class="desktop-nav-item" href="leaderboard.php">Leaderboard</a>
                <a class="desktop-nav-item active" href="live.php">Live</a>
                <a class="desktop-nav-item" href="community.php">Community</a>
                <a class="desktop-nav-item" href="profile.php">Profile</a>
            </nav>

            <button class="desktop-search" type="button" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="6.5"></circle>
                    <path d="m16 16 5 5"></path>
                </svg>
            </button>
        </header>

        <main class="desktop-page">
            <header class="desktop-page-header">
                <div>
                    <h1>Live</h1>
                    <p>Watch active speedrun races and results.</p>
                </div>
                <div class="desktop-page-badge">Streaming now</div>
            </header>

            <section class="desktop-grid">
                <div class="desktop-live-card">
                    <h2>Current matches</h2>
                    <div class="desktop-live-list">
                        <div class="desktop-live-item">
                            <div>
                                <strong>Dragon Rush</strong><br>
                                <span>edcr vs Infume</span>
                            </div>
                            <span class="status">LIVE</span>
                        </div>
                        <div class="desktop-live-item">
                            <div>
                                <strong>Nether Rush</strong><br>
                                <span>hackingnoises vs BlazeMind</span>
                            </div>
                            <span class="status">LIVE</span>
                        </div>
                        <div class="desktop-live-item">
                            <div>
                                <strong>Any% Seed</strong><br>
                                <span>lowk3y_ vs Anocboyy</span>
                            </div>
                            <span class="status">Queued</span>
                        </div>
                    </div>
                </div>

                <aside class="desktop-side-panel">
                    <h2>Live summary</h2>
                    <p>3 active rooms</p>
                    <p>12 players online</p>
                    <p>2 tournaments today</p>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>
