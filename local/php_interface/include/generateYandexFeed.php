<?
if( !function_exists('generateYandexFeed') ) {
	function generateYandexFeed() {
		
		if(CModule::IncludeModule('iblock')) {
			
			$yandex_categories = get_highload_rows(4, ['*'], null, [], 'UF_XML_ID');
			
			$db_list = CIBlockSection::GetList(['SORT' => 'ASC'], ['IBLOCK_ID' => 8, 'GLOBAL_ACTIVE'=>'Y'], true, ['ID', 'NAME', 'SECTION_PAGE_URL']);
			$arSections = [];
			while($arSection = $db_list->GetNext()) {
				$arSections[$arSection['ID']] = $arSection;
			}
			
			$xml = '';
			$xml .= '<yml_catalog date="' . date('Y-m-d H:i') . '">' . PHP_EOL;
				$xml .= '	<shop>' . PHP_EOL;
					$xml .= '		<name>УНПК МФТИ</name>' . PHP_EOL;
					$xml .= '		<company></company>' . PHP_EOL;
					$xml .= '		<url>https://kmipt.ru/</url>' . PHP_EOL;
					$xml .= '		<email>edu@kmipt.ru</email>' . PHP_EOL;
					$xml .= '		<picture>https://kmipt.ru/bitrix/templates/new/img/logo5.png</picture>' . PHP_EOL;
					$xml .= '		<description>Учебно-научно-производственный комплекс Московского физико-технического института</description>' . PHP_EOL;
					$xml .= '		<currencies>' . PHP_EOL;
					$xml .= '			<currency id="RUR" rate="1"/>' . PHP_EOL;
					$xml .= '		</currencies>' . PHP_EOL;
					
					$xml .= '		<offers>' . PHP_EOL;
					
					$items_res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_ID' => 8, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y', '!PROPERTY_YANDEX_CATEGORY' => false, '!PROPERTY_PROGRAM' => false, '!PROPERTY_DURATION' => false, '!PROPERTY_DURATION_UNIT' => false, '!PREVIEW_TEXT' => false], false, false, ['*']);
					while($items_ob = $items_res->GetNextElement()) {
						$arItem = $items_ob->GetFields();
						$arItem['PROPERTIES'] = $items_ob->GetProperties();
						
// 						print_code($arItem['PREVIEW_TEXT']);
						
						if( isset($arSections[$arItem['IBLOCK_SECTION_ID']]) ) {
							
							$arSections[$arItem['IBLOCK_SECTION_ID']]['HAS_ITEMS'] = true;
						
							$xml .= '			<offer id="' . $arItem['ID'] . '">' . PHP_EOL;
							$xml .= '				<name>' . $arItem['NAME'] . '</name>' . PHP_EOL;
							$xml .= '				<url>https://kmipt.ru' . $arItem['DETAIL_PAGE_URL'] . '</url>' . PHP_EOL;
							
							if( $arItem['PROPERTIES']['YANDEX_CATEGORY']['VALUE'] <> '' && isset($yandex_categories[$arItem['PROPERTIES']['YANDEX_CATEGORY']['VALUE']]) ) {
								$yandex_category = $yandex_categories[$arItem['PROPERTIES']['YANDEX_CATEGORY']['VALUE']];
								
								$xml .= '				<categoryId>' . $yandex_category['UF_SORT'] . '</categoryId>' . PHP_EOL;
							}
							
							$xml .= '				<set-ids>s' . $arItem['IBLOCK_SECTION_ID'] . '</set-ids>' . PHP_EOL;
							
							
							$xml .= '				<price>' . str_replace(' ', '', current($arItem['PROPERTIES']['VARIANT_OPLATU']['VALUE'])) . '</price>' . PHP_EOL;
							$xml .= '				<currencyId>RUR</currencyId>' . PHP_EOL;
							
							if( $arItem['PROPERTIES']['CLASS']['VALUE_XML_ID'] <> '' ) {
								$classes = [];
								foreach( $arItem['PROPERTIES']['CLASS']['VALUE_XML_ID'] as $class ) {
									$classes[] = str_replace('cl', '', $class);
								}
								$xml .= '				<param name="Классы">' . implode(',', $classes) . '</param>' . PHP_EOL;
							}
							
							if( $arItem['PROPERTIES']['DURATION']['VALUE'] <> '' && $arItem['PROPERTIES']['DURATION_UNIT']['VALUE'] <> '' ) {
								$yandex_units = get_highload_rows(5, ['UF_XML_ID', 'UF_YANDEX'], null, [], 'UF_XML_ID');
								$xml .= '				<param name="Продолжительность" unit="' . $yandex_units[$arItem['PROPERTIES']['DURATION_UNIT']['VALUE']]['UF_YANDEX'] . '">' . $arItem['PROPERTIES']['DURATION']['VALUE'] . '</param>' . PHP_EOL;
							}
							
							if( $arItem['PROPERTIES']['PROGRAM']['VALUE'] <> '' ) {
								foreach( $arItem['PROPERTIES']['PROGRAM']['VALUE'] as $pr_key => $program ) {
									[$unit, $hours] = explode('|', $arItem['PROPERTIES']['PROGRAM']['DESCRIPTION'][$pr_key]);
									$unit = trim($unit);
									$hours = trim($hours);
									$xml .= '				<param name="План" order="' . ( $pr_key + 1 ) . '"' . ( $unit <> '' ? ' unit="' . $unit . '"' : '' ) . ( $hours <> '' ? ' hours="' . $hours . '"' : '' ) . '>' . $program . '</param>' . PHP_EOL;
								}
							}
							
							$xml .= '				<param name="Формат обучения">С преподавателем</param>' . PHP_EOL;
							
							if( $arItem['PREVIEW_PICTURE'] <> '' ) {
								$file = CFile::GetFileArray($arItem['PREVIEW_PICTURE']);
								$xml .= '				<picture>https://kmipt.ru' . $file['SRC'] . '</picture>' . PHP_EOL;
							}
							
							$xml .= '				<description>' . preg_replace('/[\s]{2,}/', ' ', str_replace(['<br>', PHP_EOL, '&nbsp;'], ' ', strip_tags($arItem['PREVIEW_TEXT']))) . '</description>' . PHP_EOL;
							
							$xml .= '			</offer>' . PHP_EOL;
						
						}
						
					}
					
					$xml .= '		</offers>' . PHP_EOL;
					
					$xml .= '		<sets>' . PHP_EOL;
						foreach( $arSections as $arSection ) {
							if( $arSection['HAS_ITEMS'] ) {
								$xml .= '			<set id="s' . $arSection['ID'] . '">' . PHP_EOL;
								$xml .= '				<name>' . $arSection['NAME'] . '</name>' . PHP_EOL;
								$xml .= '				<url>https://kmipt.ru' . $arSection['SECTION_PAGE_URL'] . '</url>' . PHP_EOL;
								$xml .= '			</set>' . PHP_EOL;
							}
						}
					$xml .= '		</sets>' . PHP_EOL;
					
				$xml .= '	</shop>' . PHP_EOL;
			$xml .= '</yml_catalog>';
			
			print_code(htmlspecialchars($xml));
			
			$xml = mb_convert_encoding($xml, 'utf-8', 'windows-1251');
			
			$path = $_SERVER['DOCUMENT_ROOT'] . '/yandex_feed.xml';
			
		    if (!$handle = fopen($path, 'w')) {
		         exit;
		    }
		    if (fwrite($handle, $xml) === FALSE) {
		        exit;
		    }
		    fclose($handle);
			
		}
		
		// ОБЯЗАТЕЛЬНО ДЛЯ РАБОТЫ АГЕНТА !!!!!!!!
        return 'generateYandexFeed();';
		
	}
}