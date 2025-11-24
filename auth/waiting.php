<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Авторизация");
?>

    <div class="info_message">
        Вам нужно подождать, пока администратор подтвердит вашу регистрацию на сайте.
    </div>
<?if (CSite::InGroup(array(USER_GROUP_NOT_ACEPTED))): ?>
<?else:?>
    <? //LocalRedirect('/'); ?>
<?endif;?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>