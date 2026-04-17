<?php
require_once __DIR__ . '/config.php';

function ensure_snmp_extension(): void
{
    if (!function_exists('snmp2_get')) {
        die('<h2>SNMP extension is not enabled in PHP.</h2><p>Enable extension=snmp in php.ini, then restart Apache.</p>');
    }
}

function clean_snmp_value($value): string
{
    if ($value === false || $value === null) {
        return 'N/A';
    }

    $value = trim((string) $value);

    $patterns = [
        '/^STRING:\s*/i',
        '/^INTEGER:\s*/i',
        '/^Counter32:\s*/i',
        '/^Counter64:\s*/i',
        '/^Gauge32:\s*/i',
        '/^Timeticks:\s*/i',
        '/^OID:\s*/i',
        '/^Hex-STRING:\s*/i',
        '/^IpAddress:\s*/i',
        '/^Opaque:\s*/i',
        '/^BITS:\s*/i',
        '/^UINTEGER:\s*/i',
        '/^UNSIGNED INTEGER:\s*/i'
    ];

    $value = preg_replace($patterns, '', $value);
    $value = trim($value, '" ');

    return $value === '' ? '""' : $value;
}

function snmp_get_value(string $oid, bool $useWriteCommunity = false): string
{
    ensure_snmp_extension();
    $community = $useWriteCommunity ? SNMP_WRITE_COMMUNITY : SNMP_READ_COMMUNITY;

    $result = @snmp2_get(SNMP_AGENT, $community, $oid, SNMP_TIMEOUT, SNMP_RETRIES);
    return $result === false ? 'N/A' : clean_snmp_value($result);
}

function snmp_set_string_value(string $oid, string $value): bool
{
    ensure_snmp_extension();
    return @snmp2_set(SNMP_AGENT, SNMP_WRITE_COMMUNITY, $oid, 's', $value, SNMP_TIMEOUT, SNMP_RETRIES) !== false;
}

function snmp_walk_values(string $oid): array
{
    ensure_snmp_extension();
    $rows = @snmp2_walk(SNMP_AGENT, SNMP_READ_COMMUNITY, $oid, SNMP_TIMEOUT, SNMP_RETRIES);

    if ($rows === false || !is_array($rows)) {
        return [];
    }

    return array_map('clean_snmp_value', $rows);
}

function snmp_real_walk_values(string $oid): array
{
    ensure_snmp_extension();
    $rows = @snmp2_real_walk(SNMP_AGENT, SNMP_READ_COMMUNITY, $oid, SNMP_TIMEOUT, SNMP_RETRIES);

    if ($rows === false || !is_array($rows)) {
        return [];
    }

    $cleaned = [];
    foreach ($rows as $key => $value) {
        $cleaned[$key] = clean_snmp_value($value);
    }
    return $cleaned;
}

