<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<input type="hidden" class="answer_orderNumber" value="<?=$arParams['RESULT_ID']?>" readonly="">
<?
$res = '';
foreach ($arResult['arrVALUES'] as $arQuestion) {
	$arQuestion = current($arQuestion);
	
	if( in_array($arQuestion['SID'], ['name', 'phone', 'course']) ) {
		$res .= $arQuestion['USER_TEXT'] . ' ';
	}
	?>
	<input type="hidden" class="answer_<?=$arQuestion['SID']?>" value="<?=$arQuestion['USER_TEXT']?>" readonly="">
<?}?>
<textarea class="answer_result" style="display: none;"><?=$res?></textarea>

<script type='text/javascript'>
	$('#alfa-payment-button').show();
	setTimeout(function(){
		$('#alfa-payment__button').click();
	}, 500);
</script>