<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();
?>

<? //echo 'form'; ?>




<div class="mess_before_form">
    <?= $arResult["FORM_ERRORS"] ?>
    <?= $arResult["FORM_NOTE"] ?>
</div>

<?
if ($arResult["isFormNote"] != "Y") {
    ?>
	<div class="ajax-form">
		<?= $arResult["FORM_HEADER"] ?>
		<input type="hidden" name="FORM_NAME" data-name="FORM_NAME" value="<?=$arResult['arForm']['NAME']?>" />
	
		<?
		/*     * *********************************************************************************
		form questions
		* ********************************************************************************* */
		?>
	
		<? if ($arResult["QUESTIONS"]['DIRECTIONS']): ?>
			<select class="inputselect modal_f" name="form_dropdown_DIRECTIONS" id="form_dropdown_DIRECTIONS">
				<? foreach ($arResult["SECTIONS"] as $key => $arStructure): ?>
					<option value="<?= $arStructure['NAME'] ?>"><?= $arStructure['NAME'] ?></option>
				<? endforeach ?>
			</select>
		<? endif ?>
	
	
		<input class="modal_f_hide" type="text" placeholder="" name="form_text_16" value="<?= $arResult['SECTIONS'][0]['NAME'] ?>" size="0" style="display: none;">
		<? /*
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
		*/ ?>
		<? /*
		<?if($arResult["QUESTIONS"]['SIMPLE_QUESTION_367']):?>
		<select class="inputselect" name="form_dropdown_SIMPLE_QUESTION_367" id="form_dropdown_SIMPLE_QUESTION_367">
		<?foreach($arResult["QUESTIONS"]['SIMPLE_QUESTION_367']['STRUCTURE'] as $key => $arStructure):?>
		<option value="<?=$arStructure['ID']?>"><?=$arStructure['MESSAGE']?></option>
		<?endforeach?>
		</select>
		<?endif?>
		*/ ?>
	
		<?
		foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
			
			$struct = current($arQuestion['STRUCTURE']);
			$name = 'form_' . $struct['FIELD_TYPE'] . '_' . $struct['ID'];
			$value = $arResult['arrVALUES'][$name] ?? '';
			?>
			<? if ($FIELD_SID == 'SIMPLE_QUESTION_367') continue; ?>
			<? if ($FIELD_SID == 'DIRECTIONS') continue; ?>
			<input type="<?=$struct['FIELD_TYPE']?>"<?=$struct['FIELD_PARAM']?> name="<?=$name?>" data-name="<?=strtoupper($FIELD_SID)?>" value="<?=$value?>" />
			<?
		} //endwhile  
	
		if ($arResult["isUseCaptcha"] == "Y") {
	
			/*?>
			<p><?= GetMessage("FORM_CAPTCHA_TABLE_TITLE") ?></p><br>
	
	<?*/?><br>
			<?= $arResult["CAPTCHA_IMAGE"] ?><br>
			<?= $arResult["CAPTCHA_FIELD"] ?>
	
			<?
		} // isUseCaptcha
		?>
		
		<div class="form-check">
			<label>
				<input type="checkbox" data-name="AGREEMENT" value="Y" checked="" required="" />
				Согласен на <a href="/upload/files/Soglasie-YNPK.pdf" target="_blank">обработку персональных данных</a>
			</label>
		</div>
	
	
		<?= $arResult["SUBMIT_BUTTON"] ?>
	
		<?= $arResult["FORM_FOOTER"] ?>
	</div>
<? } else { ?>    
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

<!-- <div class="result"> --> 
<!-- 						<p>СПАСИБО!</p> -->
<!-- 						<p>Ваша заявка принята, мы свяжемся с Вами в ближайшее время!</p> -->
<!-- 					</div> -->
