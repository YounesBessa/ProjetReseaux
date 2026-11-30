<?php
/**
 * Configuration example.
 *
 * Copy this file to inc/config.php and adjust the values for your environment.
 * inc/config.php is ignored by git so real credentials never end up in the repository.
 * If inc/config.php does not exist, these defaults (XAMPP/MAMP-style local MySQL) are used.
 */
return [
    'db' => [
        'host'     => 'localhost',
        'name'     => 'onruntime',
        'user'     => 'root',
        'password' => '',
    ],
    // SMTP account used by ajax/forgot_password.php to send password-recovery e-mails.
    'smtp' => [
        'host'      => 'smtp.example.com',
        'port'      => 465,
        'secure'    => 'ssl',
        'username'  => 'no-reply@example.com',
        'password'  => 'change-me',
        'from'      => 'no-reply@example.com',
        'from_name' => 'OnRunTime',
    ],
];
