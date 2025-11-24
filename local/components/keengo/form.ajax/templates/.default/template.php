<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<form id="<?=$arResult["FORM"]["SID"]?>" class="ajax-form" action="<?=$arResult["FORM"]["AJAX_PATH"]?>" method="post">
	<div class="form-block">
		<p class="h4">Личные данные</p>
		<div class="row">
			<?if( isset($arResult['FIELDS']['student_name']) ) {
				$arField = $arResult['FIELDS']['student_name'];
				unset($arResult['FIELDS']['student_name']);?>
				<div class="col-12 col-md-4 col-lg-3">
					<div class="form-group">
						<input type="<?=$arField['TYPE']?>" placeholder="<?=$arField['TITLE']?><?=$arField['REQUIRED'] == 'Y' ? ' *' : ''?>" name="<?=$arField['NAME']?>"<?=isset($arField['VALUE']) && !empty($arField['VALUE']) ? ' value="' . $arField['VALUE'] . '"' : ''?> class="form-control">
					</div>
				</div>
			<?}?>
			<?if( isset($arResult['FIELDS']['class']) ) {
				$arField = $arResult['FIELDS']['class'];
				unset($arResult['FIELDS']['class']);?>
				<div class="col-12 col-md-4 col-lg-3">
					<div class="form-group">
						<select class="custom-select" name="<?=$arField['NAME']?>">
							<option selected="" disabled=""><?=$arField['TITLE']?></option>
							<?foreach( $arField['VALUE'] as $val ){?>
								<option value="<?=$val['ID']?>"><?=$val['MESSAGE']?></option>
							<?}?>
						</select>
					</div>
				</div>
			<?}?>
		</div>
		<div class="row">
			<?if( isset($arResult['FIELDS']['name']) ) {
				$arField = $arResult['FIELDS']['name'];
				unset($arResult['FIELDS']['name']);?>
				<div class="col-12 col-md-4 col-lg-3">
					<div class="form-group">
						<input type="<?=$arField['TYPE']?>" placeholder="<?=$arField['TITLE']?><?=$arField['REQUIRED'] == 'Y' ? ' *' : ''?>" name="<?=$arField['NAME']?>"<?=isset($arField['VALUE']) && !empty($arField['VALUE']) ? ' value="' . $arField['VALUE'] . '"' : ''?> class="form-control client-<?=$arField['NAME']?>">
					</div>
				</div>
			<?}?>
			<?if( isset($arResult['FIELDS']['phone']) ) {
				$arField = $arResult['FIELDS']['phone'];
				unset($arResult['FIELDS']['phone']);?>
				<div class="col-12 col-md-4 col-lg-3">
					<div class="form-group">
						<input type="<?=$arField['TYPE']?>" placeholder="<?=$arField['TITLE']?><?=$arField['REQUIRED'] == 'Y' ? ' *' : ''?>" name="<?=$arField['NAME']?>"<?=isset($arField['VALUE']) && !empty($arField['VALUE']) ? ' value="' . $arField['VALUE'] . '"' : ''?> class="form-control client-<?=$arField['NAME']?>">
					</div>
				</div>
			<?}?>
			<?if( isset($arResult['FIELDS']['email']) ) {
				$arField = $arResult['FIELDS']['email'];
				unset($arResult['FIELDS']['email']);?>
				<div class="col-12 col-md-4 col-lg-3">
					<div class="form-group">
						<input type="<?=$arField['TYPE']?>" placeholder="<?=$arField['TITLE']?><?=$arField['REQUIRED'] == 'Y' ? ' *' : ''?>" name="<?=$arField['NAME']?>"<?=isset($arField['VALUE']) && !empty($arField['VALUE']) ? ' value="' . $arField['VALUE'] . '"' : ''?> class="form-control client-<?=$arField['NAME']?>">
					</div>
				</div>
			<?}?>
		</div>
		<p class="form-agreement">* Обязательные для заполнения поля</p>
	</div>
	<div class="form-block">
		<p class="h4">Оплата</p>
		<div class="row">
			<div class="col-12 col-md-6">
				<div class="row">
					<?if( isset($arResult['FIELDS']['smenasCount']) ) {
						$arField = $arResult['FIELDS']['smenasCount'];
						unset($arResult['FIELDS']['smenasCount']);?>
						<div class="col-12 col-lg-6">
							<div class="form-group">
								<select class="custom-select" name="<?=$arField['NAME']?>">
									<?foreach( $arField['VALUE'] as $val ){?>
										<option value="<?=$val['ID']?>" data-value="<?=$val['VALUE']?>"><?=$val['MESSAGE']?></option>
									<?}?>
								</select>
							</div>
						</div>
					<?}?>
					<?/*if( isset($arResult['FIELDS']['discount']) ) {
						$arField = $arResult['FIELDS']['discount'];
						unset($arResult['FIELDS']['discount']);?>
						<div class="form-group">
							<?foreach( $arField['VALUE'] as $discount_key => $val ){;?>
								<div class="custom-control custom-radio custom-control-inline">
									<input type="<?=$arField['TYPE']?>" id="<?=$arField['NAME'] . '-' . $discount_key?>" name="<?=$arField['NAME']?>" value="<?=$val['ID']?>" data-value="<?=$val['VALUE']?>" class="custom-control-input"<?=$val['ID'] == end($arField['VALUE'])['ID'] ? ' checked=""' : ''?>>
									<label class="custom-control-label" for="<?=$arField['NAME'] . '-' . $discount_key?>"><?=$val['MESSAGE']?></label>
								</div>
							<?}?>
						</div>
					<?}*/?>
					<?if( isset($arResult['FIELDS']['promocode']) ) {
						$arField = $arResult['FIELDS']['promocode'];
						unset($arResult['FIELDS']['promocode']);?>
						<div class="col-12 col-lg-6">
							<div class="form-group">
								<input type="<?=$arField['TYPE']?>" placeholder="<?=$arField['TITLE']?><?=$arField['REQUIRED'] == 'Y' ? ' *' : ''?>" name="<?=$arField['NAME']?>"<?=isset($arField['VALUE']) && !empty($arField['VALUE']) ? ' value="' . $arField['VALUE'] . '"' : ''?> class="form-control" data-id="<?=IBLOCK_PROMOCODES?>">
							</div>
						</div>
					<?}?>
				</div>
			</div>
			<div class="col-12 col-md-6 text-right">
				<div class="price">
					<?foreach( $arResult['FIELDS'] as $arField ) {?>
						<input type="<?=$arField['TYPE']?>" name="<?=$arField['NAME']?>" value="<?=$arField['VALUE']?>" class="<?=$arField['NAME']?>">
					<?}?>
					<span class="old"><span class="val"></span> Руб</span> 
					<span class="full"><span class="val"></span> Руб</span>
				</div>
				<input type="submit" value="<?=$arResult["FORM"]["BUTTON"]?>" class="btn btn-primary" />
			</div>
		</div>
	</div>
</form>
<div class="loader">
	<div style="width:100%;height:100%">
		<div></div>
	</div>
</div>
<div id="<?=$arResult["FORM"]["RESPONSE_SID"]?>" class="response"></div>