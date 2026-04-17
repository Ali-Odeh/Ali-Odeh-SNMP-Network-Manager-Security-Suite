<?php
require_once __DIR__ . '/functions.php';
render_header('Main Page');
?>
<div class="grid two">
    <section class="card">
        <h3>Project Overview</h3>
        <p>
            This web application is an SNMP manager in PHP. It reads values from an SNMP agent,
            displays system information, shows the UDP group, and prints SNMP group statistics using
            both <code>snmp2_get()</code> and <code>snmp2_walk()</code>.
        </p>
    </section>

    <section class="card">
        <h3>Pages Included</h3>
        <ul class="clean-list">
            <li><strong>Page 1:</strong> sysContact, sysName, sysLocation with edit support</li>
            <li><strong>Page 2:</strong> UDP statistics and UDP listener table</li>
            <li><strong>Page 3:</strong> SNMP group statistics using GET</li>
            <li><strong>Page 4:</strong> SNMP group statistics using WALK</li>
        </ul>
    </section>
</div>


<?php render_footer(null, 'page1_system.php'); ?>