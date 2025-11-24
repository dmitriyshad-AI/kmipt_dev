<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();



//var_dump($arResult);
//PR($arResult);
?>

<!-- <?php //var_dump($arResult);  ?> -->





<h1><?= $arResult['NAME'] ?></h1>
<!-- <div class="line"><span></span></div> -->
<div class="text">
    <?php if ($arResult["PROPERTIES"]["TEXT_BEFORE"]["VALUE"] != '') { ?>
        <p><?= $arResult["PROPERTIES"]["TEXT_BEFORE"]["VALUE"] ?></p>
<?php } ?>

    <!-- <div class="line">
        <span></span>
    </div> -->
    <?php if ($arResult["PROPERTIES"]["IMG_DETAIL"]["VALUE"] != '') { ?>
        <img src="<?=$arResult['PROPERTIES']['IMG_DETAIL']['SRC']?>" srcset="<?=$arResult['PROPERTIES']['IMG_DETAIL']['2X']?> 2x" alt="" class="img-full<?=$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['VALUE'] <> '' ? ' detail-image' : ''?>">
        <?if( $arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['VALUE'] <> '' ) {?>
	        <img src="<?=$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['SRC']?>" srcset="<?=$arResult['PROPERTIES']['IMG_DETAIL_MOBILE']['2X']?> 2x" alt="" class="img-full detail-image-mobile">
	    <?}?>
    <?php } ?>
</div>
<div class="counter"><?php
    if ($arResult["PROPERTIES"]["VOZRAST"]["~VALUE"] != '') {
        ?><div class="item">
            <div class="type">
                <span>Возраст учеников</span>
            </div>
            <div class="txt">
                <span><?= $arResult["PROPERTIES"]["VOZRAST"]["~VALUE"]["TEXT"] ?></span>
            </div>
        </div><?php }
    ?><?php
    if ($arResult["PROPERTIES"]["CHISLENNOST"]["~VALUE"] != '') {
        ?><div class="item">
            <div class="type">
                <span>Численность групп</span>
            </div>
            <div class="txt">
                <span><?= $arResult["PROPERTIES"]["CHISLENNOST"]["~VALUE"]["TEXT"] ?></span>
            </div>
        </div><?php }
    ?><?php
if ($arResult["PROPERTIES"]["RESULTATIVNOST"]["~VALUE"] != '') {
        ?><div class="item">
            <div class="type">
                <span>Результативность</span>
            </div>
            <div class="txt">
                <span><?= $arResult["PROPERTIES"]["RESULTATIVNOST"]["~VALUE"]["TEXT"] ?></span>
            </div>
        </div><?php }
    ?>					
</div>

<? //PR($arResult); ?>





<?
global $section_id;
$section_id = $arResult['IBLOCK_SECTION_ID'];
?>

<div class="pull-center mt30">
	<?if( $arResult['PROPERTIES']['BIG_BUTTON']['VALUE'] <> '' ) {?>
		<a href="#pay" class="btn-old"><?=$arResult['PROPERTIES']['BIG_BUTTON']['VALUE']?></a>
	<?} else {?>
		<a href="javascript:void(0)" class="btn-old btn_modal_curs">Записаться на курс</a>
	<?}?>
</div>

<a name="toggle1"></a>
<div class="toogle"  data-toggle="toggle1">
    <div class="open_toggle"></div>
    <div class="img">
        <img src="<?= SITE_TEMPLATE_PATH ?>/img/t2.png" alt="">
    </div>
    <div class="name">
        Описание курса
    </div>

    <div class="button">
        <span>Подробнее</span>
        <a href="#"></a>
    </div>
    <div class="clear"></div>
    <div class="toogle-content white"><?= $arResult["DETAIL_TEXT"] ?></div>
</div>



<?php if ($arResult["PROPERTIES"]["PROGRAMMA_KURSA"]["~VALUE"] != '') { ?>
    <a name="toggle2"></a>
    <div class="toogle" data-toggle="toggle2"><div class="open_toggle"></div>
        <div class="img">
            <img src="<?= SITE_TEMPLATE_PATH ?>/img/t3.png" alt="">
        </div>
        <div class="name">
            Программа курса
        </div>
        <div class="button">
            <span>Подробнее</span>
            <a href="#"></a>
        </div>
        <div class="clear"></div>
        <div class="toogle-content" style="display:none;">
            <br clear="all">
    <?= $arResult["PROPERTIES"]["PROGRAMMA_KURSA"]["~VALUE"]["TEXT"] ?>
            <br clear="all">
        </div>
    </div>
<?php } ?>






