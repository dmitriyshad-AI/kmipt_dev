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
$this->setFrameMode(true);
?>
<?if( $arResult['FEEDBACKS'] ) {?>
	<div class="feedbacks">
		<div class="container">
			<h2>Отзывы</h2>
			<div class="slider">
				<?foreach( $arResult['FEEDBACKS'] as $feedback ){?>
					<?if( $feedback['URL'] <> '' ) {?>
						<a href="<?=$feedback['URL']?>" target="_blank" rel="nofollow">
					<?}?>
					<img src="<?=$feedback['PHOTO']['SRC']?>" width="<?=$feedback['PHOTO']['WIDTH']?>" height="<?=$feedback['PHOTO']['HEIGHT']?>" />
					<?if( $feedback['URL'] <> '' ) {?>
						</a>
					<?}?>
				<?}?>
			</div>
		</div>
	</div>
<?}?>