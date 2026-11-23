<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/db.php';

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function rankName(?int $elo): string
{
    if ($elo === null || $elo <= 0) return 'Unrated';
    if ($elo >= 2000) return 'Netherite';
    if ($elo >= 1500) return 'Diamond';
    if ($elo >= 1200) return 'Emerald';
    if ($elo >= 900) return 'Gold';
    if ($elo >= 600) return 'Iron';
    return 'Coal';
}

function fetchRankedUser(string $username): ?array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL is required to contact MCSR Ranked.');
    }

    $url = 'https://api.mcsrranked.com/users/' . rawurlencode($username);
    $curl = curl_init($url);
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
        error_log('MCSR Ranked API request failed: ' . $curlError);
        throw new RuntimeException('Could not contact MCSR Ranked.');
    }

    if ($httpStatus === 400 || $httpStatus === 404) {
        return null;
    }
    if ($httpStatus === 429) {
        throw new RuntimeException('MCSR Ranked rate limit reached.');
    }
    if ($httpStatus < 200 || $httpStatus >= 300) {
        throw new RuntimeException('MCSR Ranked returned an error.');
    }

    $decoded = json_decode($response, true);
    $user = $decoded['data'] ?? null;
    if (!is_array($user) || empty($user['uuid']) || empty($user['nickname'])) {
        return null;
    }

    return $user;
}

try {
    $pdo = databaseConnection();
    $userTable = userTableName($pdo);
    $quotedUserTable = '`' . str_replace('`', '``', $userTable) . '`';

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $statement = $pdo->query(
            "SELECT p.PostID, p.MinecraftUUID, u.Brukernavn, u.`Rank`, p.Innhold, p.Opprettet
             FROM `Post` AS p
             INNER JOIN {$quotedUserTable} AS u ON u.MinecraftUUID = p.MinecraftUUID
             ORDER BY p.Opprettet DESC, p.PostID DESC"
        );
        echo json_encode($statement->fetchAll(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: GET, POST');
        respond(405, ['error' => 'Method not allowed.']);
    }

    $input = json_decode(file_get_contents('php://input') ?: '', true);
    if (!is_array($input)) {
        respond(400, ['error' => 'Request must contain JSON.']);
    }

    $username = trim((string) ($input['brukernavn'] ?? ''));
    $content = trim((string) ($input['innhold'] ?? ''));
    if ($username === '' || strlen($username) > 64) {
        respond(400, ['error' => 'Skriv inn et gyldig Minecraft-brukernavn.']);
    }
    $contentLength = preg_match_all('/./us', $content);
    if ($content === '' || $contentLength === false || $contentLength > 1000) {
        respond(400, ['error' => 'Innlegget må inneholde tekst og kan ikke være over 1000 tegn.']);
    }

    $rankedUser = fetchRankedUser($username);
    if ($rankedUser === null) {
        respond(404, ['error' => 'Fant ikke spilleren i MCSR Ranked.']);
    }

    $uuid = (string) $rankedUser['uuid'];
    $nickname = (string) $rankedUser['nickname'];
    $rank = rankName(isset($rankedUser['eloRate']) ? (int) $rankedUser['eloRate'] : null);

    $pdo->beginTransaction();
    $findUser = $pdo->prepare("SELECT MinecraftUUID FROM {$quotedUserTable} WHERE MinecraftUUID = ? LIMIT 1");
    $findUser->execute([$uuid]);
    if ($findUser->fetchColumn() !== false) {
        $saveUser = $pdo->prepare("UPDATE {$quotedUserTable} SET Brukernavn = ?, `Rank` = ? WHERE MinecraftUUID = ?");
        $saveUser->execute([$nickname, $rank, $uuid]);
    } else {
        $saveUser = $pdo->prepare("INSERT INTO {$quotedUserTable} (MinecraftUUID, Brukernavn, `Rank`) VALUES (?, ?, ?)");
        $saveUser->execute([$uuid, $nickname, $rank]);
    }

    $savePost = $pdo->prepare('INSERT INTO `Post` (MinecraftUUID, Innhold) VALUES (?, ?)');
    $savePost->execute([$uuid, $content]);
    $postId = (int) $pdo->lastInsertId();
    $pdo->commit();

    respond(201, [
        'message' => 'Innlegget er publisert.',
        'postId' => $postId,
        'brukernavn' => $nickname,
    ]);
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('MCSR portal API error: ' . $error->getMessage());
    respond(500, ['error' => 'Kunne ikke behandle forespørselen. Kontroller databaseoppsettet og serverloggen.']);
}
