<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$arComponentParameters = array(
	"GROUPS" => array(
		"FORM" => array(
		    "NAME" => "Настройки формы",
		    "SORT" => "10",
	    )
	),
	"PARAMETERS" => array(
		"FORM_ID" => array(
			"PARENT" => "FORM",
			"NAME" => "ID формы",
			"TYPE" => "STRING"
		)
	)
);