<?php if ($arResult["PROPERTIES"]["DELENIE_NA_GRUPPU"]["~VALUE"] != '') { ?>
    <a name="toggle3"></a>
    <div class="toogle" data-toggle="toggle3"><div class="open_toggle"></div>
        <div class="img">
            <img src="<?= SITE_TEMPLATE_PATH ?>/img/t8.png" alt="">
        </div>
        <div class="name">
            Деление на группы
        </div>
        <div class="button">
            <span>Подробнее</span>
            <a href="#"></a>
        </div>
        <div class="clear"></div>
        <div class="toogle-content " style="display:none;">
    <?= $arResult["PROPERTIES"]["DELENIE_NA_GRUPPU"]["~VALUE"]["TEXT"] ?>
        </div>
    </div>
<?php } ?>
<?php if ($arResult["PROPERTIES"]["OSOBENNOSTY"]["~VALUE"] != '') { ?>
    <a name="toggle4"></a>
    <div class="toogle" data-toggle="toggle4"><div class="open_toggle"></div>
        <div class="img">
            <img src="<?= SITE_TEMPLATE_PATH ?>/img/t6.png" alt="">
        </div>
        <div class="name">
            Особенности и преимущества курса
        </div>
        <div class="button">
            <span>Подробнее</span>
            <a href="#"></a>
        </div>
        <div class="clear"></div>
        <div class="toogle-content " style="display:none;">
    <?= $arResult["PROPERTIES"]["OSOBENNOSTY"]["~VALUE"]["TEXT"] ?>
        </div>
    </div>
<?php } ?>




<?php if ($arResult["PROPERTIES"]["DOP"]["~VALUE"] != '') { ?>
    <a name="toggle5"></a>
    <div class="toogle" data-toggle="toggle5"><div class="open_toggle"></div>
        <div class="img">
            <img src="<?= SITE_TEMPLATE_PATH ?>/img/t6.png" alt="">
        </div>
        <div class="name">
            Дополнительная информация
        </div>
        <div class="button">
            <span>Подробнее</span>
            <a href="#"></a>
        </div>
        <div class="clear"></div>
        <div class="toogle-content " style="display:none;">
    <?= $arResult["PROPERTIES"]["DOP"]["~VALUE"]["TEXT"] ?>
        </div>
    </div>
<?php } ?>



<?php include_once 'prepodavateli.php'; ?>



<?php include_once 'ychebnue_centru.php'; ?>




<?php //if ($arResult['IBLOCK_SECTION_ID']==ONLINE_CATEGORY_ID): ?>
<?php if (is_array($arResult["PROPERTIES"]["VARIANT_OPLATU"]["VALUE"]) && count($arResult["PROPERTIES"]["VARIANT_OPLATU"]["VALUE"]) > 0) { ?>				
    <div class="pay">
        <div class="item">
            <span>Варианты оплаты</span>
        </div>
    <?php foreach ($arResult["PROPERTIES"]["VARIANT_OPLATU"]["VALUE"] as $key => $pr) {?>
        <div class="item">
            <span class="course_type"><?= $arResult["PROPERTIES"]["VARIANT_OPLATU"]["DESCRIPTION"][$key] ?></span>
            <p><b class="price_value"><?= $pr ?></b> руб.</p>
            <? // PR($k); ?>  
			<?/* if (IS_MY_IP() && $USER->IsAuthorized()): ?>
            <a 
                href="#"
                class="btn_to_cart"
               data-course_id="<?=$arResult['ID'];?>"
               data-variant="<?= $k; ?>"
               >В КОРЗИНУ</a>
            <? endif; 
			*/?>
			<?if( $arResult['PROPERTIES']['PAYMENT']['VALUE_XML_ID'] == 'Y' ) {?>
				<a href="#" class="btn-old show-payment">Оплатить</a>
			<?}?>
        </div>
    <?php } ?>

    </div>
<?php } ?>
<?//endif;?>



