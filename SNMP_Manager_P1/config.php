<?php
// Change these values to match your SNMP agent settings.
define('SNMP_HOST', '127.0.0.1');
define('SNMP_PORT', 161);
define('SNMP_TIMEOUT', 1000000); // microseconds
define('SNMP_RETRIES', 2);

define('SNMP_READ_COMMUNITY', 'public');
define('SNMP_WRITE_COMMUNITY', 'private');

define('SNMP_AGENT', SNMP_HOST . ':' . SNMP_PORT);

// Common OIDs
const OID_SYS_CONTACT  = '1.3.6.1.2.1.1.4.0';
const OID_SYS_NAME     = '1.3.6.1.2.1.1.5.0';
const OID_SYS_LOCATION = '1.3.6.1.2.1.1.6.0';

const OID_UDP_IN_DATAGRAMS  = '1.3.6.1.2.1.7.1.0';
const OID_UDP_NO_PORTS      = '1.3.6.1.2.1.7.2.0';
const OID_UDP_IN_ERRORS     = '1.3.6.1.2.1.7.3.0';
const OID_UDP_OUT_DATAGRAMS = '1.3.6.1.2.1.7.4.0';

const OID_UDP_LOCAL_ADDRESS = '1.3.6.1.2.1.7.5.1.1';
const OID_UDP_LOCAL_PORT    = '1.3.6.1.2.1.7.5.1.2';
