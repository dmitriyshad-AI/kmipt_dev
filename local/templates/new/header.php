<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

$curdir = $APPLICATION->GetCurDir();

global $show_center, $USER;
$show_center = true;
if (
    $curdir == '/' ||
    $curdir == '/about/' ||
    $curdir == '/new/' ||
    $curdir == '/new/about/') {
    $show_center = false;
}

$is_personal = (strpos($curdir,'/personal/')!==false);
$is_personal_courses = (strpos($curdir,'/personal/courses/')!==false);

//если пользователь состоит в группе "Неподтвержденные"
/*
if (CSite::InGroup(array(USER_GROUP_NOT_ACEPTED)))
{
    $USER->Logout();
    LocalRedirect(URL_WAITING_ADMIN_ACEPT); // переходим на страницу с объяснением
}
*/


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru">
    <head>
        <title><? $APPLICATION->ShowTitle(); ?></title>
        <? $APPLICATION->ShowHead(); ?>

<meta name="yandex-verification" content="6ec7a2c7eec51646" />

 <!--Тут код какой-то Гугл Аналитики-->
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-124170449-1"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'UA-124170449-1');
        </script>
 <!--Конец кода какой-то Гугл Аналитики-->

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PBSXDGK');</script>
<!-- End Google Tag Manager -->

<script type="text/javascript">
!function(){var t=document.createElement("script");t.type="text/javascript",t.async=!0,t.src='https://vk.com/js/api/openapi.js?169',t.onload=function(){VK.Retargeting.Init("VK-RTRG-1466380-h05wl"),VK.Retargeting.Hit()},document.head.appendChild(t)}();</script><noscript><img src="https://vk.com/rtrg?p=VK-RTRG-1466380-h05wl" style="position:fixed; left:-999px;" alt=""/></noscript>

<!-- Rating Mail.ru counter -->
<script type="text/javascript">
var _tmr = window._tmr || (window._tmr = []);
_tmr.push({id: "3213773", type: "pageView", start: (new Date()).getTime()});
(function (d, w, id) {
  if (d.getElementById(id)) return;
  var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
  ts.src = "https://top-fwz1.mail.ru/js/code.js";
  var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
  if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
})(document, window, "topmailru-code");
</script><noscript><div>
<img src="https://top-fwz1.mail.ru/counter?id=3213773;js=na" style="border:0;position:absolute;left:-9999px;" alt="Top.Mail.Ru" />
</div></noscript>
<!-- //Rating Mail.ru counter -->

<script type="text/javascript">!function(){var t=document.createElement("script");t.type="text/javascript",t.async=!0,t.src="https://vk.com/js/api/openapi.js?166",t.onload=function(){VK.Retargeting.Init("VK-RTRG-451148-6YdXg"),VK.Retargeting.Hit()},document.head.appendChild(t)}();</script><noscript><img src="https://vk.com/rtrg?p=VK-RTRG-451148-6YdXg" style="position:fixed; left:-999px;" alt=""/></noscript>

<link rel="apple-touch-icon" sizes="180x180" href="/upload/favicons/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/upload/favicons/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/upload/favicons/favicon-16x16.png">
<link rel="manifest" href="/upload/favicons/site.webmanifest">
<link rel="mask-icon" href="/upload/favicons/safari-pinned-tab.svg" color="#195cc7">
<link rel="shortcut icon" href="/upload/favicons/favicon.ico">
<meta name="msapplication-TileColor" content="#195cc7">
<meta name="msapplication-config" content="/upload/favicons/browserconfig.xml">
<meta name="theme-color" content="#195cc7">


        <!-- Meta теги -->
        <meta http-equiv="content-type" content="text/html; charset=windows-1251" />


        <meta name="viewport" content="width=device-width, initial-scale=1" />


        <?php
	    // FONTS
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/assets/fonts/Geometria/stylesheet.css');
        
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/assets/css/bootstrap-grid.min.css');
        $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/js/plugins/fancybox/jquery.fancybox.css');
    
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery3.js');
        //$APPLICATION->AddHeadScript('https://code.jquery.com/jquery-1.11.3.min.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/plugins/fancybox/jquery.fancybox.js');
        //$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/plugins/fancybox/jquery.fancybox.min.js');

            
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/modal.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/masked.js');


        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/EventEmitter.min.js');
        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/lethargy.min.js');

        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/smartscroll.min.js');

		// $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/mangoRequest.js');

        $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/common.js');




        //$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH."/js/responsive.css");
        ?>
        <link href="<?=SITE_TEMPLATE_PATH?>/js/responsive.css?<?= time() ?>" type="text/css"  data-template-style="true"  rel="stylesheet" />
		
		
<!-- Yandex.Metrika counter -->
<script type="text/javascript">
	(function(m,e,t,r,i,k,a){
		m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
		m[i].l=1*new Date();
		for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
		k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
	})(window, document,'script','https://mc.yandex.ru/metrika/tag.js', 'ym');

	ym(47887376, 'init', {
		webvisor: true,
		trackHash: true, 
		clickmap: true, 
		accurateTrackBounce: true,
		trackLinks: true,
		triggerEvent: true
	});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/47887376" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

