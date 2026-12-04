/**
 * NYDLA WordPress — chrome, external new-tab, home carousel, podcast filters.
 */
(function () {
	'use strict';

	/* Mobile nav */
	var toggle = document.querySelector('[data-nydla-nav-toggle]');
	var nav = document.querySelector('[data-nydla-nav]');

	if (toggle && nav) {
		function setOpen(open) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			nav.classList.toggle('is-open', open);
		}

		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				setOpen(false);
			}
		});

		nav.addEventListener('click', function (event) {
			if (event.target.closest('a') && window.matchMedia('(max-width: 860px)').matches) {
				setOpen(false);
			}
		});
	}

	/* External links → new tab (catch-all for content / late HTML) */
	(function blankExternals() {
		var host = window.location.hostname.replace(/^www\./i, '').toLowerCase();

		function isExternal(href) {
			if (!href || href.charAt(0) === '#') {
				return false;
			}
			if (/^(mailto:|tel:|sms:)/i.test(href)) {
				return true;
			}
			try {
				var url = new URL(href, window.location.origin);
				var h = url.hostname.replace(/^www\./i, '').toLowerCase();
				return h && h !== host;
			} catch (e) {
				return false;
			}
		}

		function apply(root) {
			(root || document).querySelectorAll('a[href]').forEach(function (a) {
				if (!isExternal(a.getAttribute('href'))) {
					return;
				}
				a.setAttribute('target', '_blank');
				var rel = (a.getAttribute('rel') || '').toLowerCase();
				if (rel.indexOf('noopener') === -1) {
					a.setAttribute('rel', (rel ? rel + ' ' : '') + 'noopener noreferrer');
				}
			});
		}

		apply(document);

		if (typeof MutationObserver !== 'undefined') {
			var obs = new MutationObserver(function (mutations) {
				mutations.forEach(function (m) {
					m.addedNodes.forEach(function (node) {
						if (node.nodeType !== 1) {
							return;
						}
						if (node.matches && node.matches('a[href]')) {
							apply(node.parentNode || document);
						} else if (node.querySelectorAll) {
							apply(node);
						}
					});
				});
			});
			obs.observe(document.documentElement, { childList: true, subtree: true });
		}
	})();

	/* Home hero carousel */
	(function initCarousel() {
		var root = document.querySelector('[data-nydla-carousel]');
		if (!root || root.getAttribute('data-nydla-carousel-ready') === '1') {
			return;
		}
		root.setAttribute('data-nydla-carousel-ready', '1');

		var track = root.querySelector('[data-nydla-carousel-track]');
		var slides = root.querySelectorAll('[data-nydla-carousel-slide]');
		var dotsWrap = root.querySelector('[data-nydla-carousel-dots]');
		var prevBtn = root.querySelector('[data-nydla-carousel-prev]');
		var nextBtn = root.querySelector('[data-nydla-carousel-next]');
		var total = slides.length;
		var index = 0;
		var timer = null;
		var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		if (!track || total < 2) {
			return;
		}

		if (dotsWrap) {
			dotsWrap.innerHTML = '';
		}

		function goTo(i) {
			index = (i + total) % total;
			track.style.transform = 'translateX(' + index * -100 + '%)';
			if (dotsWrap) {
				dotsWrap.querySelectorAll('[data-nydla-carousel-dot]').forEach(function (dot, di) {
					dot.classList.toggle('is-active', di === index);
					dot.setAttribute('aria-selected', di === index ? 'true' : 'false');
				});
			}
			slides.forEach(function (slide, si) {
				slide.setAttribute('aria-hidden', si === index ? 'false' : 'true');
			});
		}

		function next() {
			goTo(index + 1);
		}

		function prev() {
			goTo(index - 1);
		}

		function start() {
			if (reduceMotion) {
				return;
			}
			stop();
			timer = window.setInterval(next, 6500);
		}

		function stop() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		if (dotsWrap) {
			for (var d = 0; d < total; d++) {
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'nydla-carousel__dot' + (d === 0 ? ' is-active' : '');
				btn.setAttribute('data-nydla-carousel-dot', '');
				btn.setAttribute('aria-label', 'Go to slide ' + (d + 1));
				btn.setAttribute('aria-selected', d === 0 ? 'true' : 'false');
				(function (di) {
					btn.addEventListener('click', function () {
						goTo(di);
						start();
					});
				})(d);
				dotsWrap.appendChild(btn);
			}
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				prev();
				start();
			});
		}
		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				next();
				start();
			});
		}

		root.addEventListener('mouseenter', stop);
		root.addEventListener('mouseleave', start);
		root.addEventListener('focusin', stop);
		root.addEventListener('focusout', start);

		goTo(0);
		start();
	})();

	/* Podcasts page — category chips + ?cat= stub */
	(function initPodcastFilters() {
		var filterRoot = document.querySelector('[data-nydla-podcast-filters]');
		var tiles = document.querySelectorAll('[data-nydla-podcast-tile]');
		var empty = document.querySelector('[data-nydla-podcast-empty]');
		if (!filterRoot || !tiles.length) {
			return;
		}

		var chips = filterRoot.querySelectorAll('[data-nydla-podcast-cat]');

		function normalizeCat(value) {
			return (value || '').toString().trim().toLowerCase().replace(/_/g, '-');
		}

		function applyCat(cat) {
			var active = normalizeCat(cat);
			var visible = 0;

			chips.forEach(function (chip) {
				var chipCat = normalizeCat(chip.getAttribute('data-nydla-podcast-cat'));
				var isActive = chipCat === active;
				chip.classList.toggle('is-active', isActive);
				chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
			});

			tiles.forEach(function (tile) {
				var tileCat = normalizeCat(tile.getAttribute('data-cat'));
				var show = !active || tileCat === active;
				tile.hidden = !show;
				if (show) {
					visible += 1;
				}
			});

			if (empty) {
				empty.classList.toggle('is-visible', visible === 0);
			}

			try {
				var url = new URL(window.location.href);
				if (active) {
					url.searchParams.set('cat', active);
				} else {
					url.searchParams.delete('cat');
				}
				window.history.replaceState({}, '', url.pathname + url.search + url.hash);
			} catch (err) {
				/* ignore */
			}
		}

		chips.forEach(function (chip) {
			chip.addEventListener('click', function () {
				applyCat(chip.getAttribute('data-nydla-podcast-cat') || '');
			});
		});

		var initial = '';
		try {
			initial = normalizeCat(new URL(window.location.href).searchParams.get('cat'));
		} catch (err) {
			initial = '';
		}
		applyCat(initial);
	})();
})();
