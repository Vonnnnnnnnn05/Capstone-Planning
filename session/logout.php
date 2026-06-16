<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

logout();
redirect('session/login.php');
