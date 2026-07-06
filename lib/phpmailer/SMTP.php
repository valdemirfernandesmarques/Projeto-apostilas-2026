<?php
namespace PHPMailer\PHPMailer;

class SMTP
{
    protected $smtp_conn;
    protected $error = ['error' => ''];
    protected $last_reply = '';
    protected $server_caps;
    public $Timeout = 300;

    public function connect($host, $port = 587, $timeout = 30, $options = []) {
        $this->smtp_conn = stream_socket_client($host . ":" . $port, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, stream_context_create($options));
        if ($this->smtp_conn) {
            $this->last_reply = fgets($this->smtp_conn, 512);
            return true;
        }
        return false;
    }

    public function sendCommand($command, $data, $expect) {
        fwrite($this->smtp_conn, $data . "\r\n");
        $this->last_reply = fgets($this->smtp_conn, 512);
        return (int)substr($this->last_reply, 0, 3) === $expect;
    }

    public function hello($host) { return $this->sendCommand('EHLO', "EHLO $host", 250); }
    public function startTLS() { return $this->sendCommand('STARTTLS', "STARTTLS", 220) && stream_socket_enable_crypto($this->smtp_conn, true, STREAM_CRYPTO_METHOD_TLS_CLIENT); }
    
    public function authenticate($user, $pass) {
        $this->sendCommand('AUTH LOGIN', "AUTH LOGIN", 334);
        $this->sendCommand('User', base64_encode($user), 334);
        return $this->sendCommand('Pass', base64_encode($pass), 235);
    }

    public function mail($from) { return $this->sendCommand('MAIL', "MAIL FROM: <$from>", 250); }
    public function recipient($to) { return $this->sendCommand('RCPT', "RCPT TO: <$to>", 250); }
    public function data($msg) { $this->sendCommand('DATA', "DATA", 354); fwrite($this->smtp_conn, $msg . "\r\n.\r\n"); $this->last_reply = fgets($this->smtp_conn, 512); return true; }
    public function getServerExt($name) { return true; }
    public function setTimeout($t) { $this->Timeout = $t; }
}