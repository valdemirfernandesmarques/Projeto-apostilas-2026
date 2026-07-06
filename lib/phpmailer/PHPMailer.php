<?php
namespace PHPMailer\PHPMailer;

class PHPMailer
{
    public $Priority = null;
    public $CharSet = 'UTF-8';
    public $ContentType = 'text/plain';
    public $ErrorInfo = '';
    public $From = 'root@localhost';
    public $FromName = 'Root User';
    public $Subject = '';
    public $Body = '';
    public $WordWrap = 0;
    public $Mailer = 'smtp';
    public $Host = 'localhost';
    public $Port = 25;
    public $SMTPSecure = '';
    public $SMTPAuth = false;
    public $Username = '';
    public $Password = '';
    public $SMTPOptions = [];
    public $Timeout = 300;
    protected $smtp = null;
    protected $to = [];

    public function isSMTP() { $this->Mailer = 'smtp'; }
    public function isHTML($isHtml = true) { $this->ContentType = $isHtml ? 'text/html' : 'text/plain'; }
    
    public function setFrom($address, $name = '') {
        $this->From = $address;
        $this->FromName = $name;
        return true;
    }

    public function addAddress($address, $name = '') {
        $this->to[] = [$address, $name];
        return true;
    }

    public function getSMTPInstance() {
        if (!is_object($this->smtp)) { $this->smtp = new SMTP(); }
        return $this->smtp;
    }

    public function send() {
        try {
            $connection = $this->getSMTPInstance();
            $connection->setTimeout($this->Timeout);
            if (!$connection->connect($this->Host, $this->Port, $this->Timeout, $this->SMTPOptions)) { return false; }
            if ($connection->getServerExt('STARTTLS')) { $connection->startTLS(); }
            $connection->hello('localhost');
            if ($this->SMTPAuth && !$connection->authenticate($this->Username, $this->Password)) { return false; }
            if (!$connection->mail($this->From)) { return false; }
            foreach ($this->to as $recipient) { $connection->recipient($recipient[0]); }
            $header = "Date: " . date('D, j M Y H:i:s O') . "\r\n";
            $header .= "To: " . $this->to[0][0] . "\r\n";
            $header .= "From: " . $this->FromName . " <" . $this->From . ">\r\n";
            $header .= "Subject: " . $this->Subject . "\r\n";
            $header .= "Content-Type: " . $this->ContentType . "; charset=" . $this->CharSet . "\r\n\r\n";
            return $connection->data($header . $this->Body);
        } catch (Exception $e) {
            $this->ErrorInfo = $e->getMessage();
            return false;
        }
    }
}