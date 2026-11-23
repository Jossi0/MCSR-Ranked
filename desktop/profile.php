<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCSR Ranked | Profile</title>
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
                <a class="desktop-nav-item" href="live.php">Live</a>
                <a class="desktop-nav-item" href="community.php">Community</a>
                <a class="desktop-nav-item active" href="profile.php">Profile</a>
            </nav>

            <button class="desktop-search" type="button" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="6.5"></circle>
                    <path d="m16 16 5 5"></path>
                </svg>
            </button>
        </header>

        <main class="profile-page desktop-profile-page">
            <header class="profile-heading">
                <div class="header-copy">
                    <h1>Profile</h1>
                    <p>Your ranked stats and recent matches.</p>
                </div>
            </header>

            <section class="profile-identity" aria-label="Player profile">
                <div class="profile-avatar">
                    <img src="../Images/profile/profile.webp" alt="Jossiio profile picture" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="profile-avatar-fallback" aria-hidden="true" style="display:none;">J</span>
                </div>
                <div class="profile-player-copy">
                    <div class="profile-player-name">jossiio <span class="online-status" aria-label="Online"></span></div>
                    <div class="profile-player-handle">@jossiio</div>
                    <div class="profile-member-since">Member since 2026</div>
                </div>
                <img class="profile-region" src="../Images/Flag/Norway.svg" alt="Flag of Norway" title="Norway">
            </section>

            <section class="rank-card profile-rank-card" aria-label="Current rank">
                <div class="rank-card-topline">
                    <span class="rank-title">Current rank</span>
                    <span class="rank-percent">Top 36%</span>
                </div>
                <div class="rank-card-main">
                    <div class="rank-emblem" aria-label="Silver II rank">
                        <img src="../Images/ranks/iron.png" alt="">
                        <span aria-hidden="true">II</span>
                    </div>
                    <div class="rank-card-copy">
                        <div class="rank-name">Silver II</div>
                        <div class="rank-elo">1,234 <span>Elo</span></div>
                    </div>
                    <span class="rank-season">SEASON 4</span>
                </div>
                <div class="rank-progress-label"><span>Progress to Silver I</span><span>58%</span></div>
                <div class="rank-progress" role="progressbar" aria-label="Progress to Silver I" aria-valuemin="0" aria-valuemax="100" aria-valuenow="58"><div></div></div>
                <div class="rank-next">66 Elo to Silver I</div>
            </section>

            <section class="profile-stats" aria-label="Season statistics">
                <div class="profile-stat"><span class="profile-stat-label">Matches</span><strong>128</strong><span class="profile-stat-note">this season</span></div>
                <div class="profile-stat"><span class="profile-stat-label">Win rate</span><strong>62<span class="stat-unit">%</span></strong><span class="profile-stat-note">79 wins</span></div>
                <div class="profile-stat"><span class="profile-stat-label">Best streak</span><strong>8</strong><span class="profile-stat-note">wins in a row</span></div>
                <div class="profile-stat"><span class="profile-stat-label">Peak Elo</span><strong>1,308</strong><span class="profile-stat-note">Silver I</span></div>
            </section>

            <section class="match-history" aria-labelledby="match-history-title">
                <div class="profile-section-heading">
                    <h2 id="match-history-title">Recent matches</h2>
                </div>
                <div class="match-row">
                    <span class="match-result match-win">W</span>
                    <div class="match-details"><strong>Ranked match</strong><span>Today, 14:32 · 12:48</span></div>
                    <div class="match-rating"><strong>+18</strong><span>1,234 Elo</span></div>
                </div>
                <div class="match-row">
                    <span class="match-result match-loss">L</span>
                    <div class="match-details"><strong>Ranked match</strong><span>Today, 13:57 · 15:06</span></div>
                    <div class="match-rating match-rating-loss"><strong>-12</strong><span>1,216 Elo</span></div>
                </div>
                <div class="match-row">
                    <span class="match-result match-win">W</span>
                    <div class="match-details"><strong>Ranked match</strong><span>Yesterday, 20:11 · 11:39</span></div>
                    <div class="match-rating"><strong>+21</strong><span>1,228 Elo</span></div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