<?if( $arResult['PROPERTIES']['PAYMENT']['VALUE_XML_ID'] == 'Y' ) {?>
	<div class="payment-collapse" style="display:none;">
		<div class="payment-content">
			<h2>Онлайн оплата</h2>
			<div class="payment-block">
				<?if( $arResult['PROPERTIES']['SMENA']['VALUE'] <> '' ) {?>
					<div class="smena-chooser">
						<p><?=$arResult['PROPERTIES']['PAYMENT_TITLE']['VALUE'] <> '' ? $arResult['PROPERTIES']['PAYMENT_TITLE']['VALUE'] : 'Выберите подходящую смену:'?></p>
						<?foreach( $arResult['PROPERTIES']['SMENA']['VALUE'] as $key => $val ) {
							$count = $arResult['PROPERTIES']['SMENA']['DESCRIPTION'][$key];
							$count = $count <> '' ? (int) $count : $count;?>
							<label>
								<input type="radio" value="<?=$val?>" name="smena"<?=$count === 0 ? ' disabled=""' : ''?>>
								<div class="label">
									<?=$val?><br/>
									<?if( $count <> '' ) {?>
										<span><?=$count <= 0 ? 'Мест нет' : 'Свободно ' . $count . ' мест'?></span>
									<?}?>
								</div>
							</label>
						<?}?>
					</div>
				<?}?>
				<div class="payment-form-block">
					<?$APPLICATION->IncludeComponent(
					    "bitrix:form", "payment", array(
					    "START_PAGE" => "new",
					    "SHOW_LIST_PAGE" => "N",
					    "SHOW_EDIT_PAGE" => "N",
					    "SHOW_VIEW_PAGE" => "N",
					    "SUCCESS_URL" => $arResult['PAYMENT_FORM']['UF_TYPE'] == 7 ? '/payment/youkassa/' : '',
					    "WEB_FORM_ID" => $arResult['ID'] == 7498 ? '10' : '3',
					    "RESULT_ID" => $_REQUEST["RESULT_ID"],
					    "SHOW_ANSWER_VALUE" => "N",
					    "SHOW_ADDITIONAL" => "N",
					    "SHOW_STATUS" => "Y",
					    "EDIT_ADDITIONAL" => "N",
					    "EDIT_STATUS" => "Y",
					    "NOT_SHOW_FILTER" => array(
					        0 => "",
					        1 => "",
					    ),
					    "NOT_SHOW_TABLE" => array(
					        0 => "",
					        1 => "",
					    ),
					    "IGNORE_CUSTOM_TEMPLATE" => "N",
					    "USE_EXTENDED_ERRORS" => "N",
					    "SEF_MODE" => "N",
					    "AJAX_MODE" => "Y",
					    "AJAX_OPTION_JUMP" => "N",
					    "AJAX_OPTION_STYLE" => "Y",
					    "AJAX_OPTION_HISTORY" => "N",
					    "AJAX_OPTION_ADDITIONAL" => "",
					    "CACHE_TYPE" => "N",
					    "CACHE_TIME" => "3600",
					    "CHAIN_ITEM_TEXT" => "",
					    "CHAIN_ITEM_LINK" => "",
						"PAYMENT_FORM" => $arResult['PAYMENT_FORM']
					    ), false
					);?>
					<?if( $arResult['PAYMENT_FORM']['UF_TYPE'] == 7 ) {?>
						
					<?} else {?>
						<script id="alfa-payment-script" charset="utf-8" type="text/javascript" src="https://pay2.alfabank.ru/assets/alfa-payment.js"></script>
						<div id="alfa-payment-button" style="display: none;"
							data-token="<?=$arResult['PAYMENT_FORM']['UF_ALFABANK']?>" 
							data-amount-selector=".answer_price" 
							data-client-info-selector=".answer_name"
							data-email-selector=".answer_email" 
							data-description-selector=".answer_result" 
							data-version="1.0" 
							data-language="ru" 
							data-stages="1" 
							data-button-text="Перейти к оплате"><? // data-order-number-selector=".answer_orderNumber" ?>
						</div>
					<?}?>
				</div>
			</div>
		</div>
	</div>
<?}?>