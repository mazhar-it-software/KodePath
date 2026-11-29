<?php
declare(strict_types=1);
header('Content-Type: application/json');header('Cache-Control: no-store');
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Strict','use_strict_mode'=>true]);
require dirname(__DIR__).'/admin/bootstrap.php';
function out($data,$code=200){http_response_code($code);echo json_encode($data);exit;}
try{
$db=kp_db();
if($_SERVER['REQUEST_METHOD']==='POST'){
if(($_SERVER['HTTP_ORIGIN']??'')!=='https://kodepath.online')out(['error'=>'Invalid origin'],403);
$m=trim((string)($_POST['message']??''));
if(!$m||strlen($m)>2000)out(['error'=>'Invalid message'],400);
if(time()-($_SESSION['chat_last']??0)<3)out(['error'=>'Please wait'],429);
if(empty($_SESSION['chat_token'])){
$t=bin2hex(random_bytes(32));$db->prepare('INSERT INTO chat_threads(token_hash) VALUES (?)')->execute([hash('sha256',$t)]);$_SESSION['chat_token']=$t;
}
$q=$db->prepare('SELECT id FROM chat_threads WHERE token_hash=? AND status=?');$q->execute([hash('sha256',$_SESSION['chat_token']),'open']);$id=$q->fetchColumn();
if(!$id)out(['error'=>'Conversation closed'],409);
$db->prepare("INSERT INTO chat_messages(thread_id,sender,message) VALUES (?,'visitor',?)")->execute([$id,$m]);$_SESSION['chat_last']=time();
}elseif($_SERVER['REQUEST_METHOD']!=='GET')out([],405);
if(empty($_SESSION['chat_token']))out(['messages'=>[]]);
$q=$db->prepare('SELECT m.sender,m.message,m.created_at FROM chat_messages m JOIN chat_threads t ON t.id=m.thread_id WHERE t.token_hash=? ORDER BY m.id DESC LIMIT 100');$q->execute([hash('sha256',$_SESSION['chat_token'])]);out(['messages'=>array_reverse($q->fetchAll())]);
}catch(Throwable $e){out(['error'=>'Chat unavailable'],503);}
