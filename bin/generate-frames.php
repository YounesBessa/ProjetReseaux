<?php
/**
 * Generates data/frames.json: a realistic, reproducible sample capture in the same JSON
 * format as the course frames API (https://floriandoyen.fr/resources/frames.php, now offline).
 *
 * Usage: php bin/generate-frames.php [count] [start-timestamp]
 *
 * Simulated network: a small office LAN (192.168.1.0/24) talking to the Internet for about an
 * hour. Mix: TCP, TLSv1.2 (HTTPS), UDP (DNS, NTP, QUIC, mDNS, SSDP) and ICMP (ping, unreachable,
 * time exceeded). Outgoing frames have their checksum "disabled" (NIC offloading, as Wireshark
 * shows it), incoming ones are "good", and a few are "bad" (corrupted).
 */

$count = (int) ($argv[1] ?? 800);
$start = (int) ($argv[2] ?? 1607522400); // 2020-12-09 14:00:00 UTC, during the project
mt_srand(2020);

$lan = ['192.168.1.12', '192.168.1.17', '192.168.1.23', '192.168.1.31', '192.168.1.42', '192.168.1.56', '192.168.1.64'];
$windowsHosts = ['192.168.1.17', '192.168.1.42', '192.168.1.56'];
$gateway = '192.168.1.1';
$servers = [
    // ip => [weight, initial TTL of the remote OS, hops]
    '142.250.179.110' => [9, 128, 12], // Google
    '172.217.18.206'  => [5, 128, 12],
    '151.101.65.140'  => [5, 64, 9],   // Fastly
    '104.16.132.229'  => [6, 64, 8],   // Cloudflare
    '13.107.42.14'    => [5, 128, 14], // Microsoft
    '52.97.146.162'   => [4, 128, 15],
    '185.199.108.153' => [4, 64, 10],  // GitHub Pages
    '140.82.121.4'    => [4, 64, 11],  // GitHub
    '31.13.92.36'     => [3, 64, 13],  // Facebook
    '91.198.174.192'  => [2, 64, 11],  // Wikimedia
    '17.253.144.10'   => [2, 64, 16],  // Apple
    '193.252.117.10'  => [2, 255, 7],  // Orange
];
$dnsServers = ['192.168.1.1', '8.8.8.8', '1.1.1.1'];
$ntp = '51.15.182.163';
$routers = ['80.10.236.1', '193.253.80.85', '81.253.183.13', $gateway];

function weighted(array $items): string
{
    $total = array_sum(array_map(fn ($v) => $v[0], $items));
    $r = mt_rand(1, $total);
    foreach ($items as $key => $v) {
        $r -= $v[0];
        if ($r <= 0) {
            return $key;
        }
    }
    return array_key_first($items);
}

function hexIp(string $ip): string
{
    return sprintf('0x%08x', ip2long($ip));
}

function hex(int $value, int $digits): string
{
    return '0x' . str_pad(dechex($value), $digits, '0', STR_PAD_LEFT);
}

function pick(array $a)
{
    return $a[mt_rand(0, count($a) - 1)];
}

function ephemeral(): int
{
    return mt_rand(49152, 65535);
}

