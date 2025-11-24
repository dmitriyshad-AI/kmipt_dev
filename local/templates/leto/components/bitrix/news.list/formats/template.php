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

if( $arResult['FORMATS'] ) {?>
	<div class="choose-format">
		<div class="container">
			<?/*h2>Выберите формат и направление обучения</h2*/?>
			<div class="row">
				<div class="col-12 col-md-5 col-xl-4">
					<ul class="nav flex-column choose-format-nav">
						<?$key = 0;
						foreach( $arResult['FORMATS'] as $format ) {?>
							<li class="nav-item">
								<a class="nav-link<?=$key == 0 ? ' active' : ''?>" data-toggle="tab" href="#<?=$format['ABOUT']['CODE']?>-tab">
									<div class="title"><?=$format['ABOUT']['PREVIEW_TEXT']?></div>
									<div class="description"><?=$format['ABOUT']['DETAIL_TEXT']?></div>
									<?if( $format['ABOUT']['PRICE'] > 0 ) {?>
										<div class="price">от <?=number_format($format['ABOUT']['PRICE'], 0, '.', ' ')?> Руб</div>
									<?}?>
								</a>
							</li>
							<?$key++; 
						}?>
					</ul>
				</div>
				<div class="col-12 col-md-7 col-xl-8">
					<div class="tab-content choose-format-block">
						<?$key = 0;
						foreach( $arResult['FORMATS'] as $format ) {?>
							<div class="tab-pane fade<?=$key == 0 ? ' show active' : ''?>" id="<?=$format['ABOUT']['CODE']?>-tab">
								<div class="choose-format-content">
									<ul class="nav nav-pills choose-format-course">
										<? $key2 = 0;
										foreach( $format['DIRECTIONS'] as $direction ) {?>
											<?foreach( $direction['COURSES'] as $course_key => $arItem ){?>
												<li class="nav-item">
													<a class="nav-link<?=$key2 == 0 ? ' active' : ''?>" data-toggle="tab" href="#course-<?=$arItem['ID']?>"><b><?=$direction['ABOUT']['NAME']?></b> <?=$arItem['PROPERTIES']['CLASSES']['VALUE']?></a>
												</li>
											<?$key2++;
											}?>
										<?}?>
									</ul>
									<div class="tab-content">
										<? $key2 = 0;
										foreach( $format['DIRECTIONS'] as $direction ) {
											foreach( $direction['COURSES'] as $course_key => $arItem ){?>
												<div class="tab-pane fade<?=$key2 == 0 ? ' show active' : ''?>" id="course-<?=$arItem['ID']?>">
													<?$smena_list = [];
													foreach( $arItem['PROPERTIES']['SMENAS']['VALUE'] as $smena_key => $smena_val ) {
														$smena_val = trim($smena_val);
														$smena_list[$smena_val] = explode('/', $arItem['PROPERTIES']['SMENAS']['DESCRIPTION'][$smena_key]); 
													}?>
													<div class="smenas_list" data-smenas='<?=\Bitrix\Main\Web\Json::encode($smena_list)?>'></div>
													<div class="choose-format-description">
														<div class="choose-format-text">
															<h3><?=$arItem['NAME']?></h3>
															<?if( $arItem['PREVIEW_TEXT'] <> '' ) {?>
																<?=$arItem['PREVIEW_TEXT']?>
															<?}?>
														</div>
														<div class="choose-format-bottom row align-items-center">
															<div class="col-12 col-xl">
																<p><a href="/files/licence_2024.pdf" target="_blank" class="licence">Лицензия от МИНОБР РФ</a></p>
															</div>
															<div class="col-auto">
																<p><a href="#program-<?=$arItem['ID']?>" class="show-program">Подробнее</a></p>
															</div>
															<div class="col-auto">
																<p><button class="btn btn-primary scroll-to-payment">Записаться</button></p>
															</div>
														</div>
													</div>
												</div>
												<?$key2++;
											}
										}?>
									</div>
								</div>
							</div>
							<?$key++; 
						}?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?}?>