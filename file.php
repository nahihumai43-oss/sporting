<?php
declare(strict_types=1);

$playbackByChannel = [];

$channelNames = [
    'STEN1' => 'Sony Sports 1 HD',
    'STEN2' => 'Sony Sports 2 HD',
    'STEN3' => 'Sony Sports 3 Hindi HD',
    'STENT' => 'Sony Sports 4 Tamil',
    'STENTU' => 'Sony Sports 4 Telugu',
    'STENK' => 'Sony Sports 4 Kannada',
    'STEN5' => 'Sony Sports 5 HD',
    'E1SD' => 'Star Sports 1 SD',
    'E1HD' => 'Star Sports 1 HD',
    'H1SD' => 'Star Sports 1 Hindi',
    'H1HD' => 'Star Sports 1 Hindi HD',
    'E2SD' => 'Star Sports 2 SD',
    'E2HD' => 'Star Sports 2 HD',
    'H2SD' => 'Star Sports 2 Hindi',
    'H2HD' => 'Star Sports 2 Hindi HD',
    'SS3' => 'Star Sports 3',
    'ST1SD' => 'Star Sports 1 Select',
    'ST1HD' => 'Star Sports 1 Select HD',
    'ST2SD' => 'Star Sports 2 Select',
    'ST2HD' => 'Star Sports 2 Select HD',
    'TL1SD' => 'Star Sports 1 Tamil',
    'TL1HD' => 'Star Sports 1 Tamil HD',
    'TU1SD' => 'Star Sports 1 Telugu',
    'TU1HD' => 'Star Sports 1 Telugu HD',
    'KA1SD' => 'Star Sports 1 Kannada',
    'TL2SD' => 'Star Sports 2 Tamil',
    'TL2HD' => 'Star Sports 2 Tamil HD',
    'TU2SD' => 'Star Sports 2 Telugu',
    'TU2HD' => 'Star Sports 2 Telugu HD',
    'KA2SD' => 'Star Sports 2 Kannada',
    'SSK' => 'Star Sports Khel',
];

$channelLogos = [
    'STEN1' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/Ten_HD.png',
    'STEN2' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/Ten2_HD.png',
    'STEN3' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/Ten3_HD.png',
    'STENT' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/Ten_4_Tamil.png',
    'STENTU' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/Ten_4_Telugu.png',
    'STENK' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/SonyTen4Kan.png',
    'STEN5' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/Six_HD.png',
    'E1SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-2.png',
    'E1HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-HD-1.png',
    'H1SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-Hindi-1.png',
    'H1HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-HD-Hindi-1.png',
    'E2SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-2-1.png',
    'E2HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-HD-2-1.png',
    'H2SD' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/StarSports2Hin.png',
    'H2HD' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/StarSportsHD2Hin.png',
    'SS3' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-3-1.png',
    'ST1SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-Select-1-1.png',
    'ST1HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-Select-HD-1-1.png',
    'ST2SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-Select-2.png',
    'ST2HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-Select-HD-2-1.png',
    'TL1SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-Tamil-1.png',
    'TL1HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-Tamil-HD.jpg',
    'TU1SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-Telugu.jpg',
    'TU1HD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-telugu-HD.png',
    'KA1SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-1-Kannada-1.png',
    'TL2SD' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/StarSports2Tamil.png',
    'TL2HD' => 'https://img.media.jio.com/tvpimages/50/43/302120_1749664850896_l_medium.jpg',
    'TU2SD' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/StarSports2Telugu.png',
    'TU2HD' => 'https://img.media.jio.com/tvpimages/84/67/302121_1749664974599_l_medium.jpg',
    'KA2SD' => 'https://cdn.jiostar.com/jiostar/wp-content/uploads/2024/11/Star-Sports-2-Kannada.png',
    'SSK' => 'https://jiotv.catchup.cdn.jio.com/dare_images/images/StarSportsKhel.png',
];

$defaultLogoUrl = '';
$remoteFeedUrl = 'https://raw.githubusercontent.com/dilzyking/allrounder2.0/refs/heads/main/api/sports.json';

function isValidHttpsUrl(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false
        && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
}

/**
 * @return array<string, array<string, mixed>>
 */
