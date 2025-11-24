<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
?>
<?if ($arResult["isFormErrors"] == "Y"):?><?=$arResult["FORM_ERRORS_TEXT"];?><?endif;?>

<?=$arResult["FORM_NOTE"]?>

<?if ($arResult["isFormNote"] != "Y") {?>
	<div class="custom-form">
		<?=$arResult["FORM_HEADER"]?>
		
		<?if( $arResult["FORM_DESCRIPTION"] <> '' ) {?>
			<p><?=$arResult["FORM_DESCRIPTION"]?></p>
		<?}?>
		
		<?foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
			$arAnswers = $arResult['arAnswers'][$FIELD_SID];
			?>
			<div class="form-group">
				<label class="form-label">
					<?=$arQuestion["CAPTION"]?><?if ($arQuestion["REQUIRED"] == "Y") {?><?=$arResult["REQUIRED_SIGN"];?><?}?>
				</label>
				<?foreach( $arAnswers as $arAnswer ) {
					switch( $arAnswer['FIELD_TYPE'] ) {
						case 'checkbox':
							$name = 'form_checkbox_' . $FIELD_SID;?>
							<label>
								<input type="checkbox" name="<?=$name?>[]" value="<?=$arAnswer['ID']?>"<?=isset($arResult['arrVALUES'][$name]) && in_array($arAnswer['ID'], $arResult['arrVALUES'][$name]) ? ' checked=""' : ''?>>
								<?=$arAnswer['MESSAGE']?>
							</label>
							<?break;
						case 'radio':
							$name = 'form_radio_' . $FIELD_SID;?>
							<label>
								<input type="radio" name="<?=$name?>" value="<?=$arAnswer['ID']?>"<?=isset($arResult['arrVALUES'][$name]) && $arResult['arrVALUES'][$name] == $arAnswer['ID'] ? ' checked=""' : ''?>>
								<?=$arAnswer['MESSAGE']?>
							</label>
							<?break;
						case 'email':
							$name = 'form_email_' . $arAnswer['ID'];?>
							<input type="email" name="<?=$name?>" value="<?=isset($arResult['arrVALUES'][$name]) ? $arResult['arrVALUES'][$name] : ''?>" class="form-control">
							<?break;
						default:
							$name = 'form_text_' . $arAnswer['ID'];?>
							<input type="text" name="<?=$name?>" value="<?=isset($arResult['arrVALUES'][$name]) ? $arResult['arrVALUES'][$name] : ''?>" class="form-control"<?=$FIELD_SID == 'PHONE' ? ' data-mask="+7 999 999-99-99"' : ''?>>
							<?break;
					}
				}?>
			</div>
		<?}?>
		
		<?if($arResult["isUseCaptcha"] == "Y") {?>
			<input type="hidden" name="captcha_sid" value="<?=htmlspecialcharsbx($arResult["CAPTCHACode"]);?>" /><img src="/bitrix/tools/captcha.php?captcha_sid=<?=htmlspecialcharsbx($arResult["CAPTCHACode"]);?>" width="180" height="40" />
			<input type="text" name="captcha_word" size="30" maxlength="50" value="" class="inputtext" />
		<?}?>
		
		<input <?=(intval($arResult["F_RIGHT"]) < 10 ? "disabled=\"disabled\"" : "");?> type="submit" name="web_form_submit" class="btn btn-primary" value="<?=$arResult["arForm"]["BUTTON"]?>" />
		
		<p>
		<?=$arResult["REQUIRED_SIGN"];?> - <?=GetMessage("FORM_REQUIRED_FIELDS")?>
		</p>
		<?=$arResult["FORM_FOOTER"]?>
	</div>
<?}?>