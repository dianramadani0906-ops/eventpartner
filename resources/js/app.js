import Alpine from 'alpinejs';
import 'iconify-icon';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, inView } from 'motion';

window.Alpine = Alpine;

Alpine.data('submissionWizard', (config = {}) => ({
    step: Number(config.initialStep || 1),
    maxStep: Number(config.maxStep || 1),
    stepError: '',
    submitting: false,
    selectedPackageId: String(config.selectedPackageId || ''),
    companyName: String(config.companyName || ''),
    industry: String(config.industry || ''),
    picName: String(config.picName || ''),
    picTitle: String(config.picTitle || ''),
    picEmail: String(config.picEmail || ''),
    picPhone: String(config.picPhone || ''),
    proposedAmount: String(config.proposedAmount || ''),
    goals: String(config.goals || ''),
    maxBytes: Number(config.maxBytes || 2097152),
    maxLabel: String(config.maxLabel || '2 MB'),
    proposalName: '',
    proposalSize: '',
    supportingName: '',
    supportingSize: '',
    formatBytes(bytes) {
        if (!bytes) return '';
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    },
    handleFile(event, type) {
        this.stepError = '';
        const file = event.target.files[0];
        if (!file) {
            this.clearFile(type, event.target);
            return;
        }
        if (file.size > this.maxBytes) {
            this.stepError = `Ukuran file "${file.name}" (${this.formatBytes(file.size)}) melebihi batas maksimal ${this.maxLabel}.`;
            event.target.value = '';
            this.clearFile(type);
            return;
        }
        if (type === 'proposal') {
            this.proposalName = file.name;
            this.proposalSize = this.formatBytes(file.size);
        } else {
            this.supportingName = file.name;
            this.supportingSize = this.formatBytes(file.size);
        }
    },
    clearFile(type, inputEl = null) {
        if (type === 'proposal') {
            this.proposalName = '';
            this.proposalSize = '';
            if (this.$refs.proposalInput) this.$refs.proposalInput.value = '';
        } else {
            this.supportingName = '';
            this.supportingSize = '';
            if (this.$refs.supportingInput) this.$refs.supportingInput.value = '';
        }
        if (inputEl) inputEl.value = '';
    },
    goTo(s) {
        this.stepError = '';
        if (s <= this.maxStep) this.step = s;
    },
    next() {
        this.stepError = '';
        if (this.step === 2 && !this.selectedPackageId) {
            this.stepError = 'Silakan pilih paket sponsorship terlebih dahulu.';
            return;
        }
        if (this.step === 3) {
            if (!this.companyName.trim() || !this.picName.trim() || !this.picEmail.trim() || !this.picPhone.trim() || !this.goals.trim()) {
                this.stepError = 'Lengkapi seluruh kolom bertanda bintang (*) pada Informasi Sponsor & Tujuan Kerja Sama.';
                return;
            }
        }
        if (this.step === 4 && !this.proposalName) {
            this.stepError = 'Unggah dokumen Proposal Sponsorship terlebih dahulu sebelum melanjutkan.';
            return;
        }
        if (this.step < 5) {
            this.step++;
            if (this.step > this.maxStep) this.maxStep = this.step;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    },
    prev() {
        this.stepError = '';
        if (this.step > 1) {
            this.step--;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    },
}));

Alpine.start();

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Lenis Smooth Scrolling integrated with GSAP ScrollTrigger
    let lenis = null;
    const shouldUseLenis = !prefersReducedMotion && document.documentElement.dataset.smoothScroll !== 'off';

    if (shouldUseLenis) {
        lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            touchMultiplier: 1.5,
        });

        lenis.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);

        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (e) => {
                const targetId = anchor.getAttribute('href');
                if (targetId && targetId.length > 1) {
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        lenis.scrollTo(targetEl, { offset: -90 });
                    }
                }
            });
        });
    }

    // 2. Accessible Word-by-Word Text Splitting for Headings
    function splitTextToWords(selector) {
        const elements = document.querySelectorAll(selector);
        elements.forEach((el) => {
            if (el.dataset.splitDone === 'true') return;
            const plainText = el.textContent.replace(/\s+/g, ' ').trim();
            if (!el.getAttribute('aria-label')) {
                el.setAttribute('aria-label', plainText);
            }

            const walkAndWrap = (node) => {
                if (node.nodeType === Node.TEXT_NODE) {
                    const parts = node.textContent.split(/(\s+)/);
                    const frag = document.createDocumentFragment();
                    parts.forEach((part) => {
                        if (!part) return;
                        if (/^\s+$/.test(part)) {
                            frag.appendChild(document.createTextNode(part));
                        } else {
                            const span = document.createElement('span');
                            span.className = 'split-word';
                            span.setAttribute('aria-hidden', 'true');
                            span.textContent = part;
                            frag.appendChild(span);
                        }
                    });
                    node.replaceWith(frag);
                } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                    Array.from(node.childNodes).forEach(walkAndWrap);
                }
            };

            Array.from(el.childNodes).forEach(walkAndWrap);
            el.dataset.splitDone = 'true';
        });
    }

    if (!prefersReducedMotion) {
        splitTextToWords('.hero-title');
        splitTextToWords('.section-title');

        const heroWords = document.querySelectorAll('.hero-title .split-word');
        if (heroWords.length > 0) {
            gsap.fromTo(
                heroWords,
                { y: 30, opacity: 0, filter: 'blur(6px)' },
                {
                    y: 0,
                    opacity: 1,
                    filter: 'blur(0px)',
                    duration: 0.75,
                    stagger: 0.055,
                    ease: 'power3.out',
                    delay: 0.1,
                }
            );
        }

        document.querySelectorAll('.section-title').forEach((title) => {
            const words = title.querySelectorAll('.split-word');
            if (words.length === 0) return;

            gsap.fromTo(
                words,
                { y: 30, opacity: 0, filter: 'blur(5px)' },
                {
                    scrollTrigger: {
                        trigger: title,
                        start: 'top 86%',
                        once: true,
                    },
                    y: 0,
                    opacity: 1,
                    filter: 'blur(0px)',
                    duration: 0.65,
                    stagger: 0.045,
                    ease: 'power3.out',
                }
            );
        });

        document.querySelectorAll('.fade-up-element').forEach((el) => {
            gsap.fromTo(
                el,
                { y: 32, opacity: 0 },
                {
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true,
                    },
                    y: 0,
                    opacity: 1,
                    duration: 0.7,
                    ease: 'power3.out',
                }
            );
        });

        const heroCompItems = document.querySelectorAll('.hero-composition > div');
        if (heroCompItems.length > 0) {
            gsap.fromTo(
                heroCompItems,
                { scale: 0.85, opacity: 0, y: 40 },
                {
                    scale: 1,
                    opacity: 1,
                    y: 0,
                    duration: 0.9,
                    stagger: 0.12,
                    ease: 'back.out(1.4)',
                    delay: 0.25,
                }
            );
        }

        document.querySelectorAll('.motion-card').forEach((card, index) => {
            inView(
                card,
                () => {
                    animate(
                        card,
                        { opacity: [0, 1], transform: ['translateY(20px)', 'translateY(0px)'] },
                        { duration: 0.45, delay: Math.min(index * 0.05, 0.25) }
                    );
                },
                { amount: 0.15 }
            );
        });
    }

    const nav = document.getElementById('main-nav');
    if (nav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                nav.classList.add('py-2');
                nav.classList.remove('py-4');
            } else {
                nav.classList.add('py-4');
                nav.classList.remove('py-2');
            }
        }, { passive: true });
    }
});
