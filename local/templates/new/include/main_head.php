<div class="main-banner">
	<div class="container">
		<div class="row">
			<div class="col-lg-7">
				<h1>Подготовка к экзаменам <br/>и олимпиадам <?/*span>с УНПК МФТИ</span*/?></h1>
				<ul>
					<li>Успешно подготовили более 100 000 учеников.</li>
					<li>Средний балл выпускников ЕГЭ на ~25 баллов выше среднего по стране.</li>
					<li>97% учащихся поступают в те вузы, о которых мечтали.</li>
				</ul>
				<?$APPLICATION->IncludeComponent(
					"bitrix:form", 
					"main-banner", 
					array(
						"COMPONENT_TEMPLATE" => "main-banner",
						"START_PAGE" => "new",
						"SHOW_LIST_PAGE" => "N",
						"SHOW_EDIT_PAGE" => "N",
						"SHOW_VIEW_PAGE" => "N",
						"SUCCESS_URL" => "/forms_ok_message/",
						"WEB_FORM_ID" => "1",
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
						"VARIABLE_ALIASES" => array(
							"action" => "action",
						)
					),
					false
				);?>
			</div>
			<div class="col-lg-5">
				<div class="images">
					<div class="image">
						<img src="<?=SITE_TEMPLATE_PATH?>/assets/images/photo-2.jpg" width="202" height="146" class="img-fluid" />
					</div>
					<div class="image">
						<img src="<?=SITE_TEMPLATE_PATH?>/assets/images/photo-3.jpg" width="304" height="220" class="img-fluid" />
					</div>
					<div class="decor">
						<svg width="474" height="519" viewBox="0 0 474 519" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.89084 25.6386C11.2081 24.0353 15.6752 25.5718 17.314 28.8986C18.966 32.2254 17.5122 36.7547 14.2611 38.4916C9.38427 41.0703 6.08022 42.727 3.19909 37.9839C0.317959 33.2408 2.92155 28.0435 7.89084 25.6386Z" stroke="#2878D0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M144.001 25C107.001 56 32.0009 141 39.0009 204C47.5408 280.858 266.039 36.1896 312.001 98C370.001 176 -12.9991 397 54.0009 483C100.262 542.38 338.001 341 373.001 312" stroke="#2878D0" stroke-width="50" stroke-linecap="round"/>
							<path d="M391.365 233.825C396.397 229.856 400.235 224.34 402.24 218.195C403.92 224.427 407.092 230.223 411.403 234.946C407.322 240.144 404.267 246.171 402.477 252.562C402.263 245.469 397.921 236.242 391.374 233.827" stroke="#2878D0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M395.891 408.639C399.208 407.035 403.675 408.572 405.314 411.899C406.966 415.225 405.512 419.755 402.261 421.492C397.384 424.07 394.08 425.727 391.199 420.984C388.318 416.241 390.922 411.044 395.891 408.639Z" stroke="#2878D0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M426.045 194.757C436.838 185.806 444.898 173.563 448.887 160.067C453.006 173.521 460.377 185.933 470.18 195.94C461.563 207.506 455.259 220.812 451.761 234.828C450.804 219.41 440.625 199.605 426.066 194.76" stroke="#2878D0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?/*
<div class="head ss_scroll" data-hash="head"> 
	<div class="content">
		<div class="left">  
			<h1>КУРСЫ МФТИ – ГОТОВИМ К ОЛИМПИАДАМ, ЕГЭ, ОГЭ. <br><br> ЗНАЕМ КАК НАУЧИТЬ ЛЮБОГО!</h1>
		</div> 
		<div class="right">
			<h3>КОНСУЛЬТАЦИЯ</h3>
			<?$APPLICATION->IncludeComponent(
				"bitrix:form", 
				"top1", 
				array(
					"COMPONENT_TEMPLATE" => "top1",
					"START_PAGE" => "new",
					"SHOW_LIST_PAGE" => "N",
					"SHOW_EDIT_PAGE" => "N",
					"SHOW_VIEW_PAGE" => "N",
					"SUCCESS_URL" => "/forms_ok_message/",
					"WEB_FORM_ID" => "1",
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
					"VARIABLE_ALIASES" => array(
						"action" => "action",
					)
				),
				false
			);?>
		</div>
	</div>
</div>

*/?>