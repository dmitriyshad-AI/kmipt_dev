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


<div class="block-grey kurses ss_scroll mainpage">
	<div class="content">
		<div class="block-title">
			<h2>Популярные курсы</h2>
			<div class="line">
				<span></span>
			</div>
			<a href="/courses/">Все курсы</a>
		</div>
		<div class="block-content">
			<?php 
			foreach($arResult["ITEMS"] as $arItem){?>
				<?
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
						
			?>
				<div class="part">
					<span class="star"></span>
					<div class="image">
						<a href="<?echo $arItem["DETAIL_PAGE_URL"]?>">
							<?if( $arItem['DISPLAY_PROPERTIES']['ICON']['VALUE'] <> '' ) {
								$img_resize=CFile::ResizeImageGet($arItem['DISPLAY_PROPERTIES']['ICON']['VALUE'], array('width' => 261, 'height' => 209),BX_RESIZE_IMAGE_PROPORTIONAL, true);
								?>
								<img src="<? echo $img_resize['src']; ?>" alt="">
							<?}?>
						</a>
					</div>
					<div class="txt">
						<h4><?echo $arItem["NAME"]?></h4>
						<div class="line"><span></span></div>
						<p><?echo strip_tags($arItem["PREVIEW_TEXT"]);?></p>
						<a href="<?echo $arItem["DETAIL_PAGE_URL"]?>">ПОДРОБНЕЕ</a>
					</div>
				</div>			
			
			
			<?php }?>
		</div>
	</div>
</div>

<?
