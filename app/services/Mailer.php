<?php

class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody): bool
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: noreply@sports-app.test'
        ];

        $success = @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
        self::logMessage($to, $subject, $htmlBody, $success);
        return $success;
    }

    private static function logMessage(string $to, string $subject, string $htmlBody, bool $sent): void
    {
        $dir = __DIR__ . '/../../storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $log = sprintf(
            "[%s] %s | TO: %s | SUBJECT: %s | STATUS: %s\n%s\n\n",
            date('Y-m-d H:i:s'),
            php_uname('n'),
            $to,
            $subject,
            $sent ? 'SENT' : 'LOGGED',
            strip_tags($htmlBody)
        );

        file_put_contents($dir . '/mail.log', $log, FILE_APPEND);
    }
}

