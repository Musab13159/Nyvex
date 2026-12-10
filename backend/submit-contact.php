<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/mailer.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(405, ['message'=>'Methode niet toegestaan.']);
start_secure_session();
$respond = static fn(int $code, string $message) => json_response($code, ['message'=>$message]);
$sentToken = (string)($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sentToken)) $respond(419, 'De beveiligde sessie is verlopen. Vernieuw de pagina en probeer opnieuw.');
if (!empty($_POST['website'] ?? '')) $respond(200, 'Bedankt. Je aanvraag is ontvangen.');
$now = time();
if (!empty($_SESSION['last_submission']) && $now - (int)$_SESSION['last_submission'] < 60) $respond(429, 'Wacht even voordat je een nieuwe aanvraag verstuurt.');
$first = trim((string)($_POST['first_name'] ?? '')); $last = trim((string)($_POST['last_name'] ?? ''));
$email = trim((string)($_POST['email'] ?? '')); $subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? '')); $consent = (string)($_POST['privacy_consent'] ?? '') === '1';
if ($first === '' || mb_strlen($first) > 80 || $last === '' || mb_strlen($last) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || $subject === '' || mb_strlen($subject) > 150 || mb_strlen($message) < 20 || mb_strlen($message) > 5000 || !$consent) $respond(422, 'Controleer de verplichte velden en probeer het opnieuw.');
try {
    $pdo = database_connection();
    $stmt = $pdo->prepare('INSERT INTO contact_requests (first_name,last_name,email,subject,message,privacy_consent,created_at) VALUES (:first_name,:last_name,:email,:subject,:message,1,UTC_TIMESTAMP())');
    $stmt->execute(['first_name'=>$first,'last_name'=>$last,'email'=>$email,'subject'=>$subject,'message'=>$message]);
    $_SESSION['last_submission'] = $now; $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $request = ['first_name'=>$first,'last_name'=>$last,'email'=>$email,'subject'=>$subject,'message'=>$message,'created_at'=>gmdate('Y-m-d H:i:s') . ' UTC'];
    $mailResult = nyvex_send_contact_emails($request);
    if (!$mailResult['owner']) error_log('NYVEX: owner notification email could not be sent for request id ' . $pdo->lastInsertId());
    if (!$mailResult['customer']) error_log('NYVEX: customer confirmation email could not be sent for request id ' . $pdo->lastInsertId());
    $respond(200, 'Bedankt! Je aanvraag is ontvangen. Ik neem zo snel mogelijk persoonlijk contact met je op.');
} catch (Throwable $e) {
    error_log('NYVEX contact form error: ' . $e->getMessage());
    $respond(503, 'De aanvraag kon niet worden opgeslagen. Probeer het later opnieuw of mail naar musabsever2007@gmail.com.');
}
