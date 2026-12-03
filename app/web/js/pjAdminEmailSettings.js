var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var $frm = $("#frmEmailSettings"),
			$chip = $("#esChip"),
			busy = false;
		
		if ($frm.length === 0) {
			return;
		}
		
		function isSmtp() {
			return $("#o_send_email").val() === 'smtp';
		}
		
		function show($box, ok, text, detail) {
			$box.removeClass('es-ok es-err').addClass(ok ? 'es-ok' : 'es-err').empty().append($('<span/>').text(text || ''));
			if (detail) {
				$box.append($('<span class="es-detail"/>').text(detail));
			}
		}
		
		function clearResults() {
			$("#esConnRes, #esMailRes").removeClass('es-ok es-err').empty();
		}
		
		function setChip(state) {
			$chip.removeClass('ok err').addClass(state === 'none' ? '' : state).text($chip.data(state));
		}
		
		function post(action, $box, pending, $btn, onDone) {
			if (busy) {
				return;
			}
			busy = true;
			$btn.prop('disabled', true);
			show($box, true, pending);
			$.post('index.php?controller=pjAdminOptions&action=' + action, $frm.find(':input').not('[name="email_settings_update"]').serialize()).done(function (res) {
				if (res && res.text) {
					var ok = res.status === 'OK';
					show($box, ok, res.text, res.message);
					if (onDone) {
						onDone(ok);
					}
				} else {
					show($box, false, myLabel.es_ajax_error);
				}
			}).fail(function () {
				show($box, false, myLabel.es_ajax_error);
			}).always(function () {
				busy = false;
				$btn.prop('disabled', false);
			});
		}
		
		function validateSmtp() {
			$frm.find('.smtpRequired').each(function () {
				$(this).toggleClass('required', isSmtp());
			});
			return $frm.valid();
		}
		
		$frm.validate({
			onkeyup: false,
			ignore: ":hidden",
			errorElement: 'label',
			errorClass: 'err'
		});
		
		$(".es-seg").on("click", "button", function () {
			var $b = $(this), $g = $b.closest('.es-seg');
			$g.find('button').removeClass('on');
			$b.addClass('on');
			$("#" + $g.data('target')).val($b.data('v'));
			if ($g.attr('id') === 'esMethod') {
				if (isSmtp()) {
					$(".boxSmtp").show();
				} else {
					$(".boxSmtp").hide();
				}
				clearResults();
			}
			if ($g.attr('id') === 'esEnc') {
				var ports = {none: '25', tls: '587', ssl: '465'},
					$port = $("#o_smtp_port"),
					cur = $.trim($port.val());
				if (cur === '' || cur === ports.none || cur === ports.tls || cur === ports.ssl) {
					$port.val(ports[$b.data('v')]);
				}
				$("#esPortHint").text($("#esPortHint").data($b.data('v')));
				setChip('none');
			}
		});
		
		$frm.on("input change", "#o_smtp_host, #o_smtp_port, #o_smtp_user, #o_smtp_pass", function () {
			setChip('none');
		});
		
		$frm.on("submit", function (e) {
			if (!validateSmtp()) {
				e.preventDefault();
				return false;
			}
		});
		
		$(".esTogglePass").on("click", function (e) {
			e.preventDefault();
			var $pw = $("#o_smtp_pass"), show = $pw.attr('type') === 'password';
			$pw.attr('type', show ? 'text' : 'password');
			$(this).text($(this).data(show ? 'hide' : 'show'));
		});
		
		$(".btnEsTestConn").on("click", function () {
			if (!validateSmtp()) {
				return;
			}
			post('pjActionAjaxSmtp', $("#esConnRes"), myLabel.es_testing, $(this), function (ok) {
				setChip(ok ? 'ok' : 'err');
			});
		});
		
		$(".btnEsSend").on("click", function () {
			var $box = $("#esMailRes");
			if ($.trim($("#es_test_email").val()) === '') {
				show($box, false, myLabel.es_recipient_empty);
				return;
			}
			if (isSmtp() && !validateSmtp()) {
				return;
			}
			post('pjActionAjaxSend', $box, myLabel.es_sending, $(this));
		});
		
		$("#es_test_email").on("keydown", function (e) {
			if (e.which === 13) {
				e.preventDefault();
				$(".btnEsSend").trigger("click");
			}
		});
		
		if ($frm.data('saved') === 1 || $frm.data('saved') === '1') {
			$("#es_saved").show();
			setTimeout(function () {
				$("#es_saved").fadeOut(400);
			}, 3000);
		}
	});
})(jQuery_1_8_2);
