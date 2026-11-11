(function () {
	'use strict';

	var settings = window.pscoreShareButtons || { kakaoKey: '', labels: {} };

	function openPopup(url, width, height) {
		var left = Math.max(0, (window.screen.availWidth - width) / 2);
		var top = Math.max(0, (window.screen.availHeight - height) / 2);
		var popup = window.open(url, 'pscore_share', 'noopener,noreferrer,width=' + width + ',height=' + height + ',left=' + left + ',top=' + top);
		if (popup) {
			popup.opener = null;
		}
	}

	function showStatus(button, message) {
		var container = button.closest('.pscore-share-buttons');
		var status = container ? container.querySelector('.pscore-share-status') : null;
		if (status) {
			status.textContent = message;
			window.setTimeout(function () { status.textContent = ''; }, 3000);
		}
	}

	function fallbackCopy(url) {
		var input = document.createElement('textarea');
		input.value = url;
		input.setAttribute('readonly', '');
		input.style.position = 'fixed';
		input.style.opacity = '0';
		document.body.appendChild(input);
		input.select();
		var copied = document.execCommand('copy');
		input.remove();
		return copied;
	}

	function copyUrl(button, url) {
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(url).then(
				function () { showStatus(button, settings.labels.copied || 'Link copied'); },
				function () { showStatus(button, fallbackCopy(url) ? (settings.labels.copied || 'Link copied') : (settings.labels.copyFailed || 'Copy failed')); }
			);
			return;
		}
		showStatus(button, fallbackCopy(url) ? (settings.labels.copied || 'Link copied') : (settings.labels.copyFailed || 'Copy failed'));
	}

	function nativeShare(button, url, title) {
		if (!navigator.share) {
			showStatus(button, settings.labels.shareFailed || 'Sharing is not available');
			return;
		}
		navigator.share({ title: title, url: url }).catch(function (error) {
			if (error && error.name !== 'AbortError') {
				showStatus(button, settings.labels.shareFailed || 'Sharing failed');
			}
		});
	}

	function kakaoShare(button, url, title) {
		if (!settings.kakaoKey || !window.Kakao || !window.Kakao.Share) {
			showStatus(button, settings.labels.kakaoNotReady || 'KakaoTalk is not configured');
			return;
		}
		if (!window.Kakao.isInitialized()) {
			window.Kakao.init(settings.kakaoKey);
		}
		window.Kakao.Share.sendDefault({
			objectType: 'text',
			text: title,
			link: { mobileWebUrl: url, webUrl: url },
		});
	}

	document.addEventListener('click', function (event) {
		var button = event.target.closest('.pscore-share-button');
		if (!button) {
			return;
		}
		event.preventDefault();

		var network = button.dataset.network;
		var url = button.dataset.url;
		var title = button.dataset.title;
		var encodedUrl = encodeURIComponent(url);
		var encodedTitle = encodeURIComponent(title);

		switch (network) {
			case 'facebook': openPopup('https://www.facebook.com/sharer/sharer.php?u=' + encodedUrl, 720, 520); break;
			case 'x': openPopup('https://twitter.com/intent/tweet?text=' + encodedTitle + '&url=' + encodedUrl, 720, 520); break;
			case 'naver': openPopup('https://share.naver.com/web/shareView?url=' + encodedUrl + '&title=' + encodedTitle, 720, 720); break;
			case 'line': openPopup('https://social-plugins.line.me/lineit/share?url=' + encodedUrl, 720, 720); break;
			case 'email': window.location.href = 'mailto:?subject=' + encodedTitle + '&body=' + encodeURIComponent(title + '\n\n' + url); break;
			case 'copy': copyUrl(button, url); break;
			case 'native': nativeShare(button, url, title); break;
			case 'kakao': kakaoShare(button, url, title); break;
		}
	});
})();