<!-- clickfraud -->
<script>
   var _mtm = window._mtm = window._mtm || [];
   _mtm.push({ 'mtm.startTime': (new Date().getTime()), 'event': 'mtm.Start' });
   (function () {
	   var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
	   g.src = 'https://stat1.clickfraud.dev/js/container_TlKINZ3y.js'; s.parentNode.insertBefore(g, s);
   })();
</script>

<!-- victorycorp Pixel -->
<script type="text/javascript">
	(function (d, w) {
		var n = d.getElementsByTagName("script")[0],
			s = d.createElement("script");
			s.type = "text/javascript";
			s.async = true;
			s.src = "https://victorycorp.ru/index.php?ref="+d.referrer+"&page=" + encodeURIComponent(w.location.href);
			n.parentNode.insertBefore(s, n);
	})(document, window);
</script>
<!-- /victorycorp Pixel -->

<meta name="yandex-verification" content="2e890a0b2323500e" />

    </head>
    <body>
		
<!-- Top.Mail.Ru counter -->
<script type="text/javascript">
var _tmr = window._tmr || (window._tmr = []);
_tmr.push({id: "3680122", type: "pageView", start: (new Date()).getTime()});
(function (d, w, id) {
if (d.getElementById(id)) return;
var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
ts.src = "https://top-fwz1.mail.ru/js/code.js";
var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
})(document, window, "tmr-code");
</script>
<noscript><div><img src="https://top-fwz1.mail.ru/counter?id=3680122;js=na" style="position:absolute;left:-9999px;" alt="Top.Mail.Ru" /></div></noscript>
<!-- /Top.Mail.Ru counter -->

<!-- Top.Mail.Ru counter -->
<script type="text/javascript">
var _tmr = window._tmr || (window._tmr = []);
_tmr.push({id: "3494141", type: "pageView", start: (new Date()).getTime()});
(function (d, w, id) {
if (d.getElementById(id)) return;
var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
ts.src = "https://top-fwz1.mail.ru/js/code.js";
var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
})(document, window, "tmr-code");
</script>
<noscript><div><img src="https://top-fwz1.mail.ru/counter?id=3494141;js=na" style="position:absolute;left:-9999px;" alt="Top.Mail.Ru" /></div></noscript>
<!-- /Top.Mail.Ru counter -->

<!--script async src="//widgets.mango-office.ru/site/30804"></script-->

        <?php $APPLICATION->ShowPanel(); ?>
        <div class="main">
	        <div class="b"></div>
	        <div class="fixed_zaglushka" style="display:none"></div>
	        <div class="fixed">
	            <div class="top">
	                <div class="content">
	                    <a href="/" class="logo">
	                        <img src="<?= SITE_TEMPLATE_PATH ?>/img/logo_unpk.svg" alt="">
							<div class="slogan">
								<nobr>Учебно-научно-производственный комплекс<br><strong>Московского Физико-технического Института</strong></nobr>
							</div>
	                    </a>
						<div class="addresses">
							<a href="/address/">
								<div class="addresses-content">
									<span>Адреса</span><br>
									учебных центров
								</div>
							</a>
						</div>
	                    <div class="contacts">
	                        <div class="contact">
	                            <? $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/phone2.php', Array(), Array("MODE" => "php")); ?>
	                        </div>
	                    </div>
	                </div>
	            </div>
	            <div class="menu">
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
	                            "ROOT_MENU_TYPE" => "top", // Тип меню для первого уровня
	                            "USE_EXT" => "N", // Подключать файлы с именами вида .тип_меню.menu_ext.php
	                            ), false
	                        );
	                        ?>
	
	                    </ul>
	                </div>
	            </div>
	        </div>
	        <?php if ($show_center) { ?>
	
	            <div class="center">
	                <div class="content  <?if ($is_personal_courses) echo 'courses_dop_wrapper';?>">
	                    <?/*
	                    $APPLICATION->IncludeComponent(
	                        "bitrix:breadcrumb", "template.php", array(
	                        "COMPONENT_TEMPLATE" => "template.php",
	                        "PATH" => "",
	                        "SITE_ID" => "s2",
	                        "START_FROM" => "0"
	                        ), false
	                    );
	                    */?>
	                    <?// Убрано по задаче от 05.07.2023?>	
	
	
	        <?php }?>
	
	                    
	                <? if ($is_personal): ?>
	                    <?/*
	                    <div class="btn_left_menu_wrap">
	                        <div class="btn_left_menu btn_hide">Скрыть меню</div>
	                        <div class="btn_left_menu btn_show">Показать меню</div>
	                    </div>
	                     * 
	                     */ ?>
	                    
	                    <div class="personal_wrapper">
	                        
	                        <div class="personal_side">
	                        <?
	                        $APPLICATION->IncludeComponent("bitrix:menu", "personal_left", Array(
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
	                            "ROOT_MENU_TYPE" => "personal", // Тип меню для первого уровня
	                            "USE_EXT" => "N", // Подключать файлы с именами вида .тип_меню.menu_ext.php
	                            ), false
	                        );
	                        ?>
	                        </div>
	                        <div class="personal_content">
                    
<? endif; ?>

<!-- // HEADER -->