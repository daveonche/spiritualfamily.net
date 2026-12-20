// Spiritual Family Theme — reveal animations.
// Elements marked .sft-reveal fade in as they enter the viewport.
// Reduced-motion users get the final state immediately.

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const reveal = (element) => {
	element.classList.add('sft-revealed');
};

const init = () => {
	const targets = document.querySelectorAll('.sft-reveal');

	if (prefersReducedMotion.matches || !('IntersectionObserver' in window)) {
		targets.forEach(reveal);
		return;
	}

	const observer = new IntersectionObserver((entries) => {
		entries.forEach((entry) => {
			if (!entry.isIntersecting) {
				return;
			}
			reveal(entry.target);
			observer.unobserve(entry.target);
		});
	}, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

	targets.forEach((target) => observer.observe(target));
};

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', init, { once: true });
} else {
	init();
}
