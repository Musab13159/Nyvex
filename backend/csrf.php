<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') json_response(405, ['message'=>'Methode niet toegestaan.']);
start_secure_session();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
json_response(200, ['token'=>$_SESSION['csrf_token']]);
