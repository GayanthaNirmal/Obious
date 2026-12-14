/**
 * BringChange front-end interactions.
 *
 * Lenis smooth scrolling + GSAP ScrollTrigger reveals, image parallax
 * and a custom cursor. Everything degrades gracefully: no JS, reduced
 * motion or touch devices simply get the static page.
 */
(function () {
	'use strict';

	if (typeof gsap === 'undefined') {
		return;
	}

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	gsap.registerPlugin(ScrollTrigger);

	/* ---------------------------------------------------------------
	 * 1. Lenis smooth scrolling (skipped for reduced-motion users)
	 * ------------------------------------------------------------- */
	if (!reduceMotion && typeof Lenis !== 'undefined') {
		var lenis = new Lenis({
			duration: 1.1,
			smoothWheel: true,
			anchors: true
		});

		lenis.on('scroll', ScrollTrigger.update);

		gsap.ticker.add(function (time) {
			lenis.raf(time * 1000);
		});
		gsap.ticker.lagSmoothing(0);
	}

	/* ---------------------------------------------------------------
	 * 2. Custom cursor (desktop / fine pointers only)
	 * ------------------------------------------------------------- */
	var cursor = document.querySelector('.bc-cursor');
	var follower = document.querySelector('.bc-cursor-follower');

	if (cursor && follower && finePointer) {
		document.documentElement.classList.add('bc-cursor-on');

		var xTo = gsap.quickTo(cursor, 'x', { duration: 0.12, ease: 'power2.out' });
		var yTo = gsap.quickTo(cursor, 'y', { duration: 0.12, ease: 'power2.out' });
		var fxTo = gsap.quickTo(follower, 'x', { duration: 0.45, ease: 'power2.out' });
		var fyTo = gsap.quickTo(follower, 'y', { duration: 0.45, ease: 'power2.out' });

		window.addEventListener('mousemove', function (e) {
			gsap.to([cursor, follower], { opacity: 1, duration: 0.25, overwrite: 'auto' });
			xTo(e.clientX);
			yTo(e.clientY);
			fxTo(e.clientX);
			fyTo(e.clientY);
		});

		document.documentElement.addEventListener('mouseleave', function () {
			gsap.to([cursor, follower], { opacity: 0, duration: 0.25 });
		});

		// Grow the follower over anything interactive.
		document.addEventListener('mouseover', function (e) {
			if (e.target.closest('a, button, .wp-block-button__link')) {
				follower.classList.add('is-hover');
			}
		});
		document.addEventListener('mouseout', function (e) {
			if (e.target.closest('a, button, .wp-block-button__link')) {
				follower.classList.remove('is-hover');
			}
		});
	}

	/* ---------------------------------------------------------------
	 * 3. Scroll animations
	 * ------------------------------------------------------------- */
	if (reduceMotion) {
		// Make sure nothing stays hidden.
		gsap.set('.bc-reveal', { clearProps: 'all', opacity: 1 });
		return;
	}

	// 3a. Hero intro — split the headline into characters, wave them in,
	// then swipe a yellow marker behind the last word.
	var heroTitle = document.querySelector('.bc-hero__title');
	if (heroTitle && !heroTitle.dataset.bcSplit) {
		heroTitle.dataset.bcSplit = 'true';

		var titleText = heroTitle.textContent.trim();
		heroTitle.setAttribute('aria-label', titleText);
		heroTitle.textContent = '';

		var words = titleText.split(/\s+/);
		words.forEach(function (word, i) {
			var w = document.createElement('span');
			w.className = 'bc-word' + (i === words.length - 1 ? ' bc-word--accent' : '');
			w.setAttribute('aria-hidden', 'true');

			word.split('').forEach(function (ch) {
				var c = document.createElement('span');
				c.className = 'bc-char';
				c.textContent = ch;
				w.appendChild(c);
			});

			if (i === words.length - 1) {
				var marker = document.createElement('span');
				marker.className = 'bc-word__marker';
				w.appendChild(marker);
			}

			heroTitle.appendChild(w);
			if (i < words.length - 1) {
				heroTitle.appendChild(document.createTextNode(' '));
			}
		});

		gsap.set(heroTitle, { opacity: 1 });

		var intro = gsap.timeline({ defaults: { ease: 'power4.out' } });
		intro
			.from('.bc-hero__title .bc-char', {
				yPercent: 130,
				opacity: 0,
				rotate: 8,
				duration: 1,
				stagger: 0.035,
				delay: 0.1
			})
			.to('.bc-word__marker', { scaleX: 1, duration: 0.7, ease: 'power3.inOut' }, '-=0.35')
			.from('.bc-hero__tagline', { y: 30, opacity: 0, duration: 0.8 }, '-=0.7')
			.from('.bc-hero .bc-arrow-link', { y: 30, opacity: 0, duration: 0.8 }, '-=0.55');
	}

	// 3b. Hero scroll: video zooms slightly & headline drifts up (parallax feel).
	var hero = document.querySelector('.bc-hero');
	if (hero) {
		var heroMedia = hero.querySelector('.wp-block-cover__video-background, .wp-block-cover__image-background');

		if (heroMedia) {
			// Slight base zoom so the mouse parallax never shows the video edges.
			gsap.set(heroMedia, { scale: 1.06 });

			gsap.to(heroMedia, {
				scale: 1.2,
				ease: 'none',
				scrollTrigger: {
					trigger: hero,
					start: 'top top',
					end: 'bottom top',
					scrub: true
				}
			});

			// Mouse parallax — the video leans gently toward the cursor.
			if (finePointer) {
				var mediaX = gsap.quickTo(heroMedia, 'xPercent', { duration: 0.9, ease: 'power3.out' });
				var mediaY = gsap.quickTo(heroMedia, 'yPercent', { duration: 0.9, ease: 'power3.out' });

				hero.addEventListener('mousemove', function (e) {
					var r = hero.getBoundingClientRect();
					mediaX(((e.clientX - r.left) / r.width - 0.5) * 3);
					mediaY(((e.clientY - r.top) / r.height - 0.5) * 3);
				});

				hero.addEventListener('mouseleave', function () {
					mediaX(0);
					mediaY(0);
				});
			}
		}

		gsap.to(hero.querySelector('.wp-block-cover__inner-container'), {
			yPercent: -18,
			opacity: 0.25,
			ease: 'none',
			scrollTrigger: {
				trigger: hero,
				start: 'top top',
				end: 'bottom 30%',
				scrub: true
			}
		});

		// Scroll-down arrow fades out quickly (idea from the keyhole demo).
		gsap.to('.bc-scroll-arrow', {
			opacity: 0,
			scrollTrigger: {
				trigger: hero,
				start: 'top top',
				end: '+=250',
				scrub: true
			}
		});
	}

	// 3c. Generic reveals: anything with .bc-reveal, plus cards/panels the
	// client adds later without extra classes.
	var revealTargets = gsap.utils.toArray('.bc-reveal, .bc-card:not(.bc-reveal), .bc-panel:not(.bc-reveal)');

	revealTargets.forEach(function (el) {
		gsap.fromTo(
			el,
			{ y: 48, opacity: 0 },
			{
				y: 0,
				opacity: 1,
				duration: 0.9,
				ease: 'power3.out',
				scrollTrigger: {
					trigger: el,
					start: 'top 85%',
					once: true
				}
			}
		);
	});

	// 3d. Section headings get a subtle rise too.
	gsap.utils.toArray('.bc-section .bc-label').forEach(function (el) {
		gsap.from(el, {
			y: 24,
			opacity: 0,
			duration: 0.7,
			ease: 'power3.out',
			scrollTrigger: { trigger: el, start: 'top 90%', once: true }
		});
	});

	// 3e. Image parallax — .bc-parallax figures drift as you scroll.
	gsap.utils.toArray('.bc-parallax img').forEach(function (img) {
		gsap.fromTo(
			img,
			{ yPercent: -8 },
			{
				yPercent: 8,
				ease: 'none',
				scrollTrigger: {
					trigger: img.closest('.bc-parallax'),
					start: 'top bottom',
					end: 'bottom top',
					scrub: true
				}
			}
		);
	});

	/* ---------------------------------------------------------------
	 * 4. Sticky header shadow once scrolled
	 * ------------------------------------------------------------- */
	var header = document.querySelector('.bc-header');
	if (header) {
		ScrollTrigger.create({
			start: 'top -40',
			onUpdate: function (self) {
				header.classList.toggle('is-stuck', self.scroll() > 40);
			}
		});
	}

	/* ---------------------------------------------------------------
	 * 5. Recalculate after full load (fonts/images shift layout)
	 * ------------------------------------------------------------- */
	window.addEventListener('load', function () {
		ScrollTrigger.refresh();
	});
}());
