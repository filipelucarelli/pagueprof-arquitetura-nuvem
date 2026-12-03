<?php
declare(strict_types=1);

final class Mailer
{
    public function send(string $to,string $subject,string $body): void
    {
        $host=(string)getenv('SMTP_HOST'); $port=(int)(getenv('SMTP_PORT') ?: 587);
        $user=(string)getenv('SMTP_USER'); $pass=(string)getenv('SMTP_PASS');
        $from=(string)getenv('MAIL_FROM'); $name=preg_replace('/[\r\n]+/',' ',(string)(getenv('MAIL_FROM_NAME') ?: 'PagueProf'));
        $security=strtolower((string)(getenv('SMTP_SECURITY') ?: 'tls'));
        if($host==='' || !filter_var($from,FILTER_VALIDATE_EMAIL) || !filter_var($to,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('SMTP configuration invalid');
        if(!in_array($security,['tls','ssl','none'],true)) throw new RuntimeException('SMTP security mode invalid');
        $socket=@stream_socket_client(($security==='ssl'?'ssl://':'').$host.':'.$port,$errno,$errstr,15,STREAM_CLIENT_CONNECT,stream_context_create(['ssl'=>['verify_peer'=>true,'verify_peer_name'=>true,'SNI_enabled'=>true]]));
        if(!$socket) throw new RuntimeException('SMTP connection unavailable');
        stream_set_timeout($socket,20);
        try {
            $this->expect($socket,[220]); $this->command($socket,'EHLO notification-service.local',[250]);
            if($security==='tls') { $this->command($socket,'STARTTLS',[220]); if(!stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('TLS unavailable'); $this->command($socket,'EHLO notification-service.local',[250]); }
            if($user!=='') { $this->command($socket,'AUTH LOGIN',[334]); $this->command($socket,base64_encode($user),[334]); $this->command($socket,base64_encode($pass),[235]); }
            $this->command($socket,'MAIL FROM:<'.$from.'>',[250]); $this->command($socket,'RCPT TO:<'.$to.'>',[250,251]); $this->command($socket,'DATA',[354]);
            $encodedSubject='=?UTF-8?B?'.base64_encode($subject).'?='; $encodedName='=?UTF-8?B?'.base64_encode((string)$name).'?=';
            $body=str_replace('[[PIX_QR_IMAGE]]','[QR Pix não incorporado como imagem neste envio; use o Pix copia e cola abaixo.]',$body);
            $content=quoted_printable_encode(str_replace(["\r\n","\r"],"\n",$body)); $content=str_replace(["\r\n","\r"],"\n",$content); $content=str_replace("\n","\r\n",$content);
            $message='Date: '.date(DATE_RFC2822)."\r\nFrom: ".$encodedName.' <'.$from.">\r\nTo: <".$to.">\r\nSubject: ".$encodedSubject."\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n".$content."\r\n";
            $message=preg_replace('/(^|\r\n)\./','$1..',$message) ?? $message;
            fwrite($socket,$message.".\r\n"); $this->expect($socket,[250]); $this->command($socket,'QUIT',[221]);
        } finally { fclose($socket); }
    }
    private function command($socket,string $command,array $codes): string { fwrite($socket,$command."\r\n"); return $this->expect($socket,$codes); }
    private function expect($socket,array $codes): string
    {
        $response=''; do { $line=fgets($socket,515); if($line===false) throw new RuntimeException('SMTP response incomplete'); $response.=$line; } while(strlen($line)>=4 && $line[3]==='-');
        if(!in_array((int)substr($response,0,3),$codes,true)) throw new RuntimeException('SMTP server returned an error'); return $response;
    }
}
