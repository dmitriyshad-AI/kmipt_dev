<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();
?>


<div class="payment-form">


		<div class="payment-form-result"><?= $arResult["FORM_ERRORS"] ?><?= $arResult["FORM_NOTE"] ?></div>

		<?if ($arResult["isFormNote"] != "Y") {
			?>
			<div class="ajax-form">
				<?= $arResult["FORM_HEADER"] ?>
				<input type="hidden" name="FORM_NAME" data-name="FORM_NAME" value="<?=$arResult['arForm']['NAME']?>" />
	
				<? /*			 * *********************************************************************************
				form questions
				* ********************************************************************************* */ ?>
				<? if ($arResult["QUESTIONS"]['DIRECTIONS']): ?>
					<select class="inputselect bottom_f" name="form_dropdown_DIRECTIONS" id="form_dropdown_DIRECTIONS">
						<? foreach ($arResult["SECTIONS"] as $key => $arStructure): ?>
							<option value="<?= $arStructure['NAME'] ?>"><?= $arStructure['NAME'] ?></option>
						<? endforeach ?>
					</select>
				<? endif ?>
	
	
				<input class='bottom_f_hide' type="text" placeholder="" name="form_text_16" value="<?= $arResult['SECTIONS'][0]['NAME'] ?>" size="0" style="display: none;">
	
				<?
				foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
					
					$struct = current($arQuestion['STRUCTURE']);
					$name = 'form_' . $struct['FIELD_TYPE'] . '_' . $struct['ID'];
					$value = $arResult['arrVALUES'][$name] ?? '';
					
					if( current($arQuestion['STRUCTURE'])['FIELD_TYPE'] == 'hidden' ) {
						echo $arQuestion["HTML_CODE"];
					} else {?>
						<div class="form-group">
							<label><?=$arQuestion['CAPTION']?><?=$arQuestion['REQUIRED'] == 'Y' ? ' *' : ''?></label>
							<input type="<?=$struct['FIELD_TYPE']?>"<?=$struct['FIELD_PARAM']?> name="<?=$name?>" data-name="<?=strtoupper($FIELD_SID)?>" value="<?=$value?>" />
						</div>
					<?}
				} //endwhile  
				
				if ($arResult["isUseCaptcha"] == "Y") {
					/* ?>
	<p><?= GetMessage("FORM_CAPTCHA_TABLE_TITLE") ?></p><br><?*/?><br>
					<?= $arResult["CAPTCHA_IMAGE"] ?><br>
					<?= $arResult["CAPTCHA_FIELD"] ?>
	
					<?
				} // isUseCaptcha
				?>
				
				<?switch( $arParams['PAYMENT_FORM']['UF_XML_ID'] ) {
					case 'alfa-ano':
						$file_pers = 'Soglasie-ANO.pdf';
						break;
					case 'youkassa-nou':
						$file_pers = 'Soglasie-YNPK.pdf';
						break;
					default:
						$file_pers = 'Soglasie-YNPK.pdf';
						break;
				}?>
				<div class="form-check">
					<label>
						<input type="checkbox" data-name="AGREEMENT" value="Y" checked="" required="" />
						Согласен на <a href="/upload/files/<?=$file_pers?>" target="_blank">обработку персональных данных</a>
					</label>
				</div>
	
				<?= $arResult["SUBMIT_BUTTON"] ?>					
				<?= $arResult["FORM_FOOTER"] ?>
			</div>
		<?} else {
			$APPLICATION->IncludeComponent(
				"bitrix:form.result.view",
				$arParams['PAYMENT_FORM']['UF_TYPE'] == 7 ? 'payment-youkassa' : 'payment',
				Array(
					"CHAIN_ITEM_LINK" => "",
					"CHAIN_ITEM_TEXT" => "",
					"EDIT_URL" => "",
					"RESULT_ID" => $_REQUEST["RESULT_ID"],
					"SEF_MODE" => "N",
					"SHOW_ADDITIONAL" => "N",
					"SHOW_ANSWER_VALUE" => "N",
					"SHOW_STATUS" => "N"
				)
			);
		}?>
</div>