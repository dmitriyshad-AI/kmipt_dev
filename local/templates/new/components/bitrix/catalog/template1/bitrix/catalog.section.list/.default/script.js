$(document).ready(function(){
	$('#changeSect').on('change', function(){

		if($('#changeSect option:selected').val() == 99){
			var valClass = $('.click_reload').find('option:selected').val();
			/*if(valClass!=''){*/
			 	//console.log($('#changeSect option:selected').data('url') + "?arrFilter_pf%5BCLASS%5D="+ valClass +"&set_filter=%D4%E8%EB%FC%F2%F0");	
			 	window.location = $('#changeSect option:selected').data('url') + "?arrFilter_pf%5BCLASS%5D="+ valClass +"&set_filter=%D4%E8%EB%FC%F2%F0";
			/*}*/
		}
		else{
			window.location = $('#changeSect option:selected').data('url');	
		}
		
	});
	$('#clear_form_filter').click(function(){
		$('.click_reload select :first').attr("selected", "selected");
		$('#changeSect :first').attr("selected", "selected");
		var valClass = $('.click_reload').find('option:selected').val();
		window.location = $('#changeSect option:selected').data('url') + "?arrFilter_pf%5BCLASS%5D="+ valClass +"&set_filter=%D4%E8%EB%FC%F2%F0";
	});
});