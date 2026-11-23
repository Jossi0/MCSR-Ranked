<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>MCSR Ranked | Community</title>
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
            <span>RANK</span><span>ED</span>
        </a>
        <nav class="desktop-nav" aria-label="Main desktop navigation">
            <a class="desktop-nav-item" href="index.php">Home</a>
            <a class="desktop-nav-item" href="leaderboard.php">Leaderboard</a>
            <a class="desktop-nav-item" href="live.php">Live</a>
            <a class="desktop-nav-item active" href="community.php">Community</a>
            <a class="desktop-nav-item" href="profile.php">Profile</a>
        </nav>
        <button class="desktop-search" type="button" aria-label="Search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"></circle><path d="m16 16 5 5"></path></svg>
        </button>
    </header>

    <main class="community-page desktop-community-page">
        <header class="community-header desktop-community-header">
            <div class="community-heading">
                <h1>Community</h1>
                <p>Share your runs. Talk. Improve together.</p>
            </div>
            <button class="create-post-btn" type="button" aria-expanded="false" aria-controls="create-post-form">+ Create Post</button>
        </header>

        <form class="create-post-form" id="create-post-form" hidden>
            <label for="post-username">Minecraft username</label>
            <input id="post-username" name="brukernavn" type="text" maxlength="64" autocomplete="off" required>
            <label for="post-content">Your post</label>
            <textarea id="post-content" name="innhold" maxlength="1000" rows="4" required></textarea>
            <div class="create-post-actions">
                <span class="post-form-feedback" role="status" aria-live="polite"></span>
                <button type="submit" class="create-post-btn">Publish</button>
            </div>
        </form>

        <nav class="community-filters" aria-label="Community filters">
            <button class="filter-btn active" type="button"><span class="filter-dot"></span>Recent</button>
        </nav>
        <p class="community-feed-status" id="community-feed-status" role="status" aria-live="polite"></p>
        <section class="community-posts" id="community-posts" aria-label="Community posts"></section>
    </main>
</div>
<script src="../JS/components.js?v=3" defer></script>
<script src="../JS/community.js" defer></script>
</body>
</html>
