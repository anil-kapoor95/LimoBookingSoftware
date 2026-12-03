/* CSRF: attach token to all same-origin admin AJAX + form submits. */
function pjCsrfToken(){var m=document.querySelector('meta[name="csrf-token"]');return m?m.getAttribute("content"):"";}
 
(function(){
	if (typeof jQuery === 'undefined') { return; }
	jQuery.ajaxPrefilter(function (options) {
		if (options.crossDomain) { return; }
		var t = pjCsrfToken(); if (!t) { return; }
		options.headers = options.headers || {};
		options.headers['X-CSRF-Token'] = t;
	});
 
	function pjAttachCsrf(form) {
		var m = (form.getAttribute('method') || 'get').toLowerCase();
		if (m !== 'post') { return; }
		var t = pjCsrfToken();
 
		if (t && !form.querySelector('input[name="csrf_token"]')) {
			var i = document.createElement('input');
			i.type = 'hidden'; i.name = 'csrf_token'; i.value = t;
			form.appendChild(i);
		}
	}
 
	jQuery(document).on('submit', 'form', function () { pjAttachCsrf(this); });
 
	/* jQuery Validate (and other code) call the native HTMLFormElement.submit(),
	   which does NOT fire the delegated 'submit' handler above. Wrap it so the
	   CSRF token is still injected on programmatic submits. */
 
	if (window.HTMLFormElement && HTMLFormElement.prototype && !HTMLFormElement.prototype.__pjCsrfWrapped) {
		var pjNativeSubmit = HTMLFormElement.prototype.submit;
 
		HTMLFormElement.prototype.submit = function () {
			try { pjAttachCsrf(this); } catch (e) {}
			return pjNativeSubmit.apply(this, arguments);
		};
 
		HTMLFormElement.prototype.__pjCsrfWrapped = true;
	}
})();

var lbsApp = lbsApp || {};
var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var button = ($.fn.button !== undefined);
		
		$(".pj-table tbody tr").hover(
			function () {
				$(this).addClass("pj-table-row-hover");
			}, 
			function () {
				$(this).removeClass("pj-table-row-hover");
			}
		);
		$(".pj-button").hover(
			function () {
				$(this).addClass("pj-button-hover");
			}, 
			function () {
				$(this).removeClass("pj-button-hover");
			}
		);
		$(".pj-checkbox").hover(
				function () {
					$(this).addClass("pj-checkbox-hover");
				}, 
				function () {
					$(this).removeClass("pj-checkbox-hover");
				}
			);
		$("#content").on("click", ".notice-close", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			$(this).closest(".notice-box").fadeOut();
			return false;
		});
		
		if ($.noty !== undefined) {
			$.noty.defaults = $.extend($.noty.defaults, {
				layout: "bottomRight",
				timeout: 3000
			});
		}
		
		lbsApp.enableButtons = function ($dialog) {
			if ($dialog.length > 0 && button) {
				$dialog.siblings(".ui-dialog-buttonpane").find("button").button("enable");
			}
		};
		
		lbsApp.disableButtons = function ($dialog) {
			if ($dialog.length > 0 && button) {
				$dialog.siblings(".ui-dialog-buttonpane").find("button").button("disable");
			}
		};
	});
})(jQuery_1_8_2);

/* No leading/trailing whitespace in any admin text field (passwords are left alone). */
(function () {
	if (typeof jQuery === 'undefined') { return; }
	var re = /^[\s\u00A0\u200B\uFEFF]+|[\s\u00A0\u200B\uFEFF]+$/g;
	function clean(el) {
		var t = (el.type || '').toLowerCase();
		if (el.readOnly || el.disabled || !(el.tagName === 'TEXTAREA' || t === 'text' || t === 'email' || t === 'tel' || t === 'search' || t === 'url' || t === '')) { return; }
		if (el.tagName === 'TEXTAREA' && el.style.display === 'none') { return; }
		var v = el.value;
		if (typeof v === 'string') {
			var c = v.replace(re, '');
			if (c !== v) { el.value = c; }
		}
	}
	jQuery(document).on('change blur', 'input, textarea', function () { clean(this); });
	document.addEventListener('submit', function (e) {
		var f = e.target;
		if (f && f.querySelectorAll) {
			var els = f.querySelectorAll('input, textarea');
			for (var i = 0; i < els.length; i++) { clean(els[i]); }
		}
	}, true);
})();

/* a required field holding only spaces counts as empty (jquery.validate 1.14 only checks the length) */
function pjLbsPatchRequired($) {
	if (!$ || !$.validator || $.validator.methods.required.pjTrim) { return; }
	var orig = $.validator.methods.required;
	$.validator.methods.required = function (value, element, param) {
		var t = (element.type || '').toLowerCase();
		if (typeof value === 'string' && element.nodeName.toLowerCase() !== 'select' && t !== 'checkbox' && t !== 'radio') {
			value = value.replace(/^[\s\u00A0\u200B\uFEFF]+|[\s\u00A0\u200B\uFEFF]+$/g, '');
		}
		return orig.call(this, value, element, param);
	};
	$.validator.methods.required.pjTrim = true;
}
jQuery(function () { pjLbsPatchRequired(window.jQuery); pjLbsPatchRequired(window.jQuery_1_8_2); });
