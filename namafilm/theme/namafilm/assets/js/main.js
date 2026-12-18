/*
 * NamaFilm front-end script.
 * Vanilla JS, no dependencies (optional hls.js loaded only on HLS pages).
 */
(function () {
	'use strict';

	var settings = window.namaFilm || {};
	var strings = settings.strings || {};
	var STORAGE_KEY = 'namafilm_watchlist_v1';

	function $(selector, root) {
		return (root || document).querySelector(selector);
	}
	function $all(selector, root) {
		return Array.prototype.slice.call((root || document).querySelectorAll(selector));
	}

	/* ---------- Toast ---------- */
	var toastTimer = null;
	function toast(message) {
		if (!message) {
			return;
		}
		var el = $('.nf-toast');
		if (!el) {
			el = document.createElement('div');
			el.className = 'nf-toast';
			el.setAttribute('role', 'status');
			el.setAttribute('aria-live', 'polite');
			document.body.appendChild(el);
		}
		el.textContent = message;
		el.classList.add('is-visible');
		window.clearTimeout(toastTimer);
		toastTimer = window.setTimeout(function () {
			el.classList.remove('is-visible');
		}, 2600);
	}

	/* ---------- Header ---------- */
	var header = $('[data-nf-header]');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 12);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });

		var menuToggle = $('[data-nf-menu-toggle]', header);
		if (menuToggle) {
			menuToggle.addEventListener('click', function () {
				var open = header.classList.toggle('is-menu-open');
				menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}
	}

	/* ---------- Overlays (search + watchlist) ---------- */
	var lastFocused = null;

	function openPanel(panel, trigger) {
		if (!panel) {
			return;
		}
		lastFocused = trigger || document.activeElement;
		panel.hidden = false;
		document.body.classList.add('nf-no-scroll');
		if (trigger) {
			trigger.setAttribute('aria-expanded', 'true');
		}
		var focusable = panel.querySelector('input, button, a');
		if (focusable) {
			window.setTimeout(function () {
				focusable.focus();
			}, 30);
		}
	}

	function closePanel(panel) {
		if (!panel) {
			return;
		}
		panel.hidden = true;
		document.body.classList.remove('nf-no-scroll');
		$all('[aria-controls="' + panel.id + '"]').forEach(function (btn) {
			btn.setAttribute('aria-expanded', 'false');
		});
		var open = $all('.nf-overlay:not([hidden]), .nf-drawer:not([hidden])');
		if (!open.length) {
			document.body.classList.remove('nf-no-scroll');
		}
		if (lastFocused && typeof lastFocused.focus === 'function') {
			lastFocused.focus();
		}
	}

	$all('[data-nf-open-search]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			openPanel($('#nf-search'), btn);
		});
	});
	$all('[data-nf-open-watchlist]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			openPanel($('#nf-watchlist'), btn);
			renderWatchlist();
		});
	});
	$all('[data-nf-close-overlay]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var panel = btn.closest('.nf-overlay, .nf-drawer');
			closePanel(panel);
		});
	});
	$all('.nf-overlay').forEach(function (overlay) {
		overlay.addEventListener('mousedown', function (event) {
			if (event.target === overlay) {
				closePanel(overlay);
			}
		});
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			var open = $all('.nf-overlay:not([hidden]), .nf-drawer:not([hidden])');
			if (open.length) {
				closePanel(open[open.length - 1]);
			}
		}
		if (event.key === '/' && !/input|textarea|select/i.test((event.target.tagName || '')) && !event.ctrlKey && !event.metaKey) {
			var searchTrigger = $('[data-nf-open-search]');
			var searchPanel = $('#nf-search');
			if (searchTrigger && searchPanel && searchPanel.hidden) {
				event.preventDefault();
				openPanel(searchPanel, searchTrigger);
			}
		}
	});

	/* ---------- Live search ---------- */
	var searchInput = $('[data-nf-search-input]');
	var searchResults = $('[data-nf-search-results]');
	var searchHint = $('[data-nf-search-hint]');
	var searchTimer = null;
	var searchXhr = null;

	function escapeHtml(value) {
		return String(value == null ? '' : value)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#39;');
	}

	function renderSearchItems(items) {
		if (!searchResults) {
			return;
		}
		searchResults.innerHTML = '';
		if (!items.length) {
			if (searchHint) {
				searchHint.textContent = strings.searchNoResult || '';
				searchHint.hidden = false;
			}
			return;
		}
		if (searchHint) {
			searchHint.hidden = true;
		}
		var frag = document.createDocumentFragment();
		items.forEach(function (item) {
			var link = document.createElement('a');
			link.className = 'nf-search-result';
			link.href = item.url;

			var posterHtml = item.poster
				? '<img src="' + escapeHtml(item.poster) + '" alt="" loading="lazy" decoding="async">'
				: '<span class="nf-search-result__ph" aria-hidden="true">●</span>';

			var metaParts = [];
			if (item.type_label) {
				metaParts.push(item.type_label);
			}
			if (item.year) {
				metaParts.push(item.year);
			}
			if (item.rating) {
				metaParts.push('★ ' + item.rating);
			}

			link.innerHTML =
				posterHtml +
				'<span class="nf-search-result__body">' +
				'<span class="nf-search-result__title">' + escapeHtml(item.title) + '</span>' +
				'<span class="nf-search-result__meta">' + escapeHtml(metaParts.join(' • ')) + '</span>' +
				'</span>';
			frag.appendChild(link);
		});
		searchResults.appendChild(frag);
	}

	function runSearch(query) {
		if (!searchResults) {
			return;
		}
		if (!settings.ajaxUrl || !settings.nonce) {
			return;
		}
		if (searchXhr && typeof searchXhr.abort === 'function') {
			searchXhr.abort();
		}
		var body = new URLSearchParams();
		body.set('action', 'namafilm_search');
		body.set('nonce', settings.nonce);
		body.set('q', query);

		searchXhr = new XMLHttpRequest();
		searchXhr.open('POST', settings.ajaxUrl, true);
		searchXhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
		searchXhr.onload = function () {
			if (searchXhr.status < 200 || searchXhr.status >= 300) {
				if (searchHint) {
					searchHint.textContent = strings.searchError || '';
					searchHint.hidden = false;
				}
				return;
			}
			var data;
			try {
				data = JSON.parse(searchXhr.responseText);
			} catch (err) {
				return;
			}
			if (data && data.success && data.data && Array.isArray(data.data.items)) {
				renderSearchItems(data.data.items);
			}
		};
		searchXhr.onerror = function () {
			if (searchHint) {
				searchHint.textContent = strings.searchError || '';
				searchHint.hidden = false;
			}
		};
		searchXhr.send(body.toString());
	}

	if (searchInput) {
		searchInput.addEventListener('input', function () {
			var value = searchInput.value.trim();
			window.clearTimeout(searchTimer);
			if (value.length < 2) {
				if (searchResults) {
					searchResults.innerHTML = '';
				}
				if (searchHint) {
					searchHint.textContent = strings.searchEmpty || '';
					searchHint.hidden = false;
				}
				return;
			}
			searchTimer = window.setTimeout(function () {
				runSearch(value);
			}, 280);
		});
	}

	/* ---------- Watchlist (localStorage) ---------- */
	function readWatchlist() {
		try {
			var raw = window.localStorage.getItem(STORAGE_KEY);
			var list = raw ? JSON.parse(raw) : [];
			return Array.isArray(list) ? list.filter(function (item) {
				return item && typeof item.id !== 'undefined';
			}) : [];
		} catch (err) {
			return [];
		}
	}

	function writeWatchlist(list) {
		try {
			window.localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
		} catch (err) {
			/* Storage may be blocked (private mode); ignore silently. */
		}
	}

	function isSaved(id) {
		var key = String(id);
		return readWatchlist().some(function (item) {
			return String(item.id) === key;
		});
	}

	function syncFavButtons() {
		$all('[data-nf-fav]').forEach(function (btn) {
			var active = isSaved(btn.getAttribute('data-nf-fav'));
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-pressed', active ? 'true' : 'false');
			var label = $('[data-nf-fav-label]', btn);
			if (label) {
				label.textContent = active
					? (settings.strings && settings.strings.removeFromListLabel) || 'حذف از لیست من'
					: (settings.strings && settings.strings.addToListLabel) || 'افزودن به لیست من';
			}
		});
		$all('[data-nf-watchlist-count]').forEach(function (badge) {
			badge.textContent = String(readWatchlist().length);
		});
	}

	function renderWatchlist() {
		var listEl = $('[data-nf-watchlist-list]');
		var emptyEl = $('[data-nf-watchlist-empty]');
		var countEl = $('[data-nf-watchlist-count]');
		if (!listEl) {
			return;
		}
		var list = readWatchlist();
		listEl.innerHTML = '';
		if (emptyEl) {
			emptyEl.hidden = list.length > 0;
		}
		if (countEl) {
			countEl.textContent = String(list.length);
		}
		list.forEach(function (item) {
			var li = document.createElement('li');
			li.className = 'nf-drawer__item';

			var img = document.createElement('img');
			img.alt = '';
			img.loading = 'lazy';
			img.decoding = 'async';
			img.src = item.poster || '';
			if (!item.poster) {
				img.style.visibility = 'hidden';
			}

			var link = document.createElement('a');
			link.href = item.url || '#';
			link.textContent = item.title || '';
			link.target = item.url ? '_blank' : '';
			link.rel = 'noopener';

			var remove = document.createElement('button');
			remove.type = 'button';
			remove.className = 'nf-drawer__remove';
			remove.setAttribute('aria-label', 'حذف از لیست');
			remove.innerHTML = '×';
			remove.addEventListener('click', function () {
				var next = readWatchlist().filter(function (entry) {
					return String(entry.id) !== String(item.id);
				});
				writeWatchlist(next);
				renderWatchlist();
				syncFavButtons();
				toast(strings.removedFromList || '');
			});

			li.appendChild(img);
			li.appendChild(link);
			li.appendChild(remove);
			listEl.appendChild(li);
		});
	}

	document.addEventListener('click', function (event) {
		var btn = event.target.closest ? event.target.closest('[data-nf-fav]') : null;
		if (!btn) {
			return;
		}
		event.preventDefault();
		var id = btn.getAttribute('data-nf-fav');
		var list = readWatchlist();
		var exists = list.some(function (item) {
			return String(item.id) === String(id);
		});
		if (exists) {
			list = list.filter(function (item) {
				return String(item.id) !== String(id);
			});
			toast(strings.removedFromList || '');
		} else {
			list.unshift({
				id: id,
				title: btn.getAttribute('data-title') || '',
				poster: btn.getAttribute('data-poster') || '',
				url: btn.getAttribute('data-url') || ''
			});
			toast(strings.addedToList || '');
		}
		writeWatchlist(list);
		syncFavButtons();
		renderWatchlist();
	});

	/* ---------- Hero slider ---------- */
	$all('[data-nf-slider]').forEach(function (slider) {
		var slides = $all('[data-nf-slide]', slider);
		if (slides.length < 2) {
			return;
		}
		var dotsWrap = $('[data-nf-slider-dots]', slider);
		var current = Math.max(0, slides.findIndex(function (slide) {
			return slide.classList.contains('is-active');
		}));
		var timer = null;
		var paused = false;

		var dots = slides.map(function (slide, index) {
			if (!dotsWrap) {
				return null;
			}
			var dot = document.createElement('button');
			dot.type = 'button';
			dot.setAttribute('role', 'tab');
			dot.setAttribute('aria-label', 'اسلاید ' + (index + 1));
			dot.addEventListener('click', function () {
				show(index);
				restart();
			});
			dotsWrap.appendChild(dot);
			return dot;
		});

		function show(index) {
			current = (index + slides.length) % slides.length;
			slides.forEach(function (slide, i) {
				var active = i === current;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', active ? 'false' : 'true');
				if (active) {
					slide.removeAttribute('inert');
				} else {
					slide.setAttribute('inert', '');
				}
			});
			dots.forEach(function (dot, i) {
				if (!dot) {
					return;
				}
				dot.classList.toggle('is-active', i === current);
				dot.setAttribute('aria-selected', i === current ? 'true' : 'false');
			});
		}

		function next() {
			show(current + 1);
		}
		function prev() {
			show(current - 1);
		}
		function restart() {
			window.clearInterval(timer);
			timer = window.setInterval(function () {
				if (!paused && !document.hidden) {
					next();
				}
			}, 7000);
		}

		var nextBtn = $('[data-nf-slider-next]', slider);
		var prevBtn = $('[data-nf-slider-prev]', slider);
		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				next();
				restart();
			});
		}
		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				prev();
				restart();
			});
		}
		slider.addEventListener('mouseenter', function () {
			paused = true;
		});
		slider.addEventListener('mouseleave', function () {
			paused = false;
		});
		slider.addEventListener('focusin', function () {
			paused = true;
		});
		slider.addEventListener('focusout', function () {
			paused = false;
		});
		slider.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowLeft') {
				next();
			} else if (event.key === 'ArrowRight') {
				prev();
			}
		});

		/* Basic touch swipe support. */
		var touchStartX = null;
		slider.addEventListener('touchstart', function (event) {
			touchStartX = event.touches[0].clientX;
		}, { passive: true });
		slider.addEventListener('touchend', function (event) {
			if (touchStartX === null) {
				return;
			}
			var delta = event.changedTouches[0].clientX - touchStartX;
			touchStartX = null;
			if (Math.abs(delta) < 45) {
				return;
			}
			/* RTL: swipe right shows next, swipe left shows previous. */
			if (delta > 0) {
				next();
			} else {
				prev();
			}
			restart();
		}, { passive: true });

		show(current);
		restart();
	});

	/* ---------- Video player / HLS / episodes ---------- */
	function toEmbedUrl(url) {
		try {
			var parsed = new URL(url, window.location.href);
			var host = parsed.hostname.replace(/^www\./, '');
			if (host === 'youtube.com' || host === 'm.youtube.com') {
				var v = parsed.searchParams.get('v');
				if (v && /^[A-Za-z0-9_-]{6,20}$/.test(v)) {
					return 'https://www.youtube-nocookie.com/embed/' + v + '?autoplay=1&rel=0';
				}
				var parts = parsed.pathname.split('/');
				if (parts[1] === 'embed' && parts[2]) {
					return 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(parts[2]) + '?autoplay=1&rel=0';
				}
			}
			if (host === 'youtu.be' && parsed.pathname.length > 1) {
				return 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(parsed.pathname.slice(1)) + '?autoplay=1&rel=0';
			}
			if (host === 'vimeo.com' && /^\/(\d+)/.test(parsed.pathname)) {
				return 'https://player.vimeo.com/video/' + parsed.pathname.match(/^\/(\d+)/)[1] + '?autoplay=1';
			}
			if (host === 'aparat.com' && /^\/v\//.test(parsed.pathname)) {
				return 'https://www.aparat.com/video/video/embed/videohash/' + encodeURIComponent(parsed.pathname.replace(/^\/v\//, '').split('/')[0]) + '/vt/frame';
			}
			if (/\/video\/video\/embed\/videohash\//.test(parsed.pathname)) {
				return url;
			}
		} catch (err) {
			return '';
		}
		return '';
	}

	function isStreamUrl(url) {
		return /\.(m3u8|mp4|webm|ogv|mov)(\?.*)?$/i.test(url);
	}

	var video = $('#nf-video');
	var hlsInstance = null;
	var playerFrame = $('.nf-player__frame');

	function loadVideoSource(url, autoplay) {
		if (!url) {
			return false;
		}
		if (video && isStreamUrl(url)) {
			var isHls = /\.m3u8(\?.*)?$/i.test(url);
			if (isHls && window.Hls && window.Hls.isSupported()) {
				if (hlsInstance) {
					hlsInstance.destroy();
				}
				hlsInstance = new window.Hls({ enableWorker: true });
				hlsInstance.loadSource(url);
				hlsInstance.attachMedia(video);
				hlsInstance.on(window.Hls.Events.MANIFEST_PARSED, function () {
					if (autoplay) {
						video.play().catch(function () {});
					}
				});
			} else {
				if (hlsInstance) {
					hlsInstance.destroy();
					hlsInstance = null;
				}
				var source = video.querySelector('source');
				if (source) {
					source.src = url;
				} else {
					video.src = url;
				}
				video.load();
				if (autoplay) {
					video.play().catch(function () {});
				}
			}
			return true;
		}

		var embed = toEmbedUrl(url);
		if (embed && playerFrame) {
			var iframe = playerFrame.querySelector('iframe');
			if (iframe) {
				iframe.src = embed;
			} else {
				playerFrame.innerHTML = '';
				iframe = document.createElement('iframe');
				iframe.src = embed;
				iframe.title = 'پخش';
				iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen';
				iframe.allowFullscreen = true;
				iframe.referrerPolicy = 'strict-origin-when-cross-origin';
				playerFrame.appendChild(iframe);
			}
			return true;
		}

		/* Unknown source: open safely in a new tab. */
		window.open(url, '_blank', 'noopener');
		return false;
	}

	if (video) {
		var hlsUrl = video.getAttribute('data-nf-hls');
		if (hlsUrl && window.Hls && window.Hls.isSupported()) {
			hlsInstance = new window.Hls({ enableWorker: true });
			hlsInstance.loadSource(hlsUrl);
			hlsInstance.attachMedia(video);
		} else if (hlsUrl && video.canPlayType('application/vnd.apple.mpegurl')) {
			video.src = hlsUrl;
		}
	}

	$all('[data-nf-play-url]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-nf-play-url');
			if (!url) {
				return;
			}
			$all('[data-nf-play-url]').forEach(function (other) {
				other.classList.toggle('is-active', other === btn);
			});
			loadVideoSource(url, true);
			var player = $('#nf-player');
			if (player && player.scrollIntoView) {
				player.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	});

	/* ---------- Back to top ---------- */
	$all('[data-nf-top]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	});

	/* ---------- Initial state ---------- */
	syncFavButtons();
	renderWatchlist();
})();
