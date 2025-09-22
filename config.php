<?php
## ---------------- Configuration Parameters ----------------------------------

error_reporting(0);

# Kannel HTTP interface endpoint
$server = "http://197.5.144.149:13000";

# Admin password for Kannel (from kannel.conf)
$admin_password = "admin123";                  

# Kannel status URL (matches status-password from kannel.conf)
$kannel_url = "{$server}/status.xml?password=admin123";

## ---------------- Configuration ends ----------------------------------------

$users_config = parse_ini_file(__DIR__."/users.ini", TRUE);
