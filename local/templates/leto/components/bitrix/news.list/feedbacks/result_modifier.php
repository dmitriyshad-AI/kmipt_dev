<?
foreach($arResult['ITEMS'] as $key => $arItem) {
	
	if( $arItem['PROPERTIES']['PHOTO']['VALUE'] <> '' ) {
		
		$feedback['PHOTO'] = resize_image($arItem['PROPERTIES']['PHOTO']['VALUE'], 1200, 1200);
		
		if( $arItem['PROPERTIES']['URL']['VALUE'] <> '' ) {
			$feedback['URL'] = $arItem['PROPERTIES']['URL']['VALUE'];
		}
		
		$arResult['FEEDBACKS'][] = $feedback;
		
	}
}