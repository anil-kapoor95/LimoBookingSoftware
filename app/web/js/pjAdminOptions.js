var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var tabs = ($.fn.tabs !== undefined),
			$tabs = $("#tabs"),
			tOpt = {
				activate: function (event, ui) {
					$(":input[name='tab_id']").val(ui.newPanel.attr('id'));
				}
			};
		
		if ($tabs.length > 0 && tabs) {
			$tabs.tabs(tOpt);
		}
		$(".field-int").spinner({
			min: 0
		});
		
				
		$("#content").on("focusin", ".textarea_install", function (e) {
			$(this).select();
		}).on("change", "select[name='value-enum-o_send_email']", function (e) {
			switch ($("option:selected", this).val()) {
			case 'mail|smtp::mail':
				$(".boxSmtp").hide();
				break;
			case 'mail|smtp::smtp':
				$(".boxSmtp").show();
				break;
			}
		}).on("change", "select[name='value-enum-o_allow_paypal']", function (e) {
			switch ($("option:selected", this).val()) {
			case 'Yes|No::No':
				$(".boxPaypal").hide();
				break;
			case 'Yes|No::Yes':
				$(".boxPaypal").show();
				break;
			}
		}).on("change", "select[name='value-enum-o_allow_stripe']", function (e) {
			switch ($("option:selected", this).val()) {
			case 'Yes|No::No':
				$(".boxStripe").hide();
				break;
			case 'Yes|No::Yes':
				$(".boxStripe").show();
				break;
			}
		}).on("change", "select[name='value-enum-o_allow_authorize']", function (e) {
			switch ($("option:selected", this).val()) {
			case 'Yes|No::No':
				$(".boxAuthorize").hide();
				break;
			case 'Yes|No::Yes':
				$(".boxAuthorize").show();
				break;
			}
		}).on("change", "select[name='value-enum-o_allow_bank']", function (e) {
			switch ($("option:selected", this).val()) {
			case 'Yes|No::No':
				$(".boxBankAccount").hide();
				break;
			case 'Yes|No::Yes':
				$(".boxBankAccount").show();
				break;
			}
		}).on("click", ".pj-use-theme", function (e) {
			var theme = $(this).attr('data-theme'),
				href = $('#pj_preview_install').attr('href');
			$('.pj-loader').css('display', 'block');
			$.ajax({
				type: "GET",
				async: false,
				url: 'index.php?controller=pjAdminOptions&action=pjActionUpdateTheme&theme=' + theme,
				success: function (data) {
					$('.theme-holder').html(data);
					$('#t11DesignFieldset').toggle($('#theme_image_11').hasClass('active'));
					$('.pj-loader').css('display', 'none');
				}
			});
		}).on("change", "#client_email_notify", function (e) {
			var value = $(this).val();
			$('.boxClient').hide();
			$('.boxClient' + value).show();
		}).on("change", "#client_sms_notify", function (e) {
			var value = $(this).val();
			$('.boxClientSms').hide();
			$('.boxClientSms' + value).show();
		}).on("change", "#admin_email_notify", function (e) {
			var value = $(this).val();
			$('.boxAdmin').hide();
			$('.boxAdmin' + value).show();
		}).on("change", "#admin_sms_notify", function (e) {
			var value = $(this).val();
			$('.boxAdminSms').hide();
			$('.boxAdminSms' + value).show();
		});
		if ($('#frmNotification').length > 0) 
		{
			var value = $('#client_email_notify').val();
			$('.boxClient' + value).show();
			
			var value = $('#client_sms_notify').val();
			$('.boxClientSms' + value).show();
			
			var value = $('#admin_email_notify').val();
			$('.boxAdmin' + value).show();
			
			var value = $('#admin_sms_notify').val();
			$('.boxAdminSms' + value).show();
			
			tinymce.init({
			    selector: "textarea.mceEditor",
			    theme: "modern",
			    width: 500,
			    plugins: [
			         "advlist autolink link image lists charmap print preview hr anchor pagebreak",
			         "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
			         "save table contextmenu directionality emoticons template paste textcolor"
			   ],
			   toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons"
			 });
		}

		/* Theme 11: "Customize design" panel */
		if ($("#t11Admin").length) {
			var $t11 = $("#t11Admin"),
				t11Presets = $t11.data("presets"),
				t11Shapes = $t11.data("shapes"),
				t11Imgs = $t11.data("imgs"),
				t11Fits = $t11.data("fits"),
				t11Fonts = $t11.data("fonts"),
				t11Vars = $t11.data("vars"),
				t11Pal = $t11.find(".t11-pal-btn.on").data("pal") || "custom",
				$t11Live = $("#t11Live");
			function t11Refresh() {
				$t11.find("[data-c]").each(function () {
					var $i = $(this), key = $i.data("c");
					$i.closest(".t11-color").find("code").text($i.val().toUpperCase());
					if (t11Vars[key]) { $t11Live[0].style.setProperty(t11Vars[key], $i.val()); }
				});
				var shape = t11Shapes[$t11.find('input[name="t11_shape"]:checked').val()] || t11Shapes.soft,
					font = $t11.find('input[name="t11_font"]:checked').val();
				$t11Live[0].style.setProperty("--r", shape[0]);
				$t11Live[0].style.setProperty("--ri", shape[1]);
				$t11Live[0].style.setProperty("--rb", shape[2]);
				$t11Live[0].style.setProperty("--rimg", t11Imgs[$t11.find('input[name="t11_img"]:checked').val()] || "0px");
				var fit = t11Fits[$t11.find('input[name="t11_fit"]:checked').val()] || t11Fits.contain;
				$t11Live[0].style.setProperty("--fit", fit[0]);
				$t11Live[0].style.setProperty("--fitw", fit[1] == "auto" ? "auto" : "96px");
				$t11Live[0].style.setProperty("--fith", fit[2] == "auto" ? "auto" : "56px");
				$t11Live[0].style.setProperty("--bw", $t11.find('input[name="t11_bw"]:checked').val());
				$t11Live[0].style.setProperty("--font", t11Fonts[font] || "Poppins");
				$t11.find(".t11-font, .t11-seg label").each(function () {
					$(this).toggleClass("on", $(this).find("input").prop("checked"));
				});
			}
			t11Refresh();
			$t11.on("click", ".t11-pal-btn", function () {
				var key = $(this).data("pal"), p = t11Presets[key];
				if (!p) { return; }
				t11Pal = key;
				$t11.find(".t11-pal-btn").removeClass("on");
				$(this).addClass("on");
				$t11.find("[data-c]").each(function () { $(this).val(p[$(this).data("c")].toLowerCase()); });
				t11Refresh();
			}).on("input change", "[data-c]", function () {
				t11Pal = "custom";
				$t11.find(".t11-pal-btn").removeClass("on");
				t11Refresh();
			}).on("change", 'input[name="t11_font"], input[name="t11_shape"], input[name="t11_img"], input[name="t11_fit"], input[name="t11_bw"]', t11Refresh)
			.on("click", "#t11Reset", function () {
				$t11.find('.t11-pal-btn[data-pal="royal"]').trigger("click");
				$t11.find('input[name="t11_font"][value="poppins"]').prop("checked", true);
				$t11.find('input[name="t11_shape"][value="soft"]').prop("checked", true);
				$t11.find('input[name="t11_img"][value="square"]').prop("checked", true);
				$t11.find('input[name="t11_fit"][value="contain"]').prop("checked", true);
				$t11.find('input[name="t11_bw"][value="1px"]').prop("checked", true);
				t11Refresh();
			}).on("click", "#t11Save", function () {
				var design = {palette: t11Pal, colors: {}, font: $t11.find('input[name="t11_font"]:checked').val(), shape: $t11.find('input[name="t11_shape"]:checked').val(), img: $t11.find('input[name="t11_img"]:checked').val(), fit: $t11.find('input[name="t11_fit"]:checked').val(), bw: $t11.find('input[name="t11_bw"]:checked').val()};
				$t11.find("[data-c]").each(function () { design.colors[$(this).data("c")] = $(this).val(); });
				$.post("index.php?controller=pjAdminOptions&action=pjActionSaveDesign", {design: design}).done(function (res) {
					if (res && res.status === "OK") {
						$("#t11Msg").stop(true, true).fadeIn(150).delay(2200).fadeOut(300);
					}
				});
			});
		}
	});
})(jQuery_1_8_2);