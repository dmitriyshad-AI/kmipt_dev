<?php
// email-open.php
$now = date('Y-m-d H:i:s');
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

// ID устройства через cookie
if (!isset($_COOKIE['eo_id'])) {
	$deviceId = bin2hex(random_bytes(8));
	setcookie('eo_id', $deviceId, time() + 365*24*60*60, '/');
} else {
	$deviceId = $_COOKIE['eo_id'];
}

// Имя текущего файла без пути
$script = basename(__FILE__);
$logfile = preg_replace('/\.php$/', '.log', $script);
$logpath = __DIR__ . '/' . $logfile;
if (!file_exists($logpath)) {
	touch($logpath);
}
file_put_contents($logpath,
	"$now\t$deviceId\t$ip\t$ua\n",
	FILE_APPEND
);

// Отдаём прозрачный 1x1 PNG
header('Content-Type: image/png');
readfile(__DIR__.'/pixel.png');