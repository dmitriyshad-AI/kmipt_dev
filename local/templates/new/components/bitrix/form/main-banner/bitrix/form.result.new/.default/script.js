$(document).ready(function(){
	$('.top_f').on('change', function(){
		$('.top_f_hide').attr('value', $(this).val());
	});
});