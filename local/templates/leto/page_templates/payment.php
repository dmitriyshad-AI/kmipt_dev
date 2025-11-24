<?php CModule::IncludeModule('iblock');

$formats = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_ID' => IBLOCK_FORMATS, 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PREVIEW_TEXT', 'DETAIL_TEXT', 'IBLOCK_TYPE_ID']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();  
	$formats[$arFields['ID']] = $arFields;
}

$directions = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_ID' => IBLOCK_DIRECTIONS, 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_*']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();  
	$directions[$arFields['ID']] = $arFields;
}

$courses = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_ID' => IBLOCK_ID, 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_DIRECTION', 'PROPERTY_FORMAT', 'PROPERTY_CLASSES']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();
	
	$arFields['FORMAT'] = $formats[$arFields['PROPERTY_FORMAT_VALUE']];
	$arFields['DIRECTION'] = $directions[$arFields['PROPERTY_DIRECTION_VALUE']];
	
	$courses[] = $arFields;
}
?>
<div class="payment">
	<div class="container">
		<h2>Оплатить обучение онлайн</h2>
		<div class="form-block">
			<p class="h4">Выберите курс</p>
			<div class="row">
				<div class="col-12 col-md-4 col-lg-4">
					<div class="form-group">
						<select class="custom-select" name="course">
							<?foreach( $courses as $key => $course ) {?>
								<option value="<?=$course['FORMAT']['NAME']?> <?=$course['DIRECTION']['NAME']?> <?=$course['PROPERTY_CLASSES_VALUE']?>" data-id="course-<?=$course['ID']?>"><?=$course['FORMAT']['NAME']?> <?=$course['DIRECTION']['NAME']?> (<?=$course['PROPERTY_CLASSES_VALUE']?>)</option>
							<?}?>
						</select>
					</div>
				</div>
				<div class="col-12 col-md-4 col-lg-4">
					<div class="form-group">
						<select class="custom-select" name="courseSmena"></select>
					</div>
				</div>
			</div>
		</div>
		<?
			switch(SITE_ID) {
				case 'ws':
					$form_ID = 6;
					break;
				case 'ws':
					$form_ID = 7;
					break;
				default:
					$form_ID = 5;
					break;
			}
		?>
		<?$APPLICATION->IncludeComponent('keengo:form.ajax', '', ['FORM_ID' => $form_ID]);?>
		<script id="alfa-payment-script" charset="utf-8" type="text/javascript" src="https://pay2.alfabank.ru/assets/alfa-payment.js"></script>
		<div id="alfa-payment-button" style="display: none;"
			data-token="ojnft4vm2vdsjbnj31jqqmop71" 
			data-amount-selector=".coursePrice"
			data-client-info-selector=".client-name"
			data-email-selector=".client-email" 
			data-version="1.0" 
			data-language="ru" 
			data-stages="1" 
			data-button-text="Перейти к оплате">
		</div>
	</div>
</div>