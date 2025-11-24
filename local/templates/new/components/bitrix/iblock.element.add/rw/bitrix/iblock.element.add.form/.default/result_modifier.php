<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>
<?
$detText = $arResult["PROPERTY_LIST"][1];
$phone = $arResult["PROPERTY_LIST"][2];
$arResult["PROPERTY_LIST"][1] = $phone;
$arResult["PROPERTY_LIST"][2]= $detText;
?>