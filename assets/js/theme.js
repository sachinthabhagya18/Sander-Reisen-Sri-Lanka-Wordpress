(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		initStickyHeader();
		initHeroSliderAndScrollTrack();
		initExpandingDestinations();
		initCategoryFilters();
		initDestinationModal();
		initGalleryLightbox();
		initLanguageToggle();
	});

	function initStickyHeader() {
		var header = document.getElementById('srHeader');
		if (!header || !header.classList.contains('sr-navbar-transparent')) return;
		var track = document.querySelector('[data-sr-hero-track]');
		function onScroll() {
			if (track) {
				var threshold = Math.max(40, track.offsetHeight - window.innerHeight - 60);
				header.classList.toggle('is-scrolled', window.scrollY > threshold);
			} else {
				header.classList.toggle('is-scrolled', window.scrollY > 40);
			}
		}
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll, { passive: true });
		onScroll();
	}

	function initHeroSliderAndScrollTrack() {
		var hero = document.querySelector('[data-sr-hero]');
		var track = document.querySelector('[data-sr-hero-track]');
		if (!hero) return;

		var slides = hero.querySelectorAll('.sr-hero-slide');
		var copies = hero.querySelectorAll('.sr-hero-copy');
		var thumbs = hero.querySelectorAll('.sr-hero-thumb');
		var currentEl = document.getElementById('srHeroCurrent');
		var prevBtn = document.getElementById('srHeroPrev');
		var nextBtn = document.getElementById('srHeroNext');
		var parallaxEl = document.getElementById('srHeroParallax');
		var videoEl = document.getElementById('srHeroVideo');

		var currentIndex = 0;
		var total = slides.length;
		var timer = null;
		var isScrollDriven = false;
		var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		function applyActiveSlide(index, fromScroll) {
			currentIndex = (index + total) % total;
			slides.forEach(function (s, i) { s.classList.toggle('is-active', i === currentIndex); });
			copies.forEach(function (c, i) { c.classList.toggle('is-active', i === currentIndex); });
			thumbs.forEach(function (t, i) {
				var active = i === currentIndex;
				t.classList.toggle('is-active', active);
				t.setAttribute('aria-selected', active ? 'true' : 'false');
				if (!fromScroll) {
					var bar = t.querySelector('.sr-thumb-progress');
					if (bar) bar.style.width = '';
				}
			});
			if (currentEl) currentEl.textContent = String(currentIndex + 1).padStart(2, '0');
			if (!fromScroll) restartAutoplay();
		}

		function restartAutoplay() {
			if (timer) clearInterval(timer);
			if (isScrollDriven) return;
			timer = setInterval(function () {
				if (!isScrollDriven) applyActiveSlide(currentIndex + 1, false);
			}, 6500);
		}

		function jumpToSlide(targetIdx) {
			var idx = (targetIdx + total) % total;
			if (track && isScrollDriven) {
				var scrollable = Math.max(0, track.offsetHeight - window.innerHeight);
				var trackTop = track.getBoundingClientRect().top + window.scrollY;
				var destY = trackTop + ((idx + 0.15) / total) * scrollable;
				window.scrollTo({ top: Math.max(0, destY), behavior: 'smooth' });
			} else {
				applyActiveSlide(idx, false);
			}
		}

		thumbs.forEach(function (btn) {
			btn.addEventListener('click', function () {
				jumpToSlide(parseInt(btn.getAttribute('data-target-slide'), 10) || 0);
			});
		});

		if (prevBtn) prevBtn.addEventListener('click', function () { jumpToSlide(currentIndex - 1); });
		if (nextBtn) nextBtn.addEventListener('click', function () { jumpToSlide(currentIndex + 1); });

		restartAutoplay();

		if (videoEl && 'IntersectionObserver' in window) {
			var vidObs = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) videoEl.play().catch(function () {});
					else videoEl.pause();
				});
			}, { threshold: 0.05 });
			vidObs.observe(videoEl);
		}

		if (track) {
			var ticking = false;

			function updateFromScroll() {
				var trackTop = track.getBoundingClientRect().top + window.scrollY;
				var scrollable = track.offsetHeight - window.innerHeight;
				var scrolled = window.scrollY - trackTop;

				if (scrollable <= 20 || scrolled <= 15) {
					if (isScrollDriven) {
						isScrollDriven = false;
						hero.classList.remove('is-scroll-driven');
						thumbs.forEach(function (t) {
							var bar = t.querySelector('.sr-thumb-progress');
							if (bar) bar.style.width = '';
						});
						if (parallaxEl) parallaxEl.style.transform = '';
						restartAutoplay();
					}
					return;
				}

				if (scrolled > 15 && scrolled <= scrollable + 60) {
					if (!isScrollDriven) {
						isScrollDriven = true;
						hero.classList.add('is-scroll-driven');
						if (timer) {
							clearInterval(timer);
							timer = null;
						}
					}

					var progress = Math.max(0, Math.min(0.9999, scrolled / scrollable));
					var exactPos = progress * total;
					var targetIdx = Math.min(total - 1, Math.floor(exactPos));
					var localProg = exactPos - targetIdx;

					if (targetIdx !== currentIndex) {
						applyActiveSlide(targetIdx, true);
					}

					thumbs.forEach(function (t, i) {
						var bar = t.querySelector('.sr-thumb-progress');
						if (!bar) return;
						if (i < targetIdx) bar.style.width = '100%';
						else if (i === targetIdx) bar.style.width = Math.round(localProg * 100) + '%';
						else bar.style.width = '0%';
					});

					if (parallaxEl && !reducedMotion) {
						var scale = (1 + localProg * 0.045).toFixed(4);
						var drift = (-localProg * 16).toFixed(1);
						parallaxEl.style.transform = 'translate3d(0, ' + drift + 'px, 0) scale(' + scale + ')';
					}
				}
			}

			window.addEventListener('scroll', function () {
				if (!ticking) {
					window.requestAnimationFrame(function () {
						updateFromScroll();
						ticking = false;
					});
					ticking = true;
				}
			}, { passive: true });
		}
	}

	
	function initExpandingDestinations() {
		var container = document.querySelector('[data-sr-exp-accordion]');
		if (!container) return;
		var panels = container.querySelectorAll('.sr-exp-panel');
		var counterEl = document.getElementById('srExpCurrent');

		function activatePanel(idx) {
			panels.forEach(function (panel, i) {
				var active = i === idx;
				panel.classList.toggle('is-active', active);
				panel.setAttribute('aria-expanded', active ? 'true' : 'false');
			});
			if (counterEl) {
				counterEl.textContent = String(idx + 1).padStart(2, '0');
			}
		}

		panels.forEach(function (panel, idx) {
			panel.addEventListener('click', function (e) {
				if (e.target.closest('a, button')) return;
				activatePanel(idx);
			});
			panel.addEventListener('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					if (e.target.closest('a, button')) return;
					e.preventDefault();
					activatePanel(idx);
				}
			});
		});
	}

	function initCategoryFilters() {
		document.querySelectorAll('[data-sr-filter-group]').forEach(function (group) {
			var grid = document.getElementById('srGalleryGrid');
			if (!grid) return;
			var buttons = group.querySelectorAll('.sr-filter-btn');
			var cards = grid.querySelectorAll('.sr-filter-item');
			buttons.forEach(function (btn) {
				btn.addEventListener('click', function () {
					var filter = btn.getAttribute('data-filter');
					buttons.forEach(function (b) { b.classList.remove('active'); });
					btn.classList.add('active');
					cards.forEach(function (card) {
						card.classList.toggle('d-none', filter !== 'all' && card.getAttribute('data-category') !== filter);
					});
				});
			});
		});
	}

	function initDestinationModal() {
		var modal = document.getElementById('srDestModal');
		if (!modal) return;
		modal.addEventListener('show.bs.modal', function (event) {
			var btn = event.relatedTarget;
			if (!btn) return;
			document.getElementById('srDestModalImg').src = btn.getAttribute('data-dest-img') || '';
			document.getElementById('srDestModalTitle').textContent = btn.getAttribute('data-dest-title') || '';
			document.getElementById('srDestModalRegion').textContent = btn.getAttribute('data-dest-region') || '';
			document.getElementById('srDestModalBest').textContent = btn.getAttribute('data-dest-best') || '';
			document.getElementById('srDestModalDesc').textContent = btn.getAttribute('data-dest-desc') || '';
		});
	}

	function initGalleryLightbox() {
		var modal = document.getElementById('srLightboxModal');
		if (!modal) return;
		modal.addEventListener('show.bs.modal', function (event) {
			var btn = event.relatedTarget;
			if (!btn) return;
			var lbImg = document.getElementById('srLbImg');
			var lbTitle = document.getElementById('srLbTitle');
			var lbLoc = document.getElementById('srLbLoc');
			var lbCap = document.getElementById('srLbCap');
			if (lbImg) lbImg.src = btn.getAttribute('data-lb-img') || '';
			var titleVal = (btn.getAttribute('data-lb-title') || '').trim();
			if (lbTitle) lbTitle.textContent = titleVal;
			var lbFooter = document.getElementById('srLbFooter');
			if (lbFooter) lbFooter.classList.toggle('d-none', !titleVal);
			if (lbLoc) lbLoc.textContent = btn.getAttribute('data-lb-loc') || '';
			if (lbCap) lbCap.textContent = btn.getAttribute('data-lb-cap') || '';
		});
	}

	function initLanguageToggle() {
		var saved = localStorage.getItem('sr_lang');
		var initial = saved || (window.SRThemeData && SRThemeData.detectedLang) || 'en';
		function applyLang(lang) {
			document.documentElement.setAttribute('lang', lang === 'de' ? 'de-DE' : 'en-US');
			document.querySelectorAll('[data-en][data-de]').forEach(function (el) {
				el.textContent = el.getAttribute(lang === 'de' ? 'data-de' : 'data-en');
			});
			document.querySelectorAll('.sr-lang-badge').forEach(function (badge) {
				badge.textContent = lang === 'de' ? 'DE · EN' : 'EN · DE';
			});
			localStorage.setItem('sr_lang', lang);
		}
		applyLang(initial);
		document.querySelectorAll('[data-sr-lang-toggle]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				applyLang((localStorage.getItem('sr_lang') || 'en') === 'de' ? 'en' : 'de');
			});
		});
	}
})();
