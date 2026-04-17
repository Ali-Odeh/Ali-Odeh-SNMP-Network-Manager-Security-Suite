SNMP Manager PHP Solution
=========================

Files:
- index.php
- page1_system.php
- page2_udp.php
- page3_snmp_get.php
- page4_snmp_walk.php
- config.php
- functions.php
- style.css

How to run with XAMPP:
1) Enable SNMP on Windows or on your target SNMP agent.
2) Set the community strings:
   - Read community: public
   - Write community: private
   You can change both inside config.php.
3) Enable the PHP SNMP extension in php.ini:
   extension=snmp
4) Restart Apache.
5) Copy the folder snmp_manager_solution into:
   C:\xampp\htdocs\
6) Open in browser:
  http://localhost/Net2_SNMP_Security/SNMP_Manager_P1/index.php

Notes:
- Page 1 uses snmp2_set() to modify sysContact, sysName, and sysLocation.
- Page 2 shows UDP statistics and the UDP listener table.
- Page 3 shows SNMP group statistics using snmp2_get().
- Page 4 shows SNMP group statistics using snmp2_walk().


