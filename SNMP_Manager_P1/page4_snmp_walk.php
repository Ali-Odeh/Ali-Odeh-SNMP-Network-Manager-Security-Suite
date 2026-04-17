<?php
require_once __DIR__ . '/functions.php';

$walkRows = snmp_walk_values('1.3.6.1.2.1.11');
$definitions = array_values(snmp_group_definitions());

$data = [];
foreach ($walkRows as $i => $value) {
    $name = $definitions[$i]['name'] ?? ('Object ' . ($i + 1));
    $oid = $definitions[$i]['oid'] ?? '1.3.6.1.2.1.11';
    $desc = $definitions[$i]['description'] ?? '';
    $data[] = [
        'name' => $name,
        'oid' => $oid,
        'description' => $desc,
        'value' => $value,
    ];
}

render_header('Page 4 - SNMP Group Statistics by WALK');
?>
<section class="card">
    <h3>Method 2: Using snmp2_walk()</h3>
    <p class="muted">
        This page walks the whole SNMP group using <code>snmp2_walk()</code> and displays the returned results in a
        table.
    </p>

    <?php if (empty($data)): ?>
        <div class="alert error">Could not walk the SNMP group. Check that the agent is reachable and the read community is
            correct.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>OID</th>
                    <th>Description</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['oid']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= htmlspecialchars($row['value']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<section class="card code-card">
    <h3>Walk Idea Used</h3>
    <pre><code>$rows = snmp2_walk($agent, $community, '1.3.6.1.2.1.11');
foreach ($rows as $value) {
    echo $value;
}</code></pre>
</section>
<?php render_footer('page3_snmp_get.php', 'index.php'); ?>