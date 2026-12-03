var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var 
			$frmCreateBooking = $('#frmCreateBooking'),
			$frmUpdateBooking = $('#frmUpdateBooking'),
			$frmBookingResend = $('#frmBookingResend'),
			$frmBookingCancel = $('#frmBookingCancel'),
			$dialogSelect = $("#dialogSelect"),
			datepicker = ($.fn.datepicker !== undefined),
			datagrid = ($.fn.datagrid !== undefined),
			spinner = ($.fn.spinner !== undefined),
			chosen = ($.fn.chosen !== undefined),
			tabs = ($.fn.tabs !== undefined),
			$tabs = $("#tabs"),
			tOpt = {
				select: function (event, ui) {
					$(":input[name='tab_id']").val(ui.panel.id);
				}
			};
	
		if ($tabs.length > 0 && tabs) {
			$tabs.tabs(tOpt);
		}
		$(".field-int").spinner({
			min: 0,
			stop: function( event, ui ) {
				if($(this).attr('name')=='passengers')
				{
					calcPrice();
				}				
			}
		});
		if (chosen) {
			$("#fleet_id").chosen();
			$("#reason_id").chosen();
			$("#c_country").chosen();
			$("#client_id").chosen();
		}
		if ($frmCreateBooking.length > 0 || $frmUpdateBooking.length > 0) 
		{
			if($('#pickup_address').length > 0)
			{
				var autocomplete_pickup = new google.maps.places.Autocomplete($('#pickup_address')[0], {
					types: ["geocode"]
				});
				var pickup_field = document.getElementById('pickup_address');
				google.maps.event.addDomListener(pickup_field, 'keydown', function(e) { 
				    if (e.keyCode == 13) { 
				        e.preventDefault(); 
				    }
				}); 
			}
			if($('#return_address').length > 0)
			{
				var autocomplete_return = new google.maps.places.Autocomplete($('#return_address')[0], {
					types: ["geocode"]
				});
				var return_field = document.getElementById('return_address');
				google.maps.event.addDomListener(return_field, 'keydown', function(e) { 
				    if (e.keyCode == 13) { 
				        e.preventDefault(); 
				    }
				});
			}
			
			if($('#client_id').length == 0)
			{
				$('.clientRequired').addClass('required');
			}
			$.validator.addMethod('positiveNumber', function (value) { 
				return Number(value) >= 0;
			}, myLabel.positive_number);
			
			$.validator.addMethod('maximumNumber', function (value, element) { 
				var data = parseInt($(element).attr('data-value'), 10);
				if(Number(value) > data)
				{
					return false;
				}else{
					return true;
				}
			}, myLabel.max_number);
			
			// a typed voucher code has to be applied (checked by the server) before the enquiry is saved
			$.validator.addMethod('voucherApplied', function (value, element) {
				return $.trim(value) === '' || $(element).attr('data-applied') == '1';
			}, myLabel.voucher_unapplied);
			
			$frmCreateBooking.validate({
				rules: {
					voucher_code: {
						voucherApplied: true
					},
					passengers: {
						positiveNumber: true,
						maximumNumber: true
					},
					luggage: {
						positiveNumber: true,
						maximumNumber: true
					}
				},
				errorPlacement: function (error, element) {
					if(element.attr('name') == 'voucher_code')
					{
						$('#voucherMsg').empty().append(error);
					}else if(element.attr('name') == 'booking_date' || element.attr('name') == 'passengers')
					{
						error.insertAfter(element.parent().parent());
					}else{
						error.insertAfter(element.parent());
					}
				},
				onkeyup: false,
				errorClass: "err",
				wrapper: "em",
				ignore: "",
				invalidHandler: function (event, validator) {
				    if (validator.numberOfInvalids()) {
				    	var index = $(validator.errorList[0].element, this).closest("div[id^='tabs-']").index();
				    	if ($tabs.length > 0 && tabs && index !== -1) {
				    		$tabs.tabs(tOpt).tabs("option", "active", index-1);
				    	}
				    };
				}
			});
			$frmUpdateBooking.validate({
				rules:{
					"return_date":{
						required: function(){
							if($('#has_return').is(':checked'))
							{
								return true;
							}else{
								return false;
							}
						}
					},
					uuid: {
						required: true,
						remote: "index.php?controller=pjAdminBookings&action=pjActionCheckID&id=" + $frmUpdateBooking.find("input[name='id']").val()
					},
					passengers: {
						positiveNumber: true,
						maximumNumber: true
					},
					luggage: {
						positiveNumber: true,
						maximumNumber: true
					}
				},
				messages:{
					uuid: {
						remote: myLabel.duplicated_id
					}
				},
				errorPlacement: function (error, element) {
					if(element.attr('name') == 'return_date' || element.attr('name') == 'passengers')
					{
						error.insertAfter(element.parent().parent());
					}else{
						error.insertAfter(element.parent());
					}
				},
				onkeyup: false,
				errorClass: "err",
				wrapper: "em",
				ignore: "",
				invalidHandler: function (event, validator) {
				    if (validator.numberOfInvalids()) {
				    	var index = $(validator.errorList[0].element, this).closest("div[id^='tabs-']").index();
				    	if ($tabs.length > 0 && tabs && index !== -1) {
				    		$tabs.tabs(tOpt).tabs("option", "active", index-1);
				    	}
				    };
				}
			});
		}
		if ($("#grid").length > 0 && datagrid) {
			var $grid = $("#grid").datagrid({
				buttons: [{type: "print", target: "_blank", url: "index.php?controller=pjAdminBookings&action=pjActionPrint&id={:id}"},
				          {type: "edit", url: "index.php?controller=pjAdminBookings&action=pjActionUpdate&id={:id}"},
				          {type: "delete", url: "index.php?controller=pjAdminBookings&action=pjActionDeleteBooking&id={:id}"}
						  ],
				columns: [
				          {text: myLabel.client, type: "text", sortable: false, width:140},
				          {text: myLabel.fleet, type: "text", sortable: false, width:130},
				          {text: myLabel.service, type: "text", sortable: false, width:110},
				          {text: myLabel.date_time, type: "text", sortable: false, width:80},
				          {text: myLabel.status, type: "select", sortable: true, editable: true, width: 100, options: [
				                                                                                     {label: myLabel.pending, value: "pending"}, 
				                                                                                     {label: myLabel.confirmed, value: "confirmed"},
				                                                                                     {label: myLabel.cancelled, value: "cancelled"}
				                                                                                     ], applyClass: "pj-status"}],
				dataUrl: "index.php?controller=pjAdminBookings&action=pjActionGetBooking" + pjGrid.queryString,
				dataType: "json",
				fields: ['client', 'fleet', 'service', 'date_time', 'status'],
				paginator: {
					actions: [
					   {text: myLabel.delete_selected, url: "index.php?controller=pjAdminBookings&action=pjActionDeleteBookingBulk", render: true, confirmation: myLabel.delete_confirmation},
					   {text: myLabel.exported, url: "index.php?controller=pjAdminBookings&action=pjActionExportBooking", render: false, ajax: false},
					   {text: myLabel.print, url: "javascript:void(0);", render: false}
					],
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminBookings&action=pjActionSaveBooking&id={:id}",
				select: {
					field: "id",
					name: "record[]"
				}
			});
		}
		
		$(document).on("focusin", ".datepick", function (e) {
			var $this = $(this);
			$this.datepicker({
				firstDay: $this.attr("rel"),
				dateFormat: $this.attr("rev"),
				onSelect: function (dateText, inst) {
					
				}
			});
		}).on("click", ".pj-form-field-icon-date", function (e) {
			var $dp = $(this).parent().siblings("input[type='text']");
			if ($dp.hasClass("hasDatepicker")) {
				$dp.datepicker("show");
			} else {
				if(!$dp.is('[disabled=disabled]'))
				{
					$dp.trigger("focusin").datepicker("show");
				}
			}
		}).on("focusin", ".datetimepick", function (e) {
			var minDateTime, maxDateTime,
				$this = $(this),
				custom = {},
				o = {
					firstDay: $this.attr("rel"),
					dateFormat: $this.attr("rev"),
					timeFormat: $this.attr("lang"),
					stepMinute: 5
			};
			$(this).datetimepicker(o);
		}).on("focusin", ".timepick", function (e) {
			var minDateTime, maxDateTime,
				$this = $(this),
				custom = {},
				o = {
					timeFormat: $this.attr("lang"),
					stepMinute: 5,
					timeOnly: true
				};
			$(this).datetimepicker(o);
		}).on("click", ".pj-button-detailed, .pj-button-detailed-arrow", function (e) {
			e.stopPropagation();
			$(".pj-form-filter-advanced").toggle();
		}).on("submit", ".frm-filter-advanced", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var obj = {},
				$this = $(this),
				arr = $this.serializeArray(),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			for (var i = 0, iCnt = arr.length; i < iCnt; i++) {
				obj[arr[i].name] = arr[i].value;
			}
			$.extend(cache, obj);
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminBookings&action=pjActionGetBooking", "created", "DESC", content.page, content.rowCount);
			return false;
		}).on("reset", ".frm-filter-advanced", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			$(".pj-button-detailed").trigger("click");
			if (chosen) {
				$("#pickup_id").val('').trigger("liszt:updated");
				$("#search_dropoff_id").val('').trigger("liszt:updated");
			}
			$('#date').val('');
			$('#email').val('');
			$('#name').val('');
			$('#phone').val('');
			var content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				status: "",
				q: "",
				date: "",
				dropoff_id: "",
				location_id: "",
				name: "",
				phone: "",
				email: ""
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminBookings&action=pjActionGetBooking", "created", "DESC", content.page, content.rowCount);
			return false;
		}).on("click", ".btn-all", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			$(this).addClass("pj-button-active").siblings(".pj-button").removeClass("pj-button-active");
			var content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				status: "",
				q: "",
				date: "",
				dropoff_id: "",
				location_id: "",
				name: "",
				phone: "",
				email: ""
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminBookings&action=pjActionGetBooking", "created", "DESC", content.page, content.rowCount);
			return false;
		}).on("click", ".btn-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache"),
				obj = {};
			$this.addClass("pj-button-active").siblings(".pj-button").removeClass("pj-button-active");
			obj.status = "";
			obj[$this.data("column")] = $this.data("value");
			$.extend(cache, obj);
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminBookings&action=pjActionGetBooking", "created", "DESC", content.page, content.rowCount);
			return false;
		}).on("submit", ".frm-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				q: $this.find("input[name='q']").val(),
				date: "",
				dropoff_id: "",
				location_id: "",
				name: "",
				phone: "",
				email: ""
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminBookings&action=pjActionGetBooking", "created", "DESC", content.page, content.rowCount);
			return false;
		}).on("change", "#payment_method", function (e) {
			switch ($("option:selected", this).val()) {
				case 'creditcard':
					$(".boxCC").show();
					break;
				default:
					$(".boxCC").hide();
			}
		}).on("change", "#fleet_id", function (e) {
			
			var passengers = parseInt($('#fleet_id').find(':selected').attr('data-passengers'), 10),
				curr_passengers = parseInt($('#passengers').val(),10);
			if(passengers > 0)
			{
				$('#tr_max_passengers').html("("+myLabel.maximum+" "+passengers+")");
				$( "#passengers" ).spinner( "option", "max", passengers);
				if(curr_passengers > passengers)
				{
					$( "#passengers" ).val("");
				}
				$( "#passengers" ).attr('data-value', passengers);
			}
			getServices($('#fleet_id').val());
		}).on("change", "#service_id", function (e) {
			getExtras();
		}).on("click", ".pjAvailExtra", function (e) {
			calcPrice();
		}).on("change", "#client_id", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			if($(this).val() != '')
			{
				$('#pjFdEditClient').css('display', 'block');
				var href = $('#pjFdEditClient').attr('data-href');
				href = href.replace("{ID}", $(this).val());
				$('#pjFdEditClient').attr('href', href);
				$('#pjSbNewClientWrapper').hide();
				$('#pjSbNewClientWrapper').find('.clientRequired').removeClass('required');
			}else{
				$('#pjFdEditClient').css('display', 'none');
				$('#pjSbNewClientWrapper').show();
				$('#pjSbNewClientWrapper').find('.clientRequired').addClass('required');
				$('#pjSbNewClientWrapper').find('input').val("");
				$('#pjSbNewClientWrapper').find('select').val("");
			}
		}).on("click", ".pjLbsRadio", function (e) {
			var is_single = $('input[name="is_single"]:checked').val();
			if(is_single == 'F')
			{
				$('.pjLbsDestinationBox').hide();
				$('#pjLbsOneWayTitle').hide();
				$('#pjLbsRoundTripTitle').show();
				$('#return_address').removeClass('required');
			}else{
				$('.pjLbsDestinationBox').show();
				$('#pjLbsOneWayTitle').show();
				$('#pjLbsRoundTripTitle').hide();
				$('#return_address').addClass('required');
			}
		});
		
		$("#grid").on("click", 'a.pj-paginator-action:last', function (e) {
			e.preventDefault();
			var booking_id = $('.pj-table-select-row:checked').map(function(e){
				 return $(this).val();
			}).get();
			if(booking_id != '' && booking_id != null)
			{
				window.open('index.php?controller=pjAdminBookings&action=pjActionPrint&record=' + booking_id,'_blank');
			}	
			return false;
		});
		
		function getServices(fleet_id)
		{
			$.get("index.php?controller=pjAdminBookings&action=pjActionGetServices&fleet_id=" + fleet_id).done(function (data) {
				$('#serviceBox').html(data);
				calcPrice();
			});	
		}
		function getExtras()
		{
			var $frm = null;
			if($frmCreateBooking.length > 0)
			{
				$frm = $frmCreateBooking;
			}
			if($frmUpdateBooking.length > 0)
			{
				$frm = $frmUpdateBooking;
			}
			$.post("index.php?controller=pjAdminBookings&action=pjActionGetExtras", $frm.serialize()).done(function (data) {
				$('#extraBox').html(data);
				calcPrice();
			});	
		}
		function voucherState(applied, data, text, isError)
		{
			var $code = $('#voucher_code'), $d = $('#discount');
			if (applied)
			{
				$code.val(data.code).attr('data-applied', '1').prop('readonly', true);
				$d.attr('data-vtype', data.type).attr('data-vvalue', data.value);
				$('#btnVoucherApply').hide();
				$('#btnVoucherRemove').show();
				$('#discountRow').show();
			} else {
				$code.attr('data-applied', '0').prop('readonly', false);
				$d.removeAttr('data-vtype').removeAttr('data-vvalue').val('0.00');
				$('#btnVoucherApply').show();
				$('#btnVoucherRemove').hide();
				$('#discountRow').hide();
			}
			// success messages go away by themselves after 3 seconds; errors stay until the code changes
			clearTimeout(window.pjVoucherMsgTimer);
			// one message at a time, under the input (the same container the validator uses)
			$('#voucherMsg').html(!text ? '' : (isError
				? '<em><label class="err">' + $('<div/>').text(text).html() + '</label></em>'
				: '<em><label class="err ok">' + $('<div/>').text(text).html() + '</label></em>'));
			if (text && !isError)
			{
				window.pjVoucherMsgTimer = setTimeout(function () {
					$('#voucherMsg').fadeOut(300, function () { $(this).empty().show(); });
				}, 3000);
			}
			calcPrice();
		}
		function checkVoucher(silent)
		{
			var bd = $.trim($('#booking_date').val()).split(' '),
				post = $frmCreateBooking.serializeArray();
			post.push({name: 'booking_date_only', value: bd.shift() || ''});
			post.push({name: 'booking_time_only', value: bd.join(' ')});
			$.post("index.php?controller=pjAdminBookings&action=pjActionCheckVoucher", post).done(function (res) {
				if (res && res.status == 'OK')
				{
					voucherState(true, res, res.text, false);
				} else {
					voucherState(false, null, res ? res.text : '', true);
					if (silent) { $('#voucher_code').val(''); }
				}
			});
		}
		if ($frmCreateBooking.length > 0)
		{
			$('#voucher_code').attr('data-applied', '0');
			$("#btnVoucherApply").on("click", function () {
				$('#voucher_code').val($.trim($('#voucher_code').val()));
				checkVoucher(false);
			});
			$("#btnVoucherRemove").on("click", function () {
				$('#voucher_code').val('');
				voucherState(false, null, myLabel.voucher_removed, false);
			});
			$("#voucher_code").on("input", function () {
				$('#voucherMsg').empty();
			});
			$("#voucher_code").on("keydown", function (e) {
				if (e.keyCode == 13) { e.preventDefault(); $("#btnVoucherApply").trigger('click'); }
			});
			// anything the voucher depends on changed: the server decides again
			$frmCreateBooking.on("change", "#fleet_id, #service_id, #booking_date, #passengers, .pjAvailExtra", function () {
				if ($('#voucher_code').attr('data-applied') == '1') { checkVoucher(true); }
			});
		}
		function calcPrice()
		{
			var sub_total = 0, 
				total = 0,
				tax = 0,
				deposit = 0;
			var passengers = $('#passengers').val() != "" ? parseInt($('#passengers').val(), 10) : 0,
				extras_total = 0, discount = 0, service_price = 0;
			if($('#service_id').val() != '')
			{
				service_price = parseFloat($('option:selected', $('#service_id')).attr('data-price'));
				sub_total += service_price;
				
				$(".pjAvailExtra").each(function() {
					if($(this).is(':checked'))
					{
						var ex_price = $(this).attr('data-per') == 'person' ? parseFloat($(this).attr('data-price')) * passengers : parseFloat($(this).attr('data-price'));
						sub_total += ex_price;
						extras_total += ex_price;
					}
				});
				
				// voucher on this enquiry: a percentage follows the new subtotal, a fixed amount stays; never more than the subtotal
				if ($('#discount').length > 0)
				{
					var vtype = $('#discount').attr('data-vtype'),
						vvalue = parseFloat($('#discount').attr('data-vvalue'));
					if (vtype !== undefined && !isNaN(vvalue))
					{
						discount = vtype == 'percent' ? sub_total * Math.min(100, vvalue) / 100 : vvalue;
					} else {
						discount = parseFloat($('#discount').val()) || 0;
					}
					discount = Math.round(Math.min(discount, sub_total) * 100) / 100;
					$('#discount').val(discount.toFixed(2));
				}
				tax = ((sub_total - discount) * parseFloat($('#tax').attr('data-tax'))) / 100;
				total = sub_total - discount + tax;
				deposit = (total * parseFloat($('#deposit').attr('data-deposit'))) / 100;
			}
			if(sub_total != 0)
			{
				$('#sub_total').val(sub_total.toFixed(2));
				$('#original_amount').val((sub_total - extras_total).toFixed(2));
				$('#extras_total').val(extras_total.toFixed(2));
				$('#extrasRow').toggle(extras_total > 0);
				$('#sub_after').val((sub_total - discount).toFixed(2));
				$('#afterRow').toggle(discount > 0);
				$('#tax').val(tax.toFixed(2));
	    		$('#total').val(total.toFixed(2));
	    		$('#deposit').val(deposit.toFixed(2));
			}else{
				$('#sub_total').val("");
				$('#original_amount, #extras_total, #sub_after').val("");
				$('#extrasRow, #afterRow').hide();
				$('#tax').val("");
				$('#total').val("");
				$('#deposit').val("");
			}
		}
		
		if($frmBookingResend.length > 0 || $frmBookingCancel.length > 0)
		{
			attachTinyMce.call(null);
		}
		
		function attachTinyMce(options) {
			if (window.tinymce !== undefined) {
				tinymce.EditorManager.editors = [];
				var defaults = {
					selector: "textarea.mceEditor",
					theme: "modern",
					width: 550,
					height: 330,
					plugins: [
				         "advlist autolink link image lists charmap print preview hr anchor pagebreak",
				         "searchreplace visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
				         "save table contextmenu directionality emoticons template paste textcolor"
				    ],
				    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons"
				};
				
				var settings = $.extend({}, defaults, options);
				
				tinymce.init(settings);
			}
		}
		
	});
})(jQuery_1_8_2);