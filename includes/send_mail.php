<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function tmt_sanitize_text(string $v): string
{
  $v = trim($v);
  $v = strip_tags($v);
  $v = preg_replace('/\s+/', ' ', $v);
  return $v ?? '';
}

function tmt_is_valid_phone(string $phone): bool
{
  $digits = preg_replace('/\D+/', '', $phone);
  if ($digits === null) return false;
  $len = strlen($digits);
  return $len >= 8 && $len <= 15;
}

function tmt_smtp_send(string $to, string $subject, string $plainBody): bool
{
  $SMTP_CONFIG = null;
  $smtpConfigPath = __DIR__ . '/smtp_config.php';
  if (is_file($smtpConfigPath)) {
    /** @noinspection PhpIncludeInspection */
    $SMTP_CONFIG = require $smtpConfigPath;
  }

  $host = (string)($SMTP_CONFIG['host'] ?? 'smtp.hostinger.com');
  $port = (int)($SMTP_CONFIG['port'] ?? 587);
  $username = (string)($SMTP_CONFIG['username'] ?? '');
  $password = (string)($SMTP_CONFIG['password'] ?? '');

  if ($username === '' || $password === '') {
    return false;
  }

  $fromEmail = $username;
  $fromName  = SITE_NAME;

  $to = trim($to);
  if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) return false;

  $subject = trim($subject);
  if ($subject === '') $subject = 'Enquiry — ' . SITE_NAME;

  $plainBody = rtrim($plainBody) . "\r\n";

  $fromNameEnc = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
  $subjectEnc  = '=?UTF-8?B?' . base64_encode($subject) . '?=';

  $boundary = '=_tmt_' . bin2hex(random_bytes(12));
  $date = gmdate('D, d M Y H:i:s') . ' +0000';
  $messageId = '<' . bin2hex(random_bytes(12)) . '@' . preg_replace('/^.+@/', '', $fromEmail) . '>';

  $headers = [];
  $headers[] = "Date: {$date}";
  $headers[] = "Message-ID: {$messageId}";
  $headers[] = "From: {$fromNameEnc} <{$fromEmail}>";
  $headers[] = "To: <{$to}>";
  $headers[] = "Subject: {$subjectEnc}";
  $headers[] = "MIME-Version: 1.0";
  $headers[] = "Content-Type: multipart/alternative; boundary=\"{$boundary}\"";

  $body  = "--{$boundary}\r\n";
  $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
  $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
  $body .= $plainBody . "\r\n";
  $body .= "--{$boundary}--\r\n";

  $fp = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
  if (!$fp) return false;

  stream_set_timeout($fp, 20);

  $read = static function () use ($fp): string {
    $data = '';
    while (!feof($fp)) {
      $line = fgets($fp, 515);
      if ($line === false) break;
      $data .= $line;
      if (preg_match('/^\d{3} /', $line)) break;
    }
    return $data;
  };

  $send = static function (string $cmd) use ($fp): void {
    fwrite($fp, $cmd . "\r\n");
  };

  $expect = static function (string $resp, array $okPrefixes): bool {
    foreach ($okPrefixes as $p) {
      if (str_starts_with($resp, $p)) return true;
    }
    return false;
  };

  $resp = $read();
  if (!$expect($resp, ['220'])) {
    fclose($fp);
    return false;
  }

  $send('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
  $resp = $read();
  if (!$expect($resp, ['250'])) {
    $send('HELO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
    $resp = $read();
    if (!$expect($resp, ['250'])) {
      fclose($fp);
      return false;
    }
  }

  $send('STARTTLS');
  $resp = $read();
  if (!$expect($resp, ['220'])) {
    fclose($fp);
    return false;
  }

  $cryptoOk = @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
  if ($cryptoOk !== true) {
    fclose($fp);
    return false;
  }

  $send('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
  $resp = $read();
  if (!$expect($resp, ['250'])) {
    fclose($fp);
    return false;
  }

  $send('AUTH LOGIN');
  $resp = $read();
  if (!$expect($resp, ['334'])) {
    fclose($fp);
    return false;
  }
  $send(base64_encode($username));
  $resp = $read();
  if (!$expect($resp, ['334'])) {
    fclose($fp);
    return false;
  }
  $send(base64_encode($password));
  $resp = $read();
  if (!$expect($resp, ['235'])) {
    fclose($fp);
    return false;
  }

  $send('MAIL FROM:<' . $fromEmail . '>');
  $resp = $read();
  if (!$expect($resp, ['250'])) {
    fclose($fp);
    return false;
  }

  $send('RCPT TO:<' . $to . '>');
  $resp = $read();
  if (!$expect($resp, ['250', '251'])) {
    fclose($fp);
    return false;
  }

  $send('DATA');
  $resp = $read();
  if (!$expect($resp, ['354'])) {
    fclose($fp);
    return false;
  }

  $data = implode("\r\n", $headers) . "\r\n\r\n" . $body;
  $data = preg_replace("/\r\n\./", "\r\n..", $data) ?? $data;
  fwrite($fp, $data . "\r\n.\r\n");
  $resp = $read();

  $send('QUIT');
  fclose($fp);

  return $expect($resp, ['250']);
}

function tmt_send_enquiry(string $pageLabel, string $name, string $phone): bool
{
  $pageLabel = tmt_sanitize_text($pageLabel);
  $name = tmt_sanitize_text($name);
  $phone = tmt_sanitize_text($phone);

  $subject = "{$pageLabel} Enquiry — " . SITE_NAME;
  $body  = "New enquiry received:\n\n";
  $body .= "Page: {$pageLabel}\n";
  $body .= "Name: {$name}\n";
  $body .= "Phone: {$phone}\n\n";
  $body .= "Time: " . date('Y-m-d H:i:s') . "\n";
  $body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n";
  $body .= "URL: " . (SITE_URL . '/' . basename($_SERVER['PHP_SELF'])) . "\n";

  return tmt_smtp_send(CONTACT_RECIPIENT, $subject, $body);
}

function tmt_send_enquiry_fields(string $pageLabel, array $fields): bool
{
  $pageLabel = tmt_sanitize_text($pageLabel);

  $subject = "{$pageLabel} Enquiry — " . SITE_NAME;
  $body  = "New enquiry received:\n\n";
  $body .= "Page: {$pageLabel}\n";

  foreach ($fields as $k => $v) {
    $key = tmt_sanitize_text((string)$k);
    if ($key === '') continue;
    $val = is_string($v) ? tmt_sanitize_text($v) : tmt_sanitize_text((string)$v);
    $body .= "{$key}: {$val}\n";
  }

  $body .= "\n";
  $body .= "Time: " . date('Y-m-d H:i:s') . "\n";
  $body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n";
  $body .= "URL: " . (SITE_URL . '/' . basename($_SERVER['PHP_SELF'])) . "\n";

  return tmt_smtp_send(CONTACT_RECIPIENT, $subject, $body);
}

