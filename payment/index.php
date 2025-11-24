<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оплата курса");
?><script type="text/javascript">
	$(function(){
		
		function isEmail(email) {
			var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
			return regex.test(email);
		}
		
		var courseSelect = $('.course'),
			courseNameInput = $('.courseName'),
			priceInput = $('.coursePrice'),
			nameInput = $('.clientName'),
			emailInput = $('.clientEmail');;
		
		function getPrice() {
			
			var course = courseSelect.find('option:selected'),
				course_name = course.val(),
				course_price = course.data('price');
				
			courseNameInput.val(course_name);
			priceInput.val(course_price);
			
		}
		
		function disableButton() {
				
			if( priceInput.val() == '' || nameInput.val() == '' || emailInput.val() == '' || !isEmail(emailInput.val()) ) {
				$('#alfa-payment__button').prop('disabled', true);
			} else {
				$('#alfa-payment__button').prop('disabled', false);
			}
			
		}
		
		nameInput.on('keyup', function(){
			disableButton();
		});
		
		emailInput.on('keyup', function(){
			disableButton();
		});
		
		courseSelect.on('change', function(){
			getPrice();
		});
		
		getPrice();
		disableButton();
		
		<?
		$id = htmlspecialchars($_GET['id']);
		if( $id ) {?>
			courseSelect.find('[data-id="<?=$id?>"]').prop('selected','selected').change();
		<?}?>
		
	});
</script>
<h1>Оплата курса</h1>
<h3>Пожалуйста, введите корректные ФИО и E-mail.</h3>
<h4>Данные поля являются обязательными.</h4>
<?/*$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"PATH" => SITE_TEMPLATE_PATH . "/include/payment_form.php",
	)
);*/?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>