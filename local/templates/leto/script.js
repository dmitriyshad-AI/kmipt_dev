$(function(){
	
	// PAY SCROLL BUTTON
	$('.scroll-to-payment').click(function(e){
		e.preventDefault();
		
		updatePrice();
		
		$([document.documentElement, document.body]).animate({
			scrollTop: $('.payment').offset().top - $('#navbar').outerHeight()
		}, 1000);
	});
	
	// SHOW PROGRAM
	$('.choose-format-nav .nav-link, .choose-format-course .nav-link').on('click', function (event) {
		
		var link = $(this),
			tab = '';
		
		if( link.closest('.nav').is('.choose-format-course') ) {
			tab = $(link.attr('href'));
		} else {
			tab = $(link.attr('href')).find('.tab-pane.active');
		}
		
		var more_link = tab.find('.show-program'),
			program_id = more_link.attr('href');
		
		$(program_id).collapse('show');
		
		setTimeout(function(){
			updatePrice();
		}, 1000);
		
	});
	
	// SCROLL TO PROGRAM
	$('.show-program').click(function(e){
		e.preventDefault();
		
		var link = $(this),
			id = link.attr('href'),
			header = $(id).siblings('.card-header');
		
		$([document.documentElement, document.body]).animate({
			scrollTop: header.offset().top - $('#navbar').outerHeight() - 20
		}, 1000);
		
	});
	
	// PROGRAMS ACCORDION
	$('#programs').find('.card-header').click(function(e){
		e.preventDefault();
		
		var header = $(this),
			card = header.closest('.card'),
			body = card.find('.collapse'),
			format = card.data('format'),
			courseID = card.data('id');
		
		$('.choose-format-nav').find('a[href*="#' + format + '-tab"]').tab('show');
		$('.choose-format-course').find('a[href*="#course-' + courseID + '"]').tab('show');
		
		body.collapse('toggle');
		
		updatePrice();
		
		setTimeout(function(){
			$([document.documentElement, document.body]).animate({
				scrollTop: card.offset().top - $('#navbar').outerHeight()
			}, 1000);
		}, 500);
		
	});
	$('#programs').find('.collapse').on('show.bs.collapse', function (e) {
		var body = $(e.target),
			card = body.closest('.card'),
			code = card.data('code');
		
		card.addClass('active').siblings('.card').find('.collapse').collapse('hide');
		
		window.location.hash = code;
	});
	$('#programs').find('.collapse').on('hide.bs.collapse', function (e) {
		var body = $(e.target),
			card = body.closest('.card');
		card.removeClass('active');
	});
	
	if( window.location.hash ) {
		var code = window.location.hash.substring(1),
			card = $('#programs').find('.card[data-code="' + code + '"]'),
			body = card.find('.collapse'),
			format = card.data('format'),
			courseID = card.data('id');
			
		if( card.length > 0 ) {
		
			$('.choose-format-nav').find('a[href*="#' + format + '-tab"]').tab('show');
			$('.choose-format-course').find('a[href*="#course-' + courseID + '"]').tab('show');
			
			body.collapse('toggle');
			
			setTimeout(function(){
				updatePrice();
			}, 300);
		}
		
	}

	// TUTORS
	var tutors_list = $('.tutors');
	tutors_list.each(function(){
		
		var tutors = $(this);
		tutors.addClass('owl-carousel').owlCarousel({
			margin: 40,
			nav: true,
			dots: false,
			responsive: {
				0: {
					items: 1,
					loop: tutors.find('.tutor').length > 1 ? true : false
				},
				767: {
					items: 3,
					loop: tutors.find('.tutor').length > 3 ? true : false
				},
				992: {
					items: 4,
					loop: tutors.find('.tutor').length > 4 ? true : false
				},
				1200: {
					items: 5,
					loop: tutors.find('.tutor').length > 5 ? true : false
				}
			}
		});
		
	});

	// LIVING
	var photos_list = $('.living .slider');
	photos_list.each(function(){
		
		var photos = $(this);
		photos.addClass('owl-carousel').owlCarousel({
			margin: 30,
			nav: true,
			dots: false,
			responsive: {
				0: {
					items: 1,
					loop: photos.find('img').length > 1 ? true : false
				},
				767: {
					items: 2,
					loop: photos.find('img').length > 2 ? true : false
				},
				992: {
					items: 3,
					loop: photos.find('img').length > 3 ? true : false
				}
			}
		});
		
	});
	

	// FEEDBACKS
	var feedbacks = $('.feedbacks .slider');
	if( feedbacks.length > 0 ) {
		feedbacks.addClass('owl-carousel').owlCarousel({
			margin: 30,
			nav: true,
			dots: false,
			responsive: {
				0: {
					items: 1,
					loop: feedbacks.find('img').length > 1 ? true : false
				},
				767: {
					items: 2,
					loop: feedbacks.find('img').length > 2 ? true : false
				},
/*
				992: {
					items: 3,
					loop: feedbacks.find('img').length > 3 ? true : false
				}
*/
			}
		});
	}
	
	
	
	var courseSelect = $('[name=course]'),
		courseSmenas = $('[name=courseSmena]'),
		promocodeInput = $('[name=promocode]');
		
	courseSelect.on('change', function(){
		getSmenas();
		getPrice();
	});
	courseSmenas.on('change', function(){
		getPrice();
	});
	promocodeInput.on('blur', function(){
		getPrice();
	});
	getSmenas();
	getPrice();
	
	function getPrice() {
				
		if( courseSelect.val() !== null ) {
			var course_id = courseSelect.find('option:checked').data('id').replace('course-', ''),
				smena = courseSmenas.find('option:checked'),
				price = smena.data('price'),
				price_old = smena.data('price-old') ? smena.data('price-old') : price,
				discount = $('[name=discount]').length > 0 ? $('[name=discount]:checked').data('value') : 1,
				promocode =  $('[name=promocode]').length > 0 ? $('[name=promocode]').val() : '',
				promocode_id = $('[name=promocode]').length > 0 ? $('[name=promocode]').data('id') : '',
				smenasCount = $('[name=smenasCount]').find('option:checked').data('value');
			
			if( promocode != '' ) {
				discount = getPromocodeDiscount(promocode, promocode_id, course_id);
				console.log(discount);
			}
			
			price = Math.ceil( price * discount * ( 1 + (smenasCount - 1) * (1 - 0.2) ) );
			price_old = price_old * smenasCount;
			
			$('[name=coursePrice]').val(price);
			$('[name=coursePriceOld]').val(price_old);
			
			$('.payment .full .val').html(numberWithSpaces(price));
			$('.payment .old .val').html(numberWithSpaces(price_old));
			
			if( price == price_old ) {
				$('.payment .old').css('display', 'none');
			} else {
				$('.payment .old').css('display', '');
			}
			
			$('[name=courseFormatInput]').val($('[name=course]').val());
			$('[name=courseSmenaInput]').val($('[name=courseSmena]').val());
		
		}
		
	}
	
	function getPromocodeDiscount(promocode, iblock_id, course_id) {
		var discount = 1;
		
		$.ajax({
			url: '/local/ajax/get_promocode.php',
			method: 'get',
			async: false,
			data: {
				'promocode': promocode,
				'iblock_id': iblock_id,
				'course_id': course_id
			}
		}).done(function(data){
			if( data != '' ) {
				discount = data;
			}
		});
		
		return discount;
	}
	
	function getSmenas() {
		if( courseSelect.val() !== null ) {
			
			var course = courseSelect.find('option:checked'),
				course_id = course.data('id'),
				smenas = $('.choose-format-block').find('#' + course_id).find('.smenas_list').data('smenas');

			courseSmenas.empty();
			//courseSmenas.append('<option disabled="" selected="">Смена</option>');
			$.each(smenas, function(smena, price){
				console.log(price[0]);
				console.log(price[1]);
				courseSmenas.append('<option value="' + smena + '" data-price="' + price[0] + '"' + (price[1] !== undefined ? ' data-price-old="' + price[1] + '"' : '') + '>' + smena + '</option>');
			});
		}
	}
	
	
	function updatePrice() {
		
		var courseID = $('.choose-format-block').children('.tab-pane.active').find('.tab-pane.active').attr('id');
		
		$('[name=course]').find('option[data-id="' + courseID + '"]').prop('selected', true);
		
		getSmenas();
		getPrice();
	}
	
	
	// Разделенние на разряды
	function numberWithSpaces(x) {
		var parts = x.toString().split(".");
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, " ");
		return parts.join(".");
	}
	
	
	$('.scroll-top').click(function(e){
		e.preventDefault();
		$([document.documentElement, document.body]).animate({
			scrollTop: 0
		}, 2000);
	});
	
});