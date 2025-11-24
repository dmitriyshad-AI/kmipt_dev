$(function(){
	
	$('input[name=phone]').mask('+7 (999) 999-99-99');
	
	$('.ajax-form').submit(function(e){
		e.preventDefault();
		
		var form = $(this),
			loader = form.siblings('.loader'),
			response_block = form.siblings('.response');
			
		loader.addClass("show");
		response_block.html("");
		
		form.find(".is-invalid").removeClass("is-invalid");
		form.find(".invalid-feedback").remove();
		
		var action = form.attr('action'),
			request_method = form.attr('method'),
			form_data = decodeURI(form.serialize());
		
		$.ajax({
			url: action,
			type: request_method,
			data: form_data
		}).done(function(data){
			
			setTimeout(function(){
				$('#alfa-payment__button').click();
			}, 500);
			
			//form[0].reset();
			
			setTimeout(function(){
				loader.removeClass('show');
			}, 500);
			
		}).fail(function(data){
			
			if( data.responseText !== '' ) {
				var response = $.parseJSON(data.responseText);
				
				$.each(response.error, function (key, val) {

					var field = form.find('[name="' + key + '"]');

					if( field.length > 0 ) {
						field.closest(".form-group").append('<div class="invalid-feedback">' + val + '</div>');
						field.closest(".form-group").addClass("is-invalid");
						field.addClass("is-invalid");
					}
				});
			}
			
			setTimeout(function(){
				loader.removeClass('show');
			}, 500);
			
		});
		
	});
	
});