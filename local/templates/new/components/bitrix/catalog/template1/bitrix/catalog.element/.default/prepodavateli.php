<?php if( is_array($arResult["PROPERTIES"]["PREPODAVATELI"]["VALUE"]) && count($arResult["PROPERTIES"]["PREPODAVATELI"]["VALUE"])>0 ) {

// 	var_dump($arResult["PROPERTIES"]["PREPODAVATELI"]["VALUE"]);

	
	?>
<a name="toggle6"></a>
				<div class="toogle"  data-toggle="toggle6">
				
				<div class="open_toggle"></div>
					<div class="img">
						<img src="<?=SITE_TEMPLATE_PATH?>/img/t4.png" alt="">
					</div>
					<div class="name">
						Преподаватели
					</div>
					<div class="button">
						<span>Подробнее</span>
						<a href="#"></a>
					</div>
					<div class="clear"></div>
					<div class="toogle-content" style="display:none;">
<?php
CModule::IncludeModule("iblock");
$arFilter = Array("ID"=>$arResult["PROPERTIES"]["PREPODAVATELI"]["VALUE"]);
$res = CIBlockElement::GetList(Array(), $arFilter);
//if(($res->SelectedRowsCount())>0) echo 'Be elements';
while($ob = $res->GetNextElement()) {
	$arFields = $ob->GetFields();
	$arProps = $ob->GetProperties();
?> 
						<div class="info">
							<h3><?=$arFields['NAME']?></h3>
							<b><?=$arProps['DOLZHNOST']['VALUE']?></b>
							<div class="line">
								<span></span>
							</div>
							<p><?=$arFields["DETAIL_TEXT"]?></p>
						</div>
						<div class="photo">
							<?php if( $arFields['DETAIL_PICTURE'] <> '' ) {
								$img_resize=CFile::ResizeImageGet($arFields['DETAIL_PICTURE'], array('width' => 291, 'height' => 400),BX_RESIZE_IMAGE_PROPORTIONAL, true);
								?>
								<img src="<?=$img_resize['src'];?>" alt="">
							<?php } ?>
						</div>



						
<?php }?>						
						
					</div>
				</div>
				
				
				
				
<?php }?>