<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
?>
<?=$arResult["FORM_ERRORS"]?><?=$arResult["FORM_NOTE"]?>

<?if ($arResult["isFormNote"] != "Y") 
{
?>
<?=$arResult["FORM_HEADER"]?>

<?


/***********************************************************************************
						form questions
***********************************************************************************/
 
	foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion)
	{
		?><?=$arQuestion["HTML_CODE"]?><? 
	} //endwhile  
 
if($arResult["isUseCaptcha"] == "Y")
{
?>
<p><?=GetMessage("FORM_CAPTCHA_TABLE_TITLE")?></p><br>
<?=$arResult["CAPTCHA_IMAGE"]?><br>
<?=$arResult["CAPTCHA_FIELD"]?>

<?
} // isUseCaptcha
?>


				<?=$arResult["SUBMIT_BUTTON"]?>
				<?=$arResult["APPLY_BUTTON"]?>
			
				
<?=$arResult["REQUIRED_STAR"]?> - <?=GetMessage("FORM_REQUIRED_FIELDS")?>

<?=$arResult["FORM_FOOTER"]?>
<?
} //endif (isFormNote)
?>