<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
?>
<div class="mess_before_form"><?=$arResult["FORM_ERRORS"]?><?=$arResult["FORM_NOTE"]?></div>

<?if ($arResult["isFormNote"] != "Y") 
{
?>
<?=$arResult["FORM_HEADER"]?>

<?


/***********************************************************************************
						form questions
***********************************************************************************/?>
<?if($arResult["QUESTIONS"]['DIRECTIONS']):?>
	<select class="inputselect top_f" name="form_dropdown_DIRECTIONS" id="form_dropdown_DIRECTIONS">
		<?foreach($arResult["SECTIONS"] as $key => $arStructure):?>
			<option value="<?=$arStructure['NAME']?>"><?=$arStructure['NAME']?></option>
		<?endforeach?>
	</select>
<?endif?>


<input class="top_f_hide" type="text" placeholder="" name="form_text_16" value="<?=$arResult['SECTIONS'][0]['NAME']?>" size="0" style="display: none;">
 
<?	foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion)
	{
		?>
		<?

		if($FIELD_SID == 'SIMPLE_QUESTION_367') continue;

?>
		<?if($FIELD_SID == 'DIRECTIONS') continue;?>
		<?=$arQuestion["HTML_CODE"]?><? 
	} //endwhile  
 
if($arResult["isUseCaptcha"] == "Y")
{

 /*
?>

<p><?=GetMessage("FORM_CAPTCHA_TABLE_TITLE")?></p><br>

<?*/?>
<?=$arResult["CAPTCHA_IMAGE"]?><br>
<?=$arResult["CAPTCHA_FIELD"]?>

<?
} // isUseCaptcha
?>


				<?=$arResult["SUBMIT_BUTTON"]?>
							
				
<div class='data_personal'>*Согласен на обработку персональных данных</div>
<?=$arResult["FORM_FOOTER"]?>
<?
} else {
?>    
<script type='text/javascript'>
    function openInNewTab(url) {
        var a = document.createElement("a");
        //a.target = "_blank";
        a.href = url;
        a.click();
    }
    console.log('form result = OK');
    var back_url = location.pathname;
    var url = '/forms_ok_message/?back_url='+back_url;
    location.href=url;
    //openInNewTab(url);
</script>    
<?    
}  //endif (isFormNote)
?> 

