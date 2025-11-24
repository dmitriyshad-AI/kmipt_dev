<?

$formats = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_TYPE_ID' => $arResult['IBLOCK_TYPE_ID'], 'IBLOCK_CODE' => 'format', 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PREVIEW_TEXT', 'DETAIL_TEXT']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();  
	$formats[$arFields['ID']] = $arFields;
}

$directions = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_TYPE_ID' => $arResult['IBLOCK_TYPE_ID'], 'IBLOCK_CODE' => 'direction', 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_*']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();  
	$directions[$arFields['ID']] = $arFields;
}

foreach($arResult['ITEMS'] as $key => $arItem) {
	
	$format = $arItem['PROPERTIES']['FORMAT']['VALUE'];
	$direction = $arItem['PROPERTIES']['DIRECTION']['VALUE'];
	
	$min_price = 0;
	if( $arItem['PROPERTIES']['PRICE_MIN']['VALUE'] <> '' ) {
		$min_price = $arItem['PROPERTIES']['PRICE_MIN']['VALUE'];
	} else {
		if( is_array($arItem['PROPERTIES']['SMENAS']['DESCRIPTION']) && !empty($arItem['PROPERTIES']['SMENAS']['DESCRIPTION']) ) {
			foreach( $arItem['PROPERTIES']['SMENAS']['DESCRIPTION'] as $price_val ) {
				if( $min_price == 0 && $price_val > 0 || $price_val < $min_price ) {
					$min_price = $price_val;
				}
			}
		}
	}
		
	if( !isset($arResult['FORMATS'][$format]['ABOUT']) ) {
		$arResult['FORMATS'][$format]['ABOUT'] = $formats[$format];
	}
	if( $min_price > 0 && $min_price < $arResult['FORMATS'][$format]['ABOUT']['PRICE'] || !isset($arResult['FORMATS'][$format]['ABOUT']['PRICE']) ) {
		$arResult['FORMATS'][$format]['ABOUT']['PRICE'] = $min_price;
	}
		
	$arResult['FORMATS'][$format]['DIRECTIONS'][$direction]['ABOUT'] = $directions[$direction];
	$arResult['FORMATS'][$format]['DIRECTIONS'][$direction]['COURSES'][] = $arItem;
}

//print_code($arResult['FORMATS']);