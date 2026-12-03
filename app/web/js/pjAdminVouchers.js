var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var $frmCreate = $("#frmCreateVoucher"),
			$frmUpdate = $("#frmUpdateVoucher"),
			$frm = $frmCreate.length > 0 ? $frmCreate : $frmUpdate,
			validate = ($.fn.validate !== undefined),
						datagrid = ($.fn.datagrid !== undefined);
		
		if ($frm.length > 0) {
			// toggles, chips and the switch drive the real (hidden) form controls
			function syncSelect($sel, val) {
				$sel.val(val).trigger("change");
			}
			$(".vch-seg").on("click", "button", function () {
				var $b = $(this);
				$b.addClass("on").siblings().removeClass("on");
				syncSelect($("#" + $b.closest(".vch-seg").data("target")), $b.data("v"));
			});
			$("#vchDays").on("click", ".vch-chip", function () {
				var $b = $(this);
				$b.addClass("on").siblings().removeClass("on");
				syncSelect($("#every"), $b.data("v"));
			});
			$("#vchFleets").on("click", ".vch-chip", function () {
				var $b = $(this), $all = $("#vchFleets .vch-chip-all");
				if ($b.is($all)) {
					$("#vchFleets .vch-chip").removeClass("on");
					$all.addClass("on");
					$("#fleet_id option").prop("selected", false);
				} else {
					$b.toggleClass("on");
					$("#fleet_id option[value='" + $b.data("id") + "']").prop("selected", $b.hasClass("on"));
					$all.toggleClass("on", $("#vchFleets .vch-chip.on").not($all).length === 0);
				}
				updateTicket();
			});
			$("#vchSwitch").on("click", function () {
				var off = !$(this).hasClass("off");
				$(this).toggleClass("off", off);
				syncSelect($("#status"), off ? "F" : "T");
			});
			
			// live voucher ticket
			function fmtDate(d) {
				if (!d) { return "\u2014"; }
				var p = d.split("-");
				if (p.length !== 3) { return d; }
				return new Date(p[0], p[1] - 1, p[2]).toLocaleDateString(undefined, {day: "numeric", month: "short", year: "numeric"});
			}
			function updateTicket() {
				var valid = $("#valid").val(), type = $("#type").val(), disc = $.trim($("#discount").val()) || "0", big, dates;
				big = type === "percent" ? disc + "%" : myLabel.moneyTpl.replace("__N__", disc);
				$("#tkBig").text(myLabel.off.replace("%s", big));
				$("#tkCode").text($.trim($("#code").val()).toUpperCase() || "\u2014");
				var fleets = $("#vchFleets .vch-chip.on").not(".vch-chip-all").map(function () { return $.trim($(this).text()); }).get();
				$("#tkFleet").text(fleets.length ? fleets.join(", ") : myLabel.allFleets);
				if (valid === "fixed") {
					dates = fmtDate($("#date_from").val());
				} else if (valid === "period") {
					dates = myLabel.rangeTo.replace("%s", fmtDate($("#date_from").val())).replace("%s", fmtDate($("#date_to").val()));
				} else {
					dates = myLabel.every + " " + $.trim($("#vchDays .vch-chip.on").text());
				}
				$("#tkDate").text(dates);
				$("#tkTime").text(myLabel.rangeTo.replace("%s", $("#time_from").val() || "\u2014").replace("%s", $("#time_to").val() || "\u2014"));
				var on = $("#status").val() === "T";
				$("#tkStatus").text(on ? myLabel.statusT : myLabel.statusF).toggleClass("off", !on);
				$("#vchStatusText").text(on ? myLabel.statusT : myLabel.statusF);
			}
			$("#code, #discount, #date_from, #date_to, #time_from, #time_to").on("input change", updateTicket);
			$("#type, #valid, #every, #status").on("change", updateTicket);
			
			// show only the date / weekday fields that belong to the chosen validity
			function toggleValid() {
				var valid = $("#valid").val();
				$(".vch-row").hide();
				$(".vch-" + valid).show();
				$("#date_from").prop("required", valid !== "recurring");
				$("#date_to").prop("required", valid === "period");
			}
			$("#valid").on("change", toggleValid);
			toggleValid();
			
			// percentage cannot be above 100
			function setDiscountMax() {
				if ($("#type").val() === "percent") {
					$("#discount").attr("max", 100);
					$("#vchSuffix").text("%");
				} else {
					$("#discount").removeAttr("max");
					$("#vchSuffix").text($.trim(myLabel.moneyTpl.replace("__N__", "")));
				}
			}
			$("#type").on("change", setDiscountMax);
			setDiscountMax();
			updateTicket();
			
			$("#code").on("input blur", function () {
				this.value = this.value.toUpperCase().replace(/\s+/g, "");
			});
			$("#btnGenerateCode").on("click", function () {
				var chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789", code = "";
				for (var i = 0; i < 8; i++) {
					code += chars.charAt(Math.floor(Math.random() * chars.length));
				}
				$("#code").val(code).trigger("blur").valid && $("#code").valid();
			});
			
			if (validate) {
				$.validator.addMethod("vchRange", function (value, element) {
					var valid = $("#valid").val(), df = $("#date_from").val(), dt = $("#date_to").val(), tf = $("#time_from").val(), tt = $("#time_to").val();
					if (!tf || !tt) { return true; }
					if (valid === "period") {
						if (!df || !dt) { return true; }
						return (dt + " " + tt) > (df + " " + tf);
					}
					return tt >= tf;
				});
				$.validator.addMethod("vchMax", function (value, element) {
					if ($("#type").val() !== "percent") { return true; }
					return parseFloat(String(value).replace(",", ".")) <= 100;
				});
				$frm.validate({
					rules: {
						code: {
							required: true,
							remote: "index.php?controller=pjAdminVouchers&action=pjActionCheckCode" + ($frmUpdate.length > 0 ? "&id=" + $frmUpdate.find("input[name='id']").val() : "")
						},
						discount: {
							required: true,
							number: true,
							min: 0.01,
							vchMax: true
						},
						time_to: {
							vchRange: true
						},
						date_to: {
							vchRange: true
						}
					},
					messages: {
						discount: {
							vchMax: $("#discount").attr("data-msg-max")
						},
						time_to: {
							vchRange: $("#time_to").attr("data-msg-range")
						},
						date_to: {
							vchRange: $("#date_to").attr("data-msg-range")
						}
					},
					errorPlacement: function (error, element) {
						error.insertAfter(element.closest(".vch-field"));
					},
					onkeyup: false,
					errorClass: "err",
					wrapper: "em",
					ignore: ":hidden:not(select[multiple])"
				});
			}
		}
		
		if ($("#grid").length > 0 && datagrid) {
			var $grid = $("#grid").datagrid({
				buttons: [{type: "edit", url: "index.php?controller=pjAdminVouchers&action=pjActionUpdate&id={:id}"},
				          {type: "delete", url: "index.php?controller=pjAdminVouchers&action=pjActionDeleteVoucher&id={:id}"}
				          ],
				columns: [{text: myLabel.code, type: "text", sortable: true, editable: false, width: 130},
				          {text: myLabel.discount, type: "text", sortable: true, editable: false, width: 100},
				          {text: myLabel.valid, type: "text", sortable: true, editable: false, width: 230},
				          {text: myLabel.fleets, type: "text", sortable: false, editable: false, width: 190},
				          {text: myLabel.used, type: "text", sortable: true, editable: false, width: 60},
				          {text: myLabel.status, type: "select", sortable: true, width: 100, editable: true, editableWidth: 90, options: [
				                                                                                     {label: myLabel.active, value: "T"},
				                                                                                     {label: myLabel.inactive, value: "F"}
				                                                                                     ], applyClass: "pj-status"}],
				dataUrl: "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher",
				dataType: "json",
				fields: ['code', 'discount', 'valid', 'fleets', 'used', 'status'],
				paginator: {
					actions: [
					   {text: myLabel.delete_selected, url: "index.php?controller=pjAdminVouchers&action=pjActionDeleteVoucherBulk", render: true, confirmation: myLabel.delete_confirmation},
					   {text: myLabel.revert_status, url: "index.php?controller=pjAdminVouchers&action=pjActionStatusVoucher", render: true}
					],
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminVouchers&action=pjActionSaveVoucher&id={:id}",
				select: {
					field: "id",
					name: "record[]"
				}
			});
		}
		
		$(document).on("click", ".btn-all", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			$(this).addClass("pj-button-active").siblings(".pj-button").removeClass("pj-button-active");
			var content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				status: "",
				q: ""
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher", "code", "ASC", content.page, content.rowCount);
			return false;
		}).on("click", ".btn-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$this.addClass("pj-button-active").siblings(".pj-button").removeClass("pj-button-active");
			cache.status = $this.data("value");
			cache.q = "";
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher", "code", "ASC", content.page, content.rowCount);
			return false;
		}).on("submit", ".frm-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				q: $this.find("input[name='q']").val()
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher", "code", "ASC", content.page, content.rowCount);
			return false;
		});
	});
})(jQuery_1_8_2);
