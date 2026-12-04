(function (window, undefined){
	"use strict";
	pjQ.$.ajaxSetup({
		xhrFields: {
			withCredentials: true
		}
	});
	var document = window.document,
		validate = (pjQ.$.fn.validate !== undefined),
		routes = [
		          	{pattern: /^#!\/loadFleets$/, eventName: "loadFleets"},
		          	{pattern: /^#!\/loadCheckout$/, eventName: "loadCheckout"},
		          	{pattern: /^#!\/loadPreview$/, eventName: "loadPreview"}
		         ];
	
	function log() {
		if (window.console && window.console.log) {
			for (var x in arguments) {
				if (arguments.hasOwnProperty(x)) {
					window.console.log(arguments[x]);
				}
			}
		}
	}
	
	function assert() {
		if (window && window.console && window.console.assert) {
			window.console.assert.apply(window.console, arguments);
		}
	}
	
	function hashBang(value) {
		if (value !== undefined && value.match(/^#!\//) !== null) {
			if (window.location.hash == value) {
				return false;
			}
			window.location.hash = value;
			return true;
		}
		
		return false;
	}
	
	function onHashChange() {
		var i, iCnt, m;
		for (i = 0, iCnt = routes.length; i < iCnt; i++) {
			m = window.location.hash.match(routes[i].pattern);
			if (m !== null) {
				pjQ.$(window).trigger(routes[i].eventName, m.slice(1));
				break;
			}
		}
		if (m === null) {
			pjQ.$(window).trigger("loadFleets");
		}
	}
	pjQ.$(window).on("hashchange", function (e) {
    	onHashChange.call(null);
    });
	
	function LimoBooking(opts) {
		if (!(this instanceof LimoBooking)) {
			return new LimoBooking(opts);
		}
				
		this.reset.call(this);
		this.init.call(this, opts);
		
		return this;
	}
	
	LimoBooking.inObject = function (val, obj) {
		var key;
		for (key in obj) {
			if (obj.hasOwnProperty(key)) {
				if (obj[key] == val) {
					return true;
				}
			}
		}
		return false;
	};
	
	LimoBooking.size = function(obj) {
		var key,
			size = 0;
		for (key in obj) {
			if (obj.hasOwnProperty(key)) {
				size += 1;
			}
		}
		return size;
	};
	
	LimoBooking.prototype = {
		reset: function () {
			this.$container = null;			
			this.container = null;
			this.opts = {};
			
			return this;
		},
		
		showLoader: function () {
			this.$container.addClass('pjLbsLoading');
			if (this.$container.children('.pjLbsLoader').length == 0) {
				this.$container.append('<div class="pjLbsLoader" aria-hidden="true"></div>');
			}
		},
		showPaxMessage: function ($field, kind) {
			/* short validation message under the passengers field (texts are multilingual labels kept in data attributes) */
			var v = $field.closest('form').data('validator');
			if (!v) { return; }
			var eo = {};
			eo[$field.attr('name')] = kind == 'max' ? $field.attr('data-msg-pax-max') : $field.attr('data-msg-pax-invalid');
			v.showErrors(eo);
		},
		hideLoader: function () {
			this.$container.removeClass('pjLbsLoading').children('.pjLbsLoader').remove();
		},
		
		disableButtons: function () {
			this.$container.find(".btn").each(function (i, el) {
				pjQ.$(el).attr("disabled", "disabled");
			});
		},
		enableButtons: function () {
			this.$container.find(".btn").removeAttr("disabled");
		},
		
		init: function (opts) {
			var self = this;
			this.opts = opts;
			this.container = document.getElementById("pjLbsContainer_" + self.opts.index);
						
			self.$container = pjQ.$(self.container);
			
			this.$container.on("change.lbs", ".pjLbsMenu", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var load = pjQ.$(this).val();
				if (!hashBang("#!/" + load)) 
				{
					pjQ.$(window).trigger(load);
				}
				return false;
			}).on("click.lbs", ".pjLbsStep", function (e) {
				/* Theme 11 stepper: forwards to the (hidden) step menu so the existing navigation logic is reused */
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $step = pjQ.$(this);
				if ($step.hasClass("on") || $step.hasClass("disabled")) {
					return false;
				}
				var $menu = pjQ.$(".pjLbsMenu", self.$container);
				$menu.val($step.attr("data-load")).trigger("change");
				return false;
			}).on("click.lbs", ".pjLbs11Pill", function (e) {
				/* Theme 11 service pills: mirror the choice into the hidden select and update the price badge */
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $pill = pjQ.$(this),
					$car = $pill.closest(".pjLbs11Car"),
					$label = $car.find(".pjLbs11PriceLabel"),
					$value = $car.find(".pjLbs11PriceValue");
				$car.find(".pjLbs11Pill").removeClass("on");
				$pill.addClass("on");
				$label.text($label.attr("data-price"));
				$value.html($pill.attr("data-price"));
				$car.find(".pjLbsServiceSelector").val($pill.attr("data-service")).trigger("change");
				$car.find(".pjLbs11TrigTxt").text($pill.attr("title"));
				if (!(window.matchMedia && window.matchMedia("(hover: hover)").matches)) {
					$car.removeClass("pjLbs11-open");
				}
				return false;
			}).on("click.lbs", ".pjLbs11Trig, .pjLbs11-body", function (e) {
				/* Theme 11: show / hide the services overlay (tap on touch screens, trigger on desktop) */
				var $car = pjQ.$(this).closest(".pjLbs11Car");
				if (pjQ.$(this).hasClass("pjLbs11-body") && window.matchMedia && window.matchMedia("(hover: hover)").matches) {
					return;
				}
				if (!$car.find(".pjLbs11Trig").length) {
					return;
				}
				var open = !$car.hasClass("pjLbs11-open");
				pjQ.$(".pjLbs11Car").not($car).removeClass("pjLbs11-open");
				$car.toggleClass("pjLbs11-open", open);
				return false;
			}).on("click.lbs", ".pjLbs11Close", function (e) {
				pjQ.$(this).closest(".pjLbs11Car").removeClass("pjLbs11-open");
				return false;
			}).on("click.lbs", ".pjLbsLocale", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				self.opts.locale = pjQ.$(this).data("id");
				var params = {};
				if(self.opts.session_id != '')
				{
					params.session_id = self.opts.session_id;
				}
				params.locale_id = self.opts.locale;
				params.index = self.opts.index;
				
				self.disableButtons.call(self);
				pjQ.$.get([self.opts.folder, "index.php?controller=pjFront&action=pjActionLocale"].join(""), params).done(function (data) {
					if (!hashBang("#!/loadFleets")) {
						pjQ.$(window).trigger("loadFleets");
					}
				}).fail(function () {
					self.enableButtons.call(self);
				});
				return false;
			}).on("change.lbs", ".pjLbsServiceSelector", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var fleet_id = pjQ.$(this).attr('data-fleet_id');
				var service_id = pjQ.$(this).val();
				pjQ.$('.pjLbs-price-' + fleet_id).hide();
				if(service_id != '')
				{
					pjQ.$('#pjLbsPriceLabel_' + service_id).show();
					pjQ.$('#pjLbsBtnReserve_' + fleet_id).removeAttr('disabled');
				}else{
					pjQ.$('#pjLbsBtnReserve_' + fleet_id).attr('disabled', 'disabled');
				}
				return false;
			}).on("click.lbs", ".pjLbsBtnReserve", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var ajax_url = [self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionSetService"].join("");
				if(self.opts.session_id != '')
				{
					ajax_url = [self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionSetService", "&session_id=", self.opts.session_id].join("")
				}
				
				self.disableButtons.call(self);
				pjQ.$.post(ajax_url, pjQ.$(this).closest('form').serialize()).done(function (data) {
					if (!hashBang("#!/loadCheckout")) 
					{
						self.loadCheckout.call(self);
					}
				}).fail(function () {
					self.enableButtons.call(self);
				});
				return false;
			}).on('click.lbs', '.pjCssLogin', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $loginForm = pjQ.$('#pjCssLoginForm_'+ self.opts.index);
				$loginForm.find('input[name="login_email"]').val("");
				$loginForm.find('input[name="login_password"]').val("");
				pjQ.$('#pjLoginMessage_'+ self.opts.index).html("").parent().parent().hide();
				pjQ.$('#pjCssLoginModal').modal('show');
				return false;
			}).on('click.lbs', '.pjCssLogout', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var params = {};
				params.locale = self.opts.locale;
				params.index = self.opts.index;
				if(self.opts.session_id != '')
				{
					params.session_id = self.opts.session_id;
				}
				self.disableButtons.call(self);
				pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionLogout"].join(""), params).done(function (data) {
					if (!hashBang("#!/loadCheckout")) 
					{
						self.loadCheckout.call(self);
					}
				}).fail(function () {
					
				});
				return false;
			}).on('click.lbs', '#pjLbsImage_' + self.opts.index, function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $captchaImg = pjQ.$(this);
				if($captchaImg.length > 0){
					var rand = Math.floor((Math.random()*999999)+1); 
					
					if(self.opts.session_id != '')
					{
						$captchaImg.attr("src", self.opts.folder + 'index.php?controller=pjFrontEnd&action=pjActionCaptcha&rand=' + rand + "&session_id=" + self.opts.session_id);
					}else{
						$captchaImg.attr("src", self.opts.folder + 'index.php?controller=pjFrontEnd&action=pjActionCaptcha&rand=' + rand);
					}
					pjQ.$('#pjLbsCheckoutForm_' + self.opts.index).find('input[name="captcha"]').val("");
				}
				return false;
			}).on('click.lbs', '.pjAvailExtra', function(e){
				self.calcPrices.call(self);
			}).on('blur.lbs change.lbs', 'input[type="text"], input[type="email"], input[type="tel"], textarea', function(e){
				// no leading/trailing spaces in any field
				var $t = pjQ.$(this);
				if (!$t.prop('readonly')) {
					var v = $t.val(), c = v.replace(/^[\s\u00A0\u200B\uFEFF]+|[\s\u00A0\u200B\uFEFF]+$/g, '');
					if (v !== c) { $t.val(c); }
				}
			}).on('click.lbs', '.pjLbsBtnApplyVoucher', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $box = pjQ.$(this).closest('.pjLbs-voucher, .pjLbs11-vch');
				self.calcPrices.call(self, {apply: pjQ.$.trim($box.find('.pjLbsVoucherCode').val())});
				return false;
			}).on('click.lbs', '.pjLbsBtnRemoveVoucher', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var removedMsg = pjQ.$('#pjLbsPriceBox').find('[data-msg-removed]').first().attr('data-msg-removed');
				self.calcPrices.call(self, {remove: true}, removedMsg, true);
				return false;
			}).on('keydown.lbs', '.pjLbsVoucherCode', function(e){
				if (e && e.which === 13) {
					e.preventDefault();
					pjQ.$(this).closest('.pjLbs-voucher, .pjLbs11-vch').find('.pjLbsBtnApplyVoucher').trigger('click');
				}
			}).on('input.lbs', '.pjLbsVoucherCode', function(e){
				var $box = pjQ.$(this).closest('.pjLbs-voucher, .pjLbs11-vch');
				$box.removeClass('has-error');
				$box.find('.pjLbsVoucherCode').removeClass('pjLbsErr');
				$box.find('.pjLbs-voucher-notice, .pjLbs11-vch-feedback').text('').hide();
			}).on('click.lbs keydown.lbs', '.pjLbs11-vch-head', function(e){
				if (e.type === 'keydown' && e.which !== 13 && e.which !== 32) {
					return;
				}
				e.preventDefault();
				var $box = pjQ.$(this).closest('.pjLbs11-vch');
				$box.toggleClass('pjLbs11-vch-open');
				pjQ.$(this).attr('aria-expanded', $box.hasClass('pjLbs11-vch-open'));
				if ($box.hasClass('pjLbs11-vch-open')) {
					$box.find('.pjLbsVoucherCode').trigger('focus');
				}
			}).on('change.lbs dp.change.lbs', 'input[name="booking_date"], input[name="booking_time"], .date-pick, .time-pick', function(e){
				// a voucher can depend on the pick-up date and time: check it again
				var $f = pjQ.$('#pjLbsCheckoutForm_' + self.opts.index);
				if ($f.find('input[name="voucher_code"]').length > 0) {
					clearTimeout(self.voucherTimer);
					self.voucherTimer = setTimeout(function () {
						self.calcPrices.call(self);
					}, 250);
				}
			}).on('click.lbs', '.pjLbsBtnBack', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var load = pjQ.$(this).attr('data-load');
				if (!hashBang("#!/" + load)) 
				{
					pjQ.$(window).trigger(load);
				}
				return false;
			}).on('click.lbs', '.pjLbs11PayTile', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $tile = pjQ.$(this),
					$sel = $tile.closest('.form-group').find('select[name="payment_method"]');
				$tile.addClass('on').siblings('.pjLbs11PayTile').removeClass('on');
				$sel.val($tile.attr('data-value')).trigger('change');
				$sel.valid && $sel.valid();
				return false;
			}).on('click.lbs', '.pjLbsBtnStartOver', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				if (!hashBang("#!/loadFleets")) 
				{
					self.loadFleets.call(self);
				}
				return false;
			}).on('click.lbs', '.pjLbsRadio', function(e){
				var is_single = pjQ.$('input[name="is_single"]:checked').val();
				if(is_single == 'F')
				{
					pjQ.$('.pjLbsDestinationBox').hide();
					pjQ.$('#pjLbsOneWayTitle').hide();
					pjQ.$('#pjLbsRoundTripTitle').show();
					pjQ.$('#return_address_' + self.opts.index).removeClass("required");
				}else{
					pjQ.$('.pjLbsDestinationBox').show();
					
					pjQ.$('#pjLbsOneWayTitle').show();
					pjQ.$('#pjLbsRoundTripTitle').hide();
					pjQ.$('#return_address_' + self.opts.index).addClass("required");
				}
			});
			
			pjQ.$(window).on("loadFleets", this.$container, function (e) {
				self.loadFleets.call(self);
			}).on("loadCheckout", this.$container, function (e) {
				self.loadCheckout.call(self);
			}).on("loadPreview", this.$container, function (e) {
				self.loadPreview.call(self);
			});
			
			// the browser may restore this page from its cache after Back / Forward: drop the frozen spinner / redirect screen and show Step 1
			window.addEventListener('pageshow', function (e) {
				if (e.persisted && (self.$container.find("a.lbsStripeRedirect, form[name='lbsPaypal'], form[name='lbsAuthorize']").length || self.$container.find('.pjLbsLoader').length)) {
					self.paymentStarted = {};
					self.hideLoader.call(self);
					self.enableButtons.call(self);
					if (!hashBang("#!/loadFleets")) {
						self.loadFleets.call(self);
					}
				}
			});
			
			if (window.location.hash.length === 0) {
				this.loadFleets.call(this);
			} else {
				onHashChange.call(null);
			}
			
			pjQ.$(document).on("click.lbs", '.pjCssLinkForgotPassword', function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $forgotForm = pjQ.$('#pjCssForgotForm_'+ self.opts.index);
				$forgotForm.find('input[name="email"]').val("");
				pjQ.$('#pjForgotMessage_'+ self.opts.index).removeClass('text-danger text-success').html("").parent().parent().hide();
				pjQ.$('#pjCssLoginModal').modal('hide');
				pjQ.$('#pjCssForgotModal').modal('show');
				return false;
			}).on("click.lbs", '.pjCssLinkLogin', function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $loginForm = pjQ.$('#pjCssLoginForm_'+ self.opts.index);
				$loginForm.find('input[name="login_email"]').val("");
				$loginForm.find('input[name="login_password"]').val("");
				pjQ.$('#pjLoginMessage_'+ self.opts.index).html("").parent().parent().hide();
				pjQ.$('#pjCssForgotModal').modal('hide');
				pjQ.$('#pjCssLoginModal').modal('show');
				return false;
			}).on("change.lbs", "select[name='payment_method']", function () {
				self.$container.find(".pjLbsCcWrap").hide();
				self.$container.find(".pjLbsBankWrap").hide();
				switch (pjQ.$("option:selected", this).val()) {
				case 'creditcard':
					self.$container.find(".pjLbsCcWrap").show();
					break;
				case 'bank':
					self.$container.find(".pjLbsBankWrap").show();
					break;
				}
			}).on("click.lbs", 'button[data-dismiss="modal"]', function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $modal = pjQ.$(this).closest('.modal');
				if ($modal !== undefined && $modal.length > 0) {
					$modal.modal('hide');
					pjQ.$('body').removeClass('modal-open');
				}
				return false;
			});
		},
		
		loopPrices: function() {
			var self = this;
			pjQ.$('.pjLbsServiceSelector').each(function(e){
				var service_id = pjQ.$(this).val();
				pjQ.$('#pjLbsPriceLabel_' + service_id).show();
			});
		},
		loadFleets: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params.locale = this.opts.locale;
			params.index = this.opts.index;
			params.theme = this.opts.theme;
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			self.showLoader.call(self);
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionFleets"].join(""), params).done(function (data) {
				self.hideLoader.call(self);
				self.$container.html(data);
				self.loopPrices.call(self);
				pjQ.$('html, body').animate({
			        scrollTop: self.$container.offset().top
			    }, 500);
			}).fail(function () {
				self.hideLoader.call(self);
			});
		},
		loadCheckout: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params.locale = this.opts.locale;
			params.index = this.opts.index;
			params.theme = this.opts.theme;
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			self.showLoader.call(self);
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionCheckout"].join(""), params).done(function (data) {
				self.hideLoader.call(self);
				if (data.code != undefined && data.status == 'ERR') {
					if (!hashBang("#!/loadFleets")) 
					{
						self.loadFleets.call(self);
					}
				}else{
					self.$container.html(data);
					self.bindCheckout.call(self);
					pjQ.$('html, body').animate({
				        scrollTop: self.$container.offset().top
				    }, 500);
				}
			}).fail(function () {
				self.hideLoader.call(self);
			});
		},
		calcPrices: function(voucher, notice, ok){
			var self = this;
			
			var $form = pjQ.$('#pjLbsCheckoutForm_'+ self.opts.index);
			var extra = '';
			if (voucher && voucher.remove) {
				$form.find('input[name="voucher_code"]').val('');
			} else if (voucher && voucher.apply !== undefined) {
				extra = '&voucher_apply=' + encodeURIComponent(voucher.apply);
			}
			
			var ajax_url = [self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionGetPrices"].join("");
			if(self.opts.session_id != '')
			{
				ajax_url = [self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionGetPrices", "&session_id=", self.opts.session_id].join("")
			}
			if(self.opts.theme)
			{
				ajax_url += "&theme=" + encodeURIComponent(self.opts.theme);
			}
			self.disableButtons.call(self);
			pjQ.$.post(ajax_url, $form.serialize() + extra).done(function (data) {
				pjQ.$('#pjLbsPriceBox').html(data);
				pjQ.$('.pjLbs11MbarTotal').text(pjQ.$('#pjLbsPriceBox .pjLbs11TotalValue').text());
				self.enableButtons.call(self);
				// success messages (applied / removed) go away by themselves after 3 seconds; errors stay
				clearTimeout(self.voucherMsgTimer);
				self.voucherMsgTimer = setTimeout(function () {
					pjQ.$('#pjLbsPriceBox').find('.pjLbs-voucher-notice.pjLbsOk, .pjLbs11-vch-feedback.pjLbsOk').fadeOut(300, function () { pjQ.$(this).text(''); });
				}, 3000);
				if (notice) {
					var $nb = pjQ.$('#pjLbsPriceBox').find('.pjLbs-voucher, .pjLbs11-vch').not('.pjLbs-voucher-applied, .pjLbs11-vch-applied').first();
					if ($nb.length > 0) {
						self.voucherMessage($nb, notice, ok);
					}
				}
			}).fail(function () {
				self.enableButtons.call(self);
			});
		},
		voucherMessage: function ($box, msg, ok) {
			var $n = $box.find('.pjLbs-voucher-notice, .pjLbs11-vch-feedback');
			if ($n.length === 0) {
				$n = pjQ.$('<span class="pjLbs-voucher-notice"></span>').appendTo($box);
			}
			// one message at a time: a success (e.g. voucher removed) or an error
			$n.removeClass('pjLbsErr pjLbsOk').addClass(ok ? 'pjLbsOk' : 'pjLbsErr').text(msg || '').show();
			if (ok) {
				$box.removeClass('has-error').addClass('pjLbs11-vch-open');
				$box.find('.pjLbsVoucherCode').removeClass('pjLbsErr');
				return;
			}
			$box.addClass('has-error pjLbs11-vch-open');
			$box.find('.pjLbsVoucherCode').addClass('pjLbsErr');
			$box.find('.pjLbsVoucherCode').trigger('focus');
		},
		bindPlaces: function (field) {
			/*
			 * Address suggestions. The legacy google.maps.places.Autocomplete widget is switched off for newer
			 * Google projects ("legacy API not enabled"), so use the Places API (New) and render our own list.
			 * If that is unavailable, fall back to the legacy widget; the field always stays a normal text input.
			 */
			var $field = pjQ.$(field);
			$field.attr('autocomplete', 'off').on('keydown', function (e) {
				if (e.keyCode == 13) {
					e.preventDefault();
				}
			});
			if (typeof google === 'undefined' || !google.maps) {
				return;
			}
			var $list = pjQ.$('<ul class="pjLbs-pac" style="display:none"></ul>'),
				token = null, timer = null, items = [], active = -1, seq = 0,
				places = null;
			$field.parent().css('position', 'relative').append($list);

			function hide() { $list.hide().empty(); items = []; active = -1; }
			function pick(i) {
				if (items[i]) {
					var text = items[i].text;
					clearTimeout(timer);
					seq++;
					token = null;
					hide();
					$field.val(text).trigger('change');
					if ($field.closest('form').data('validator')) { $field.valid(); }
				}
			}
			function mark(i) {
				active = i;
				$list.children().removeClass('on').eq(i).addClass('on');
			}
			function render(list) {
				$list.empty();
				items = list;
				pjQ.$.each(list, function (i, it) {
					pjQ.$('<li></li>').text(it.text).on('mousedown', function (e) { e.preventDefault(); pick(i); }).appendTo($list);
				});
				list.length ? $list.show() : $list.hide();
				active = -1;
			}
			function legacy() {
				if (google.maps.places && google.maps.places.Autocomplete) {
					new google.maps.places.Autocomplete(field, {types: ['geocode']});
				}
			}
			function ready(cb) {
				if (places) { return cb(places); }
				if (google.maps.importLibrary) {
					google.maps.importLibrary('places').then(function (lib) {
						places = lib && lib.AutocompleteSuggestion ? lib : false;
						cb(places);
					}, function () { places = false; cb(false); });
				} else {
					places = (google.maps.places && google.maps.places.AutocompleteSuggestion) ? google.maps.places : false;
					cb(places);
				}
			}
			function search() {
				var q = pjQ.$.trim($field.val()), mine = ++seq;
				if (q.length < 2) { return hide(); }
				ready(function (lib) {
					if (!lib) { return; }
					if (!token && lib.AutocompleteSessionToken) { token = new lib.AutocompleteSessionToken(); }
					var req = {input: q};
					if (token) { req.sessionToken = token; }
					lib.AutocompleteSuggestion.fetchAutocompleteSuggestions(req).then(function (res) {
						if (mine !== seq || !$field.is(':focus')) { return; }
						var list = [];
						pjQ.$.each(res.suggestions || [], function (i, sug) {
							if (sug.placePrediction) { list.push({text: sug.placePrediction.text.toString()}); }
						});
						render(list);
					}, function () {
						if (mine === seq) { hide(); }
						if (!field.__pjLegacy) { field.__pjLegacy = true; legacy(); }
					});
				});
			}
			$field.on('input.pac', function () {
				clearTimeout(timer);
				timer = setTimeout(search, 220);
			}).on('keydown.pac', function (e) {
				if (!items.length) { return; }
				if (e.keyCode == 40) { e.preventDefault(); mark((active + 1) % items.length); }
				else if (e.keyCode == 38) { e.preventDefault(); mark((active - 1 + items.length) % items.length); }
				else if (e.keyCode == 13 && active > -1) { pick(active); }
				else if (e.keyCode == 27) { hide(); }
			}).on('blur.pac', function () {
				setTimeout(hide, 120);
			});
		},
		bindCheckout: function(){
			var self = this,
				index = this.opts.index;
		
			pjQ.$('.modal-dialog').css("z-index", "9999"); 
			
			pjQ.$.each(['pickup_address_', 'return_address_'], function (i, prefix) {
				var field = document.getElementById(prefix + self.opts.index);
				if (field) {
					self.bindPlaces.call(self, field);
				}
			});
			
			/* passengers: only digits can be typed, pasted or dropped; a value above the vehicle capacity is brought back to it */
			pjQ.$('#pjLbsCheckoutForm_' + self.opts.index).find('input[name="passengers"]').on('keydown.pax', function (e) {
				var k = e.which || e.keyCode;
				if (e.ctrlKey || e.metaKey || e.altKey) { return; }
				if (k == 8 || k == 9 || k == 13 || k == 27 || k == 46 || (k >= 35 && k <= 40)) { return; }
				if ((k >= 48 && k <= 57 && !e.shiftKey) || (k >= 96 && k <= 105)) { return; }
				e.preventDefault();
			}).on('input.pax paste.pax drop.pax', function () {
				var el = this, $el = pjQ.$(el);
				// paste / drop: read the value once the browser has applied it
				setTimeout(function () {
					var raw = el.value, v = raw.replace(/[^0-9]/g, '').replace(/^0+/, ''), max = parseInt($el.attr('data-max'), 10) || 0, kind = '';
					if (v !== raw) { kind = 'invalid'; }
					if (max > 0 && v !== '' && parseInt(v, 10) > max) { v = String(max); kind = 'max'; }
					if (v !== raw) { el.value = v; }
					if (kind !== '') {
						self.showPaxMessage.call(self, $el, kind);
					} else if (v !== '' && $el.closest('form').data('validator')) {
						$el.closest('form').data('validator').element(el);
					}
				}, 0);
			}).on('blur.pax', function () {
				if ($el_valid(this)) { pjQ.$(this).closest('form').data('validator').element(this); }
			});
			function $el_valid(el) { return !!pjQ.$(el).closest('form').data('validator'); }
			
			if(pjQ.$('#pjLbsCalendarLocale').length > 0)
			{
				var fday = parseInt(pjQ.$('#pjLbsCalendarLocale').data('fday'), 10);
				moment.updateLocale('en', {
					months : pjQ.$('#pjLbsCalendarLocale').data('months').split("_"),
			        weekdaysMin : pjQ.$('#pjLbsCalendarLocale').data('days').split("_"),
			        week: { dow: fday }
				});
			}
			if(pjQ.$('.date-pick').length > 0)
			{
				var currentDate = new Date();
				pjQ.$('.date-pick').datetimepicker({
					format: self.opts.momentDateFormat.toUpperCase(),
					locale: moment.locale('en'),
					allowInputToggle: true,
					useCurrent: false,
					minDate: new Date(currentDate.getFullYear(), currentDate.getMonth(), currentDate.getDate()),
					ignoreReadonly: true
				});
			}
			pjQ.$('.time-pick').datetimepicker({
				format: self.opts.time_format,
				ignoreReadonly: true,
				allowInputToggle: true,
				useCurrent: false
			});
			if (pjQ.$('.pjLbs-spinner').length) {
		        var spinnerUpClass = 'pjLbs-spinner-up';
		        var spinnerDownClass = 'pjLbs-spinner-down';
		        var spinnerResult = '.pjLbs-spinner-result';

		        pjQ.$('.pjLbs-spinner').on('click', '.pjLbs-spinner', function(e) {
		            var $clickedSpinnerBtn = pjQ.$(this);
		            var $spinnerField = $clickedSpinnerBtn.siblings(spinnerResult);
		            var $spinnerValue = $spinnerField.val();
		            var $maxValue = parseInt($spinnerField.attr('data-max'), 10);
		           
		            $clickedSpinnerBtn.attr("disabled", "disabled");
		            
		            if ($clickedSpinnerBtn.hasClass(spinnerUpClass)) {
		                $spinnerValue = $spinnerValue +++ 1;
		            } else if ($clickedSpinnerBtn.hasClass(spinnerDownClass)) {
		                $spinnerValue = $spinnerValue --- 1;
		            };

		            if (isNaN($spinnerValue)) {
		                $spinnerValue = 1;
		            };
		            var paxHitMax = $maxValue > 0 && $spinnerValue > $maxValue;
		            if ($spinnerValue <= 1) {
		                $spinnerValue = 1;
		            };
		            if ($spinnerValue >= $maxValue) {
		                $spinnerValue = $maxValue;
		            };
		            $spinnerField.val($spinnerValue);
		            if (paxHitMax) {
		                self.showPaxMessage.call(self, $spinnerField, 'max');
		            } else if ($spinnerField.closest('form').data('validator')) {
		                $spinnerField.closest('form').data('validator').element($spinnerField);
		            }

		            self.calcPrices.call(self);
		            
		            e.preventDefault();
		        });
		    };
			if (validate) 
			{
				var $form = pjQ.$('#pjLbsCheckoutForm_'+ self.opts.index);
				var remote_url = self.opts.folder + "index.php?controller=pjFrontEnd&action=pjActionCheckCaptcha";
				if(self.opts.session_id != '')
				{
					remote_url += "&session_id=" + self.opts.session_id;
				}
				// a required field holding only spaces counts as empty (jquery.validate 1.14 only checks the length)
				if (pjQ.$.validator && !pjQ.$.validator.methods.required.pjTrim) {
					var pjLbsReqOrig = pjQ.$.validator.methods.required;
					pjQ.$.validator.methods.required = function (value, element, param) {
						var t = (element.type || '').toLowerCase();
						if (typeof value === 'string' && element.nodeName.toLowerCase() !== 'select' && t !== 'checkbox' && t !== 'radio') {
							value = value.replace(/^[\s\u00A0\u200B\uFEFF]+|[\s\u00A0\u200B\uFEFF]+$/g, '');
						}
						return pjLbsReqOrig.call(this, value, element, param);
					};
					pjQ.$.validator.methods.required.pjTrim = true;
				}
				// passengers: digits only, at least 1 and not above the capacity of the chosen vehicle
				if (pjQ.$.validator && !pjQ.$.validator.methods.pjLbsPax) {
					pjQ.$.validator.addMethod('pjLbsPax', function (value, element) {
						var max = parseInt(pjQ.$(element).attr('data-max'), 10) || 0;
						if (!/^[0-9]{1,4}$/.test(value)) { return false; }
						var n = parseInt(value, 10);
						return n >= 1 && (max <= 0 || n <= max);
					});
				}
				$form.validate({
					rules: {
						"captcha": {
							remote: remote_url
						},
						"passengers": {
							pjLbsPax: true
						}
					},
					messages: {
						"passengers": {
							pjLbsPax: function (params, element) {
								var $el = pjQ.$(element), max = parseInt($el.attr('data-max'), 10) || 0, v = pjQ.$.trim($el.val());
								return (/^[0-9]{1,4}$/.test(v) && max > 0 && parseInt(v, 10) > max) ? $el.attr('data-msg-pax-max') : $el.attr('data-msg-pax-invalid');
							}
						}
					},
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						if(element.attr('name') == 'passengers')
						{
							var $fg = element.closest('.form-group');
							var $ul = $fg.find('.help-block ul').first();
							if ($ul.length == 0) {
								$ul = pjQ.$('<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>').appendTo($fg).find('ul');
							}
							error.appendTo($ul);
						}else if(element.attr('name') == 'booking_date' || element.attr('name') == 'booking_time' || element.attr('name') == 'c_flight_time')
						{
							error.appendTo(element.parent().next().find('ul'));
						}else if(element.attr('name') == 'terms'){
							error.appendTo(element.parent().parent().next().find('ul'));
						}else{
							error.appendTo(element.next().find('ul'));
						}
					},
		            highlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	if(element.attr('name') == 'booking_date' || element.attr('name') == 'booking_time' || element.attr('name') == 'c_flight_time')
						{
							element.parent().parent().removeClass('has-success').addClass('has-error');
						}else if(element.attr('name') == 'terms'){
							element.parent().parent().parent().removeClass('has-success').addClass('has-error');
						}else{
							element.parent().removeClass('has-success').addClass('has-error');
						}
		            },
		            unhighlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	if(element.attr('name') == 'booking_date' || element.attr('name') == 'booking_time' || element.attr('name') == 'c_flight_time')
						{
							element.parent().parent().removeClass('has-error').addClass('has-success');
						}else if(element.attr('name') == 'terms'){
							element.parent().parent().parent().removeClass('has-error').addClass('has-success');
						}else{
							element.parent().removeClass('has-error').addClass('has-success');
						}
		            },
					submitHandler: function (form) {
						var $form = pjQ.$(form);
						// a voucher code was typed but never applied: do not lose it silently
						var $vbox = $form.find('.pjLbs-voucher, .pjLbs11-vch').not('.pjLbs-voucher-applied, .pjLbs11-vch-applied').first();
						if ($vbox.length > 0 && pjQ.$.trim($vbox.find('.pjLbsVoucherCode').val()) !== '' && $form.find('input[name="voucher_code"]').length === 0) {
							self.voucherMessage($vbox, $vbox.attr('data-msg-unapplied'));
							return false;
						}
						self.disableButtons.call(self);
						pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionCheckout"].join(""), $form.serialize()).done(function (data) {
							if (data.status == "OK") {
								if (!hashBang("#!/loadPreview")) 
								{
									self.loadPreview.call(self);
								}
							}else{
								if(data.code == '120')
								{
									self.enableButtons.call(self);
									pjQ.$('html, body').animate({
								        scrollTop: self.$container.offset().top
								    }, 500);
									pjQ.$('#pjLbsEarlierModal').modal('show');
								} else if (data.code == '122' || data.code == '123') {
									// a required field holds only spaces / the passengers value is not valid for this vehicle
									self.enableButtons.call(self);
									var eo = {};
									eo[data.field] = data.text;
									if ($form.data('validator')) { $form.data('validator').showErrors(eo); }
								} else if (data.code == '121') {
									// the applied voucher is not valid any more: show why and refresh the prices
									self.enableButtons.call(self);
									$form.find('input[name="voucher_code"]').val('');
									self.calcPrices.call(self, null, data.text);
								}
							}
						}).fail(function () {
							self.hideLoader.call(self);
							self.enableButtons.call(self);
						});
						return false;
					}
				});
				
				var $form = pjQ.$('#pjCssLoginForm_'+ self.opts.index);
				$form.validate({
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						error.appendTo(element.next().find('ul'));
					},
		            highlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	element.parent().removeClass('has-success').addClass('has-error');
		            },
		            unhighlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	element.parent().removeClass('has-error').addClass('has-success');
		            },
					submitHandler: function (form) {
						self.disableButtons.call(self);
						var $form = pjQ.$(form);
						pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionCheckLogin"].join(""), $form.serialize()).done(function (data) {
							if(data.code == '200')
							{
								pjQ.$('#pjCssLoginModal').modal('hide');
								if (!hashBang("#!/loadCheckout")) 
								{
									self.loadCheckout.call(self);
								}
							}else{
								var $loginMessage = pjQ.$('#pjLoginMessage_'+ self.opts.index);
								$loginMessage.html(data.text);
								$loginMessage.parent().parent().show();
							}
						}).fail(function () {
							self.enableButtons.call(self);
						});
						return false;
					}
				});
				
				var $form = pjQ.$('#pjCssForgotForm_'+ self.opts.index);
				$form.validate({
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						if(element.attr('name') == 'terms')
						{
							error.appendTo(element.parent().next().find('ul'));
						}else{
							error.appendTo(element.next().find('ul'));
						}
					},
		            highlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	element.parent().removeClass('has-success').addClass('has-error');
		            },
		            unhighlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	element.parent().removeClass('has-error').addClass('has-success');
		            },
					submitHandler: function (form) {
						self.disableButtons.call(self);
						var $form = pjQ.$(form);
						pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionSendPassword"].join(""), $form.serialize()).done(function (data) {
							var $forgotMessage = pjQ.$('#pjForgotMessage_'+ self.opts.index);
							if(data.code == '200')
							{
								$forgotMessage.addClass('text-success');
							}else{
								$forgotMessage.addClass('text-danger');
							}
							$forgotMessage.html(data.text);
							$forgotMessage.parent().parent().show();
						}).fail(function () {
							self.enableButtons.call(self);
						});
						return false;
					}
				});
			}
		},
		loadPreview: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params.locale = this.opts.locale;
			params.index = this.opts.index;
			params.theme = this.opts.theme;
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionPreview"].join(""), params).done(function (data) {
				if (data.code != undefined && data.status == 'ERR') {
					if (!hashBang("#!/loadFleets")) 
					{
						self.loadFleets.call(self);
					}
				}else{
					self.$container.html(data);
					self.bindPreview.call(self);
					pjQ.$('html, body').animate({
				        scrollTop: self.$container.offset().top
				    }, 500);
				}
			}).fail(function () {
				
			});
		},
		bindPreview: function(){
			var self = this,
				index = this.opts.index;
		
			if (validate) 
			{
				var $form = pjQ.$('#pjLbsPreviewForm_'+ self.opts.index);
				$form.validate({
					submitHandler: function (form) {
						self.disableButtons.call(self);
						self.showLoader.call(self);
						var $form = pjQ.$(form);
						pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionSaveBooking"].join(""), $form.serialize()).done(function (data) {
							if (data.code == "200") {
								self.getPaymentForm.call(self, data);
							} else if (data.code == "119") {
								self.hideLoader.call(self);
								self.enableButtons.call(self);
							} else if (data.code == "123") {
								// the passengers value is not valid for this vehicle: back to the form
								self.hideLoader.call(self);
								self.enableButtons.call(self);
								if (!hashBang("#!/loadCheckout")) 
								{
									self.loadCheckout.call(self);
								}
							} else if (data.code == "121") {
								// the voucher is not valid any more: back to the form, which shows the reason
								self.hideLoader.call(self);
								self.enableButtons.call(self);
								if (!hashBang("#!/loadCheckout")) 
								{
									self.loadCheckout.call(self);
								}
							}
						}).fail(function () {
							self.enableButtons.call(self);
						});
						return false;
					}
				});
			}
		},
		getPaymentForm: function(obj){
			var self = this,
				index = this.opts.index;
			var	params = {};
			params.locale = self.opts.locale;
			params.index = self.opts.index;
			params.theme = self.opts.theme;
			params.booking_id =  obj.booking_id;
			params.payment_method = obj.payment;
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			// the page that holds the form: "Start over" on the payment pages brings the customer back to Step 1 of it
			params.back = window.location.href.split('#')[0];
			// one payment request per booking: a double click or a replayed event must not open a second payment session
			self.paymentStarted = self.paymentStarted || {};
			if (self.paymentStarted[obj.booking_id]) {
				return;
			}
			self.paymentStarted[obj.booking_id] = true;
			self.showLoader.call(self);
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionGetPaymentForm"].join(""), params).done(function (data) {
				self.hideLoader.call(self);
				self.$container.html(data);
				if (obj.payment == 'paypal' || obj.payment == 'authorize' || (obj.payment == 'stripe' && self.$container.find("a.lbsStripeRedirect").length)) {
					// the browser is about to leave for the payment page: keep the spinner until it does
					self.showLoader.call(self);
				}
				switch (obj.payment) {
					case 'paypal':
						self.$container.find("form[name='lbsPaypal']").trigger('submit');
						break;
					case 'authorize':
						self.$container.find("form[name='lbsAuthorize']").trigger('submit');
						break;
					case 'stripe':
						var $stripeLink = self.$container.find("a.lbsStripeRedirect");
						if ($stripeLink.length)
						{
							var stripeUrl = $stripeLink.attr('href');
							// this entry of the history becomes Step 1: coming back from the payment page never re-opens a finished payment step
							try { if (window.history && window.history.replaceState) { window.history.replaceState(null, '', window.location.href.split('#')[0] + '#!/loadFleets'); } } catch (e) {}
							try { window.top.location.href = stripeUrl; } catch (e) { window.location.href = stripeUrl; }
						}
						break;
					case 'creditcard':
					case 'bank':
					case 'cash':
						break;
				}
				pjQ.$('html, body').animate({
			        scrollTop: self.$container.offset().top
			    }, 500);
			}).fail(function () {
				self.paymentStarted[obj.booking_id] = false;
				self.hideLoader.call(self);
				log("Deferred is rejected");
			});
		}
	};
	
	window.LimoBooking = LimoBooking;	
})(window);