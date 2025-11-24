<?php
function addFormDataAfterResultAdd($WEB_FORM_ID, $RESULT_ID) {
	if( !CModule::IncludeModule('form') ){
		return false;
	}
	
	if( isset($_COOKIE['utm_source']) ) {
		CFormResult::SetField($RESULT_ID, 'utm_source', mb_convert_encoding($_COOKIE['utm_source'], 'windows-1251', 'UTF-8'));
	}
	if( isset($_COOKIE['utm_medium']) ) {
		CFormResult::SetField($RESULT_ID, 'utm_medium', mb_convert_encoding($_COOKIE['utm_medium'], 'windows-1251', 'UTF-8'));
	}
	if( isset($_COOKIE['utm_campaign']) ) {
		CFormResult::SetField($RESULT_ID, 'utm_campaign', mb_convert_encoding($_COOKIE['utm_campaign'], 'windows-1251', 'UTF-8'));
	}
	if( isset($_COOKIE['utm_content']) ) {
		CFormResult::SetField($RESULT_ID, 'utm_content', mb_convert_encoding($_COOKIE['utm_content'], 'windows-1251', 'UTF-8'));
	}
	if( isset($_COOKIE['utm_term']) ) {
		CFormResult::SetField($RESULT_ID, 'utm_term', mb_convert_encoding($_COOKIE['utm_term'], 'windows-1251', 'UTF-8'));
	}
	
	CFormResult::SetField($RESULT_ID, 'url', $_SERVER['HTTP_REFERER']);
	
}
AddEventHandler('form', 'onAfterResultAdd', 'addFormDataAfterResultAdd');