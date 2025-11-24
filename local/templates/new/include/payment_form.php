<?php 
CModule::IncludeModule('iblock');

$courses = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'ID' => 'DESC'], ['IBLOCK_ID' => 8, 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y', 'PROPERTY_PAYMENT' => 13], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'PROPERTY_*']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();
	$arFields['PROPERTIES'] = $ob->GetProperties();
	
	$variants = [];
	foreach( $arFields['PROPERTIES']['VARIANT_OPLATU']['DESCRIPTION'] as $key => $val ) {
		$variants[] = [
			'NAME' => $val,
			'PRICE' => str_replace(' ', '', $arFields['PROPERTIES']['VARIANT_OPLATU']['VALUE'][$key])
		];
	}
	
	$courses[] = [
		'ID' => $arFields['ID'],
		'NAME' => $arFields['NAME'],
		'VARIANTS' => $variants
	];
}
?>
<div class="payment-form">
	<div class="form-group">
		<select class="course">
			<option disabled="" selected="">Выбрать курс</option>
			<?php foreach( $courses as $course ) {
				foreach( $course['VARIANTS'] as $key => $variant ) {?>
					<option data-id="<?=$course['ID']?>_<?=$key + 1?>" title="<?=$course['ID']?>" data-price="<?=$variant['PRICE']?>"><?=$course['NAME']?>: <?=$variant['NAME']?></option>
				<?php }
			} ?>
		</select>
	</div>
	<input type="hidden" class="courseName" placeholder="" readonly="">
	<div class="form-group">
		<label>Стоимость курса:</label><br>
		<input type="text" class="coursePrice" placeholder="Стоимость курса" readonly="">
	</div>
	<div class="form-group">
		<label>Ваше имя *:</label><br>
		<input type="text" class="clientName" placeholder="Ваше имя">
	</div>
	<div class="form-group">
		<label>Ваш email *:</label><br>
		<input type="text" class="clientEmail" placeholder="Ваш email">
	</div>
	<p>* —&nbsp;обязательные поля<br><br></p>
</div>
<script id="alfa-payment-script" charset="utf-8" type="text/javascript" src="https://pay2.alfabank.ru/assets/alfa-payment.js"></script>
<div id="alfa-payment-button" 
	data-token="ojnft4vm2vdsjbnj31jqqmop71" 
	data-amount-selector=".coursePrice" 
	data-client-info-selector=".clientName"
	data-email-selector=".clientEmail" 
	data-description-selector=".courseTitle" 
	data-version="1.0" 
	data-language="ru" 
	data-stages="1" 
	data-button-text="Оплатить" 
	data-return-url="https://kmipt.ru/payment/success.php" 
	data-fail-url="https://kmipt.ru/payment/error.php">
</div>