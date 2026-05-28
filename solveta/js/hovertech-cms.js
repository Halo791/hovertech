(function () {
	"use strict";

	var storageKey = "hovertechDigitalSolutionContent";

	var defaults = {
		site: {
			name: "Hovertech Digital Solution",
			tagline: "Digital partner for smarter business growth",
			email: "hello@hovertech.id",
			phone: "+62 812 3456 7890",
			address: "Jakarta, Indonesia",
			whatsapp: "https://wa.me/6281234567890"
		},
		hero: {
			eyebrow: "Welcome to Hovertech",
			titleLine1: "Digital Solution",
			titleLine2: "For Modern Business",
			description: "Kami membantu bisnis membangun website, sistem operasional, aplikasi, dan strategi digital yang cepat, aman, dan siap berkembang.",
			buttonText: "Konsultasi Sekarang",
			buttonUrl: "contact.html"
		},
		about: {
			eyebrow: "Tentang Hovertech",
			titleLine1: "Teknologi yang",
			titleLine2: "Berfokus pada Hasil",
			description: "Hovertech Digital Solution menggabungkan strategi, desain, dan engineering untuk membuat produk digital yang mudah digunakan, terukur, dan berdampak pada bisnis.",
			value1Title: "Solusi Terukur",
			value1Text: "Kami merancang sistem yang bisa tumbuh bersama operasional dan target bisnis Anda.",
			value2Title: "Tim Responsif",
			value2Text: "Komunikasi jelas, proses rapi, dan support yang membantu setelah produk berjalan."
		},
		services: [
			{ title: "Website Company Profile", text: "Landing page dan website bisnis yang cepat, responsif, SEO-ready, dan mudah dikelola." },
			{ title: "Aplikasi Web Custom", text: "Sistem internal, dashboard, CRM, booking, inventory, dan workflow digital sesuai kebutuhan." },
			{ title: "Digital Marketing", text: "Optimasi funnel, landing page campaign, tracking, dan strategi pertumbuhan digital." },
			{ title: "IT Support & Maintenance", text: "Perawatan website, keamanan, backup, monitoring, dan peningkatan performa berkala." }
		],
		process: [
			{ title: "Discovery", text: "Memahami kebutuhan, target pengguna, dan masalah bisnis yang perlu diselesaikan." },
			{ title: "Strategy & Design", text: "Menyusun struktur solusi, desain pengalaman pengguna, dan prioritas fitur." },
			{ title: "Development", text: "Membangun produk dengan standar teknis yang rapi, aman, dan mudah dikembangkan." },
			{ title: "Launch & Optimize", text: "Deployment, monitoring, training, dan iterasi agar performa terus membaik." }
		],
		portfolio: [
			{ category: "Website", title: "Corporate Website Revamp" },
			{ category: "Web App", title: "Operational Dashboard" },
			{ category: "Campaign", title: "Conversion Landing Page" }
		],
		pricing: [
			{ name: "Starter", price: "Rp2,5 jt", text: "Cocok untuk bisnis yang butuh landing page profesional.", features: "1 halaman landing page\nResponsive design\nForm kontak WhatsApp" },
			{ name: "Business", price: "Rp7,5 jt", text: "Paket website bisnis lengkap dengan halaman utama.", features: "Hingga 5 halaman\nOptimasi SEO dasar\nCMS statis ringan" },
			{ name: "Custom", price: "Diskusi", text: "Untuk aplikasi web, dashboard, atau sistem operasional custom.", features: "Analisis kebutuhan\nUI/UX design\nDevelopment bertahap" }
		],
		faqs: [
			{ question: "Apakah bisa membuat website sesuai brand kami?", answer: "Bisa. Kami menyesuaikan struktur, visual, copywriting, dan fitur dengan karakter brand serta tujuan bisnis Anda." },
			{ question: "Apakah tersedia maintenance bulanan?", answer: "Tersedia. Maintenance dapat mencakup update konten, backup, monitoring, keamanan dasar, dan improvement performa." },
			{ question: "Berapa lama proses pengerjaan website?", answer: "Landing page biasanya 5-10 hari kerja. Website atau sistem custom mengikuti cakupan fitur dan kompleksitas integrasi." },
			{ question: "Apakah bisa dibantu digital marketing?", answer: "Bisa. Kami dapat membantu landing page campaign, tracking, optimasi konversi, dan strategi konten digital." }
		],
		testimonials: [
			{ name: "Raka Pratama", quote: "Hovertech membantu kami punya website yang lebih cepat, terlihat profesional, dan mudah dipakai tim sales." },
			{ name: "Nadia Putri", quote: "Prosesnya jelas dari awal. Mereka bukan hanya membuat tampilan, tapi membantu merapikan alur bisnis kami." },
			{ name: "Andi Saputra", quote: "Dashboard custom yang dibuat Hovertech menghemat banyak pekerjaan manual setiap minggu." }
		],
		blogs: [
			{ title: "Cara Landing Page Membantu Penjualan Digital", excerpt: "Struktur pesan, CTA, dan tracking yang tepat membuat campaign lebih mudah diukur." },
			{ title: "Kenapa Bisnis Perlu Dashboard Operasional", excerpt: "Data yang terpusat membantu owner dan tim mengambil keputusan lebih cepat." },
			{ title: "Maintenance Website Bukan Sekadar Update Konten", excerpt: "Keamanan, backup, performa, dan pengalaman pengguna perlu dijaga secara berkala." }
		]
	};

	function clone(value) {
		return JSON.parse(JSON.stringify(value));
	}

	function getContent() {
		try {
			var stored = JSON.parse(localStorage.getItem(storageKey) || "{}");
			return merge(clone(defaults), stored);
		} catch (error) {
			return clone(defaults);
		}
	}

	function merge(target, source) {
		Object.keys(source || {}).forEach(function (key) {
			if (Array.isArray(source[key])) {
				target[key] = source[key];
				return;
			}
			if (source[key] && typeof source[key] === "object") {
				target[key] = merge(target[key] || {}, source[key]);
				return;
			}
			target[key] = source[key];
		});
		return target;
	}

	function setText(selector, text, root) {
		var element = (root || document).querySelector(selector);
		if (element && text !== undefined) element.textContent = text;
	}

	function setHtml(selector, html, root) {
		var element = (root || document).querySelector(selector);
		if (element && html !== undefined) element.innerHTML = html;
	}

	function setHref(selector, href, root) {
		var element = (root || document).querySelector(selector);
		if (element && href) element.setAttribute("href", href);
	}

	function renderWordmarks(content) {
		document.querySelectorAll(".logo a, .nav-logo a").forEach(function (anchor) {
			anchor.setAttribute("href", "index.html");
			anchor.innerHTML = '<span class="hovertech-logo-mark">H</span><span class="hovertech-logo-text">' + content.site.name + "</span>";
		});
	}

	function renderNavigation(content) {
		var nav = [
			{ label: "Home", href: "index.html" },
			{ label: "Tentang", href: "#about" },
			{ label: "Layanan", href: "#services" },
			{ label: "Portfolio", href: "#portfolio" },
			{ label: "Paket", href: "#pricing" },
			{ label: "CMS", href: "admin.html" },
			{ label: "Kontak", href: "contact.html" }
		].map(function (item, index) {
			return '<li class="' + (index === 0 ? "current" : "") + '"><a href="' + item.href + '">' + item.label + "</a></li>";
		}).join("");

		document.querySelectorAll(".main-header .main-menu .navigation, .mobile-menu .navigation").forEach(function (list) {
			list.innerHTML = nav;
		});

		document.querySelectorAll(".menu-btn a").forEach(function (button) {
			button.setAttribute("href", content.site.whatsapp || content.hero.buttonUrl);
			button.innerHTML = '<span class="btn-title">' + content.hero.buttonText + ' <i class="fa-solid fa-arrow-right"></i></span>';
		});
	}

	function renderHero(content) {
		document.title = content.site.name + " - Digital Solution";
		setText(".banner-title .sub-title", content.hero.eyebrow);
		var titles = document.querySelectorAll(".banner-title h1");
		if (titles[0]) titles[0].textContent = content.hero.titleLine1;
		if (titles[1]) titles[1].innerHTML = "<span>" + content.hero.titleLine2 + "</span>";
		setText(".banner-desc", content.hero.description);
		setHref(".banner-btn a", content.site.whatsapp || content.hero.buttonUrl);
		setHtml(".banner-btn a", content.hero.buttonText + '<i class="fa-solid fa-arrow-right"></i>');
		var textPath = document.querySelector(".rotate-text textPath");
		if (textPath) textPath.textContent = (content.site.name + " ------- " + content.site.tagline + " ------- ").toUpperCase();
	}

	function renderAbout(content) {
		var section = document.querySelector(".about-section-two");
		if (section) section.id = "about";
		setText(".about-section-two .section-sub-title .sub-title", content.about.eyebrow);
		var titles = document.querySelectorAll(".about-section-two .section-title h1");
		if (titles[0]) titles[0].innerHTML = content.about.titleLine1 + " <span>Digital</span>";
		if (titles[1]) titles[1].textContent = content.about.titleLine2;
		setText(".about-section-two .section-desc .description", content.about.description);
		var items = document.querySelectorAll(".about-section-two .icon-box-content");
		if (items[0]) {
			setText("h4", content.about.value1Title, items[0]);
			setText("p", content.about.value1Text, items[0]);
		}
		if (items[1]) {
			setText("h4", content.about.value2Title, items[1]);
			setText("p", content.about.value2Text, items[1]);
		}
	}

	function renderSimpleCards(selector, items, titleSelector, textSelector) {
		document.querySelectorAll(selector).forEach(function (card, index) {
			var item = items[index % items.length];
			setText(titleSelector, item.title || item.name || item.question, card);
			setText(textSelector, item.text || item.excerpt || item.answer || item.quote, card);
		});
	}

	function renderServices(content) {
		var section = document.querySelector(".service-section-two");
		if (section) section.id = "services";
		setText(".service-section-two .section-sub-title .sub-title", "Layanan Hovertech");
		var titles = document.querySelectorAll(".service-section-two .section-title h1");
		if (titles[0]) titles[0].innerHTML = "Solusi Digital <span>End-to-End</span>";
		if (titles[1]) titles[1].textContent = "Untuk Bisnis Anda";
		renderSimpleCards(".service-single-box", content.services, ".service-title h3 a", ".service-content p");
	}

	function renderProcess(content) {
		setText(".process-section .section-sub-title .sub-title", "Proses Kerja");
		var titles = document.querySelectorAll(".process-section .section-title h1");
		if (titles[0]) titles[0].innerHTML = "Dari Ide ke <span>Produk Digital</span>";
		if (titles[1]) titles[1].textContent = "Dengan Alur yang Jelas";
		renderSimpleCards(".process-single-box", content.process, ".process-content h4 a", ".process-content p");
	}

	function renderPortfolio(content) {
		var section = document.querySelector(".portfolio-section-two");
		if (section) section.id = "portfolio";
		setText(".portfolio-section-two .section-sub-title .sub-title", "Portfolio");
		var titles = document.querySelectorAll(".portfolio-section-two .section-title h1");
		if (titles[0]) titles[0].innerHTML = 'Pekerjaan Digital <span>Kami</span>';
		if (titles[1]) titles[1].textContent = "Untuk Berbagai Kebutuhan Bisnis";
		document.querySelectorAll(".portfolio-single-box").forEach(function (card, index) {
			var item = content.portfolio[index % content.portfolio.length];
			setText(".portfolio-content p", item.category, card);
			setText(".portfolio-title h3 a", item.title, card);
		});
	}

	function renderPricing(content) {
		var section = document.querySelector(".pricing-section");
		if (section) section.id = "pricing";
		setText(".pricing-section .section-sub-title .sub-title", "Paket Layanan");
		var titles = document.querySelectorAll(".pricing-section .section-title h1");
		if (titles[0]) titles[0].textContent = "Paket Fleksibel";
		if (titles[1]) titles[1].textContent = "Sesuai Tahap Bisnis";
		document.querySelectorAll(".pricing-main-bx").forEach(function (card, index) {
			var item = content.pricing[index % content.pricing.length];
			setText(".title", item.name, card);
			setText(".pricing-text", item.text, card);
			setText(".price", item.price, card);
			var features = String(item.features || "").split("\n").filter(Boolean);
			var list = card.querySelector(".feature ul");
			if (list) {
				list.innerHTML = features.map(function (feature) {
					return '<li><i class="fa-solid fa-circle-check"></i> ' + feature + "</li>";
				}).join("");
			}
		});
	}

	function renderFaq(content) {
		setText(".faq-section .section-sub-title .sub-title", "FAQ Hovertech");
		var titles = document.querySelectorAll(".faq-section .section-title h1");
		if (titles[0]) titles[0].innerHTML = "Pertanyaan yang <span>Sering</span>";
		if (titles[1]) titles[1].textContent = "Ditanyakan";
		document.querySelectorAll(".faq-section .accordion li").forEach(function (item, index) {
			var faq = content.faqs[index % content.faqs.length];
			setText("a", faq.question, item);
			setText("p", faq.answer, item);
		});
	}

	function renderTestimonials(content) {
		setText(".testimonial-section-two .section-sub-title .sub-title", "Testimoni Klien");
		var titles = document.querySelectorAll(".testimonial-section-two .section-title h1");
		if (titles[0]) titles[0].textContent = "Cerita Bisnis yang";
		if (titles[1]) titles[1].textContent = "Tumbuh Bersama Kami";
		document.querySelectorAll(".single-testi-box").forEach(function (card, index) {
			var item = content.testimonials[index % content.testimonials.length];
			setText(".testi-desc p", '"' + item.quote + '"', card);
			setText(".autor-title", item.name, card);
		});
	}

	function renderBlogs(content) {
		setText(".blog-section-two .section-sub-title .sub-title", "Insight Digital");
		var titles = document.querySelectorAll(".blog-section-two .section-title h1");
		if (titles[0]) titles[0].innerHTML = "Artikel untuk <span>Pertumbuhan</span>";
		if (titles[1]) titles[1].textContent = "Bisnis Digital";
		document.querySelectorAll(".blog-single-box").forEach(function (card, index) {
			var item = content.blogs[index % content.blogs.length];
			setText(".blog-title h3 a", item.title, card);
			setText(".blog-content p", item.excerpt, card);
			setText(".blog-category", "HOVERTECH", card);
		});
	}

	function renderFooter(content) {
		setText(".newsletter-title", "Mulai Transformasi Digital Anda");
		setText(".footer-desc", content.site.tagline + ". Kami membangun solusi digital yang jelas, cepat, dan siap dipakai.");
		setText(".location", "Alamat: " + content.site.address);
		var email = document.querySelector(".email-address a");
		if (email) {
			email.textContent = content.site.email;
			email.setAttribute("href", "mailto:" + content.site.email);
		}
		var copyright = document.querySelector(".copyright-text");
		if (copyright) copyright.innerHTML = "© " + new Date().getFullYear() + " " + content.site.name + ". All rights reserved.";
	}

	function renderLanding() {
		var content = getContent();
		renderWordmarks(content);
		renderNavigation(content);
		renderHero(content);
		renderAbout(content);
		renderProcess(content);
		renderServices(content);
		renderPortfolio(content);
		renderPricing(content);
		renderFaq(content);
		renderTestimonials(content);
		renderBlogs(content);
		renderFooter(content);
	}

	window.HovertechCMS = {
		storageKey: storageKey,
		defaults: defaults,
		getContent: getContent,
		saveContent: function (content) {
			localStorage.setItem(storageKey, JSON.stringify(content));
		},
		reset: function () {
			localStorage.removeItem(storageKey);
		},
		renderLanding: renderLanding
	};

	document.addEventListener("DOMContentLoaded", function () {
		if (document.body.classList.contains("hovertech-landing")) {
			renderLanding();
		}
	});
})();
