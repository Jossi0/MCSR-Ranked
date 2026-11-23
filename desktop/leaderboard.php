<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCSR Ranked | Leaderboard</title>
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
                <a class="desktop-nav-item active" href="leaderboard.php">Leaderboard</a>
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

        <main class="desktop-page">
            <header class="desktop-page-header">
                <div>
                    <h1>Leaderboards</h1>
                    <p>See how you rank against the best.</p>
                </div>
                <div class="desktop-page-badge">Global</div>
            </header>

            <section class="desktop-grid">
                <div class="desktop-panel">
                    <div class="desktop-panel-header">
                        <span>Top players</span>
                        <a href="leaderboard.php">View all</a>
                    </div>

                    <table class="desktop-table" aria-label="Leaderboard table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Player</th>
                                <th>Elo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="highlight">
                                <td>1</td>
                                <td>
                                    <div class="player-cell">
                                        <img class="flag" src="../Images/Flag/UK.svg" alt="UK flag">
                                        <span>edcr</span>
                                    </div>
                                </td>
                                <td>2349</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>
                                    <div class="player-cell">
                                        <img class="flag" src="../Images/Flag/Hong Kong.svg" alt="Hong Kong flag">
                                        <span>hackingnoises</span>
                                    </div>
                                </td>
                                <td>2208</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>
                                    <div class="player-cell">
                                        <span class="flag" aria-hidden="true" style="display:block;background:rgba(255,255,255,0.06);"></span>
                                        <span>lowk3y_</span>
                                    </div>
                                </td>
                                <td>2147</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>
                                    <div class="player-cell">
                                        <img class="flag" src="../Images/Flag/Australia.svg" alt="Australia flag">
                                        <span>BlazeMind</span>
                                    </div>
                                </td>
                                <td>2138</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>
                                    <div class="player-cell">
                                        <img class="flag" src="../Images/Flag/USA.svg" alt="USA flag">
                                        <span>Infume</span>
                                    </div>
                                </td>
                                <td>2108</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <aside class="desktop-side-panel">
                    <h2>Rank ladder</h2>
                    <div class="desktop-metrics">
                        <div class="desktop-metric"><span>Unrated</span><strong>—</strong></div>
                        <div class="desktop-metric"><span>Coal</span><strong>320</strong></div>
                        <div class="desktop-metric"><span>Silver</span><strong>1234</strong></div>
                        <div class="desktop-metric"><span>Gold</span><strong>1750</strong></div>
                    </div>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>
