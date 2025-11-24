<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

?>
<div class="reviews">




		 
	
		
			
			<?php 
			foreach($arResult["ITEMS"] as $arItem){?>
				<?
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
				
				
			?>
				<div class="review">
					<div class="image">
						<?php if(is_array($arItem["PREVIEW_PICTURE"])){
							$img_resize=CFile::ResizeImageGet($arItem['PREVIEW_PICTURE'], array('width' => 51, 'height' => 51),BX_RESIZE_IMAGE_EXACT, true,Array("name" => "sharpen", "precision" => 15));
							?>
						<a href="<?echo $arItem["DETAIL_PAGE_URL"]?>">
							<img src="<?=$img_resize['src']?>" alt="">
						</a>
						<?php }?>
						<a href="<?echo $arItem["DETAIL_PAGE_URL"]?>"><?echo $arItem["NAME"]?></a>
					</div>
<div class="line"><span></span></div>
					<div class="txt hidden"><p><?echo $arItem["DETAIL_TEXT"];?></p></div>
					<div class="open_full_rewiew"><span class="closere">Показать полностью</span><span class="closere2">Свернуть</span></div>
				</div>	
				
			<?php }?>
			
	
</div>

<?
