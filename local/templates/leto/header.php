<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$ver = '1.5';

$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH .'/assets/css/bootstrap.min.css');
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH .'/assets/css/owl.carousel.min.css');
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH .'/styles.css?v=' . $ver);
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH .'/template_styles.css?v=' . $ver);

$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH .'/assets/js/bootstrap.min.js');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH .'/assets/js/owl.carousel.min.js');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH .'/script.js?v=' . $ver);

$curPage = $APPLICATION->GetCurPage();
$curPageParams = $APPLICATION->GetCurPageParam();

$bodyClass = ['d-flex', 'flex-column', 'h-100'];

?><!doctype html>
<html lang="<?=LANGUAGE_ID?>" class="h-100">
<head>
<meta charset="<?=LANG_CHARSET?>">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="format-detection" content="telephone=no">

<title><?$APPLICATION->ShowTitle()?></title>
<?$APPLICATION->ShowMeta("robots");?>
<?$APPLICATION->ShowMeta("keywords");?>
<?$APPLICATION->ShowMeta("description");?>

<link rel="apple-touch-icon" sizes="180x180" href="<?=SITE_TEMPLATE_PATH?>/assets/favicons/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?=SITE_TEMPLATE_PATH?>/assets/favicons/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?=SITE_TEMPLATE_PATH?>/assets/favicons/favicon-16x16.png">
<link rel="manifest" href="<?=SITE_TEMPLATE_PATH?>/assets/favicons/site.webmanifest">
<link rel="mask-icon" href="<?=SITE_TEMPLATE_PATH?>/assets/favicons/safari-pinned-tab.svg" color="#195cc7">
<link rel="shortcut icon" href="<?=SITE_TEMPLATE_PATH?>/assets/favicons/favicon.ico">
<meta name="apple-mobile-web-app-title" content="?????? ????? ????">
<meta name="application-name" content="?????? ????? ????">
<meta name="msapplication-TileColor" content="#195cc7">
<meta name="msapplication-config" content="<?=SITE_TEMPLATE_PATH?>/assets/favicons/browserconfig.xml">
<meta name="theme-color" content="#ffffff">
		
<meta property="og:title" content="<?$APPLICATION->ShowProperty("title")?>">
<meta property="og:site_name" content="aatom" />
<meta property="og:type" content="website" />
<meta property="og:url" content="<?=SITE_SERVER_PROTOCOL . SITE_SERVER_NAME . $curPage?>">
<meta property="og:description" content="<?=$APPLICATION->ShowProperty("description")?>">
<meta property="og:image" content="<?=$APPLICATION->ShowProperty("og:image")?>">
<meta property="twitter:card" content="summary_large_image">

<?$APPLICATION->ShowLink("canonical", null, false);?>

<script type="text/javascript" src="<?=CUtil::GetAdditionalFileURL(SITE_TEMPLATE_PATH . '/assets/js/jquery-3.6.0.min.js');?>"></script>
<?
$APPLICATION->ShowCSS();
$APPLICATION->ShowHeadStrings();
$APPLICATION->ShowHeadScripts();
?>

<?
$rsSites = CSite::GetByID(SITE_ID)->Fetch();

switch( SITE_ID ) {
	case 'ws':
		?><!-- Yandex.Metrika counter -->
			<script type="text/javascript" >
			   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
			   m[i].l=1*new Date();
			   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
			   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
			   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
			
			   ym(91227700, "init", {
			        clickmap:true,
			        trackLinks:true,
			        accurateTrackBounce:true,
			        webvisor:true
			   });
			</script>
			<noscript><div><img src="https://mc.yandex.ru/watch/91227700" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
			<!-- /Yandex.Metrika counter --><?
		break;
	case 'ls':
		?><!-- Yandex.Metrika counter -->
			<script type="text/javascript" >
			   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
			   m[i].l=1*new Date();
			   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
			   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
			   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
			
			   ym(93356580, "init", {
			        clickmap:true,
			        trackLinks:true,
			        accurateTrackBounce:true,
			        webvisor:true
			   });
			</script>
			<noscript><div><img src="https://mc.yandex.ru/watch/93356580" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
			<!-- /Yandex.Metrika counter --><?
		break;
	default:
		break;
}
?>
</head>
<body class="<?=implode(' ', $bodyClass)?>">
	<? $APPLICATION->ShowPanel(); ?>
	<header>
		<nav class="navbar fixed-top" id="navbar">
			<div class="container">
				<a class="navbar-brand" href="#">
					<h1>
						<?=$rsSites['NAME']?>
						<?/*span>Московского Физико-Технического Института</span*/?>
					</h1>
				</a>
				<div class="navbar-phone">
					<?$APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/phone_1.php', Array(), Array("MODE" => "php"));?>
					<?$APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/phone_2.php', Array(), Array("MODE" => "php"));?>
				</div>
			</div>
		</nav>
	</header>
	<main role="main" class="flex-shrink-0">