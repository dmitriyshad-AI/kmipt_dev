<?php if( is_array($arResult["PROPERTIES"]["UCHEBNUE_CENTRU"]["VALUE"]) && count($arResult["PROPERTIES"]["UCHEBNUE_CENTRU"]["VALUE"])>0 ){

	

CModule::IncludeModule("iblock");
$arFilter = Array("ID"=>$arResult["PROPERTIES"]["UCHEBNUE_CENTRU"]["VALUE"]);
$res = CIBlockElement::GetList(Array(), $arFilter);
$out_curs=false;
if(($res->SelectedRowsCount())>0){
$out_curs=true;	
}
if($out_curs){

	$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH."/lightview/lightview.js");
	$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH."/lightview/lightview.css");
	
	?>
	
	<a name="toggle7"></a>
	<div class="toogle"  data-toggle="toggle7">
		<div class="open_toggle"></div>
						<div class="img">
							<img src="<?=SITE_TEMPLATE_PATH?>/img/t1.png" alt="">
						</div>
						
						<div class="name">
							Учебные центры, в которых проходит данная программа
						</div>
						<div class="button"> 
							<span>Подробнее</span> 
							<a href="#"></a>
						</div>
						<div class="clear"></div>
						<div class="toogle-content" style="display:none;">
	<?php
}

while($ob = $res->GetNextElement())
{
	$arFields = $ob->GetFields();
	$arProps = $ob->GetProperties();



?> 

						<div class="lessons-center">
							<div class="contact-info">
								<h3><?=$arFields['NAME'];//Учебный центр профессиональной подготовки?></h3>
								
								<div class="line">
									<span></span>
								</div>
								<?php if($arProps['ADDRESS']['VALUE']!=''){?>
									<p class="i-map"><?=$arProps['ADDRESS']['VALUE']?></p>
								<?php }?>
								<?php if($arProps['PHONE']['VALUE']!=''){?>
								<p class="i-phone"><?=$arProps['PHONE']['VALUE']?></p>
								<?php }?>
								<?php if($arProps['EMAIL']['VALUE']!=''){?>								
								<p class="i-mail"><?=$arProps['EMAIL']['VALUE']?></p>
								<?php }?>
								
							</div>
							<div class="photos">
								<div class="photos-list">
									<?php foreach($arProps['PHOGRAPHY']['VALUE'] as $element){
										$img_resize=CFile::ResizeImageGet($element, array('width' => 182, 'height' => 170),BX_RESIZE_IMAGE_EXACT, true);
										?>
										<div class="item">
											<a class='lightview' data-lightview-group='example' href="<?=CFile::GetPath($element);?>"></a>
											<img src="<?=$img_resize['src']?>" alt="">
										</div>
									<?php }?>
									
								</div>
							</div>
						</div>
<?php }

if($out_curs){
?>						
						
						
						
						
					</div>
				</div>
				
				
				
				
<?php }
}
?>