function fetchRemotePlayback(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 8,
            'header' => "User-Agent: Mozilla/5.0\r\nAccept: application/json\r\n",
        ],
    ]);

    $raw = @file_get_contents($url, false, $context);
    if (!is_string($raw) || $raw === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return [];
    }

    $items = array_is_list($decoded)
        ? $decoded
        : (is_array($decoded['channels'] ?? null) ? $decoded['channels'] : []);

    $mapped = [];
    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }

        $id = strtoupper(trim((string) ($item['id'] ?? '')));
        if ($id === '') {
            continue;
        }

        $clearKeys = [];
        $rawKeys = $item['key'] ?? $item['clear_keys'] ?? [];
        if (is_array($rawKeys)) {
            foreach ($rawKeys as $k => $v) {
                if (is_string($k) && is_string($v)) {
                    $kid = strtolower(trim($k));
                    $keyVal = strtolower(trim($v));
                    if ($kid !== '' && $keyVal !== '') {
                        $clearKeys[$kid] = $keyVal;
                    }
                } elseif (is_string($v) && str_contains($v, ':')) {
                    [$kid, $keyVal] = explode(':', $v, 2);
                    $kid = strtolower(trim($kid));
                    $keyVal = strtolower(trim($keyVal));
                    if ($kid !== '' && $keyVal !== '') {
                        $clearKeys[$kid] = $keyVal;
                    }
                }
            }
        }

        $expiresAt = $item['cookie_expire'] ?? $item['cookie_expires_at'] ?? null;
        $expiresAt = is_numeric($expiresAt) ? (int) $expiresAt : null;

        $logoUrl = trim((string) (
            $item['logo']
            ?? $item['logo_url']
            ?? $item['poster']
            ?? $item['image']
            ?? ''
        ));

        $mapped[$id] = [
            'stream_url' => trim((string) ($item['stream_url'] ?? '')),
            'cookie' => trim((string) ($item['cookie'] ?? '')),
            'cookie_expires_at' => $expiresAt,
            'clear_keys' => $clearKeys,
            'title' => trim((string) ($item['name'] ?? $item['title'] ?? '')),
            'logo_url' => $logoUrl,
        ];
    }

    return $mapped;
}

$remotePlayback = fetchRemotePlayback($remoteFeedUrl);

$channels = [];
$now = time();

foreach ($channelNames as $id => $title) {
    $remote = $remotePlayback[$id] ?? [];
    $local = $playbackByChannel[$id] ?? [];

    $url = trim((string) ($remote['stream_url'] ?? $local['stream_url'] ?? ''));
    if (!isValidHttpsUrl($url)
        || strcasecmp(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION), 'mpd') !== 0
    ) {
        continue;
    }

    $expiresAt = $remote['cookie_expires_at'] ?? $local['cookie_expires_at'] ?? null;
    if ($expiresAt !== null && $expiresAt <= $now) {
        continue;
    }

    $resolvedTitle = !empty($remote['title']) ? (string) $remote['title'] : $title;

    $candidateLogo = trim((string) (
        ($remote['logo_url'] ?? '')
        ?: ($channelLogos[$id] ?? '')
        ?: $defaultLogoUrl
    ));
    $logoUrl = isValidHttpsUrl($candidateLogo) ? $candidateLogo : null;

    $channel = [
        'id' => $id,
        'title' => $resolvedTitle,
        'stream_url' => $url,
        'logo_url' => $logoUrl,
        'format' => 'dash',
        'category' => 'Sports',
        'is_live' => true,
    ];

    $cookie = trim((string) ($remote['cookie'] ?? $local['cookie'] ?? ''));
    if ($cookie !== '') {
        if (preg_match('/[\x00-\x1f\x7f]/', $cookie) === 1) {
            continue;
        }
        $channel['headers'] = ['Cookie' => $cookie];
    }

    $clearKeys = !empty($remote['clear_keys'])
        ? $remote['clear_keys']
        : ($local['clear_keys'] ?? []);

    if (!empty($clearKeys)) {
        $channel['clear_keys'] = (object) $clearKeys;
    }

    $channels[] = $channel;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($channels, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
