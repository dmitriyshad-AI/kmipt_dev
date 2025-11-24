<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
?>
<?/*<div class="mess_before_form"><?=$arResult["FORM_ERRORS"]?><?=$arResult["FORM_NOTE"]?></div>*/?>

<?if ($arResult["isFormNote"] != "Y") {?>
	<div class="ajax-form">
		<?=$arResult["FORM_HEADER"]?>
		<input type="hidden" name="FORM_NAME" data-name="FORM_NAME" value="<?=$arResult['arForm']['NAME']?>" />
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
		
		<div class="row">
			<?foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
				if($FIELD_SID == 'SIMPLE_QUESTION_367') continue;
				if($FIELD_SID == 'DIRECTIONS') continue;
				
				$struct = current($arQuestion['STRUCTURE']);
				$name = 'form_' . $struct['FIELD_TYPE'] . '_' . $struct['ID'];
				$value = $arResult['arrVALUES'][$name] ?? '';
				?>
				<div class="col-lg-4">
					<div class="form-group">
						<input type="<?=$struct['FIELD_TYPE']?>"<?=$struct['FIELD_PARAM']?> name="<?=$name?>" data-name="<?=strtoupper($FIELD_SID)?>" value="<?=$value?>" class="form-control<?=!empty($arResult['arrVALUES']) && $arQuestion['REQUIRED'] == 'Y' && $value == '' ? ' is-invalid' : ''?>" />
					</div>
				</div>
				
			<?}?>
		</div>
		
		<?if($arResult["isUseCaptcha"] == "Y") {?>
			<div class="row">
				<div class="col-lg-4">
					<div class="form-group">
						<?=$arResult["CAPTCHA_IMAGE"]?>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="form-group">
						<?=$arResult["CAPTCHA_FIELD"]?>
					</div>
				</div>
			</div>
		<?}?>
		
		<div class="form-footer row align-items-center">
			<div class="col-auto">
				<input type="submit" name="web_form_submit" class="btn btn-primary" value="<?=$arResult['arForm']['BUTTON']?>">
			</div>
			<div class="col-auto">
				<label class="form-comment">
					<input type="checkbox" data-name="AGREEMENT" value="Y" checked="" required="" />
					Согласен на <a href="/upload/files/Soglasie-YNPK.pdf" target="_blank">обработку персональных данных</a>
				</label>
			</div>
		</div>
									
						
		<div class='data_personal'>*Согласен на обработку персональных данных</div>
		<?=$arResult["FORM_FOOTER"]?>
	</div>
<?} else {?>    
	<script type='text/javascript'>
		function openInNewTab(url) {
			var a = document.createElement("a");
			//a.target = "_blank";
			a.href = url;
			a.click();
		}
		console.log('form result = OK');
		var back_url = window.location.href;
		var url = '/forms_ok_message/?back_url='+back_url;
		location.href=url;
		//openInNewTab(url);
	</script>    
<?}?>

<?//print_code($arResult)?>