$(function(){
	
	$('body').on('submit', '.ajax-form form', function(e) {
		
		var errors = false,
			name_field = $(this).find('[data-name=NAME]'),
			name_val = (name_field.val() || '').trim(),
			phone_field = $(this).find('[data-name=PHONE]'),
			phone_val = normalizePhone( (phone_field.val() || '').trim() ),
			email_field = $(this).find('[data-name=EMAIL]'),
			email_val = (email_field.val() || '').trim(),
			message_field = $(this).find('[data-name=MESSAGE]'),
			message_val = (message_field.val() || '').trim(),
			form_name = ($(this).find('[data-name=FORM_NAME]').val() || '').trim();
		
		var data = {
			name: name_val,
			email: email_val,
			number: phone_val,
			comment: message_val,
			fid: form_name
		}
		
		sessionStorage.setItem('mgo_form_data', JSON.stringify(data));
		
		
	});
	
});


function normalizePhone(raw) {
	const digits = String(raw).replace(/\D+/g,'');
	if (digits.length === 11 && (digits.startsWith('7') || digits.startsWith('8'))) {
		return '7' + digits.slice(1);
	}
	if (digits.length === 10) return '7' + digits; // Р±РµР· РєРѕРґР° СЃС‚СЂР°РЅС‹ вЂ” РґРѕР±Р°РІРёРј 7
	return digits;
}



let mgoReadyPromise;

function waitForGlobal(name, { timeout = 10000, interval = 50 } = {}) {
	return new Promise((resolve, reject) => {
		const started = Date.now();
		
		(function tick() {
			const obj = window[name];
			
			if (obj && typeof obj === 'function') return resolve(obj);
			
			if (Date.now() - started >= timeout) {
				return reject(new Error(`Timeout window.${name}`));
			}
			setTimeout(tick, interval);
		})();
	});
}

function ensureMgo({ timeout = 10000 } = {}) {
	if (!mgoReadyPromise) {
		mgoReadyPromise = (async () => {
			// Р¶РґС‘Рј РїРѕСЏРІР»РµРЅРёСЏ РіР»РѕР±Р°Р»СЊРЅРѕРіРѕ РѕР±СЉРµРєС‚Р°
			const mgo = await waitForGlobal('mgo', { timeout });
			console.log(mgo);
			// РЅР° РІСЃСЏРєРёР№ СЃР»СѓС‡Р°Р№ Р¶РґС‘Рј РјРµС‚РѕРґ postForm
			if (typeof mgo.postForm !== 'function') {
				throw new Error('mgo loaded, but method postForm unavailable');
			}
			return mgo;
		})();
	}
	return mgoReadyPromise;
}

// РџСѓР±Р»РёС‡РЅР°СЏ С„СѓРЅРєС†РёСЏ: Р±РµР·РѕРїР°СЃРЅРѕ РѕС‚РїСЂР°РІРёС‚СЊ payload РІ mgo.postForm
window.postToMango = async function postToMango(payload, options) {
  const mgo = await ensureMgo(options);
  return mgo.postForm(payload);
};