<?
define("NEED_AUTH", 'Y');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Авторизация");
global $USER;

if (isset($_REQUEST["backurl"]) && strlen($_REQUEST["backurl"])>0) 
    LocalRedirect($backurl);
?>

<p>Вы авторизованы</p>

<?/*
	<?$APPLICATION->IncludeComponent("bitrix:system.auth.form","",Array(
	"REGISTER_URL" => "registration.php",
		  	"FORGOT_PASSWORD_URL" => "forget.php",
			"PROFILE_URL" => "/personal/profile/",
		 	"SHOW_ERRORS" => "Y" 
		 )
	);?>

<? if (!$USER->IsAuthorized()): ?>
	<? //$APPLICATION->IncludeComponent('bitrix:system.auth.authorize', '', array('AUTH_RESULT' => $APPLICATION->arAuthResult)); ?>
<? else: ?>
<? endif; ?>
*/?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>