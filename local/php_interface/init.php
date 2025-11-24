<?
// ROISTAT CODE BEGIN
$roistatFilePath = __DIR__ . '/../../roistat/Roistat.php';
if( file_exists($roistatFilePath) ) {
    require_once $roistatFilePath;
    Roistat::init();
}
// ROISTAT CODE END
require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/constants.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/helpers/print_code.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/helpers/resize_image.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/helpers/get_highload_rows.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/saveUtm.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/addFormData.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/generateYandexFeed.php');

require_once __DIR__ . '/classes/AmoCRM/AmoCRM.php';