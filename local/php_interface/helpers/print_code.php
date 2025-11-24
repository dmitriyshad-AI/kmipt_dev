<?
if( !function_exists('print_code') ) {
	function print_code($code){
		global $USER;
		if( $USER->IsAdmin() ) {
			echo "<pre>";
				print_r($code);
			echo "</pre>";
		}
	}
}