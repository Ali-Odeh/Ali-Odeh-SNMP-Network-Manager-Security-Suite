<?php
require_once __DIR__ . '/functions.php';

$stats = snmp_group_definitions();
foreach ($stats as $x => &$item) {
    $item['value'] = snmp_get_value($item['oid']);
    $item['x'] = $x;
}
unset($item);

render_header('Page 3 - SNMP Group Statistics by GET');
?>
<section class="card">
    <h3>Method 1: Using snmp2_get()</h3>
    <p class="muted">
        The code loops through the SNMP group OIDs <code>1.3.6.1.2.1.11.X</code>,
        where <code>X = 1..30</code> except <code>7</code> and <code>23</code>, then reads each value using GET.
    </p>
    <table>
        <thead>
            <tr>
                <th>X</th>
                <th>Name</th>
                <th>OID</th>
                <th>Description</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats as $item): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$item['x']) ?></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['oid']) ?></td>
                    <td><?= htmlspecialchars($item['description']) ?></td>
                    <td><?= htmlspecialchars($item['value']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card code-card">
    <h3>Loop Idea Used</h3>
    <pre><code>$skip = [7, 23];
for ($x = 1; $x &lt;= 30; $x++) {
    if (in_array($x, $skip, true)) {
        continue;
    }

    $oid = "1.3.6.1.2.1.11.$x.0";
    $value = snmp2_get($agent, $community, $oid);
}</code></pre>
</section>
<?php render_footer('page2_udp.php', 'page4_snmp_walk.php'); ?>
