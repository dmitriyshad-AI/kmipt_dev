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
***********************************************************************************/
?>

<?if($arResult["QUESTIONS"]['DIRECTIONS']):?>
	<select class="inputselect modal_f" name="form_dropdown_DIRECTIONS" id="form_dropdown_DIRECTIONS">
		<?foreach($arResult["SECTIONS"] as $key => $arStructure):?>
			<option value="<?=$arStructure['NAME']?>"><?=$arStructure['NAME']?></option>
		<?endforeach?>
	</select>
<?endif?>


<input class="modal_f_hide" type="text" placeholder="" name="form_text_16" value="<?=$arResult['SECTIONS'][0]['NAME']?>" size="0" style="display: none;">
<?/*
<?if($USER->IsAdmin()):?>
<?if($arResult["QUESTIONS"]['DIRECTIONS']):?>
	<?if($USER->IsAdmin()) new dBug($arResult['SECTIONS']);?>
	<select class="inputselect" name="form_dropdown_DIRECTIONS" id="form_dropdown_DIRECTIONS">
		<?foreach($arResult["QUESTIONS"]['DIRECTIONS']['STRUCTURE'] as $key => $arStructure):?>
			<option value="<?=$arStructure['ID']?>"><?=$arStructure['MESSAGE']?></option>
		<?endforeach?>
	</select>
<?endif?>
<?endif?>
*/?>
<?/*
<?if($arResult["QUESTIONS"]['SIMPLE_QUESTION_367']):?>
	<select class="inputselect" name="form_dropdown_SIMPLE_QUESTION_367" id="form_dropdown_SIMPLE_QUESTION_367">
		<?foreach($arResult["QUESTIONS"]['SIMPLE_QUESTION_367']['STRUCTURE'] as $key => $arStructure):?>
			<option value="<?=$arStructure['ID']?>"><?=$arStructure['MESSAGE']?></option>
		<?endforeach?>
	</select>
<?endif?>
*/?>

<?
	foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion)
	{?>
		<?if($FIELD_SID == 'SIMPLE_QUESTION_367') continue;?>
		<?if($FIELD_SID == 'DIRECTIONS') continue;?>
		<?=$arQuestion["HTML_CODE"]?>
	<? 
	} //endwhile  
 
if($arResult["isUseCaptcha"] == "Y")
{
 /*
?>
<p><?=GetMessage("FORM_CAPTCHA_TABLE_TITLE")?></p><br>

<?*/?><br>
<?=$arResult["CAPTCHA_IMAGE"]?><br>
<?=$arResult["CAPTCHA_FIELD"]?>

<?
} // isUseCaptcha
?>


				<?=$arResult["SUBMIT_BUTTON"]?>
							
				
<div class='personal_modal'>*Согласен на обработку персональных данных</div>
<?=$arResult["FORM_FOOTER"]?>
<?
} //endif (isFormNote)
?>



<!-- <div class="result"> -->
<!-- 						<p>СПАСИБО!</p> -->
<!-- 						<p>Ваша заявка принята, мы свяжемся с Вами в ближайшее время!</p> -->
<!-- 					</div> -->
				