<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Формы");
?>

<h1>Спасибо! Ваша заявка получена.</h1>
<p>Свяжемся с Вами в ближайшее время.</p>
<div class="line"><span></span></div>
<br><br>
<p>Вы можете написать нам в удобный мессенджер</p>
<div class="messengers">
	<a href="https://wa.me/79255076658" class="btn btn-primary wa" target="_blank">WhatsApp</a>
	<a href="https://t.me/unpk_mipt" class="btn btn-primary tg" target="_blank">Telegram</a>
</div>
<p>или позвонить по телефону <nobr><a href="tel:88005502588" style="color: black;"><strong>8 (800) 500 81 51</strong></a></nobr></p>
<br><br><br>

<script>
(function() {
	try {
		const raw = sessionStorage.getItem('mgo_form_data');
		if (!raw) return;
		const payload = JSON.parse(raw);
		console.log(payload);
		if (payload) {
			setTimeout(function(){
				// postToMango(payload)
				// 	.then(() => console.log('Отправлено в mgo'))
				// 	.catch(err => console.error('Не удалось отправить в mgo:', err));
				mgo.postForm(payload);
			}, 300);
		}
		sessionStorage.removeItem('mgo_form_data');
	} catch(error) {
		
		const payload = {
			timestamp: new Date().toISOString(),
			message: error.message,
			stack: error.stack,
			url: location.href,
		};
		
		fetch('/log-error.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload),
		});
		
	}
})();
</script>

<script>
	_tmr.push({ type: 'reachGoal', id: 3494141, goal: 'Form_send'});
</script>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>