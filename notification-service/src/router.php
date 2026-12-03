<?php
declare(strict_types=1);

require_once __DIR__.'/Mailer.php';
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function connectDatabase(): PDO {
    return new PDO('mysql:host='.getenv('NOTIFICATION_DB_HOST').';dbname='.getenv('NOTIFICATION_DB_NAME').';charset=utf8mb4',getenv('NOTIFICATION_DB_USER'),getenv('NOTIFICATION_DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}

$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH) ?: '/';
if($path==='/health' && $_SERVER['REQUEST_METHOD']==='GET') {
    try { connectDatabase()->query('SELECT 1'); respond(200,['status'=>'ok','service'=>'notification-service','database'=>'reachable']); }
    catch(Throwable $e) { respond(503,['status'=>'unavailable','service'=>'notification-service']); }
}
if($path!=='/v1/notifications' || $_SERVER['REQUEST_METHOD']!=='POST') respond(404,['error'=>'not_found']);
$expected=(string)(getenv('NOTIFICATION_API_TOKEN') ?: '');
$authorization=(string)($_SERVER['HTTP_AUTHORIZATION'] ?? '');
if($expected==='' || !hash_equals('Bearer '.$expected,$authorization)) respond(401,['error'=>'unauthorized']);
$raw=file_get_contents('php://input');
$data=json_decode($raw ?: '',true);
if(!is_array($data) || !filter_var($data['to']??'',FILTER_VALIDATE_EMAIL) || !is_string($data['subject']??null) || !is_string($data['body']??null) || trim($data['subject'])==='' || trim($data['body'])==='') respond(422,['error'=>'invalid_payload']);
if(strlen($data['subject'])>250 || strlen($data['body'])>50000) respond(413,['error'=>'payload_too_large']);
$key=(string)($data['idempotency_key']??'');
if(!preg_match('/^[a-f0-9]{64}$/D',$key)) respond(422,['error'=>'invalid_idempotency_key']);
try {
    $pdo=connectDatabase();
    $pdo->exec('CREATE TABLE IF NOT EXISTS notification_deliveries (id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, idempotency_key CHAR(64) NOT NULL UNIQUE, recipient VARCHAR(254) NOT NULL, subject VARCHAR(250) NOT NULL, body MEDIUMTEXT NOT NULL, status VARCHAR(20) NOT NULL, attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0, last_error VARCHAR(120) NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, delivered_at DATETIME NULL, KEY ix_delivery_status_created(status,created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    $q=$pdo->prepare('SELECT id,status FROM notification_deliveries WHERE idempotency_key=:key');
    $q->execute(['key'=>$key]); $existing=$q->fetch();
    if($existing && $existing['status']==='delivered') respond(200,['status'=>'delivered','id'=>(int)$existing['id'],'idempotent_replay'=>true]);
    if(!$existing){
        $insert=$pdo->prepare('INSERT INTO notification_deliveries(idempotency_key,recipient,subject,body,status) VALUES(:key,:recipient,:subject,:body,"pending")');
        $insert->execute(['key'=>$key,'recipient'=>$data['to'],'subject'=>$data['subject'],'body'=>$data['body']]);
        $id=(int)$pdo->lastInsertId();
    } else { $id=(int)$existing['id']; }
    $claim=$pdo->prepare('UPDATE notification_deliveries SET status="sending",attempts=attempts+1,last_error=NULL WHERE id=:id AND status IN ("pending","failed")');
    $claim->execute(['id'=>$id]);
    if($claim->rowCount()!==1) respond(409,['error'=>'delivery_in_progress','id'=>$id]);
    try {
        (new Mailer())->send($data['to'],$data['subject'],$data['body']);
        $done=$pdo->prepare('UPDATE notification_deliveries SET status="delivered",delivered_at=NOW(),last_error=NULL WHERE id=:id');
        $done->execute(['id'=>$id]);
        respond(200,['status'=>'delivered','id'=>$id,'idempotent_replay'=>false]);
    } catch(Throwable $e) {
        $fail=$pdo->prepare('UPDATE notification_deliveries SET status="failed",last_error="SMTP delivery failed" WHERE id=:id');
        $fail->execute(['id'=>$id]);
        error_log('notification-service: delivery failed for record '.$id);
        respond(502,['error'=>'delivery_failed','id'=>$id]);
    }
} catch(Throwable $e) {
    error_log('notification-service: persistence or startup failure');
    respond(503,['error'=>'service_unavailable']);
}
