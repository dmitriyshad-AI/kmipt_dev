$(document).ready(function(){
	$('.bottom_f').on('change', function(){
		console.log($(this).val());
		$('.bottom_f_hide').attr('value', $(this).val());
	});
});