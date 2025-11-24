<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$cd=$APPLICATION->GetCurDir();
?>
<select name="sort" id="changeSect" >
<option  value="99" data-url="/courses/">Все направления</option>
<?
foreach ($arResult['SECTIONS'] as &$arSection){?>
	<option  value="1" data-url="<?
	
	echo $arSection['SECTION_PAGE_URL'];
	
	?>" 
	
	<?php 
	
	if($cd==$arSection['SECTION_PAGE_URL']) echo 'selected';
	
	?>
	
	><?=$arSection['NAME']?></option>
	
	
	<?
}
?></select>