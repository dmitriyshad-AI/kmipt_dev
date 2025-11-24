	</main>
	
	<footer class="footer mt-auto">
		<div class="footer-contacts">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-auto">
						Пишите на <?$APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/email.php', Array(), Array("MODE" => "php"));?>
					</div>
					<div class="col-lg-auto">
						Звоните на <?$APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/phone_1.php', Array(), Array("MODE" => "php"));?>, <?$APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/phone_2.php', Array(), Array("MODE" => "php"));?>
					</div>
					<div class="col-auto ml-auto">
						<button class="scroll-top">Наверх</button>
					</div>
				</div>
				<?if( SITE_ID == 'ls' ) {?>
					<div class="rating">
						<a target="_blank" href="https://kidsincamp.ru/camp/letnyaya-vyezdnaya-shkola" style="display:flex;align-items: center;text-decoration:none;color:#FFF;background:#1B50A1;width:250px;height:59px;border-radius:5px;padding:1px;border:0px;letter-spacing:normal;"><span style="font-family:'PT Sans Caption';font-style:normal;display:flex;align-items: center;color:#FFF;margin-left:13px;font-size:14px;line-height:18px;font-weight:400;text-align:left;">Рейтинг на<br>kidsincamp.ru</span><span style="display:flex;flex-direction:column;align-items:center;justify-content:center;color:#FFF;line-height:0.9;margin-left:10px;"><span style="font-size:22px;font-weight:700;">5.0</span><span style="font-size:12px;font-weight:600;">из 5</span></span><img alt="kidsincamp.ru" src="https://kidsincamp.ru/img/widget-rating-label-white.png" style="width:69px;margin:11px 11px 12px auto;height:36px;display:block;"></a>
					</div>
					<div class="rating">
						<script src="https://widget.incamp.ru/camps/main/rating_widget?uid=347067&bg=blue"></script>
					</div>
				<?}?>
			</div>
		</div>
		<div class="footer-copyright">
			<div class="container">
				<div class="row">
					<div class="col-lg-auto">
						© <?=date('Y')?>. Все права защищены
					</div>
					<div class="col-lg-auto">
						Политика конфиденциальности
					</div>
					<div class="col-lg-auto ml-auto">
						<div class="developer">
							<a href="https://keengo.ru/?utm_source=kmipt&utm_medium=link&utm_campaign=developing" target="_blank" rel="nofollow">Создание сайта</a> в Keengo, <a href="https://keengo.ru/works/kmipt/?utm_source=kmipt&utm_medium=link&utm_campaign=about" target="_blank">Подробнее о сайте</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>


		
</body>
</html>