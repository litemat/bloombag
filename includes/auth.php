<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}
