<?php
declare(strict_types=1);

$leaderboardUsers = [];
$seasonNumber = null;
$leaderboardError = '';

if (!function_exists('curl_init')) {
    $leaderboardError = 'PHP cURL er ikke aktivert på serveren.';
} else {
    $curl = curl_init('https://api.mcsrranked.com/leaderboard');
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
        CURLOPT_USERAGENT => 'MCSR-Portal/1.0',
    ]);

    $response = curl_exec($curl);
    $httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($response === false) {
        error_log('MCSR leaderboard request failed: ' . $curlError);
        $leaderboardError = 'Kunne ikke hente leaderboard fra MCSR Ranked akkurat nå.';
    } elseif ($httpStatus < 200 || $httpStatus >= 300) {
        error_log('MCSR leaderboard returned HTTP ' . $httpStatus);
        $leaderboardError = $httpStatus === 429
            ? 'MCSR Ranked API har mottatt for mange forespørsler. Prøv igjen om litt.'
            : 'MCSR Ranked API svarte med en feil. Prøv igjen senere.';
    } else {
        $payload = json_decode($response, true);
        if (($payload['status'] ?? null) !== 'success' || !is_array($payload['data']['users'] ?? null)) {
            error_log('MCSR leaderboard response had an unexpected format.');
            $leaderboardError = 'MCSR Ranked API returnerte et uventet svar.';
        } else {
            $leaderboardUsers = $payload['data']['users'];
            $seasonNumber = $payload['data']['season']['number'] ?? null;
        }
    }
}

function escapeLeaderboardValue($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function leaderboardCountryFlag(?string $country): string
{
    $flags = [
        'au' => ['Australia.svg', 'Australia'],
        'ca' => ['Canada.svg', 'Canada'],
        'gb' => ['UK.svg', 'United Kingdom'],
        'hk' => ['Hong Kong.svg', 'Hong Kong'],
        'no' => ['Norway.svg', 'Norway'],
        'pl' => ['Poland.svg', 'Poland'],
        'se' => ['Sweden.svg', 'Sweden'],
        'tr' => ['Turkey.svg', 'Turkey'],
        'us' => ['USA.svg', 'United States'],
    ];

    $code = strtolower((string) $country);
    if (!isset($flags[$code])) {
        return '<span class="country-flag flag-empty" aria-hidden="true"></span>';
    }

    [$file, $label] = $flags[$code];
    return '<img class="country-flag" src="Images/Flag/' . rawurlencode($file) . '" alt="' . escapeLeaderboardValue($label) . ' flag">';
}

function leaderboardElo(array $user): ?int
{
    $elo = $user['eloRate'] ?? $user['seasonResult']['eloRate'] ?? null;
    return is_numeric($elo) ? (int) $elo : null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>MCSR Ranked | Leaderboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <div class="app">
        <main class="leaderboard-page">
            <header class="leaderboards-header">
                <div class="header-copy">
                    <h1>Leaderboards</h1>
                    <p>
                        See how you rank against the best.
                        <?php if ($seasonNumber !== null): ?>
                            <span class="leaderboard-season">Season <?= escapeLeaderboardValue($seasonNumber) ?></span>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="global-toggle" aria-label="Global leaderboard"><span>Global</span></div>
            </header>

            <section class="rank-ladder" aria-label="Rank tiers in order">
                <div class="rank-ladder-item"><img src="Images/ranks/unrated.png" alt=""><span>Unrated</span></div>
                <div class="rank-ladder-item"><img src="Images/ranks/coal.png" alt=""><span>Coal</span></div>
                <div class="rank-ladder-item"><img src="Images/ranks/iron.png" alt=""><span>Silver</span></div>
                <div class="rank-ladder-item"><img src="Images/ranks/gold.png" alt=""><span>Gold</span></div>
                <div class="rank-ladder-item"><img src="Images/ranks/emerald.png" alt=""><span>Emerald</span></div>
                <div class="rank-ladder-item"><img src="Images/ranks/diamond.png" alt=""><span>Diamond</span></div>
                <div class="rank-ladder-item"><img src="Images/ranks/netherite.png" alt=""><span>Netherite</span></div>
            </section>

            <?php if ($leaderboardError !== ''): ?>
                <p class="leaderboard-message" role="status"><?= escapeLeaderboardValue($leaderboardError) ?></p>
            <?php elseif (count($leaderboardUsers) === 0): ?>
                <p class="leaderboard-message" role="status">No ranked players are available right now.</p>
            <?php else: ?>
                <?php if (count($leaderboardUsers) >= 3): ?>
                    <?php
                    $podiumSlots = [
                        ['index' => 1, 'position' => 2, 'class' => 'podium-second', 'avatar' => 'avatar-silver'],
                        ['index' => 0, 'position' => 1, 'class' => 'podium-first', 'avatar' => 'avatar-gold'],
                        ['index' => 2, 'position' => 3, 'class' => 'podium-third', 'avatar' => 'avatar-bronze'],
                    ];
                    ?>
                    <section class="podium" aria-label="Top three players">
                        <?php foreach ($podiumSlots as $slot): ?>
                            <?php $player = $leaderboardUsers[$slot['index']]; ?>
                            <article class="podium-card <?= $slot['class'] ?>">
                                <div class="podium-rank"><?= $slot['position'] ?></div>
                                <div class="podium-avatar <?= $slot['avatar'] ?>">
                                    <span class="podium-initial" aria-hidden="true"><?= escapeLeaderboardValue(substr((string) ($player['nickname'] ?? '?'), 0, 1)) ?></span>
                                </div>
                                <div class="podium-name"><?= escapeLeaderboardValue($player['nickname'] ?? 'Unknown') ?></div>
                                <div class="podium-elo">
                                    <?php $elo = leaderboardElo($player); ?>
                                    <?= $elo === null ? 'Unrated' : number_format($elo, 0, '.', ',') . ' Elo' ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>

                <section class="leaderboard-table" aria-label="MCSR Ranked leaderboard">
                    <div class="table-head">
                        <span>#</span><span>Player</span><span>Elo</span>
                    </div>
                    <?php foreach ($leaderboardUsers as $index => $player): ?>
                        <?php $elo = leaderboardElo($player); ?>
                        <div class="table-row<?= $index === 0 ? ' highlight' : '' ?>">
                            <span class="rank"><?= $index + 1 ?></span>
                            <div class="player-cell">
                                <?= leaderboardCountryFlag(isset($player['country']) ? (string) $player['country'] : null) ?>
                                <span><?= escapeLeaderboardValue($player['nickname'] ?? 'Unknown') ?></span>
                            </div>
                            <span class="score"><?= $elo === null ? '—' : number_format($elo, 0, '.', ',') ?></span>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </main>

        <div data-component="nav-bar"></div>
    </div>
    <script src="JS/components.js" defer></script>
</body>
</html>
