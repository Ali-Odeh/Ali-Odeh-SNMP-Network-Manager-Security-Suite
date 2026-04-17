<?php
require_once __DIR__ . '/functions.php';

$udpStats = [
    ['name' => 'udpInDatagrams', 'oid' => OID_UDP_IN_DATAGRAMS, 'value' => snmp_get_value(OID_UDP_IN_DATAGRAMS)],
    ['name' => 'udpNoPorts', 'oid' => OID_UDP_NO_PORTS, 'value' => snmp_get_value(OID_UDP_NO_PORTS)],
    ['name' => 'udpInErrors', 'oid' => OID_UDP_IN_ERRORS, 'value' => snmp_get_value(OID_UDP_IN_ERRORS)],
    ['name' => 'udpOutDatagrams', 'oid' => OID_UDP_OUT_DATAGRAMS, 'value' => snmp_get_value(OID_UDP_OUT_DATAGRAMS)],
];


function clean_snmp_display_value($value)
{
    if ($value === null) {
        return 'N/A';
    }

    $value = trim((string) $value);
    $value = preg_replace('/^[A-Za-z0-9\-]+\s*:\s*/', '', $value);

    return $value === '' ? 'N/A' : $value;
}



function normalize_oid_key($oid)
{
    $oid = trim((string) $oid);

    if (strpos($oid, 'iso.') === 0) {
        $oid = '1.' . substr($oid, 4);
    }

    $oid = ltrim($oid, '.');

    return $oid;
}

$addressesRaw = snmp_real_walk_values(OID_UDP_LOCAL_ADDRESS);
$portsRaw = snmp_real_walk_values(OID_UDP_LOCAL_PORT);

$udpTable = [];



//  Method 1: Match by normalized OID index

if (!empty($addressesRaw) && !empty($portsRaw)) {
    $normalizedPorts = [];

    foreach ($portsRaw as $oid => $portValue) {
        $normalizedPorts[normalize_oid_key($oid)] = clean_snmp_display_value($portValue);
    }

    $addressBase = normalize_oid_key(OID_UDP_LOCAL_ADDRESS);
    $portBase = normalize_oid_key(OID_UDP_LOCAL_PORT);

    foreach ($addressesRaw as $oid => $addressValue) {
        $normalizedAddressOid = normalize_oid_key($oid);

        // Replace address base with port base to get matching port OID
        $expectedPortOid = preg_replace(
            '/^' . preg_quote($addressBase, '/') . '/',
            $portBase,
            $normalizedAddressOid
        );

        $udpTable[] = [
            'address' => clean_snmp_display_value($addressValue),
            'port' => $normalizedPorts[$expectedPortOid] ?? 'N/A',
        ];
    }
}

// Method 2: Fallback - pair by order if matching by OID failed

$allPortsMissing = !empty($udpTable);
if ($allPortsMissing) {
    foreach ($udpTable as $row) {
        if ($row['port'] !== 'N/A') {
            $allPortsMissing = false;
            break;
        }
    }
}

if ($allPortsMissing && !empty($addressesRaw) && !empty($portsRaw)) {
    $udpTable = [];

    $addressValues = array_values($addressesRaw);
    $portValues = array_values($portsRaw);

    $count = min(count($addressValues), count($portValues));

    for ($i = 0; $i < $count; $i++) {
        $udpTable[] = [
            'address' => clean_snmp_display_value($addressValues[$i]),
            'port' => clean_snmp_display_value($portValues[$i]),
        ];
    }
}

render_header('Page 2 - UDP Group');
?>

<section class="card">
    <h3>UDP Statistics Fields</h3>
    <table>
        <thead>
            <tr>
                <th>Object</th>
                <th>OID</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($udpStats as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['oid']) ?></td>
                    <td><?= htmlspecialchars(clean_snmp_display_value($row['value'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h3>UDP Table</h3>
    <?php if (empty($udpTable)): ?>
        <div class="alert error">Could not read the UDP table. Make sure the SNMP service is running and accessible.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>udpLocalAddress</th>
                    <th>udpLocalPort</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($udpTable as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td><?= htmlspecialchars($row['port']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php render_footer('page1_system.php', 'page3_snmp_get.php'); ?>