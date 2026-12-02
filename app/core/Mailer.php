<?php

class Mailer
{
    private static function readResponse($socket)
    {
        $response = '';
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) >= 4 && substr($line, 3, 1) === ' ') {
                break;
            }
        }
        return $response;
    }

    private static function sendCommand($socket, $command, $expectedPrefix)
    {
        fwrite($socket, $command . "\r\n");
        $response = self::readResponse($socket);
        if (strpos($response, (string)$expectedPrefix) !== 0) {
            throw new \RuntimeException("Error SMTP ({$command}): " . trim($response));
        }
        return $response;
    }

    public static function estaConfigurado()
    {
        $user = trim($_ENV['MAIL_USER'] ?? getenv('MAIL_USER') ?: '');
        $pass = trim($_ENV['MAIL_PASS'] ?? getenv('MAIL_PASS') ?: '');
        return ($user !== '' && $pass !== '');
    }

    public static function enviarHtml($destinatario, $asunto, $htmlCuerpo)
    {
        $host = trim($_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?: 'smtp.gmail.com');
        $port = (int)($_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?: 587);
        $user = trim($_ENV['MAIL_USER'] ?? getenv('MAIL_USER') ?: '');
        $pass = str_replace(' ', '', trim($_ENV['MAIL_PASS'] ?? getenv('MAIL_PASS') ?: ''));
        $from = trim($_ENV['MAIL_FROM'] ?? getenv('MAIL_FROM') ?: $user);
        $fromName = trim($_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'GymControl');

        if ($user === '' || $pass === '') {
            return ['status' => false, 'error' => 'Falta configurar MAIL_USER y MAIL_PASS en el archivo .env.'];
        }

        if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
            return ['status' => false, 'error' => 'El correo de destino no es válido.'];
        }

        $scheme = ($port === 465) ? 'ssl://' : 'tcp://';
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ]
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client($scheme . $host . ':' . $port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
        if (!$socket) {
            return ['status' => false, 'error' => "No se pudo conectar a {$host}:{$port} ({$errstr})."];
        }

        stream_set_timeout($socket, 15);

        try {
            $greeting = self::readResponse($socket);
            if (strpos($greeting, '220') !== 0) {
                throw new \RuntimeException('Respuesta inicial inválida del servidor SMTP: ' . trim($greeting));
            }

            self::sendCommand($socket, 'EHLO localhost', '250');

            if ($port === 587) {
                self::sendCommand($socket, 'STARTTLS', '220');
                $cryptoOk = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
                if (!$cryptoOk) {
                    throw new \RuntimeException('No se pudo iniciar cifrado TLS con el servidor SMTP.');
                }
                self::sendCommand($socket, 'EHLO localhost', '250');
            }

            self::sendCommand($socket, 'AUTH LOGIN', '334');
            self::sendCommand($socket, base64_encode($user), '334');
            self::sendCommand($socket, base64_encode($pass), '235');

            self::sendCommand($socket, "MAIL FROM:<{$from}>", '250');
            self::sendCommand($socket, "RCPT TO:<{$destinatario}>", '250');
            self::sendCommand($socket, 'DATA', '354');

            $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
            $encodedSubject = '=?UTF-8?B?' . base64_encode($asunto) . '?=';
            $bodyEncoded = chunk_split(base64_encode($htmlCuerpo));

            $headers = [
                "Date: " . date('r'),
                "From: {$encodedFromName} <{$from}>",
                "To: <{$destinatario}>",
                "Subject: {$encodedSubject}",
                "MIME-Version: 1.0",
                "Content-Type: text/html; charset=UTF-8",
                "Content-Transfer-Encoding: base64",
            ];

            $payload = implode("\r\n", $headers) . "\r\n\r\n" . $bodyEncoded . "\r\n.";
            fwrite($socket, $payload . "\r\n");
            $dataResp = self::readResponse($socket);
            if (strpos($dataResp, '250') !== 0) {
                throw new \RuntimeException('El servidor rechazó el mensaje: ' . trim($dataResp));
            }

            @fwrite($socket, "QUIT\r\n");
            fclose($socket);

            return ['status' => true];
        } catch (\Throwable $e) {
            @fclose($socket);
            return ['status' => false, 'error' => $e->getMessage()];
        }
    }

    public static function enviarCodigoRecuperacion($destinatario, $nombre, $codigo)
    {
        $nombreEsc = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
        $codigoEsc = htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8');

        $html = "
        <div style='font-family: Arial, Helvetica, sans-serif; background:#f1f5f9; padding:24px;'>
            <div style='max-width:460px; margin:0 auto; background:#0b1a30; color:#ffffff; border-radius:14px; padding:28px; border:1px solid #1d7afc;'>
                <div style='text-align:center; margin-bottom:18px;'>
                    <span style='font-size:24px; font-weight:800; color:#ffffff;'>Gym</span><span style='font-size:24px; font-weight:800; color:#1d9bf0;'>Control</span>
                    <div style='font-size:12px; color:#94a3b8; margin-top:4px;'>Recuperación de contraseña</div>
                </div>
                <p style='font-size:15px; color:#e2e8f0; margin:0 0 12px;'>Hola <strong>{$nombreEsc}</strong>,</p>
                <p style='font-size:14px; color:#cbd5e1; margin:0 0 18px; line-height:1.5;'>
                    Recibimos una solicitud para restablecer tu contraseña de administrador. Ingresá el siguiente código de verificación:
                </p>
                <div style='text-align:center; background:#10233f; border:1px solid #38bdf8; border-radius:10px; padding:16px; margin-bottom:18px;'>
                    <span style='font-size:32px; font-weight:800; letter-spacing:6px; color:#38bdf8;'>{$codigoEsc}</span>
                </div>
                <p style='font-size:12px; color:#94a3b8; margin:0;'>
                    Este código vence en 15 minutos. Si no realizaste esta solicitud, podés ignorar este mensaje.
                </p>
            </div>
        </div>";

        return self::enviarHtml($destinatario, 'GymControl - Código de recuperación', $html);
    }

    public static function ocultarEmail($email)
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        $local = $parts[0];
        $visibles = min(2, strlen($local));
        return substr($local, 0, $visibles) . str_repeat('*', max(3, strlen($local) - $visibles)) . '@' . $parts[1];
    }
}
