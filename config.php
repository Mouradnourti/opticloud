<?php
/*
 * Opti Cloud — configuration.
 * Override any value in config.local.php (not committed), e.g.
 *   <?php $CONFIG['db_pass'] = 'secret';
 */
$CONFIG = array(
    'db_host' => 'localhost',
    'db_user' => 'root',
    'db_pass' => '',
    'db_name' => 'opticloud',
    'shop' => array(
        'name'    => 'Opti Cloud',
        'tagline' => 'Opticien · Lunetterie · Contactologie',
        'address' => '24 Boulevard Zerktouni, Casablanca',
        'phone'   => '05 22 48 30 12',
        'email'   => 'contact@opticloud.ma',
        'ice'     => '002345678000091',
    ),
);

if (file_exists(dirname(__FILE__) . '/config.local.php')) {
    include dirname(__FILE__) . '/config.local.php';
}
