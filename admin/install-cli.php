<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/bootstrap.php';
$c=kp_config(); $db=kp_db();
foreach(explode(';',file_get_contents(__DIR__.'/schema.sql')) as $sql) { if(trim($sql)!=='') $db->exec($sql); }
if ($db->query('SELECT COUNT(*) FROM admin_users')->fetchColumn()>0) { exit("Admin already configured.\n"); }
fwrite(STDOUT,"Enter a unique admin password (minimum 16 characters): ");
system('stty -echo'); try {$p=rtrim(fgets(STDIN),"\r\n");} finally {system('stty echo');}
if(strlen($p)<16) exit("\nPassword too short.\n");
$db->prepare('INSERT INTO admin_users(email,password_hash) VALUES (?,?)')->execute([$c['admin_email'],password_hash($p,PASSWORD_DEFAULT)]);
echo "\nInstallation complete.\n";
