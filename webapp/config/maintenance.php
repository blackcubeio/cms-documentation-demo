<?php
/**
 * maintenance.php
 *
 * PHP Version 8.3+
 *
 * @author Philippe Gaultier <pgaultier@gmail.com>
 * @copyright 2010-2025 Blackcube
 * @license https://blackcube.io/en/license
 * @link https://blackcube.io
 */

$result = null;
if (YII_MAINTENANCE === true) {
    $allowedIp = preg_split('/\s*,\s*/', getstrenv('YII_MAINTENANCE_ALLOWED_IPS'));
    // $userIp =
    if (in_array($_SERVER['REMOTE_ADDR'], $allowedIp) === false) {
        $result = ['technical/maintenance'];
    }
}

return $result;
