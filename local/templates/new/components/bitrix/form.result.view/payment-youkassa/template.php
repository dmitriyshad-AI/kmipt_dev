<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?$fields = [];
foreach ($arResult['arrVALUES'] as $arQuestion) {
	$arQuestion = current($arQuestion);
	$fields[$arQuestion['SID']] = $arQuestion;
}
?>



<link rel="stylesheet" href="https://yookassa.ru/integration/simplepay/css/yookassa_construct_form.css?v=1.26.0">
<form class="yoomoney-payment-form" action="https://yookassa.ru/integration/simplepay/payment" method="post" accept-charset="utf-8">
	<div class="ym-products">
		<div class="ym-product">
			<div class="ym-product-line">
				<span class="ym-product-description"><span class="ym-product-count">1</span><?=$fields['smena']['USER_TEXT'] <> '' ? $fields['smena']['USER_TEXT'] : $fields['course']['USER_TEXT']?></span>
				<span class="ym-product-price" data-price="<?=$fields['price']['USER_TEXT']?>" data-id="<?=$arResult['ID']?>" data-count="1"><?=$fields['price']['USER_TEXT']?></span>
			</div>
			<input disabled="" type="hidden" name="text" value="<?=$fields['smena']['USER_TEXT'] <> '' ? $fields['smena']['USER_TEXT'] : $fields['course']['USER_TEXT']?>">
			<input disabled="" type="hidden" name="price" value="<?=$fields['price']['USER_TEXT']?>">
			<input disabled="" type="hidden" name="quantity" value="1">
			<input disabled="" type="hidden" name="paymentSubjectType" value="commodity">
			<input disabled="" type="hidden" name="paymentMethodType" value="full_prepayment">
			<input disabled="" type="hidden" name="tax" value="1">
		</div>
	</div>
	<input value="" type="hidden" name="ym_merchant_receipt">
	<div class="ym-customer-info">
		<input name="cps_email" class="ym-input ym-display-none" placeholder="Email" type="text" value="<?=$fields['email']['USER_TEXT']?>">
		<input name="cps_phone" class="ym-input ym-display-none" placeholder="Телефон" type="text" value="<?=$fields['phone']['USER_TEXT']?>">
		<input name="custName" class="ym-input ym-display-none" placeholder="ФИО" type="text" value="<?=$fields['name']['USER_TEXT']?>">
	</div>
	<div class="ym-hidden-inputs">
		<input name="shopSuccessURL" type="hidden" value="https://kmipt.ru/payment/success.php">
		<input name="shopFailURL" type="hidden" value="https://kmipt.ru/payment/error.php">
	</div>
	<input name="customerNumber" type="hidden" value="<?=$fields['course']['USER_TEXT']?> <?=$fields['smena']['USER_TEXT']?>">
	<div class="ym-payment-btn-block ym-before-line ym-align-space-between">
		<div class="ym-input-icon-rub ym-display-none">
			<input name="sum" placeholder="0.00" class="ym-input ym-sum-input ym-required-input" type="number" step="any" value="10000">
		</div>
		<button data-text="Оплатить" class="ym-btn-pay ym-result-price"><span class="ym-text-crop">Оплатить</span> <span class="ym-price-output"></span></button>
	</div>
	<input name="shopId" type="hidden" value="1156997">
</form>
<script src="https://yookassa.ru/integration/simplepay/js/yookassa_construct_form.js?v=1.26.0"></script>
<script>
	setTimeout(function(){
		$('.ym-btn-pay').click();
	}, 300);
</script>