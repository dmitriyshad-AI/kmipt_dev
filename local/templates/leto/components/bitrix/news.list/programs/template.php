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
<div class="programs">
	<div class="container">
		<h2>Подробное описание всех программ</h2>
		<div id="programs">
			<?foreach($arResult["ITEMS"] as $key => $arItem) {?>
				<?
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
				?>
				<div class="card<?=$key == 0 ? ' active' : ''?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>" data-id="<?=$arItem['ID']?>" data-format="<?=$arResult['FORMATS'][$arItem['PROPERTIES']['FORMAT']['VALUE']]['CODE']?>" data-code="<?=$arItem['CODE']?>">
					<div class="card-header">
						<div class="title"><?=$arItem['NAME']?></div>
					</div>
					<div class="collapse<?=$key == 0 ? ' show' : ''?>" id="program-<?=$arItem['ID']?>">
						<div class="card-body">
							<div class="row mb-4">
								<div class="col-12 col-lg-8">
									<?if( $arItem['DETAIL_PICTURE']['ID'] <> '' ) {?>
										<p><img src="<?=$arItem['DETAIL_PICTURE']['SRC']?>" width="<?=$arItem['DETAIL_PICTURE']['WIDTH']?>" height="<?=$arItem['DETAIL_PICTURE']['HEIGHT']?>" class="img-fluid"></p>
									<?}?>
								</div>
								<div class="col-12 col-lg-4">
									<?if( $arItem['PROPERTIES']['SMENAS']['VALUE'] <> '' ) {?>
										<div class="smenas">
											<p class="title"><?=$arItem['PROPERTIES']['SMENAS']['NAME']?><?=$arItem['PROPERTIES']['YEAR']['VALUE'] <> '' ? ' ' . $arItem['PROPERTIES']['YEAR']['VALUE'] : ''?></p>
											<ul>
												<?foreach( $arItem['PROPERTIES']['SMENAS']['VALUE'] as $val ) {?>
													<li><?=$val?></li>
												<?}?>
											</ul>
										</div>
									<?}?>
									<!--p><a href="#" class="program_file">Программа курса</a></p-->
									<button class="btn btn-primary scroll-to-payment">Оплатить курс</button>
								</div>
							</div>
							<?if( $arItem['DETAIL_TEXT'] <> '' ) {?>
								<div class="row mb-4">
									<div class="col-12">
										<?=$arItem['DETAIL_TEXT']?>
									</div>
								</div>
							<?}?>
							<?if( $arItem['PROPERTIES']['LEVELS']['VALUE'] <> '' ) {?>
								<div class="program-levels mb-4">	
									<p class="h4"><?=$arItem['PROPERTIES']['LEVELS']['NAME']?></p>
									<?foreach( $arItem['PROPERTIES']['LEVELS']['VALUE'] as $key => $val ) {?>
										<div class="program-level">
											<?if( $arItem['PROPERTIES']['LEVELS']['DESCRIPTION'][$key] <> '' ) {?>
												<p class="title"><?=$arItem['PROPERTIES']['LEVELS']['DESCRIPTION'][$key]?></p>
											<?}?>
											<?=str_replace(PHP_EOL, '<br>', $val)?>
										</div>
									<?}?>
								</div>
							<?}?>
							<div class="mb-5">
								<button class="btn btn-primary scroll-to-payment mt-4">Оплатить курс</button>
							</div>
							<?if( $arItem['TUTORS'] ) {?>
								<div>
									<p class="h2"><?=$arItem['PROPERTIES']['TUTORS']['NAME']?></p>
									<div class="tutors">
										<?foreach( $arItem['TUTORS'] as $tutor ) {?>
											<div class="tutor">
												<?if( $tutor['PHOTO'] ) {?>
													<div class="photo"><img src="<?=$tutor['PHOTO']['SRC']?>" width="<?=$tutor['PHOTO']['WIDTH']?>" height="<?=$tutor['PHOTO']['HEIGHT']?>" class="img-fluid"></div>
												<?}?>
												<div class="name"><?=str_replace(' ', '<br>', $tutor['NAME'])?></div>
												<?if( $tutor['PROPERTIES']['DOLZHNOST']['VALUE'] <> '' ) {?>
													<div class="position"><?=$tutor['PROPERTIES']['DOLZHNOST']['VALUE']?></div>
												<?}?>
												<?if( $tutor['PREVIEW_TEXT'] <> '' ) {?>
													<div class="info"><?=$tutor['PREVIEW_TEXT']?></div>
												<?}?>
											</div>
										<?}?>
									</div>
								</div>
							<?}?>
							<?if( $arItem['LIVING_PHOTOS'] || $arItem['PROPERTIES']['LIVING_TEXT']['VALUE'] <> '' ) {?>
								<div class="living">
									<p class="h2">Условия проживания</p>
									<?if( $arItem['LIVING_PHOTOS'] ) {?>
										<div class="slider">
											<?foreach( $arItem['LIVING_PHOTOS'] as $photo ) {?>
												<img src="<?=$photo['SRC']?>" width="<?=$photo['WIDTH']?>" height="<?=$photo['HEIGHT']?>" />
											<?}?>
										</div>
									<?}?>
									<?if( $arItem['PROPERTIES']['LIVING_TEXT']['VALUE'] <> '' ) {?>
										<div class="text">
											<?=$arItem['PROPERTIES']['LIVING_TEXT']['~VALUE']['TEXT']?>
										</div>
									<?}?>
								</div>
							<?}?>
						</div>
					</div>
				</div>
			<?}?>
		</div>
	</div>
</div>