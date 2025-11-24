
 


$(document).ready(function() {
	$("input[name='phone']").mask("+7 (999) 999-9999");
	
	$("input[data-mask]").each(function(){
		var field = $(this),
			mask = field.data('mask');
		
		field.mask(mask);
	});
	
	// $("input[data-mask]").mask("+7 (999) 999-9999");
//	$('.toogle .button a').click(function(){
//		$(this).parents('.toogle').find('.toogle-content').toggle();
//		return false;
//	});
	
	
	
	var smena = $('[name=smena]'),
		title_field = $('[name=form_hidden_23],[name=form_hidden_130]'),
		smena_field = $('[name=form_hidden_24],[name=form_hidden_131]'),
		price_field = $('[name=form_hidden_25],[name=form_hidden_132]');
	
	$('.show-payment').click(function(){
		
		var type_block = $(this).closest('.item'),
			title = $.trim($('h1').html().replace(/\u2013|\u2014/g, '-')),
			type = type_block.find('.course_type').html(),
			price = type_block.find('.price_value').html().replace(' ', '').replace('&nbsp;', '');
		
		if( type != '' ) {
			title += ': ' + type;
		}
		
		title_field.val(title);
		price_field.val(price);
		
		$('.payment-collapse').show();
		
		
		
		smena_field.val('');
		smena.prop('checked', false);
		
		
		
		if(screen.width < 850){
			var padding_top = 15;
		}
		else{
			var padding_top = 130;
		}
		
		$('html, body').stop().animate({
			'scrollTop': $('.payment-collapse').offset().top - padding_top
		}, 900, 'swing');
		
		return false;
	});
		
	smena.change(function(){
		smena_field.val(smena.filter(':checked').val());
	});
	
	
	
	
	$('.toogle .open_toggle').click(function(){
		if($(this).parent().find('.toogle-content').is(":visible")){
			$('.toogle .toogle-content').hide();
		}
		else{
			$('.toogle .toogle-content').hide();
			$(this).parent().find('.toogle-content').show();
		}
		
		var targettt=$('a[name='+$(this).parent().data('toggle')+']');
		
//		targettt=
		
		if(screen.width<850){
			var padding_top=15;
//			console.log('2');
		}
		else{
			var padding_top=130;
//			console.log('1');
		}
		
		
		
		
		$('html, body').stop().animate({
		    'scrollTop': targettt.offset().top - padding_top
		 }, 900, 'swing', function () {
		    window.location.hash = targettt;
		 });		
		
		
		
		
//	  	$('a[href^="#"]').bind('click.smoothscroll',function (e) {
//    		e.preventDefault();
//    
//    		var target = this.hash,
//    		$target = $(target);
//    
//    		$('html, body').stop().animate({
//    			'scrollTop': $target.offset().top
//    		}, 900, 'swing', function () {
//    			window.location.hash = target;
//    		});
//    	});		
//		
//		window.location.hash = $(this).parent().data('toggle');
		
		return false;
	});
	
	$('form[name=arrFilter_form] select').on('change',function(){
//		var r=$(this).find('option:selected');
//		console.log(r);
		$('.subm_filter').click();
	});
	
	$('.open_full_rewiew').click(function(){
		$(this).parents('.review').find('.txt').toggleClass('hidden');
		$(this).toggleClass('closere');
	});
	
	//eac
	
$(".review .txt").each(function(indx, element){
//  console.log($(element).height());
  if($(element).height()=='98'){
	  $(this).parents('.review').find('.open_full_rewiew').show();
  }
});
	

	$(function(){
		
		

		
		
		
		var top=$(window).scrollTop();
		if(top>91){
			$('.fixed').addClass('active');
			$('.fixed_zaglushka').show();
		}
		$(window).scroll({a:12, b:"abc"}, function(eventObject){
//			  var externalData = "a=" + eventObject.data.a + ", b=" + eventObject.data.b;
//			 console.log(externalData);
			 
			 var top=$(window).scrollTop();
			 if(top>91){
				 $('.fixed').addClass('active');
				 $('.fixed_zaglushka').show();
			 }else{
				 $('.fixed').removeClass('active');
				 $('.fixed_zaglushka').hide();
			 }
		});
		
		
		
		
	});
	
	

	/*
		var max_height=710;
		if($(window).height()>max_height){
			
			$('.scroll_superstar').addClass('scroll_superstar_ACTIVE');
			var ee = new EventEmitter();
			$.smartscroll({
				sectionWrapperSelector: ".scroll_superstar",
				sectionClass: "ss_scroll",
				autoHash: false
			});	
		}
	*/
});
function modal() {
	$('#modal').arcticmodal();
}

function changeSect(){
	window.location = $('#changeSect option:selected').data('url');	
}





$(function(){
	
	$('a').click(function(){
		var link = $(this).attr('href');
		
		if( link == '#form' ) {
			$([document.documentElement, document.body]).animate({
				scrollTop: $("#footer-form").offset().top
			}, 1000);
			
			return false;
		}
		
		if( link == '#feedback' ) {
			modal();
			
			return false;
		}
		
		if( link == '#pay' ) {
			$([document.documentElement, document.body]).animate({
				scrollTop: $(".pay").offset().top - $('.fixed_zaglushka').outerHeight()
			}, 1000);
			
			return false;
		}
	});
	
});