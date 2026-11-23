<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCSR Ranked | Desktop</title>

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
                <a class="desktop-nav-item active" href="index.php">Home</a>
                <a class="desktop-nav-item" href="leaderboard.php">Leaderboard</a>
                <a class="desktop-nav-item" href="live.php">Live</a>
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

        <main class="desktop-main">
            <section class="desktop-hero">
                <div class="desktop-hero-inner">
                    <div class="desktop-hero-actions">
                        <div class="minecraft-badge">
                            <span>MINECRAFT</span>
                            <span>SPEEDRUNNING</span>
                        </div>

                        <button class="login-btn" type="button">
                            <span class="login-icon">♟</span>
                            LOGIN
                        </button>
                    </div>

                    <h1>Welcome to MCSR Ranked</h1>
                </div>
            </section>

            <section class="desktop-content">
                <div class="desktop-leaderboard">
                    <div class="section-header">
                        <span>Top Players</span>
                        <a href="../leaderboard.php">View All</a>
                    </div>

                    <div class="table-header">
                        <span>#</span>
                        <span>Player</span>
                        <span>Elo</span>
                    </div>

                    <div class="player highlighted">
                        <span class="position">1</span>
                        <div class="player-name">
                            <img class="flag" src="../Images/Flag/UK.svg" alt="UK flag">
                            <span>edcr</span>
                        </div>
                        <span class="elo">2349</span>
                    </div>

                    <div class="player">
                        <span class="position">2</span>
                        <div class="player-name">
                            <img class="flag" src="../Images/Flag/Hong Kong.svg" alt="Hong Kong flag">
                            <span>hackingnoises</span>
                        </div>
                        <span class="elo">2208</span>
                    </div>

                    <div class="player">
                        <span class="position">3</span>
                        <div class="player-name">
                            <span class="flag flag-empty" aria-hidden="true"></span>
                            <span>lowk3y_</span>
                        </div>
                        <span class="elo">2147</span>
                    </div>

                    <div class="player">
                        <span class="position">4</span>
                        <div class="player-name">
                            <img class="flag" src="../Images/Flag/Australia.svg" alt="Australian flag">
                            <span>BlazeMind</span>
                        </div>
                        <span class="elo">2138</span>
                    </div>

                    <div class="player">
                        <span class="position">5</span>
                        <div class="player-name">
                            <img class="flag" src="../Images/Flag/USA.svg" alt="USA flag">
                            <span>Infume</span>
                        </div>
                        <span class="elo">2108</span>
                    </div>

                    <div class="player">
                        <span class="position">6</span>
                        <div class="player-name">
                            <img class="flag" src="../Images/Flag/USA.svg" alt="USA flag">
                            <span>Feinberg</span>
                        </div>
                        <span class="elo">2075</span>
                    </div>

                    <div class="player">
                        <span class="position">7</span>
                        <div class="player-name">
                            <img class="flag" src="../Images/Flag/Turkey.svg" alt="Turkish flag">
                            <span>Anocboyy</span>
                        </div>
                        <span class="elo">2064</span>
                    </div>

                    <div class="leaderboard-footer">
                        <span>?</span>
                        Climb the leaderboard and prove you're the best.
                    </div>
                </div>

                <aside class="desktop-rank-card">
                    <div class="rank-title">Your Rank</div>

                    <div class="avatar">
                        <img src="../Images/profile/profile.webp" alt="Your profile picture" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="avatar-face" style="display:none;">
                            <div class="eye left"></div>
                            <div class="eye right"></div>
                            <div class="mouth"></div>
                        </div>
                    </div>

                    <div class="rank-name">
                        <img class="rank-tier-icon" src="../Images/ranks/iron.png" alt="Silver rank">
                        Silver II
                    </div>

                    <div class="rank-elo">1,234 <span>Elo</span></div>

                    <div class="rank-progress"><div></div></div>
                    <div class="rank-percent">Top 45%</div>
                </aside>
            </section>

            <section class="desktop-description">
                <p>
                    MCSR Ranked is the best place to learn and play Minecraft speedrunning.
                    Practice with friends, compete for elo, and climb the ranks —
                    <span>First to beat the game wins.</span>
                </p>
            </section>
        </main>
    </div>
</body>
</html>
