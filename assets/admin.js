(function () {
	'use strict';
	var link = (spReviewQr.link || '').trim();
	var qrHost = document.getElementById('sp-review-qr');
	var linkNode = document.getElementById('sp-review-link');
	var business = spReviewQr.business || 'Our business';
	var pretty = business.replace(/[<>]/g, '');
	var messages = {
		after: 'Hi [Name], thanks again for choosing ' + pretty + ' today! If you have a minute, an honest Google review would help us a lot: ' + link,
		followup: 'Hi [Name], hope everything is still looking great. Would you mind sharing an honest review of your experience? ' + link,
		email: 'Subject: A quick favor?\n\nHi [Name],\n\nThanks for trusting ' + pretty + ' with the job. We’d appreciate an honest Google review about your experience: ' + link + '\n\nThank you!'
	};
	Object.keys(messages).forEach(function (key) { var field = document.getElementById('sp-template-' + key); if (field) field.value = messages[key]; });
	if (linkNode) linkNode.textContent = link || spReviewQr.strings.noLink;
	if (link && qrHost && window.qrcode) {
		try { var qr = qrcode(0, 'M'); qr.addData(link); qr.make(); qrHost.innerHTML = qr.createSvgTag(5); qrHost.querySelector('svg').setAttribute('role', 'img'); qrHost.querySelector('svg').setAttribute('aria-label', 'QR code for Google review link'); }
		catch (error) { qrHost.textContent = 'This link is too long to encode. Please use a shorter direct review link.'; }
	} else if (qrHost) { qrHost.textContent = spReviewQr.strings.noLink; }
	function copy(value) {
		if (!value) return;
		if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(value).then(function () { alert(spReviewQr.strings.copied); });
		else { var field = document.createElement('textarea'); field.value = value; document.body.appendChild(field); field.select(); document.execCommand('copy'); field.remove(); alert(spReviewQr.strings.copied); }
	}
	document.querySelectorAll('[data-copy]').forEach(function (button) { button.addEventListener('click', function () { var type = button.getAttribute('data-copy'); copy(type === 'link' ? link : (document.getElementById('sp-template-' + type) || {}).value); }); });
	document.querySelectorAll('[data-download]').forEach(function (button) { button.addEventListener('click', function () {
		var svg = qrHost && qrHost.querySelector('svg'); if (!svg) return;
		var blob, name = 'google-review-qr.' + button.getAttribute('data-download');
		if (button.getAttribute('data-download') === 'svg') { blob = new Blob([new XMLSerializer().serializeToString(svg)], { type: 'image/svg+xml;charset=utf-8' }); }
		else { var canvas = document.createElement('canvas'), size = 900, ctx = canvas.getContext('2d'); canvas.width = canvas.height = size; ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, size, size); var image = new Image(); var data = new XMLSerializer().serializeToString(svg); image.onload = function () { ctx.drawImage(image, 0, 0, size, size); canvas.toBlob(function (png) { save(png, name); }); }; image.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(data); return; }
		save(blob, name);
	}); });
	function save(blob, name) {
		if (!blob) return;
		var download = document.createElement('a');
		var url = URL.createObjectURL(blob);
		download.href = url;
		download.download = name;
		document.body.appendChild(download);
		download.click();
		download.remove();
		window.setTimeout(function () { URL.revokeObjectURL(url); }, 60000);
	}

	var printButton = document.getElementById('sp-print-card');
	if (printButton) printButton.addEventListener('click', function () {
		var svg = qrHost && qrHost.querySelector('svg');
		if (!svg) return;

		var card = document.getElementById('sp-print-output');
		if (!card) {
			card = document.createElement('section');
			card.id = 'sp-print-output';
			var heading = document.createElement('h2');
			heading.textContent = pretty;
			var prompt = document.createElement('p');
			prompt.textContent = 'Scan to leave an honest Google review.';
			var address = document.createElement('p');
			address.textContent = link;
			card.append(heading, prompt, svg.cloneNode(true), address);
			document.body.appendChild(card);
		}

		document.body.classList.add('sp-printing-review-card');
		window.addEventListener('afterprint', function () {
			document.body.classList.remove('sp-printing-review-card');
		}, { once: true });
		window.print();
	});
}());
