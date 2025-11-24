<?php

if( $arResult['DETAIL_TEXT'] <> '' ) {
	
	$arResult['DETAIL_TEXT'] = str_replace(['http://kmipt.ru', 'https://kmipt.ru'], '', $arResult['DETAIL_TEXT']);
	
}

if( $arResult['PROPERTIES']['IMG_DETAIL']['VALUE'] <> '' ) {
	$image = CFile::ResizeImageGet($arResult['PROPERTIES']['IMG_DETAIL']['VALUE'], ['width' => 1152, 'height' => 9999], BX_RESIZE_IMAGE_PROPORTIONAL, true);
	$image_2x = CFile::ResizeImageGet($arResult['PROPERTIES']['IMG_DETAIL']['VALUE'], ['width' => $image['width'] * 2, 'height' => $image['height'] * 2], BX_RESIZE_IMAGE_PROPORTIONAL, true);
	
	$arResult['PROPERTIES']['IMG_DETAIL']['SRC'] = $image['src'];
	$arResult['PROPERTIES']['IMG_DETAIL']['WIDTH'] = $image['width'];
	$arResult['PROPERTIES']['IMG_DETAIL']['HEIGHT'] = $image['height'];
	$arResult['PROPERTIES']['IMG_DETAIL']['2X'] = $image_2x['src'];
	
}

if( $arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['VALUE'] <> '' ) {
	$image = CFile::ResizeImageGet($arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['VALUE'], ['width' => 335, 'height' => 999], BX_RESIZE_IMAGE_PROPORTIONAL, true);
	$image_2x = CFile::ResizeImageGet($arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['VALUE'], ['width' => $image['width'] * 2, 'height' => $image['height'] * 2], BX_RESIZE_IMAGE_PROPORTIONAL, true);
	
	$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['SRC'] = $image['src'];
	$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['WIDTH'] = $image['width'];
	$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['HEIGHT'] = $image['height'];
	$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['2X'] = $image_2x['src'];
	
}


$payment_forms = get_highload_rows(HBLOCK_PAYMENT_FORMS, ['UF_NAME', 'UF_SORT', 'UF_XML_ID', 'UF_ALFABANK', 'UF_TYPE'], null, [], 'UF_XML_ID');
if( $arResult['PROPERTIES']['PAYMENT_FORM']['VALUE'] <> '' ) {
	$arResult['PAYMENT_FORM'] = $payment_forms[$arResult['PROPERTIES']['PAYMENT_FORM']['VALUE']];
} else {
	$arResult['PAYMENT_FORM'] = current($payment_forms);
}