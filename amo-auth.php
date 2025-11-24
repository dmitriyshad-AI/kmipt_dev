<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if( !isset($_GET['code']) || $_GET['code'] == '' ) {
	die('Нет параметра code');
}

$code = $_GET['code'];

$amo = new AmoCRM($code);

echo 'Токен успешно получен и сохранён.';