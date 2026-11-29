<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['secure'=>true,'httponly'=>true,'samesite'=>'Strict','path'=>'/admin/']);
session_start();
header('Cache-Control: no-store'); header('X-Robots-Tag: noindex, nofollow'); header('X-Frame-Options: DENY');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
$error='';
try {
$db=kp_db();
if($_SERVER['REQUEST_METHOD']==='POST'){
if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))) {http_response_code(403);exit;}
if(isset($_POST['logout'])){session_destroy();header('Location: /admin/');exit;}
if(!empty($_SESSION['admin']) && isset($_POST['reply']) && time()-($_SESSION['seen']??0)<=1800){
$m=trim((string)($_POST['message']??''));$id=(int)($_POST['thread']??0);
if($m!=='' && strlen($m)<=2000 && $id>0){$db->prepare("INSERT INTO chat_messages(thread_id,sender,message) SELECT id,'admin',? FROM chat_threads WHERE id=? AND status='open'")->execute([$m,$id]);}
header('Location: /admin/');exit;
}
if(empty($_SESSION['admin'])){
if(time()<($_SESSION['retry']??0)){ $error='Please wait before retrying.'; }
else {
$q=$db->prepare('SELECT * FROM admin_users WHERE email=?');$q->execute([trim((string)($_POST['email']??''))]);$u=$q->fetch();
if($u && password_verify((string)($_POST['password']??''),$u['password_hash'])){session_regenerate_id(true);$_SESSION['admin']=$u['email'];$_SESSION['seen']=time();header('Location: /admin/');exit;}
$_SESSION['retry']=time()+5;$error='Invalid credentials.';
}}
}
if(isset($_SESSION['seen']) && time()-$_SESSION['seen']>1800){session_destroy();header('Location: /admin/');exit;}
if(!empty($_SESSION['admin'])){$_SESSION['seen']=time();$counts=[];foreach(['page_views','enquiries','chat_threads'] as $t){$counts[$t]=$db->query("SELECT COUNT(*) FROM ".$t)->fetchColumn();}$rows=$db->query('SELECT name,email,subject,message,status,created_at FROM enquiries ORDER BY id DESC LIMIT 50')->fetchAll();}
}catch(Throwable $ex){http_response_code(503);exit('Admin service unavailable. Check private configuration and database installation.');}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>KodePath Admin</title><style> *{box-sizing:border-box}body{margin:0;background:#eef3f7;color:#14283d;font:16px system-ui}header{background:#0b1d33;color:white;padding:24px;display:flex;justify-content:space-between;align-items:center}main{max-width:1200px;margin:auto;padding:30px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px}.card,article{background:white;padding:24px;border-radius:16px;margin-bottom:16px;box-shadow:0 4px 20px #14283d0b}.num{font-size:36px;font-weight:700}input,button{padding:12px;border:1px solid #bbcbd5;border-radius:8px;font:inherit}input{display:block;width:100%;margin:12px 0}button{background:#087f78;color:white;cursor:pointer}.login{max-width:420px;margin:60px auto}p{overflow-wrap:anywhere}header{position:sticky;top:0;z-index:2}main{max-width:1320px}h1{letter-spacing:-.04em;font-size:clamp(26px,4vw,42px)}.grid .card{border-top:4px solid #087f78}.card,article{border:1px solid #dce6ed}a{color:#087f78;font-weight:600}button:focus-visible,a:focus-visible,input:focus-visible{outline:3px solid #19b9ae;outline-offset:3px}@media(max-width:600px){main{padding:16px}header{padding:16px}.card,article{padding:16px}}</style><header><strong>KodePath · Control Center</strong><?php if(!empty($_SESSION['admin'])): ?><form method="post"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><button name="logout">Sign out</button></form><?php endif;?></header><main><?php if(empty($_SESSION['admin'])): ?><form class="card login" method="post"><h1>Admin sign in</h1><p><?=e($error)?></p><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><label>Email<input name="email" type="email" required autocomplete="username"></label><label>Password<input name="password" type="password" required autocomplete="current-password"></label><button>Sign in</button></form><?php else: ?><h1>Business overview</h1><p><a href="/admin/mail.php">Open mail center</a> · <a href="/admin/#chats">Customer chats</a> · <a href="/admin/#visitors">Visitor activity</a></p><p><?=e($_SESSION['admin'])?></p><div class="grid"><?php foreach(['page_views'=>'Page views','enquiries'=>'Enquiries','chat_threads'=>'Conversations'] as $k=>$label):?><div class="card"><?=e($label)?><div class="num"><?=e($counts[$k])?></div></div><?php endforeach;?></div><h2>Recent enquiries</h2><?php foreach($rows as $r):?><article><strong><?=e($r['subject'])?></strong><p><?=e($r['name'])?> · <?=e($r['email'])?> · <?=e($r['created_at'])?></p><p><?=nl2br(e($r['message']))?></p></article><?php endforeach;?><?php if(!$rows):?><p>No enquiries recorded yet.</p><?php endif;?><h2 id="chats">Customer chats</h2><?php foreach($db->query('SELECT id,status,created_at FROM chat_threads ORDER BY id DESC LIMIT 30') as $thread):?><article><strong>Conversation #<?=e($thread['id'])?></strong><?php $q=$db->prepare('SELECT sender,message,created_at FROM chat_messages WHERE thread_id=? ORDER BY id DESC LIMIT 50');$q->execute([$thread['id']]);foreach(array_reverse($q->fetchAll()) as $m):?><p><?=e($m['sender'])?>: <?=e($m['message'])?></p><?php endforeach;?><form method="post"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><input type="hidden" name="thread" value="<?=e($thread['id'])?>"><input name="message" maxlength="2000" required aria-label="Reply"><button name="reply">Send reply</button></form></article><?php endforeach;?><h2 id="visitors">Recent page views</h2><?php foreach($db->query('SELECT path,referrer_host,created_at FROM page_views ORDER BY id DESC LIMIT 50') as $v):?><article><?=e($v['path'])?> · <?=e($v['referrer_host'])?> · <?=e($v['created_at'])?></article><?php endforeach;?><?php endif;?></main></html>
