<?php
require_once __DIR__ . '/functions.php';

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sysContact = trim($_POST['sysContact'] ?? '');
    $sysName = trim($_POST['sysName'] ?? '');
    $sysLocation = trim($_POST['sysLocation'] ?? '');

    $ok1 = snmp_set_string_value(OID_SYS_CONTACT, $sysContact);
    $ok2 = snmp_set_string_value(OID_SYS_NAME, $sysName);
    $ok3 = snmp_set_string_value(OID_SYS_LOCATION, $sysLocation);

    if ($ok1 && $ok2 && $ok3) {
        $message = 'System values were updated successfully.';
    } else {
        $message = 'Update failed. Check SNMP write community, permissions, or the SNMP service.';
        $messageType = 'error';
    }
}

$sysContact  = snmp_get_value(OID_SYS_CONTACT, true);
$sysName     = snmp_get_value(OID_SYS_NAME, true);
$sysLocation = snmp_get_value(OID_SYS_LOCATION, true);

render_header('Page 1 - System Group');
?>
<section class="card">
    <h3>Editable System Information</h3>
    <p class="muted">
        This page displays only <code>sysContact</code>, <code>sysName</code>, and <code>sysLocation</code>.
        These values can be changed using SNMP SET.
    </p>

    <?php if ($message !== ''): ?>
        <div class="alert <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <label>
            <span>sysContact</span>
            <input type="text" name="sysContact" value="<?= htmlspecialchars($sysContact) ?>" required>
        </label>

        <label>
            <span>sysName</span>
            <input type="text" name="sysName" value="<?= htmlspecialchars($sysName) ?>" required>
        </label>

        <label>
            <span>sysLocation</span>
            <input type="text" name="sysLocation" value="<?= htmlspecialchars($sysLocation) ?>" required>
        </label>

        <button type="submit" class="btn">Save Changes</button>
    </form>
</section>

<section class="card">
    <h3>Current Values</h3>
    <table>
        <thead>
            <tr>
                <th>Object</th>
                <th>OID</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>sysContact</td>
                <td><?= htmlspecialchars(OID_SYS_CONTACT) ?></td>
                <td><?= htmlspecialchars($sysContact) ?></td>
            </tr>
            <tr>
                <td>sysName</td>
                <td><?= htmlspecialchars(OID_SYS_NAME) ?></td>
                <td><?= htmlspecialchars($sysName) ?></td>
            </tr>
            <tr>
                <td>sysLocation</td>
                <td><?= htmlspecialchars(OID_SYS_LOCATION) ?></td>
                <td><?= htmlspecialchars($sysLocation) ?></td>
            </tr>
        </tbody>
    </table>
</section>
<?php render_footer('index.php', 'page2_udp.php'); ?>