function snmp_group_definitions(): array
{
    return [
        1 => ['name' => 'snmpInPkts', 'oid' => '1.3.6.1.2.1.11.1.0', 'description' => 'Total SNMP messages delivered to the SNMP entity.'],
        2 => ['name' => 'snmpOutPkts', 'oid' => '1.3.6.1.2.1.11.2.0', 'description' => 'Total SNMP messages sent from the SNMP entity.'],
        3 => ['name' => 'snmpInBadVersions', 'oid' => '1.3.6.1.2.1.11.3.0', 'description' => 'Messages received with unsupported SNMP version.'],
        4 => ['name' => 'snmpInBadCommunityNames', 'oid' => '1.3.6.1.2.1.11.4.0', 'description' => 'Messages using an unknown community name.'],
        5 => ['name' => 'snmpInBadCommunityUses', 'oid' => '1.3.6.1.2.1.11.5.0', 'description' => 'Messages using a community for an operation not allowed.'],
        6 => ['name' => 'snmpInASNParseErrs', 'oid' => '1.3.6.1.2.1.11.6.0', 'description' => 'ASN.1 or BER decoding errors.'],
        8 => ['name' => 'snmpInTooBigs', 'oid' => '1.3.6.1.2.1.11.8.0', 'description' => 'Received PDUs with error-status tooBig.'],
        9 => ['name' => 'snmpInNoSuchNames', 'oid' => '1.3.6.1.2.1.11.9.0', 'description' => 'Received PDUs with error-status noSuchName.'],
        10 => ['name' => 'snmpInBadValues', 'oid' => '1.3.6.1.2.1.11.10.0', 'description' => 'Received PDUs with error-status badValue.'],
        11 => ['name' => 'snmpInReadOnlys', 'oid' => '1.3.6.1.2.1.11.11.0', 'description' => 'Received valid PDUs with error-status readOnly.'],
        12 => ['name' => 'snmpInGenErrs', 'oid' => '1.3.6.1.2.1.11.12.0', 'description' => 'Received PDUs with error-status genErr.'],
        13 => ['name' => 'snmpInTotalReqVars', 'oid' => '1.3.6.1.2.1.11.13.0', 'description' => 'Total variables retrieved by GetRequest and GetNextRequest.'],
        14 => ['name' => 'snmpInTotalSetVars', 'oid' => '1.3.6.1.2.1.11.14.0', 'description' => 'Total variables altered by SetRequest.'],
        15 => ['name' => 'snmpInGetRequests', 'oid' => '1.3.6.1.2.1.11.15.0', 'description' => 'Total GetRequest PDUs accepted and processed.'],
        16 => ['name' => 'snmpInGetNexts', 'oid' => '1.3.6.1.2.1.11.16.0', 'description' => 'Total GetNextRequest PDUs accepted and processed.'],
        17 => ['name' => 'snmpInSetRequests', 'oid' => '1.3.6.1.2.1.11.17.0', 'description' => 'Total SetRequest PDUs accepted and processed.'],
        18 => ['name' => 'snmpInGetResponses', 'oid' => '1.3.6.1.2.1.11.18.0', 'description' => 'Total GetResponse PDUs accepted and processed.'],
        19 => ['name' => 'snmpInTraps', 'oid' => '1.3.6.1.2.1.11.19.0', 'description' => 'Total Trap PDUs accepted and processed.'],
        20 => ['name' => 'snmpOutTooBigs', 'oid' => '1.3.6.1.2.1.11.20.0', 'description' => 'GetResponse PDUs generated with error-status tooBig.'],
        21 => ['name' => 'snmpOutNoSuchNames', 'oid' => '1.3.6.1.2.1.11.21.0', 'description' => 'GetResponse PDUs generated with error-status noSuchName.'],
        22 => ['name' => 'snmpOutBadValues', 'oid' => '1.3.6.1.2.1.11.22.0', 'description' => 'GetResponse PDUs generated with error-status badValue.'],
        24 => ['name' => 'snmpOutGenErrs', 'oid' => '1.3.6.1.2.1.11.24.0', 'description' => 'GetResponse PDUs generated with error-status genErr.'],
        25 => ['name' => 'snmpOutGetRequests', 'oid' => '1.3.6.1.2.1.11.25.0', 'description' => 'GetRequest PDUs generated and transmitted.'],
        26 => ['name' => 'snmpOutGetNexts', 'oid' => '1.3.6.1.2.1.11.26.0', 'description' => 'GetNextRequest PDUs generated and transmitted.'],
        27 => ['name' => 'snmpOutSetRequests', 'oid' => '1.3.6.1.2.1.11.27.0', 'description' => 'SetRequest PDUs generated and transmitted.'],
        28 => ['name' => 'snmpOutGetResponses', 'oid' => '1.3.6.1.2.1.11.28.0', 'description' => 'GetResponse PDUs generated and transmitted.'],
        29 => ['name' => 'snmpOutTraps', 'oid' => '1.3.6.1.2.1.11.29.0', 'description' => 'Trap PDUs generated and transmitted.'],
        30 => ['name' => 'snmpEnableAuthenTraps', 'oid' => '1.3.6.1.2.1.11.30.0', 'description' => 'Indicates whether authentication traps are enabled.'],
    ];
}

function render_header(string $title): void
{
    echo '<!DOCTYPE html>';
    echo '<html lang="en">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . htmlspecialchars($title) . '</title>';
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head>';
    echo '<body>';
    echo '<div class="page-shell">';
    echo '<aside class="sidebar">';
    echo '<h1>SNMP Manager</h1>';
    echo '<nav class="nav-links">';
    echo '<a href="index.php">Main</a>';
    echo '<a href="page1_system.php">Page 1: System</a>';
    echo '<a href="page2_udp.php">Page 2: UDP</a>';
    echo '<a href="page3_snmp_get.php">Page 3: SNMP by GET</a>';
    echo '<a href="page4_snmp_walk.php">Page 4: SNMP by WALK</a>';
    echo '</nav>';
    echo '</aside>';
    echo '<main class="content">';
    echo '<div class="top-card">';
    echo '<h2>' . htmlspecialchars($title) . '</h2>';
    echo '<p class="muted">Agent: ' . htmlspecialchars(SNMP_AGENT) . ' | Read Community: ' . htmlspecialchars(SNMP_READ_COMMUNITY) . '</p>';
    echo '</div>';
}

function render_footer(?string $prev = null, ?string $next = null): void
{
    echo '<div class="pager">';
    if ($prev) {
        echo '<a class="btn secondary" href="' . htmlspecialchars($prev) . '">← Previous</a>';
    } else {
        echo '<span></span>';
    }

    if ($next) {
        echo '<a class="btn" href="' . htmlspecialchars($next) . '">Next →</a>';
    }
    echo '</div>';
    echo '</main>';
    echo '</div>';
    echo '</body>';
    echo '</html>';
}
