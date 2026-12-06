<?php
/**
 * Frames storage (JSON, logged-in users only).
 *
 * GET  : returns the stored frames.
 * POST : body {"trames": [...]} in the frames API format, header X-CSRF-Token.
 *        Each frame is validated and stored once: frame_hash (SHA-1 of the frame) is a unique key,
 *        so importing the same capture again only adds the frames that are new.
 */
require __DIR__ . '/../inc/init.php';

const MAX_FRAMES_PER_IMPORT = 5000;
const MAX_FRAMES_RETURNED = 5000;

if (!isLogged()) {
    showJson(['success' => false, 'errors' => ['global' => 'Connectez-vous pour accéder aux logs.']], 401);
}

/**
 * Short scalar value (string/int) or null.
 */
function scalar($value, int $max = 20): ?string
{
    if (is_int($value) || is_float($value)) {
        $value = (string) $value;
    }
    if (!is_string($value) || $value === '' || mb_strlen($value) > $max) {
        return null;
    }
    return $value;
}

/**
 * Maps one frame of the API format to a database row, or null when it is not a valid frame.
 */
function frameToRow($frame): ?array
{
    if (!is_array($frame) || !is_array($frame['ip'] ?? null) || !is_array($frame['protocol'] ?? null)) {
        return null;
    }
    $date = filter_var($frame['date'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 4294967295]]);
    $ttl = filter_var($frame['ttl'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 255]]);
    $ipFrom = scalar($frame['ip']['from'] ?? null);
    $ipDest = scalar($frame['ip']['dest'] ?? null);
    $protocolName = scalar($frame['protocol']['name'] ?? null);
    $hexIp = '/^(0x)?[0-9a-f]{1,8}$/i';
    if ($date === false || $ttl === false || !$ipFrom || !$ipDest || !preg_match($hexIp, $ipFrom) || !preg_match($hexIp, $ipDest)
        || !$protocolName || !preg_match('/^[A-Za-z0-9.\-]+$/', $protocolName)) {
        return null;
    }
    $p = $frame['protocol'];
    $row = [
        'date'                     => $date,
        'version'                  => scalar($frame['version'] ?? null),
        'headerLength'             => scalar($frame['headerLength'] ?? null),
        'service'                  => scalar($frame['service'] ?? null),
        'identification'           => scalar($frame['identification'] ?? null),
        'flags_code'               => scalar($frame['flags']['code'] ?? null),
        'ttl'                      => $ttl,
        'protocol_name'            => $protocolName,
        'protocol_flags_code'      => scalar($p['flags']['code'] ?? null),
        'protocol_checksum_status' => scalar($p['checksum']['status'] ?? null),
        'protocol_checksum_code'   => scalar($p['checksum']['code'] ?? null),
        'protocol_ports_from'      => scalar($p['ports']['from'] ?? null),
        'protocol_ports_dest'      => scalar($p['ports']['dest'] ?? null),
        'protocol_type'            => scalar($p['type'] ?? null),
        'protocol_code'            => scalar($p['code'] ?? null),
        'protocol_version'         => scalar($p['version'] ?? null),
        'protocol_contentType'     => scalar($p['contentType'] ?? null, 50),
        'headerChecksum'           => scalar($frame['headerChecksum'] ?? null),
        'ip_from'                  => $ipFrom,
        'ip_dest'                  => $ipDest,
    ];
    $row['frame_hash'] = sha1(json_encode($row));
    return $row;
}

$result = ['success' => true, 'errors' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePostWithCsrf();
    $body = json_decode(file_get_contents('php://input'), true);
    $frames = $body['trames'] ?? null;
    if (!is_array($frames) || !array_is_list($frames)) {
        showJson(['success' => false, 'errors' => ['global' => 'Format de trames invalide.']], 422);
    }
    if (count($frames) > MAX_FRAMES_PER_IMPORT) {
        showJson(['success' => false, 'errors' => ['global' => 'Trop de trames (max ' . MAX_FRAMES_PER_IMPORT . ' par import).']], 413);
    }

    $columns = ['frame_hash', 'date', 'version', 'headerLength', 'service', 'identification', 'flags_code', 'ttl', 'protocol_name',
        'protocol_flags_code', 'protocol_checksum_status', 'protocol_checksum_code', 'protocol_ports_from', 'protocol_ports_dest',
        'protocol_type', 'protocol_code', 'protocol_version', 'protocol_contentType', 'headerChecksum', 'ip_from', 'ip_dest'];
    $insert = $pdo->prepare('INSERT IGNORE INTO ort_trams (`' . implode('`, `', $columns) . '`) VALUES (:' . implode(', :', $columns) . ')');

    $inserted = $invalid = 0;
    $pdo->beginTransaction();
    foreach ($frames as $frame) {
        $row = frameToRow($frame);
        if ($row === null) {
            $invalid++;
            continue;
        }
        $params = [];
        foreach ($columns as $column) {
            $params[':' . $column] = $row[$column];
        }
        $insert->execute($params);
        $inserted += $insert->rowCount();
    }
    $pdo->commit();

    $result['received'] = count($frames);
    $result['inserted'] = $inserted;
    $result['duplicates'] = count($frames) - $inserted - $invalid;
    $result['invalid'] = $invalid;
}

$query = $pdo->prepare('SELECT * FROM (SELECT * FROM ort_trams ORDER BY `date` DESC, id DESC LIMIT ' . MAX_FRAMES_RETURNED . ') t ORDER BY `date`, id');
$query->execute();
$result['frames'] = $query->fetchAll();
showJson($result);
