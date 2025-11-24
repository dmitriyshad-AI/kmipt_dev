<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetTitle("Оплата курса");
?>
<link rel="stylesheet" href="styles.css">
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery.maskedinput@1.4.1/src/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
	$(function(){
		
		function isEmail(email) {
			var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
			return regex.test(email);
		}
		
		var courseSelect = $('.course'),
			courseNameInput = $('.courseName'),
			priceInput = $('.coursePrice'),
			nameInput = $('.clientName'),
			emailInput = $('.clientEmail'),
			phoneInput = $('.clientPhone'),
			childInput = $('.childName');
		
		function disableButton() {
				
			if( priceInput.val() == '' || nameInput.val() == '' || emailInput.val() == '' || !isEmail(emailInput.val()) || phoneInput.val() == '' || childInput.val() == '' ) {
				$('#alfa-payment__button').prop('disabled', true);
			} else {
				$('#alfa-payment__button').prop('disabled', false);
			}
			
			var description = '';
			if( childInput.val() !== '' ) {
				description += 'ФИО ребенка: ' + childInput.val() + '\n';
			}
			if( phoneInput.val() !== '' ) {
				description += 'Телефон: ' + phoneInput.val() + '\n';
			}
			$('.orderDescription').val(description);
			
		}
		
		priceInput.keypress(function (e){
			var charCode = (e.which) ? e.which : e.keyCode;
			if (charCode > 31 && (charCode < 48 || charCode > 57)) {
				return false;
			}
		});
		
		nameInput.on('keyup', function(){
			disableButton();
		});
		
		emailInput.on('keyup', function(){
			disableButton();
		});
		
		phoneInput.on('keyup', function(){
			disableButton();
		});
		phoneInput.mask("+7 (999) 999-99-99");
		
		childInput.on('keyup', function(){
			disableButton();
		});
		
		disableButton();
		
		<?
		$id = htmlspecialchars($_GET['id']);
		if( $id ) {?>
			courseSelect.find('[data-id="<?=$id?>"]').prop('selected','selected').change();
		<?}?>
		
	});
</script>

<div class="content">
	<h1>Оплата курса Школы рисования и дизайна ЖАКО</h1>
	<p>Пожалуйста, введите корректные ФИО, контактную информацию и ФИО вашего ребенка.</p>
	<div class="payment-form">
		<div class="form-group">
			<input type="text" class="coursePrice form-control" placeholder="Стоимость курса *">
			<p class="form-text">Стоимость курса Вам сообщит менеджер</p>
		</div>
		<div class="form-group">
			<input type="text" class="clientName form-control" placeholder="Ваше имя *">
		</div>
		<div class="form-group">
			<input type="text" class="clientEmail form-control" placeholder="Ваш email *">
		</div>
		<div class="form-group">
			<input type="text" class="clientPhone form-control" placeholder="Ваш телефон *">
		</div>
		<div class="form-group">
			<input type="text" class="childName form-control" placeholder="ФИО ребенка *">
		</div>
		<textarea class="orderDescription" readonly="" style="display: none;"></textarea>
		<p>* — Данные поля являются обязательными</p>
	</div>
	<script id="alfa-payment-script" charset="utf-8" type="text/javascript" src="https://pay2.alfabank.ru/assets/alfa-payment.js"></script>
	<div id="alfa-payment-button" 
		data-token="ojnft4vm2vdsjbnj31jqqmop71" 
		data-amount-selector=".coursePrice" 
		data-client-info-selector=".clientName"
		data-email-selector=".clientEmail" 
		data-description-selector=".orderDescription" 
		data-version="1.0" 
		data-language="ru" 
		data-stages="1" 
		data-button-text="Оплатить" 
		data-return-url="https://kmipt.ru/schdesign/success.php" 
		data-fail-url="https://kmipt.ru/schdesign/error.php">
	</div>
	<p><a href="docs/Oferta-ochno-Schdesign.pdf" target="_blank">Договор оферты офлайн</a> <br>
		<a href="docs/Oferta-online-Schdesign.pdf" target="_blank">Договор оферты онлайн</a> <br>
		<a href="docs/Soglasie-FOTON.pdf" target="_blank">Согласие на отработку персональных данных</a></p>
</div>