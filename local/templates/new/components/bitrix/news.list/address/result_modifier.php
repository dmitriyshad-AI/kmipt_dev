<?php
foreach($arResult['ITEMS'] as &$arItem){
	
	if( $arItem['PROPERTIES']['PHOGRAPHY']['VALUE'] ) {
		foreach( $arItem['PROPERTIES']['PHOGRAPHY']['VALUE'] as $image_ID ) {
			$big = resize_image($image_ID, 1920, 1080, false);
			$small = resize_image($image_ID, 150, 150, true);
			$arItem['GALLERY'][] = [
				'SRC' => $small['SRC'],
				'WIDTH' => $small['WIDTH'],
				'HEIGHT' => $small['HEIGHT'],
				'BIG' => $big['SRC'],
			];
		}
	}
	
	
}