$frames = [];
$t = $start;
for ($i = 0; $i < $count; $i++) {
    // Bursty traffic: mostly short gaps, sometimes a pause of a few seconds.
    $t += mt_rand(1, 100) <= 85 ? mt_rand(0, 4) : mt_rand(5, 25);

    $host = pick($lan);
    $roll = mt_rand(1, 100);
    $outgoing = mt_rand(1, 100) <= 55;
    $ports = null;

    if ($roll <= 34) {
        // TCP: HTTP(S), IMAPS, SSH, handshakes and resets
        $remote = weighted($servers);
        $flags = pick(['0x010', '0x010', '0x018', '0x018', '0x002', '0x012', '0x011', '0x004', '0x014']);
        $proto = ['name' => 'TCP', 'flags' => ['code' => $flags]];
        $ports = [ephemeral(), pick([443, 443, 443, 80, 80, 993, 22, 8080])];
    } elseif ($roll <= 64) {
        // TLSv1.2 records over TCP/443
        $remote = weighted($servers);
        $type = mt_rand(1, 100);
        $proto = [
            'name' => 'TLSv1.2',
            'flags' => ['code' => '0x018'],
            'version' => '0x0303',
            'contentType' => $type <= 80 ? 'Application Data' : ($type <= 95 ? 'Handshake' : 'Alert'),
        ];
        $ports = [ephemeral(), 443];
    } elseif ($roll <= 90) {
        // UDP: DNS, QUIC, NTP, mDNS, SSDP
        $kind = mt_rand(1, 100);
        if ($kind <= 50) {
            $remote = pick($dnsServers);
            $ports = [ephemeral(), 53];
        } elseif ($kind <= 70) {
            $remote = weighted($servers);
            $ports = [ephemeral(), 443];
        } elseif ($kind <= 80) {
            $remote = $ntp;
            $ports = [123, 123];
        } elseif ($kind <= 92) {
            $remote = '224.0.0.251';
            $ports = [5353, 5353];
            $outgoing = true;
        } else {
            $remote = '239.255.255.250';
            $ports = [ephemeral(), 1900];
            $outgoing = true;
        }
        $proto = ['name' => 'UDP'];
    } else {
        // ICMP: ping, TTL exceeded, unreachable
        $kind = mt_rand(1, 100);
        $remote = $kind <= 30 ? $gateway : weighted($servers);
        if ($kind <= 80) {
            [$type, $code] = $outgoing ? [8, 0] : [0, 0];
        } elseif ($kind <= 92) {
            [$type, $code] = [11, 0];
            $outgoing = false;
        } else {
            [$type, $code] = [3, pick([1, 3])];
            $outgoing = false;
        }
        $proto = ['name' => 'ICMP', 'type' => $type, 'code' => $code];
    }

    // TTL: hosts send with 64 (Linux/macOS) or 128 (Windows); it decreases at each router hop.
    if ($outgoing) {
        $from = $host;
        $dest = $remote;
        $ttl = in_array($host, $windowsHosts, true) ? 128 : 64;
        if (($proto['type'] ?? null) === 8 && mt_rand(1, 100) <= 20) {
            $ttl = mt_rand(1, 4); // traceroute probes
        }
        $status = 'disabled';
    } else {
        $from = $remote;
        $dest = $host;
        [, $initial, $hops] = $servers[$remote] ?? [0, 64, 0];
        if (in_array($remote, ['8.8.8.8', '1.1.1.1'], true)) {
            [$initial, $hops] = [128, 9];
        } elseif ($remote === $ntp) {
            [$initial, $hops] = [64, 12];
        }
        if (in_array($proto['type'] ?? null, [3, 11], true)) {
            // ICMP errors are sent by a router along the path
            $from = pick($routers);
            [$initial, $hops] = [255, mt_rand(1, 6)];
        }
        $ttl = max(1, $initial - $hops - mt_rand(0, 1));
        $status = mt_rand(1, 100) <= 4 ? 'bad' : 'good';
    }

    if ($ports !== null) {
        [$src, $dst] = $outgoing ? $ports : [$ports[1], $ports[0]];
        $proto['ports'] = ['from' => $src, 'dest' => $dst];
    }
    $proto['checksum'] = ['status' => $status, 'code' => hex(mt_rand(0, 0xffff), 4)];

    $frames[] = [
        'date' => $t,
        'version' => 4,
        'headerLength' => 20,
        'service' => pick(['0x00', '0x00', '0x00', '0x00', '0x02', '0xb8']),
        'identification' => hex(mt_rand(0, 0xffff), 4),
        'flags' => ['code' => $proto['name'] === 'UDP' && !$outgoing ? '0x00' : '0x40'],
        'ttl' => $ttl,
        'protocol' => $proto,
        'headerChecksum' => hex(mt_rand(0, 0xffff), 4),
        'ip' => ['from' => hexIp($from), 'dest' => hexIp($dest)],
    ];
}

$file = __DIR__ . '/../data/frames.json';
file_put_contents($file, json_encode($frames, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
fwrite(STDOUT, sprintf(
    "%d frames written to data/frames.json (%s -> %s UTC)\n",
    count($frames),
    gmdate('Y-m-d H:i', $frames[0]['date']),
    gmdate('Y-m-d H:i', end($frames)['date'])
));
