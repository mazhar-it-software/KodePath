<?php
declare(strict_types=1);
header('Content-Type: application/json');header('Cache-Control: no-store');
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Strict','use_strict_mode'=>true]);
require dirname(__DIR__).'/admin/bootstrap.php';
function out($data,$code=200){http_response_code($code);echo json_encode($data);exit;}
try{
$db=kp_db();$db->exec("CREATE TABLE IF NOT EXISTS chat_contacts (thread_id BIGINT UNSIGNED PRIMARY KEY, name VARCHAR(150) NOT NULL, email VARCHAR(254) NOT NULL)");$db->exec("CREATE TABLE IF NOT EXISTS support_presence (id INT PRIMARY KEY,last_seen DATETIME NOT NULL)");$online=(bool)$db->query("SELECT COUNT(*) FROM support_presence WHERE last_seen >= NOW()-INTERVAL 2 MINUTE")->fetchColumn();
if($_SERVER['REQUEST_METHOD']==='POST'){
if(($_SERVER['HTTP_ORIGIN']??'')!==(!empty(kp_config()['preview_mode'])?'https://preview.kodepath.online':'https://kodepath.online'))out(['error'=>'Invalid origin'],403);
$m=trim((string)($_POST['message']??''));
if(!$m||strlen($m)>2000)out(['error'=>'Invalid message'],400);
if(time()-($_SESSION['chat_last']??0)<3)out(['error'=>'Please wait'],429);
if(empty($_SESSION['chat_token'])){
$t=bin2hex(random_bytes(32));$db->prepare('INSERT INTO chat_threads(token_hash) VALUES (?)')->execute([hash('sha256',$t)]);$_SESSION['chat_token']=$t;
}
$q=$db->prepare('SELECT id FROM chat_threads WHERE token_hash=? AND status=?');$q->execute([hash('sha256',$_SESSION['chat_token']),'open']);$id=$q->fetchColumn();
if(!$id)out(['error'=>'Conversation closed'],409);
$email=trim((string)($_POST['email']??''));$name=trim((string)($_POST['name']??''));
if($email!==''||$name!==''){if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>254||$name===''||strlen($name)>150)out(['error'=>'Invalid contact details'],400);$db->prepare("INSERT INTO chat_contacts VALUES (?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name),email=VALUES(email)")->execute([$id,$name,$email]);}
$db->prepare("INSERT INTO chat_messages(thread_id,sender,message) VALUES (?,'visitor',?)")->execute([$id,$m]);$_SESSION['chat_last']=time();
}elseif($_SERVER['REQUEST_METHOD']!=='GET')out([],405);
if(empty($_SESSION['chat_token']))out(['messages'=>[],'online'=>$online]);
$q=$db->prepare('SELECT m.sender,m.message,m.created_at FROM chat_messages m JOIN chat_threads t ON t.id=m.thread_id WHERE t.token_hash=? ORDER BY m.id DESC LIMIT 100');$q->execute([hash('sha256',$_SESSION['chat_token'])]);out(['messages'=>array_reverse($q->fetchAll()),'online'=>$online]);
}catch(Throwable $e){out(['error'=>'Chat unavailable'],503);}
