<?php
declare(strict_types=1);
header('Cache-Control: no-store');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
if(time()-($_SESSION['kp_view']??0)<5){http_response_code(204);exit;}
$path=parse_url((string)($_POST['path']??''),PHP_URL_PATH);
if(!is_string($path)||!str_starts_with($path,'/')||strlen($path)>512||str_starts_with($path,'/admin')){http_response_code(400);exit;}
$ref=parse_url((string)($_POST['referrer']??''),PHP_URL_HOST);
require dirname(__DIR__).'/admin/bootstrap.php';
function kp_country(): ?string {
$c=kp_config();$code=$_SERVER['GEOIP_COUNTRY_CODE']??'';
if(!$code && !empty($c['geoip_trust_cloudflare']) && !empty($_SERVER['HTTP_CF_IPCOUNTRY']))$code=$_SERVER['HTTP_CF_IPCOUNTRY'];
if(!$code && function_exists('geoip_country_code_by_name') && filter_var($_SERVER['REMOTE_ADDR']??'',FILTER_VALIDATE_IP))$code=@geoip_country_code_by_name($_SERVER['REMOTE_ADDR']);
if(!$code && filter_var($_SERVER['REMOTE_ADDR']??'',FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)){
try{$file=$c['geoip_database']??'/usr/share/GeoIP/GeoIP2-Country.mmdb';$autoload=dirname(__DIR__).'/vendor/autoload.php';if(is_readable($file)&&is_readable($autoload)){require_once $autoload;$reader=new \MaxMind\Db\Reader($file);try{$record=$reader->get($_SERVER['REMOTE_ADDR']);$code=$record['country']['iso_code']??'';}finally{$reader->close();}}}catch(Throwable $ex){$code='';}
}
return is_string($code)&&preg_match('/^[A-Z]{2}$/D',$code)&&!in_array($code,['XX','ZZ'],true)?$code:null;
}
try{$db=kp_db();$db->exec("CREATE TABLE IF NOT EXISTS visitor_activity (visitor_hash CHAR(64) PRIMARY KEY, first_seen DATETIME NOT NULL, last_seen DATETIME NOT NULL, device VARCHAR(20) NOT NULL, INDEX(last_seen))");$_SESSION['kp_visitor']??=bin2hex(random_bytes(32));$device=preg_match('/Mobile|Android|iPhone/i',$_SERVER['HTTP_USER_AGENT']??'')?'Mobile':'Desktop / other';$db->prepare("INSERT INTO visitor_activity VALUES (?,NOW(),NOW(),?) ON DUPLICATE KEY UPDATE last_seen=NOW(),device=VALUES(device)")->execute([hash('sha256',$_SESSION['kp_visitor']),$device]);$db->prepare('INSERT INTO page_views(path,referrer_host,country) VALUES (?,?,?)')->execute([$path,is_string($ref)?substr($ref,0,255):null, kp_country()]);$db->exec("CREATE TABLE IF NOT EXISTS campaign_views (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, source VARCHAR(100), medium VARCHAR(100), campaign VARCHAR(100), created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, INDEX(created_at))");$source=substr((string)($_POST['utm_source']??''),0,100);$medium=substr((string)($_POST['utm_medium']??''),0,100);$campaign=substr((string)($_POST['utm_campaign']??''),0,100);if(($_POST['paid']??'')==='1'){$medium='cpc';if(!$source)$source='google';}if($source||$medium||$campaign)$db->prepare("INSERT INTO campaign_views(source,medium,campaign) VALUES (?,?,?)")->execute([$source,$medium,$campaign]);$_SESSION['kp_view']=time();}catch(Throwable $e){http_response_code(503);exit;}
http_response_code(204);
