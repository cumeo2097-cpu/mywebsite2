<?php
declare(strict_types=1);

namespace App\Core;

class SmtpMailer
{
    public static function sendGmail(string $smtpUser, string $smtpPass, string $toEmail, string $subject, string $htmlBody): array
    {
        $smtpUser = trim($smtpUser);
        $smtpPass = preg_replace('/\s+/', '', trim($smtpPass)) ?? '';
        $toEmail = trim($toEmail);

        if ($smtpUser === '' || $smtpPass === '') {
            return [
                'sent' => false,
                'mode' => 'queued_gmail_link',
                'note' => 'Chưa cấu hình Gmail App Password. Hệ thống đã lưu thư vào nhật ký và chuẩn bị liên kết mở thẳng ứng dụng Gmail.',
            ];
        }

        $fp = @stream_socket_client('tcp://smtp.gmail.com:587', $errno, $errstr, 10);
        if (!$fp) {
            return [
                'sent' => false,
                'mode' => 'queued_gmail_link',
                'note' => "Không kết nối được smtp.gmail.com:587 ($errstr). Đã lưu thư & sẵn sàng mở qua Gmail App.",
            ];
        }

        stream_set_timeout($fp, 10);
        $read = static function () use ($fp): string {
            $out = '';
            while (($line = fgets($fp, 515)) !== false) {
                $out .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $out;
        };
        $cmd = static function (string $c) use ($fp, $read): string {
            fwrite($fp, $c . "\r\n");
            return $read();
        };

        try {
            $greet = $read();
            if (!str_starts_with($greet, '220')) {
                throw new \RuntimeException('SMTP greet failed: ' . $greet);
            }
            $ehlo = $cmd('EHLO homepro.local');
            if (!str_starts_with($ehlo, '250')) {
                throw new \RuntimeException('EHLO failed: ' . $ehlo);
            }
            $tls = $cmd('STARTTLS');
            if (!str_starts_with($tls, '220')) {
                throw new \RuntimeException('STARTTLS refused: ' . $tls);
            }
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new \RuntimeException('TLS handshake failed');
            }
            $cmd('EHLO homepro.local');
            $auth = $cmd('AUTH LOGIN');
            if (!str_starts_with($auth, '334')) {
                throw new \RuntimeException('AUTH LOGIN refused: ' . $auth);
            }
            $uResp = $cmd(base64_encode($smtpUser));
            if (!str_starts_with($uResp, '334')) {
                throw new \RuntimeException('SMTP user rejected');
            }
            $pResp = $cmd(base64_encode($smtpPass));
            if (!str_starts_with($pResp, '235')) {
                throw new \RuntimeException('Gmail App Password bị từ chối: ' . trim($pResp));
            }
            $mf = $cmd('MAIL FROM:<' . $smtpUser . '>');
            if (!str_starts_with($mf, '250')) {
                throw new \RuntimeException('MAIL FROM rejected: ' . $mf);
            }
            $rt = $cmd('RCPT TO:<' . $toEmail . '>');
            if (!str_starts_with($rt, '250')) {
                throw new \RuntimeException('RCPT TO rejected: ' . $rt);
            }
            $dt = $cmd('DATA');
            if (!str_starts_with($dt, '354')) {
                throw new \RuntimeException('DATA refused: ' . $dt);
            }

            $encodedSubj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $headers = [
                'From: HOMEPRO® US Concierge <' . $smtpUser . '>',
                'To: <' . $toEmail . '>',
                'Subject: ' . $encodedSubj,
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $msg = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody)) . "\r\n.";
            $done = $cmd($msg);
            $cmd('QUIT');
            fclose($fp);

            if (!str_starts_with($done, '250')) {
                throw new \RuntimeException('Message delivery failed: ' . $done);
            }
            return [
                'sent' => true,
                'mode' => 'smtp_sent',
                'note' => 'Đã gửi trực tiếp qua Gmail SMTP TLS tới hộp thư ' . $toEmail,
            ];
        } catch (\Throwable $ex) {
            @fclose($fp);
            return [
                'sent' => false,
                'mode' => 'queued_gmail_link',
                'note' => 'SMTP fallback (' . $ex->getMessage() . ') — Đã lưu thư & mở liên kết Gmail Compose.',
            ];
        }
    }
}
