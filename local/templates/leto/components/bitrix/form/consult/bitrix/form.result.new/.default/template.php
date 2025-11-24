<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();
?>

<?=$arResult["FORM_ERRORS"]?><?=$arResult["FORM_NOTE"]?>

<div class="payment-form">
	<?if ($arResult["isFormNote"] != "Y") {?>
		<?=$arResult["FORM_HEADER"]?>
		<div class="row align-items-center">
			<?foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
				if( current($arQuestion['STRUCTURE'])['FIELD_TYPE'] == 'hidden' ) {
					echo $arQuestion["HTML_CODE"];
				} else {?>
					<div class="col-12 col-lg-3">
						<div class="form-group">
							<?=$arQuestion["HTML_CODE"] ?>
						</div>
					</div>
				<?}
			}?>
			<div class="col-12 col-lg-3">
				<div class="form-group">
					<input type="submit" name="web_form_submit" class="btn btn-outline-secondary" value="<?=$arResult['arForm']['BUTTON']?>">
				</div>
			</div>
		</div>
		
		<?if ($arResult["isUseCaptcha"] == "Y") {
			/* ?>
			<p><?= GetMessage("FORM_CAPTCHA_TABLE_TITLE") ?></p><br><?*/?><br/>
			<?= $arResult["CAPTCHA_IMAGE"] ?><br/>
			<?= $arResult["CAPTCHA_FIELD"] ?>
		<?}?>
		
		<p class="form-agreement">* Обязательные для заполнения поля <br> Заполнение формы является согласием на обработку персональных данных</p>
		
		<?= $arResult["FORM_FOOTER"] ?>
	<?}?>
</div>