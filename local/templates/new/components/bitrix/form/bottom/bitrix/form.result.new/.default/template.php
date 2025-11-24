<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();
?>


<div class="form fex_form" id="footer-form">
    <div class="content">
        <h2>Записаться на курсы</h2>






        <div class="mess_before_form"><?= $arResult["FORM_ERRORS"] ?><?= $arResult["FORM_NOTE"] ?></div>
		<div class="ajax-form">
			<?
			if ($arResult["isFormNote"] != "Y") {
				?>
				<?= $arResult["FORM_HEADER"] ?>
	
				<? /*             * *********************************************************************************
				form questions
				* ********************************************************************************* */ ?>
				<?/* if ($arResult["QUESTIONS"]['DIRECTIONS']): ?>
					<select class="inputselect bottom_f" name="form_dropdown_DIRECTIONS" id="form_dropdown_DIRECTIONS">
						<? foreach ($arResult["SECTIONS"] as $key => $arStructure): ?>
							<option value="<?= $arStructure['NAME'] ?>"><?= $arStructure['NAME'] ?></option>
						<? endforeach ?>
					</select>
				<? endif */?>
				<?// Убрано по задаче от 05.07.2023?>
	
				<input type="hidden" name="FORM_NAME" data-name="FORM_NAME" value="<?=$arResult['arForm']['NAME']?>" />
				<input class='bottom_f_hide' type="text" placeholder="" name="form_text_16" value="<?= $arResult['SECTIONS'][0]['NAME'] ?>" size="0" style="display: none;">
	
				<?
				foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
					
					$struct = current($arQuestion['STRUCTURE']);
					$name = 'form_' . $struct['FIELD_TYPE'] . '_' . $struct['ID'];
					$value = $arResult['arrVALUES'][$name] ?? '';
					?>
					<? if ($FIELD_SID == 'SIMPLE_QUESTION_367') continue; ?>
					<? if ($FIELD_SID == 'DIRECTIONS') continue; ?>
					
					<input type="<?=$struct['FIELD_TYPE']?>"<?=$struct['FIELD_PARAM']?> name="<?=$name?>" data-name="<?=strtoupper($FIELD_SID)?>" value="<?=$value?>" />
				<? } ?>
				
				<center style="width: 100%;">
					<?
					if ($arResult["isUseCaptcha"] == "Y") {
						/* ?>
		<p><?= GetMessage("FORM_CAPTCHA_TABLE_TITLE") ?></p><br><?*/?><br>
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
				</center>
								
				<?= $arResult["FORM_FOOTER"] ?>
	
	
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
					var url = '/forms_ok_message/?back_url=' + back_url;
					location.href=url;
					//openInNewTab(url);
				</script>    
				<?
			}  //endif (isFormNote)
			?> 
		</div>


    </div>
</div>