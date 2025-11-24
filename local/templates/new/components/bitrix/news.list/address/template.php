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

<h1>Адреса учебных центров</h1>

<?php foreach($arResult["ITEMS"] as $arItem){?>
	<div class="address-item">
		<div class="row">
			<div class="col-12 col-md-6">
				<h2><?=$arItem['NAME']?></h2>
				<?if( $arItem['PROPERTIES']['ADDRESS']['VALUE'] <> '' ) {?>
					<p><?=$arItem['PROPERTIES']['ADDRESS']['VALUE']?></p>
				<?}?>
				<?if( $arItem['PROPERTIES']['PHONE']['VALUE'] <> '' ) {?>
					<p><?=$arItem['PROPERTIES']['PHONE']['VALUE']?></p>
				<?}?>
				<?if( $arItem['PROPERTIES']['EMAIL']['VALUE'] <> '' ) {?>
					<p><a href="mailto:<?=$arItem['PROPERTIES']['EMAIL']['VALUE']?>"><?=$arItem['PROPERTIES']['EMAIL']['VALUE']?></a></p>
				<?}?>
				<?if( isset($arItem['GALLERY']) ) {?>
					<div class="gallery">
						<?foreach( $arItem['GALLERY'] as $image ) {?>
							<img src="<?=$image['SRC']?>" width="<?=$image['WIDTH']?>" height="<?=$image['HEIGHT']?>" />
						<?}?>
					</div>
				<?}?>
			</div>
		</div>
	</div>
<?php }?>