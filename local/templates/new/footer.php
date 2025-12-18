<?php
global $show_center;
?>

<? if ($is_personal): ?>
    </div>  <? // personal content  ?>
    </div>  <? // personal wrap  ?>
<? endif; ?>

<?php if ($show_center) { ?>	
                    <?
                    $APPLICATION->IncludeComponent(
                        "bitrix:breadcrumb", "template.php", array(
                        "COMPONENT_TEMPLATE" => "template.php",
                        "PATH" => "",
                        "SITE_ID" => "s1",
                        "START_FROM" => "0"
                        ), false
                    );
                    ?>
                    <?// Добавлено по задаче от 05.07.2023?>

    </div>
    </div>
<?php } ?>


<?
$APPLICATION->IncludeComponent(
    "bitrix:form", "bottom", array(
    "COMPONENT_TEMPLATE" => "top5",
    "START_PAGE" => "new",
    "SHOW_LIST_PAGE" => "N",
    "SHOW_EDIT_PAGE" => "N",
    "SHOW_VIEW_PAGE" => "N",
    "SUCCESS_URL" => "/forms_ok_message/",
    "WEB_FORM_ID" => "1",
    "RESULT_ID" => $_REQUEST['RESULT_ID'],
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
    "VARIABLE_ALIASES" => array(
        "action" => "action2",
    )
    ), false
);
?>




<div class="footer">
    <div class="content">
        <ul>
            <?
            $APPLICATION->IncludeComponent("bitrix:menu", "top", Array(
                "ALLOW_MULTI_SELECT" => "N", // Разрешить несколько активных пунктов одновременно
                "CHILD_MENU_TYPE" => "left", // Тип меню для остальных уровней
                "COMPONENT_TEMPLATE" => ".default",
                "DELAY" => "N", // Откладывать выполнение шаблона меню
                "MAX_LEVEL" => "1", // Уровень вложенности меню
                "MENU_CACHE_GET_VARS" => array(// Значимые переменные запроса
                    0 => "",
                ),
                "MENU_CACHE_TIME" => "3600", // Время кеширования (сек.)
                "MENU_CACHE_TYPE" => "N", // Тип кеширования
                "MENU_CACHE_USE_GROUPS" => "Y", // Учитывать права доступа
                "ROOT_MENU_TYPE" => "bottom", // Тип меню для первого уровня
                "USE_EXT" => "N", // Подключать файлы с именами вида .тип_меню.menu_ext.php
                ), false
            );
            ?>
        </ul> 
        <div class="contacts">  
            <div class="item map-coor">
                <? $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/coord.php', Array(), Array("MODE" => "php")); ?>
            </div>
            <div class="item phones">
                <? $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/phone_footer.php', Array(), Array("MODE" => "php")); ?>
            </div>
            <div class="item share">
                <? $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/share.php', Array(), Array("MODE" => "php")); ?>
            </div>
        </div>
		<div class="about_unpk">
			<p>Учебно-научно-производственный комплекс Московского Физико-технического Института</p>
			<p>Адрес: 141700, г. Долгопрудный, Московской обл. Институтский пер., д.9</p>
		</div>
    </div>
</div>


<div style="display: none;"> 
    <div class="modal" id="modal">
        <div class="close arcticmodal-close"></div>
        <div class="over">
            <h4>Связаться с нами</h4>
            <?
            $APPLICATION->IncludeComponent(
                "bitrix:form", "modal", array(
                "COMPONENT_TEMPLATE" => "modal",
                "START_PAGE" => "new",
                "SHOW_LIST_PAGE" => "N",
                "SHOW_EDIT_PAGE" => "N",
                "SHOW_VIEW_PAGE" => "N",
                "SUCCESS_URL" => "",
                "WEB_FORM_ID" => "2",
                "RESULT_ID" => $_REQUEST['RESULT_ID'],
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
                "VARIABLE_ALIASES" => array(
                    "action" => "action3",
                )
                ), false
            );
            ?>		
        </div>
    </div>

</div>		

    
    
<div style="display: none;"> 
    <div class="modal" id="modal2">
        <div class="close arcticmodal-close"></div>
        <div class="over">
            <h4>Связаться с нами</h4>
        </div>
    </div>

</div>

<script src="//cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8" defer></script>

</body>
</html>