<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Контакты");
?><h1>Контакты НОУ УНПК МФТИ</h1>
 <br>
<table class="phone_contact_table">
<tbody>
<tr>
	<td>
		 Телефоны:
	</td>
	<td>
		 8 (800) 500-81-51 <br>
		 8 (495) 150-81-51
	</td>
</tr>
</tbody>
</table>
 <br>
<p class="phone_contact">
	 пн-пт 10.00-19.00<br>
	 сб-вс 10.00-17.00<br>
</p>
<p style="text-align: left;">
	 Электронная почта: <a href="mailto:edu@kmipt.ru">edu@kmipt.ru</a>&nbsp;
</p>
 <br>
 <br>
<h2>
Наши адреса:&nbsp; </h2>
<div class="vnz">
	 <?$APPLICATION->IncludeComponent(
	"bitrix:map.yandex.view",
	".default",
	Array(
		"COMPONENT_TEMPLATE" => ".default",
		"CONTROLS" => array(0=>"ZOOM",1=>"SMALLZOOM",2=>"TYPECONTROL",3=>"SCALELINE",),
		"INIT_MAP_TYPE" => "MAP",
		"MAP_DATA" => "a:4:{s:10:\"yandex_lat\";d:55.929436876133146;s:10:\"yandex_lon\";d:37.520044667401976;s:12:\"yandex_scale\";i:16;s:10:\"PLACEMARKS\";a:2:{i:0;a:3:{s:3:\"LON\";d:37.657595457672;s:3:\"LAT\";d:55.820279564661;s:4:\"TEXT\";s:60:\"г. Москва, ул. Космонавтов, д. 18к2, учебный центр УНПК МФТИ\";}i:1;a:3:{s:3:\"LON\";d:37.52153600232521;s:3:\"LAT\";d:55.9289035232998;s:4:\"TEXT\";s:107:\"Московская область, г. Долгопрудный, Институтский пер., д. 9, МФТИ, Корпус прикладной математики, Ауд. 401.\";}}}",
		"MAP_HEIGHT" => "250",
		"MAP_ID" => "",
		"MAP_WIDTH" => "100%",
		"OPTIONS" => array(0=>"ENABLE_SCROLL_ZOOM",1=>"ENABLE_DBLCLICK_ZOOM",2=>"ENABLE_DRAGGING",)
	)
);?>
</div>
<div class="best_n">
 <br>
	<p>
		 г. Долгопрудный, Первомайская., д. 5,&nbsp;<br>
		 Корпус прикладной математики МФТИ,&nbsp;<br>
		 ауд. 401&nbsp;(4 этаж) &nbsp;&nbsp;<br>
 <br>
	</p>
</div>
<div class="clear"></div>
<div class="vnz">
	 <?$APPLICATION->IncludeComponent(
	"bitrix:map.yandex.view",
	".default",
	Array(
		"COMPONENT_TEMPLATE" => ".default",
		"CONTROLS" => array(0=>"ZOOM",1=>"SMALLZOOM",2=>"TYPECONTROL",3=>"SCALELINE",),
		"INIT_MAP_TYPE" => "MAP",
		"MAP_DATA" => "a:4:{s:10:\"yandex_lat\";d:55.94727618330348;s:10:\"yandex_lon\";d:37.50536781349196;s:12:\"yandex_scale\";i:13;s:10:\"PLACEMARKS\";a:4:{i:0;a:3:{s:3:\"LON\";d:37.517319624327;s:3:\"LAT\";d:55.929731715505;s:4:\"TEXT\";s:94:\"Московская область, г. Долгопрудный, Институтский пер., д. 9, МФТИ, Главный корпус, Ауд. 408а.\";}i:1;a:3:{s:3:\"LON\";d:37.632779090426;s:3:\"LAT\";d:55.769237317597;s:4:\"TEXT\";s:52:\"г.Москва, ул.Сретенка, д.20, учебный центр УНПК МФТИ\";}i:2;a:3:{s:3:\"LON\";d:37.505367813492;s:3:\"LAT\";d:55.94727618333;s:4:\"TEXT\";s:34:\"Долгопрудный, Проспект Пацаева 7к1\";}i:3;a:3:{s:3:\"LON\";d:37.65765983068847;s:3:\"LAT\";d:55.820270477718445;s:4:\"TEXT\";s:60:\"г. Москва, ул. Космонавтов, д. 18к2, Учебный центр УНПК МФТИ\";}}}",
		"MAP_HEIGHT" => "250",
		"MAP_ID" => "",
		"MAP_WIDTH" => "100%",
		"OPTIONS" => array(0=>"ENABLE_SCROLL_ZOOM",1=>"ENABLE_DBLCLICK_ZOOM",2=>"ENABLE_DRAGGING",)
	)
);?>
</div>
<div class="best_n">
	<p>
		 г. Долгопрудный,<br>
		 Проспект Пацаева 7к1, офис 49&nbsp;<br>
	</p>
</div>
<div class="clear"></div>
<div class="vnz">
	 <?$APPLICATION->IncludeComponent(
	"bitrix:map.yandex.view",
	"",
	Array(
		"API_KEY" => "",
		"CONTROLS" => array("ZOOM","SMALLZOOM","TYPECONTROL","SCALELINE"),
		"INIT_MAP_TYPE" => "MAP",
		"MAP_DATA" => "a:4:{s:10:\"yandex_lat\";d:56.0065049670994;s:10:\"yandex_lon\";d:37.446725382804985;s:12:\"yandex_scale\";i:17;s:10:\"PLACEMARKS\";a:1:{i:0;a:3:{s:3:\"LON\";d:37.44672538280381;s:3:\"LAT\";d:56.00638474365321;s:4:\"TEXT\";s:0:\"\";}}}",
		"MAP_HEIGHT" => "250",
		"MAP_ID" => "",
		"MAP_WIDTH" => "100%",
		"OPTIONS" => array("ENABLE_SCROLL_ZOOM","ENABLE_DBLCLICK_ZOOM","ENABLE_DRAGGING")
	)
);?>
</div>
<div class="best_n">
	<p>
		 г. Лобня,<br>
		 Лобненский бул., 6<br>
	</p>
</div>
<div class="clear"></div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>