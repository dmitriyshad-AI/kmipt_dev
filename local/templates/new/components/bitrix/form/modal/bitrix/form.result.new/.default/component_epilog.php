<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
CJSCore::Init(array("jquery"));
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.maskedinput.min.js');
?>
<script>
$(function(){
	$('[name=form_text_19]').mask('+7 999 999-99-99');
});
</script>
	
	