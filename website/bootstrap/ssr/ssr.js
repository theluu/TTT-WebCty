import { Fragment, computed, createBlock, createCommentVNode, createSSRApp, createTextVNode, createVNode, h, isRef, mergeModels, mergeProps, nextTick, onBeforeUnmount, onMounted, openBlock, ref, renderList, resolveDynamicComponent, toDisplayString, unref, useModel, useSSRContext, watch, withCtx } from "vue";
import { renderToString } from "@vue/server-renderer";
import { Head, Link, createInertiaApp, router, usePage } from "@inertiajs/vue3";
import createServer from "@inertiajs/vue3/server";
import { ssrInterpolate, ssrRenderAttr, ssrRenderAttrs, ssrRenderComponent, ssrRenderList, ssrRenderSlot, ssrRenderVNode } from "vue/server-renderer";
// resources/js/composables/useHeaderScroll.js
/** Header shadow after scrolling + subtle hero illustration parallax (as in the original). */
function useHeaderScroll() {
	const scrolled = ref(false);
	const onScroll = () => {
		scrolled.value = window.scrollY > 8;
		const art = document.querySelector(".art");
		if (art && window.scrollY < 900 && !window.matchMedia("(prefers-reduced-motion:reduce)").matches) art.style.transform = `translateY(${window.scrollY * .05}px)`;
	};
	onMounted(() => {
		window.addEventListener("scroll", onScroll, { passive: true });
		onScroll();
	});
	onBeforeUnmount(() => window.removeEventListener("scroll", onScroll));
	return { scrolled };
}
// resources/js/lib/links.js
/**
* Resolve an admin-entered link target to a URL:
*  - "contact", "services.index" … → named route (in the current locale)
*  - "contact#form" → named route + hash
*  - "#roles" → in-page anchor
*  - "https://…" / "/…" → as is
*/
function useLinks() {
	const page = usePage();
	const href = (target) => {
		if (!target) return "#";
		if (target.startsWith("#") || target.startsWith("http") || target.startsWith("/") || target.startsWith("mailto:") || target.startsWith("tel:")) return target;
		const [name, hash] = target.split("#");
		const url = page.props.routes?.[name];
		if (!url) return "#";
		return hash ? `${url}#${hash}` : url;
	};
	const isExternal = (target) => typeof target === "string" && target.startsWith("http");
	return {
		href,
		isExternal
	};
}
// resources/js/lib/i18n.js
/** Translate a UI string (Laravel JSON translation keys are the English source text). */
function useT() {
	const page = usePage();
	return (key, replace = {}) => {
		let s = page.props.translations?.[key] ?? key;
		for (const [k, v] of Object.entries(replace)) s = s.replaceAll(":" + k, v);
		return s;
	};
}
// resources/js/components/layout/LangDropdown.vue
var _sfc_main$5 = {
	__name: "LangDropdown",
	__ssrInlineRender: true,
	setup(__props) {
		const page = usePage();
		const t = useT();
		const open = ref(false);
		const root = ref(null);
		ref(null);
		ref([]);
		const options = computed(() => page.props.locales ?? []);
		const current = computed(() => page.props.locale);
		const hrefFor = (code) => page.props.alternates?.[code] ?? "/" + code;
		function toggle(force) {
			open.value = force ?? !open.value;
		}
		function onDocClick(e) {
			if (open.value && root.value && !root.value.contains(e.target)) toggle(false);
		}
		onMounted(() => document.addEventListener("click", onDocClick));
		onBeforeUnmount(() => document.removeEventListener("click", onDocClick));
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<div${ssrRenderAttrs(mergeProps({
				ref_key: "root",
				ref: root,
				class: ["lsw", { open: open.value }]
			}, _attrs))}><button type="button" aria-haspopup="true"${ssrRenderAttr("aria-expanded", open.value)}${ssrRenderAttr("aria-label", unref(t)("Language") + ": " + (options.value.find((o) => o.code === current.value)?.native ?? current.value))}><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path></svg> ${ssrInterpolate(current.value.toUpperCase())} <svg class="caret" viewBox="0 0 10 10" aria-hidden="true"><path d="M2 3.5 5 6.5 8 3.5"></path></svg></button><ul role="list"><!--[-->`);
			ssrRenderList(options.value, (o) => {
				_push(`<li><a${ssrRenderAttr("href", hrefFor(o.code))}${ssrRenderAttr("hreflang", o.hreflang)}${ssrRenderAttr("lang", o.code)}${ssrRenderAttr("aria-current", o.code === current.value ? "true" : void 0)}${ssrRenderAttr("tabindex", open.value ? 0 : -1)}>${ssrInterpolate(o.native)} <small>${ssrInterpolate(o.code.toUpperCase())}</small></a></li>`);
			});
			_push(`<!--]--></ul></div>`);
		};
	}
};
var _sfc_setup$5 = _sfc_main$5.setup;
_sfc_main$5.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/layout/LangDropdown.vue");
	return _sfc_setup$5 ? _sfc_setup$5(props, ctx) : void 0;
};
// resources/js/components/layout/SiteHeader.vue
var _sfc_main$4 = {
	__name: "SiteHeader",
	__ssrInlineRender: true,
	props: { drawerOpen: Boolean },
	emits: ["open-drawer"],
	setup(__props, { emit: __emit }) {
		const page = usePage();
		const t = useT();
		const { href } = useLinks();
		const { scrolled } = useHeaderScroll();
		const items = computed(() => page.props.menus?.header ?? []);
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<header${ssrRenderAttrs(mergeProps({ class: { sc: unref(scrolled) } }, _attrs))}><div class="w nav">`);
			_push(ssrRenderComponent(unref(Link), {
				class: "lgo",
				href: unref(href)("home"),
				"aria-label": unref(t)("Thuan Thanh Tech home")
			}, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`<img src="/images/logo-3t.png" alt="Thuan Thanh Tech" width="151" height="44"${_scopeId}>`);
					else return [createVNode("img", {
						src: "/images/logo-3t.png",
						alt: "Thuan Thanh Tech",
						width: "151",
						height: "44"
					})];
				}),
				_: 1
			}, _parent));
			_push(`<nav${ssrRenderAttr("aria-label", unref(t)("Main"))}><!--[-->`);
			ssrRenderList(items.value, (item) => {
				ssrRenderVNode(_push, createVNode(resolveDynamicComponent(item.external ? "a" : unref(Link)), {
					key: item.href,
					href: item.href,
					class: { on: item.active },
					"aria-current": item.active ? "page" : void 0,
					target: item.new_tab ? "_blank" : void 0,
					rel: item.new_tab ? "noopener" : void 0
				}, {
					default: withCtx((_, _push, _parent, _scopeId) => {
						if (_push) _push(`${ssrInterpolate(item.label)}`);
						else return [createTextVNode(toDisplayString(item.label), 1)];
					}),
					_: 2
				}), _parent);
			});
			_push(`<!--]--></nav>`);
			_push(ssrRenderComponent(_sfc_main$5, null, null, _parent));
			_push(ssrRenderComponent(unref(Link), {
				class: "btn n",
				href: unref(href)("contact#form")
			}, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`${ssrInterpolate(unref(t)("Book a Consultation"))}`);
					else return [createTextVNode(toDisplayString(unref(t)("Book a Consultation")), 1)];
				}),
				_: 1
			}, _parent));
			_push(`<button class="burger" type="button"${ssrRenderAttr("aria-label", unref(t)("Open menu"))}${ssrRenderAttr("aria-expanded", __props.drawerOpen)} aria-controls="dr">☰</button></div></header>`);
		};
	}
};
var _sfc_setup$4 = _sfc_main$4.setup;
_sfc_main$4.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/layout/SiteHeader.vue");
	return _sfc_setup$4 ? _sfc_setup$4(props, ctx) : void 0;
};
// resources/js/components/layout/MobileDrawer.vue
var _sfc_main$3 = {
	__name: "MobileDrawer",
	__ssrInlineRender: true,
	props: /*@__PURE__*/ mergeModels({ setCloseButton: Function }, {
		"modelValue": { type: Boolean },
		"modelModifiers": {}
	}),
	emits: ["update:modelValue"],
	setup(__props) {
		const open = useModel(__props, "modelValue");
		const page = usePage();
		const t = useT();
		const { href } = useLinks();
		const items = computed(() => page.props.menus?.header ?? []);
		const close = () => open.value = false;
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<div${ssrRenderAttrs(mergeProps({
				id: "dr",
				class: ["dr", { open: open.value }],
				"aria-hidden": !open.value,
				inert: !open.value || void 0
			}, _attrs))}><div class="dp" role="dialog" aria-modal="true"${ssrRenderAttr("aria-label", unref(t)("Menu"))}><button class="x" type="button"${ssrRenderAttr("aria-label", unref(t)("Close menu"))}>×</button><nav${ssrRenderAttr("aria-label", unref(t)("Mobile"))}><!--[-->`);
			ssrRenderList(items.value, (item) => {
				ssrRenderVNode(_push, createVNode(resolveDynamicComponent(item.external ? "a" : unref(Link)), {
					key: item.href,
					href: item.href,
					class: { on: item.active },
					"aria-current": item.active ? "page" : void 0,
					onClick: close
				}, {
					default: withCtx((_, _push, _parent, _scopeId) => {
						if (_push) _push(`${ssrInterpolate(item.label)}`);
						else return [createTextVNode(toDisplayString(item.label), 1)];
					}),
					_: 2
				}), _parent);
			});
			_push(`<!--]--></nav><div class="lgs"><b>${ssrInterpolate(unref(t)("LANGUAGE"))}</b><!--[-->`);
			ssrRenderList(unref(page).props.locales, (o) => {
				_push(`<a${ssrRenderAttr("href", unref(page).props.alternates?.[o.code])}${ssrRenderAttr("hreflang", o.hreflang)}${ssrRenderAttr("lang", o.code)}${ssrRenderAttr("aria-current", o.code === unref(page).props.locale ? "true" : void 0)}>${ssrInterpolate(o.native)}</a>`);
			});
			_push(`<!--]--></div>`);
			_push(ssrRenderComponent(unref(Link), {
				class: "btn",
				href: unref(href)("contact"),
				onClick: close
			}, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`${ssrInterpolate(unref(t)("Get a Proposal"))}`);
					else return [createTextVNode(toDisplayString(unref(t)("Get a Proposal")), 1)];
				}),
				_: 1
			}, _parent));
			_push(ssrRenderComponent(unref(Link), {
				class: "btn o",
				href: unref(href)("contact#form"),
				onClick: close
			}, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`${ssrInterpolate(unref(t)("Book a Consultation"))}`);
					else return [createTextVNode(toDisplayString(unref(t)("Book a Consultation")), 1)];
				}),
				_: 1
			}, _parent));
			_push(`</div></div>`);
		};
	}
};
var _sfc_setup$3 = _sfc_main$3.setup;
_sfc_main$3.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/layout/MobileDrawer.vue");
	return _sfc_setup$3 ? _sfc_setup$3(props, ctx) : void 0;
};
// resources/js/components/layout/SiteFooter.vue
var _sfc_main$2 = {
	__name: "SiteFooter",
	__ssrInlineRender: true,
	setup(__props) {
		const page = usePage();
		const t = useT();
		const columns = computed(() => page.props.menus?.footer ?? []);
		const settings = computed(() => page.props.settings ?? {});
		const year = (/* @__PURE__ */ new Date()).getFullYear();
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<footer${ssrRenderAttrs(_attrs)}><div class="w"><div><img src="/images/logo-3t.png" alt="Thuan Thanh Tech" width="165" height="48" loading="lazy">`);
			if (settings.value.email) _push(`<p><a${ssrRenderAttr("href", "mailto:" + settings.value.email)}>${ssrInterpolate(settings.value.email)}</a></p>`);
			else _push(`<!---->`);
			_push(`</div><!--[-->`);
			ssrRenderList(columns.value, (col) => {
				_push(`<div><b>${ssrInterpolate(col.label)}</b><!--[-->`);
				ssrRenderList(col.items, (item) => {
					ssrRenderVNode(_push, createVNode(resolveDynamicComponent(item.external ? "a" : unref(Link)), {
						key: item.href,
						href: item.href
					}, {
						default: withCtx((_, _push, _parent, _scopeId) => {
							if (_push) _push(`${ssrInterpolate(item.label)}`);
							else return [createTextVNode(toDisplayString(item.label), 1)];
						}),
						_: 2
					}), _parent);
				});
				_push(`<!--]--></div>`);
			});
			_push(`<!--]--><div class="copy"> © ${ssrInterpolate(unref(year))} ${ssrInterpolate(settings.value.legal_name || "Thuan Thanh Tech Co., Ltd.")} ${ssrInterpolate(unref(t)("All rights reserved."))} `);
			if (unref(page).props.routes?.privacy_published) {
				_push(`<!--[--> · `);
				_push(ssrRenderComponent(unref(Link), { href: unref(page).props.routes.privacy }, {
					default: withCtx((_, _push, _parent, _scopeId) => {
						if (_push) _push(`${ssrInterpolate(unref(t)("Privacy Policy"))}`);
						else return [createTextVNode(toDisplayString(unref(t)("Privacy Policy")), 1)];
					}),
					_: 1
				}, _parent));
				_push(`<!--]-->`);
			} else _push(`<!---->`);
			_push(`</div></div></footer>`);
		};
	}
};
var _sfc_setup$2 = _sfc_main$2.setup;
_sfc_main$2.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/layout/SiteFooter.vue");
	return _sfc_setup$2 ? _sfc_setup$2(props, ctx) : void 0;
};
// resources/js/components/layout/SeoHead.vue
var _sfc_main$1 = {
	__name: "SeoHead",
	__ssrInlineRender: true,
	setup(__props) {
		const page = usePage();
		const seo = computed(() => page.props.seo ?? {});
		return (_ctx, _push, _parent, _attrs) => {
			_push(ssrRenderComponent(unref(Head), _attrs, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) {
						_push(`<title${_scopeId}>${ssrInterpolate(seo.value.title)}</title><meta head-key="description" name="description"${ssrRenderAttr("content", seo.value.description)}${_scopeId}><meta head-key="robots" name="robots"${ssrRenderAttr("content", seo.value.robots ?? "index,follow")}${_scopeId}><link head-key="canonical" rel="canonical"${ssrRenderAttr("href", seo.value.canonical)}${_scopeId}><!--[-->`);
						ssrRenderList(seo.value.hreflang ?? [], (alt) => {
							_push(`<link${ssrRenderAttr("head-key", "hl-" + alt.hreflang)} rel="alternate"${ssrRenderAttr("hreflang", alt.hreflang)}${ssrRenderAttr("href", alt.href)}${_scopeId}>`);
						});
						_push(`<!--]--><meta head-key="og:type" property="og:type"${ssrRenderAttr("content", seo.value.og_type ?? "website")}${_scopeId}><meta head-key="og:site_name" property="og:site_name" content="Thuan Thanh Tech"${_scopeId}><meta head-key="og:title" property="og:title"${ssrRenderAttr("content", seo.value.title)}${_scopeId}><meta head-key="og:description" property="og:description"${ssrRenderAttr("content", seo.value.description)}${_scopeId}><meta head-key="og:url" property="og:url"${ssrRenderAttr("content", seo.value.canonical)}${_scopeId}><meta head-key="og:locale" property="og:locale"${ssrRenderAttr("content", seo.value.og_locale)}${_scopeId}>`);
						if (seo.value.image) _push(`<meta head-key="og:image" property="og:image"${ssrRenderAttr("content", seo.value.image)}${_scopeId}>`);
						else _push(`<!---->`);
						_push(`<meta head-key="twitter:card" name="twitter:card"${ssrRenderAttr("content", seo.value.image ? "summary_large_image" : "summary")}${_scopeId}>`);
					} else return [
						createVNode("title", null, toDisplayString(seo.value.title), 1),
						createVNode("meta", {
							"head-key": "description",
							name: "description",
							content: seo.value.description
						}, null, 8, ["content"]),
						createVNode("meta", {
							"head-key": "robots",
							name: "robots",
							content: seo.value.robots ?? "index,follow"
						}, null, 8, ["content"]),
						createVNode("link", {
							"head-key": "canonical",
							rel: "canonical",
							href: seo.value.canonical
						}, null, 8, ["href"]),
						(openBlock(true), createBlock(Fragment, null, renderList(seo.value.hreflang ?? [], (alt) => {
							return openBlock(), createBlock("link", {
								key: "hl-" + alt.hreflang,
								"head-key": "hl-" + alt.hreflang,
								rel: "alternate",
								hreflang: alt.hreflang,
								href: alt.href
							}, null, 8, [
								"head-key",
								"hreflang",
								"href"
							]);
						}), 128)),
						createVNode("meta", {
							"head-key": "og:type",
							property: "og:type",
							content: seo.value.og_type ?? "website"
						}, null, 8, ["content"]),
						createVNode("meta", {
							"head-key": "og:site_name",
							property: "og:site_name",
							content: "Thuan Thanh Tech"
						}),
						createVNode("meta", {
							"head-key": "og:title",
							property: "og:title",
							content: seo.value.title
						}, null, 8, ["content"]),
						createVNode("meta", {
							"head-key": "og:description",
							property: "og:description",
							content: seo.value.description
						}, null, 8, ["content"]),
						createVNode("meta", {
							"head-key": "og:url",
							property: "og:url",
							content: seo.value.canonical
						}, null, 8, ["content"]),
						createVNode("meta", {
							"head-key": "og:locale",
							property: "og:locale",
							content: seo.value.og_locale
						}, null, 8, ["content"]),
						seo.value.image ? (openBlock(), createBlock("meta", {
							key: 0,
							"head-key": "og:image",
							property: "og:image",
							content: seo.value.image
						}, null, 8, ["content"])) : createCommentVNode("", true),
						createVNode("meta", {
							"head-key": "twitter:card",
							name: "twitter:card",
							content: seo.value.image ? "summary_large_image" : "summary"
						}, null, 8, ["content"])
					];
				}),
				_: 1
			}, _parent));
		};
	}
};
var _sfc_setup$1 = _sfc_main$1.setup;
_sfc_main$1.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/layout/SeoHead.vue");
	return _sfc_setup$1 ? _sfc_setup$1(props, ctx) : void 0;
};
// resources/js/composables/useReveal.js
var SELECTOR = "main h2,main .lead,.card,.step,.prod,.formcard,details,.irow,.arow,.stats>div,.tick li,.badge";
var io = null;
function reducedMotion() {
	return window.matchMedia("(prefers-reduced-motion:reduce)").matches;
}
function countUp(el) {
	const n = Number(el.dataset.n);
	if (Number.isNaN(n)) return;
	if (reducedMotion()) {
		el.textContent = n;
		return;
	}
	let t0 = null;
	const step = (t) => {
		if (!t0) t0 = t;
		const p = Math.min((t - t0) / 1200, 1);
		el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3)));
		if (p < 1) requestAnimationFrame(step);
	};
	requestAnimationFrame(step);
}
/** Mark new elements and observe them; safe to call after every navigation/update. */
function runReveal() {
	const d = document;
	d.documentElement.classList.add("js");
	d.querySelectorAll(SELECTOR).forEach((e, i) => {
		if (e.closest(".hero") || e.classList.contains("rv")) return;
		e.classList.add("rv");
		e.style.setProperty("--d", i % 4 * 90 + "ms");
	});
	const pending = d.querySelectorAll(".rv:not(.in),.cnt:not([data-counted])");
	if (reducedMotion() || !("IntersectionObserver" in window)) {
		pending.forEach((e) => {
			e.classList.add("in");
			if (e.classList.contains("cnt")) {
				e.dataset.counted = "1";
				countUp(e);
			}
		});
		return;
	}
	io ??= new IntersectionObserver((entries) => {
		entries.forEach((x) => {
			if (!x.isIntersecting) return;
			x.target.classList.add("in");
			if (x.target.classList.contains("cnt") && !x.target.dataset.counted) {
				x.target.dataset.counted = "1";
				countUp(x.target);
			}
			io.unobserve(x.target);
		});
	}, { threshold: .15 });
	pending.forEach((e) => io.observe(e));
}
// resources/js/composables/useDrawer.js
/** Mobile drawer: aria state, body scroll lock, focus on close button, Esc to close. */
function useDrawer() {
	const open = ref(false);
	const closeButton = ref(null);
	const onKey = (e) => {
		if (e.key === "Escape") open.value = false;
	};
	watch(open, async (o) => {
		document.body.style.overflow = o ? "hidden" : "";
		if (o) {
			document.addEventListener("keydown", onKey);
			await nextTick();
			closeButton.value?.focus();
		} else document.removeEventListener("keydown", onKey);
	});
	return {
		open,
		closeButton
	};
}
// resources/js/layouts/SiteLayout.vue
var _sfc_main = {
	__name: "SiteLayout",
	__ssrInlineRender: true,
	setup(__props) {
		const t = useT();
		const { open, closeButton } = useDrawer();
		let off = null;
		onMounted(() => {
			runReveal();
			off = router.on("navigate", () => {
				open.value = false;
				nextTick(runReveal);
			});
		});
		onBeforeUnmount(() => off?.());
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<!--[-->`);
			_push(ssrRenderComponent(_sfc_main$1, null, null, _parent));
			_push(`<a class="skip" href="#top">${ssrInterpolate(unref(t)("Skip to content"))}</a>`);
			_push(ssrRenderComponent(_sfc_main$4, {
				"drawer-open": unref(open),
				onOpenDrawer: ($event) => open.value = true
			}, null, _parent));
			_push(ssrRenderComponent(_sfc_main$3, {
				modelValue: unref(open),
				"onUpdate:modelValue": ($event) => isRef(open) ? open.value = $event : null,
				"set-close-button": (el) => closeButton.value = el
			}, null, _parent));
			_push(`<main id="top">`);
			ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
			_push(`</main>`);
			_push(ssrRenderComponent(_sfc_main$2, null, null, _parent));
			_push(`<!--]-->`);
		};
	}
};
var _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/layouts/SiteLayout.vue");
	return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
// resources/js/lib/pages.js
var pages = /* #__PURE__ */ Object.assign({ "../pages/Content.vue": () => import("./assets/Content-D1k3BGft.js") });
async function resolvePage(name) {
	const loader = pages[`../pages/${name}.vue`];
	if (!loader) throw new Error(`Page not found: ${name}`);
	const page = await loader();
	page.default.layout ??= _sfc_main;
	return page;
}
// resources/js/ssr.js
createServer((page) => createInertiaApp({
	page,
	render: renderToString,
	title: (title) => title,
	resolve: resolvePage,
	setup({ App, props, plugin }) {
		return createSSRApp({ render: () => h(App, props) }).use(plugin);
	}
}));
export { useLinks as n, useT as t };
