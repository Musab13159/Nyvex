<?php
declare(strict_types=1);
function nyvex_mail_html(string $to, string $subject, string $html, string $replyTo = ''): bool {
    $from = env_value('MAIL_FROM', 'no-reply@example.com');
    $fromName = env_value('MAIL_FROM_NAME', 'NYVEX');
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (is_file($autoload)) require_once $autoload;
    if (class_exists('PHPMailer\\PHPMailer\\PHPMailer') && env_value('SMTP_HOST')) {
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP(); $mail->Host = env_value('SMTP_HOST'); $mail->Port = (int)env_value('SMTP_PORT', '587');
            $mail->SMTPAuth = (bool)env_value('SMTP_USER'); $mail->Username = env_value('SMTP_USER', ''); $mail->Password = env_value('SMTP_PASS', '');
            $secure = strtolower((string)env_value('SMTP_SECURE', 'tls'));
            if ($secure === 'ssl') $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            elseif ($secure === 'tls') $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->CharSet = 'UTF-8'; $mail->setFrom($from, $fromName); $mail->addAddress($to); if ($replyTo && filter_var($replyTo,FILTER_VALIDATE_EMAIL)) $mail->addReplyTo($replyTo);
            $mail->isHTML(true); $mail->Subject = $subject; $mail->Body = $html; $mail->AltBody = trim(strip_tags(str_replace(['</p>','<br>','<br/>'],"\n",$html)));
            return $mail->send();
        } catch (Throwable $e) { error_log('NYVEX SMTP error: ' . $e->getMessage()); return false; }
    }
    $headers = ['MIME-Version: 1.0','Content-Type: text/html; charset=UTF-8','From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . ' <' . $from . '>'];
    if ($replyTo && filter_var($replyTo,FILTER_VALIDATE_EMAIL)) $headers[] = 'Reply-To: ' . $replyTo;
    return @mail($to, mb_encode_mimeheader($subject,'UTF-8'), $html, implode("\r\n",$headers));
}
function nyvex_send_contact_emails(array $r): array {
    $esc = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $rows = ['Naam'=>$r['first_name'].' '.$r['last_name'],'E-mailadres'=>$r['email'],'Onderwerp'=>$r['subject'],'Ontvangen (UTC)'=>$r['created_at']];
    $table = ''; foreach($rows as $label=>$value) $table .= '<tr><th style="padding:10px;text-align:left;color:#536158;border-bottom:1px solid #e6e9e5">'.$esc($label).'</th><td style="padding:10px;border-bottom:1px solid #e6e9e5">'.$esc($value).'</td></tr>';
    $message = nl2br($esc($r['message']));
    $base = '<div style="font:15px Arial,sans-serif;color:#17221a;background:#f5f0e6;padding:28px"><div style="max-width:640px;margin:auto;background:#fff;padding:30px"><h1 style="color:#123d2a">NYVEX<span style="color:#20c878">.</span></h1><h2 style="font-size:20px">Nieuw bericht via het contactformulier</h2><table style="width:100%;border-collapse:collapse">'.$table.'</table><h3>Bericht</h3><p style="white-space:pre-line">'.$message.'</p></div></div>';
    $owner = nyvex_mail_html('musabsever2007@gmail.com','Nieuw contactbericht – NYVEX',$base,$r['email']);
    $customerBody = '<div style="font:15px/1.7 Arial,sans-serif;color:#17221a;background:#f5f0e6;padding:28px"><div style="max-width:600px;margin:auto;background:#fff;padding:32px"><h1 style="color:#123d2a">NYVEX<span style="color:#20c878">.</span></h1><p>Hallo '.$esc($r['first_name']).',</p><p>Bedankt voor je bericht aan NYVEX. Ik heb je aanvraag goed ontvangen en bekijk je bericht. Ik neem zo snel mogelijk persoonlijk contact met je op.</p><p>Ik neem zo snel mogelijk persoonlijk contact met je op.</p><p>Met vriendelijke groet,<br>Musab<br><a href="mailto:musabsever2007@gmail.com">musabsever2007@gmail.com</a><br>06 86245636</p></div></div>';
    $customer = nyvex_mail_html($r['email'],'Bedankt voor je aanvraag bij NYVEX!',$customerBody);
    return ['owner'=>$owner,'customer'=>$customer];
}
