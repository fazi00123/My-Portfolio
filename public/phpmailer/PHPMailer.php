<?php
namespace PHPMailer\PHPMailer;

require_once __DIR__ . '/Exception.php';
require_once __DIR__ . '/SMTP.php';

class PHPMailer
{
    const CHARSET_ISO88591 = 'iso-8859-1';
    const CHARSET_UTF8 = 'utf-8';
    const ENCRYPTION_STARTTLS = 'tls';
    const ENCRYPTION_SMTPS = 'ssl';

    public $Priority;
    public $CharSet = 'utf-8';
    public $ContentType = 'text/html';
    public $Encoding = '8bit';
    public $ErrorInfo = '';
    public $From = 'root@localhost';
    public $FromName = 'Root User';
    public $Sender = '';
    public $Subject = '';
    public $Body = '';
    public $AltBody = '';

    public $Host = 'localhost';
    public $Port = 25;
    public $Helo = '';
    public $SMTPSecure = '';
    public $SMTPAuth = false;
    public $Username = '';
    public $Password = '';
    public $Timeout = 30;
    public $SMTPDebug = 0;
    public $SMTPOptions = [];

    protected $to = [];
    protected $cc = [];
    protected $bcc = [];
    protected $ReplyTo = [];
    protected $smtp = null;
    protected $Mailer = 'smtp';

    public function isSMTP()
    {
        $this->Mailer = 'smtp';
    }

    public function setFrom($address, $name = '', $auto = true)
    {
        $this->From = $address;
        $this->FromName = $name;
        if ($auto && empty($this->Sender)) {
            $this->Sender = $address;
        }
        return true;
    }

    public function addAddress($address, $name = '')
    {
        $this->to[] = [$address, $name];
        return true;
    }

    public function addReplyTo($address, $name = '')
    {
        $this->ReplyTo[] = [$address, $name];
        return true;
    }

    public function isHTML($ishtml = true)
    {
        if ($ishtml) {
            $this->ContentType = 'text/html';
        } else {
            $this->ContentType = 'text/plain';
        }
    }

    public function send()
    {
        try {
            if (empty($this->to)) {
                throw new Exception('Provide at least one recipient email address.');
            }

            if ($this->Mailer === 'smtp') {
                return $this->smtpSend();
            }

            return mail($this->to[0][0], $this->Subject, $this->Body);
        } catch (Exception $e) {
            $this->ErrorInfo = $e->errorMessage();
            return false;
        }
    }

    protected function smtpSend()
    {
        $this->smtp = new SMTP();
        $host = $this->Host;
        if ($this->SMTPSecure === self::ENCRYPTION_SMTPS) {
            $host = 'ssl://' . $host;
        }

        if (!$this->smtp->connect($host, $this->Port, $this->Timeout, $this->SMTPOptions)) {
            throw new Exception('SMTP connect() failed: ' . json_encode($this->smtp->getError()));
        }

        if (!$this->smtp->hello(gethostname())) {
            throw new Exception('EHLO/HELO failed');
        }

        if ($this->SMTPSecure === self::ENCRYPTION_STARTTLS) {
            if (!$this->smtp->startTLS()) {
                throw new Exception('TLS negotiation failed');
            }
            if (!$this->smtp->hello(gethostname())) {
                throw new Exception('EHLO/HELO failed after STARTTLS');
            }
        }

        if ($this->SMTPAuth) {
            if (!$this->smtp->authenticate($this->Username, $this->Password)) {
                throw new Exception('SMTP Authentication failed.');
            }
        }

        if (!$this->smtp->mail($this->From)) {
            throw new Exception('MAIL FROM failed: ' . json_encode($this->smtp->getError()));
        }

        foreach ($this->to as $toAddr) {
            if (!$this->smtp->recipient($toAddr[0])) {
                throw new Exception('RCPT TO failed for ' . $toAddr[0]);
            }
        }

        $header = $this->createHeader();
        $full_message = $header . "\r\n" . $this->Body;

        if (!$this->smtp->data($full_message)) {
            throw new Exception('DATA command failed');
        }

        $this->smtp->quit();
        return true;
    }

    protected function createHeader()
    {
        $headers = [];
        $headers[] = 'Date: ' . date('r');
        $headers[] = 'To: ' . $this->formatAddress($this->to[0]);
        $headers[] = 'From: ' . $this->formatAddress([$this->From, $this->FromName]);
        
        if (!empty($this->ReplyTo)) {
            $headers[] = 'Reply-To: ' . $this->formatAddress($this->ReplyTo[0]);
        }

        $headers[] = 'Subject: ' . $this->Subject;
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: ' . $this->ContentType . '; charset=' . $this->CharSet;
        $headers[] = 'Content-Transfer-Encoding: ' . $this->Encoding;

        return implode("\r\n", $headers);
    }

    protected function formatAddress($addr)
    {
        if (empty($addr[1])) {
            return '<' . $addr[0] . '>';
        }
        return '"' . addslashes($addr[1]) . '" <' . $addr[0] . '>';
    }
}
