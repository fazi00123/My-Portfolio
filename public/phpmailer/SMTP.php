<?php
namespace PHPMailer\PHPMailer;

class SMTP
{
    const VERSION = '6.8.0';
    const DEFAULT_PORT = 25;
    const MAX_LINE_LENGTH = 998;
    const DEBUG_OFF = 0;
    const DEBUG_CLIENT = 1;
    const DEBUG_SERVER = 2;

    protected $smtp_conn;
    protected $error = [];
    protected $helo_rply;

    public function connect($host, $port = null, $timeout = 30, $options = [])
    {
        $this->error = [];
        if ($this->connected()) {
            $this->error = ['error' => 'Already connected to a server'];
            return false;
        }

        if (empty($port)) {
            $port = self::DEFAULT_PORT;
        }

        $errno = 0;
        $errstr = '';
        $socket_context = stream_context_create($options);

        $this->smtp_conn = @stream_socket_client(
            $host . ':' . $port,
            $errno,
            $errstr,
            $timeout,
            STREAM_CLIENT_CONNECT,
            $socket_context
        );

        if (!is_resource($this->smtp_conn)) {
            $this->error = [
                'error' => 'Failed to connect to server',
                'errno' => $errno,
                'errstr' => $errstr
            ];
            return false;
        }

        stream_set_timeout($this->smtp_conn, $timeout);
        $announce = $this->get_lines();
        return true;
    }

    public function startTLS()
    {
        if (!$this->sendCommand('STARTTLS', 'STARTTLS', 220)) {
            return false;
        }

        $crypto_method = STREAM_CRYPTO_METHOD_TLS_CLIENT;
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
            $crypto_method |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
        }
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
            $crypto_method |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
        }

        return @stream_socket_enable_crypto($this->smtp_conn, true, $crypto_method);
    }

    public function authenticate($username, $password, $authtype = 'LOGIN')
    {
        if (!$this->connected()) {
            return false;
        }

        switch ($authtype) {
            case 'PLAIN':
                if (!$this->sendCommand('AUTH PLAIN', 'AUTH PLAIN', 334)) {
                    return false;
                }
                if (!$this->sendCommand('User & Password', base64_encode("\0" . $username . "\0" . $password), 235)) {
                    return false;
                }
                break;
            case 'LOGIN':
                if (!$this->sendCommand('AUTH LOGIN', 'AUTH LOGIN', 334)) {
                    return false;
                }
                if (!$this->sendCommand('Username', base64_encode($username), 334)) {
                    return false;
                }
                if (!$this->sendCommand('Password', base64_encode($password), 235)) {
                    return false;
                }
                break;
            default:
                return false;
        }
        return true;
    }

    public function connected()
    {
        if (is_resource($this->smtp_conn)) {
            $sock_status = stream_get_meta_data($this->smtp_conn);
            if ($sock_status['timed_out']) {
                return false;
            }
            return true;
        }
        return false;
    }

    public function close()
    {
        $this->error = [];
        $this->helo_rply = null;
        if (is_resource($this->smtp_conn)) {
            fclose($this->smtp_conn);
            $this->smtp_conn = null;
        }
    }

    public function hello($host = '')
    {
        return $this->sendHello('EHLO', $host) || $this->sendHello('HELO', $host);
    }

    protected function sendHello($hello, $host)
    {
        $no_rcpt = $this->sendCommand($hello, $hello . ' ' . $host, 250);
        if ($no_rcpt) {
            $this->helo_rply = $this->get_lines();
        }
        return $no_rcpt;
    }

    public function mail($from)
    {
        return $this->sendCommand('MAIL FROM', 'MAIL FROM:<' . $from . '>', 250);
    }

    public function recipient($toaddress)
    {
        return $this->sendCommand('RCPT TO', 'RCPT TO:<' . $toaddress . '>', [250, 251]);
    }

    public function data($msg_data)
    {
        if (!$this->sendCommand('DATA', 'DATA', 354)) {
            return false;
        }

        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $msg_data));
        $field = substr($lines[0], 0, strpos($lines[0], ':'));
        $in_header = true;
        if (!empty($field) && strpos($field, ' ') === false) {
            $max_line_length = self::MAX_LINE_LENGTH;
        } else {
            $max_line_length = self::MAX_LINE_LENGTH - 2;
        }

        foreach ($lines as $line) {
            $lines_out = [];
            if ($in_header && $line === '') {
                $in_header = false;
            }
            while (strlen($line) > $max_line_length) {
                $pos = strrpos(substr($line, 0, $max_line_length), ' ');
                if (!$pos) {
                    $pos = $max_line_length - 1;
                    $lines_out[] = substr($line, 0, $pos);
                    $line = substr($line, $pos);
                } else {
                    $lines_out[] = substr($line, 0, $pos);
                    $line = substr($line, $pos + 1);
                }
            }
            $lines_out[] = $line;

            foreach ($lines_out as $line_out) {
                if (isset($line_out[0]) && $line_out[0] === '.') {
                    $line_out = '.' . $line_out;
                }
                fputs($this->smtp_conn, $line_out . "\r\n");
            }
        }

        return $this->sendCommand('DATA END', '.', 250);
    }

    public function quit()
    {
        $this->sendCommand('QUIT', 'QUIT', 221);
        $this->close();
    }

    public function getError()
    {
        return $this->error;
    }

    protected function sendCommand($commandline, $command, $expect)
    {
        if (!$this->connected()) {
            $this->error = ['error' => 'Called ' . $commandline . ' without being connected'];
            return false;
        }

        fputs($this->smtp_conn, $command . "\r\n");
        $reply = $this->get_lines();
        $code = substr($reply, 0, 3);

        if (!in_array((int)$code, (array)$expect, true)) {
            $this->error = [
                'error' => $commandline . ' command failed',
                'smtp_code' => $code,
                'detail' => substr($reply, 4)
            ];
            return false;
        }

        return true;
    }

    protected function get_lines()
    {
        $data = '';
        if (is_resource($this->smtp_conn)) {
            while (!feof($this->smtp_conn)) {
                $str = @fgets($this->smtp_conn, 515);
                $data .= $str;
                if (isset($str[3]) && $str[3] === ' ') {
                    break;
                }
            }
        }
        return $data;
    }
}
