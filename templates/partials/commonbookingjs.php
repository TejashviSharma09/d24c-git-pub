<script src="<?php echo $GLOBALS['jsurl']; ?>moment.min.js" as="script" ></script>
<script>
		var map,
	    pickUpMap,
	    dropOffMap,
	    geocoder,
	    directionsRequest,
	    directionsDisplay,
	    mapDrawingManager,
	    pickUpDrawingManager,
	    dropOffDrawingManager,
	    acceptanceRegionSelectedShape,
	    pickUpSelectedShape,
	    dropOffSelectedShape,
	    originInputSelector,
	    destinationInputSelector,
	    mapGeometry,
	    originalPolygon,
	    puOriginalPolygon,
	    doOriginalPolygon,
	    onPpcEditPage,
	    mapNewShape,
	    pickUpNewShape,
	    dropOffNewShape,
	    originMarker,
	    destinationMarker,
	    canDragOriginMarker,
	    canDragDestinationMarker,
	    startingPosition = { lat: 53.794314, lng: -1.545982 },
	    startingAutocomplete,
	    destinationAutocomplete;
	// function initMap() {
	function originalInitMap() {
	    var polygonOptions = { fillColor: "#ffff00", fillOpacity: 0.5, strokeWeight: 5, clickable: true, editable: true, zIndex: 1 };
	    google.maps.Polygon.prototype.getBounds = function () {
	        var bounds = new google.maps.LatLngBounds();
	        var paths = this.getPaths();
	        var path;
	        for (var i = 0; i < paths.getLength(); i++) {
	            path = paths.getAt(i);
	            for (var j = 0; j < path.getLength(); j++) {
	                bounds.extend(path.getAt(j));
	            }
	        }
	        return bounds;
	    };
	    canDragOriginMarker = jQuery("#HalioStartingAddress").length > 0;
	    canDragDestinationMarker = jQuery("#HalioDestinationAddress").length > 0;
	    if (jQuery("#map").length > 0) {
	        if (jQuery("#HalioUnitSystem").val() == "miles") {
	            var unitSystem = google.maps.UnitSystem.IMPERIAL;
	        } else {
	            var unitSystem = google.maps.UnitSystem.METRIC;
	        }
	        if (jQuery("#HalioStartingAddress").length > 0) {
	            originInputSelector = "#HalioStartingAddress";
	        } else {
	            originInputSelector = "#HalioStartingAddressSelect";
	        }
	        if (jQuery("#HalioDestinationAddress").length > 0) {
	            destinationInputSelector = "#HalioDestinationAddress";
	        } else {
	            destinationInputSelector = "#HalioDestinationAddressSelect";
	        }
	        directionsRequest = { travelMode: google.maps.TravelMode.DRIVING, unitSystem: unitSystem };
	        geocoder = new google.maps.Geocoder();
	        map = new google.maps.Map(document.getElementById("map"), { center: startingPosition, zoom: 5 });
	        var startingCountry = jQuery("#HalioMapStartingCountry").val();
	        geocoder.geocode({ address: startingCountry }, function (results, status) {
	            if (status == google.maps.GeocoderStatus.OK) {
	                map.setCenter(results[0].geometry.location);
	                map.fitBounds(results[0].geometry.viewport);
	            }
	        });
	        directionsDisplay = new google.maps.DirectionsRenderer({ map: map, suppressMarkers: true, preserveViewport: true });
	        var autocompleteOptions = {};
	        if (jQuery("#HalioAutocompleteRestriction").length > 0) {
	            autocompleteOptions["componentRestrictions"] = { country: jQuery("#HalioAutocompleteRestriction").val() };
	        }
	        if (jQuery("#HalioStartingAddress").length > 0) {
	            startingAutocomplete = new google.maps.places.Autocomplete(document.getElementById("HalioStartingAddress"), autocompleteOptions);
	            google.maps.event.addListener(startingAutocomplete, "place_changed", function () {
	                jQuery("#HalioStartingAddress").parents('.form-group').removeClass("has-error");
	                var startingGooglePlace = startingAutocomplete.getPlace();
	                if (startingGooglePlace.hasOwnProperty("place_id") && startingGooglePlace.place_id.length > 0) {
	                    var startingGeocodeOptions = { placeId: startingGooglePlace.place_id };
	                } else {
	                    var startingGeocodeOptions = { address: jQuery(originInputSelector).val() };
	                }
	                geocoder.geocode(startingGeocodeOptions, function (results, status) {
	                    if (status == google.maps.GeocoderStatus.OK) {
	                        var latLng = { lat: results[0].geometry.location.lat(), lng: results[0].geometry.location.lng() };
	                        jQuery("#HalioStartingLat").val(latLng.lat);
	                        jQuery("#HalioStartingLong").val(latLng.lng);
	                        if (originMarker) {
	                            originMarker.setMap(null);
	                        }
	                        originMarker = new google.maps.Marker({ position: latLng, map: map, title: results[0].formatted_address, draggable: canDragOriginMarker, animation: google.maps.Animation.DROP });

	                        if (jQuery("#HalioDestinationLat").val().length > 0 && jQuery("#HalioDestinationLong").val().length > 0) {
	                            setDirectionsOnMap(false);
	                        }
	                    }
	                });
	            });
	            google.maps.event.addDomListener(document.getElementById("HalioStartingAddress"), "keydown", function (e) {
	                if (e.keyCode == 13) {
	                    e.preventDefault();
	                    jQuery("#HalioDestinationAddress").focus();
	                }
	            });
	        } 
	        if (jQuery("#HalioDestinationAddress").length > 0) {
	            destinationAutocomplete = new google.maps.places.Autocomplete(document.getElementById("HalioDestinationAddress"), autocompleteOptions);
	            google.maps.event.addListener(destinationAutocomplete, "place_changed", function () {
	                jQuery("#HalioDestinationAddress").parents('.form-group').removeClass("has-error");
	                var destinationGooglePlace = destinationAutocomplete.getPlace();
	                if (destinationGooglePlace.hasOwnProperty("place_id") && destinationGooglePlace.place_id.length > 0) {
	                    var destinationGeocodeOptions = { placeId: destinationGooglePlace.place_id };
	                } else {
	                    var destinationGeocodeOptions = { address: jQuery(destinationInputSelector).val() };
	                }
	                geocoder.geocode(destinationGeocodeOptions, function (results, status) {
	                    if (status == google.maps.GeocoderStatus.OK) {
	                        var latLng = { lat: results[0].geometry.location.lat(), lng: results[0].geometry.location.lng() };
	                        jQuery("#HalioDestinationLat").val(latLng.lat);
	                        jQuery("#HalioDestinationLong").val(latLng.lng);
	                        if (destinationMarker) {
	                            destinationMarker.setMap(null);
	                        }
	                        destinationMarker = new google.maps.Marker({ position: latLng, map: map, title: results[0].formatted_address, draggable: canDragDestinationMarker, animation: google.maps.Animation.DROP });
	                        
	                        if (jQuery("#HalioStartingLat").val().length > 0 && jQuery("#HalioStartingLong").val().length > 0) {
	                            setDirectionsOnMap(false);
	                        }
	                    } else {
	                        console.log("Geocode was not successful for the following reason: " + status);
	                    }
	                });
	            });
	            google.maps.event.addDomListener(document.getElementById("HalioDestinationAddress"), "keydown", function (e) {
	                if (e.keyCode == 13) {
	                    e.preventDefault();
	                }
	            });
	        }
	    }
	}
	function acceptanceRegionClearSelection() {
	    if (acceptanceRegionSelectedShape) {
	        acceptanceRegionSelectedShape.setEditable(false);
	        acceptanceRegionSelectedShape = null;
	    }
	}
	function pickUpClearSelection() {
	    if (pickUpSelectedShape) {
	        pickUpSelectedShape.setEditable(false);
	        pickUpSelectedShape = null;
	    }
	}
	function dropOffClearSelection() {
	    if (dropOffSelectedShape) {
	        dropOffSelectedShape.setEditable(false);
	        dropOffSelectedShape = null;
	    }
	}
	function acceptanceRegionSetSelection(shape) {
	    acceptanceRegionClearSelection();
	    acceptanceRegionSelectedShape = shape;
	    shape.setEditable(true);
	}
	function pickUpSetSelection(shape) {
	    pickUpClearSelection();
	    pickUpSelectedShape = shape;
	    shape.setEditable(true);
	}
	function dropOffSetSelection(shape) {
	    dropOffClearSelection();
	    dropOffSelectedShape = shape;
	    shape.setEditable(true);
	}
	function acceptanceRegionDeleteSelectedShape() {
	    if (acceptanceRegionSelectedShape) {
	        acceptanceRegionSelectedShape.setMap(null);
	    }
	    jQuery(".halio__setting--acceptance-region").val("");
	}
	function pickUpDeleteSelectedShape() {
	    if (pickUpSelectedShape) {
	        pickUpSelectedShape.setMap(null);
	    }
	    jQuery(".halio__ppc--pick-up-coordinates").val("");
	}
	function dropOffDeleteSelectedShape() {
	    if (dropOffSelectedShape) {
	        dropOffSelectedShape.setMap(null);
	    }
	    jQuery(".halio__ppc--drop-off-coordinates").val("");
	}
	function addCoordsToInput(e, identifier) {
	    var coords = "";
	    for (var i = 0; i < e.getPath().getLength(); i++) {
	        coords += e.getPath().getAt(i).toUrlValue(8) + "|";
	    }
	    coords = coords.slice(0, -1);
	    jQuery(identifier).val(coords);
	}
	function triggerDrawingMapResize(map, polygon, selector) {
	    google.maps.event.trigger(map, "resize");
	    if (jQuery(selector).val().length > 0) {
	        map.fitBounds(polygon.getBounds());
	    } else {
	        map.setCenter(mapGeometry.location);
	        map.fitBounds(mapGeometry.viewport);
	    }
	}
	function setDirectionsOnMap(triggeredFromDrag) {
	    var triggeredFromDrag = !!triggeredFromDrag;
	    var originLatLng = { lat: parseFloat(jQuery("#HalioStartingLat").val()), lng: parseFloat(jQuery("#HalioStartingLong").val()) };
	    var destinationLatLng = { lat: parseFloat(jQuery("#HalioDestinationLat").val()), lng: parseFloat(jQuery("#HalioDestinationLong").val()) };
	    directionsRequest["origin"] = originLatLng;
	    directionsRequest["destination"] = destinationLatLng;
	    var n = 0;
	    if (jQuery("#HalioPickupTime").length > 0 && jQuery("#HalioPickupTime").val().length > 0) {
	        var then = jQuery("#HalioPickupTime").val();
	        n = moment(then, "DD/MM/YYYY HH:mm").unix() - moment().unix();
	        if (n < 0) {
	            n = 0;
	        }
	    }
	    directionsRequest["drivingOptions"] = { departureTime: new Date(Date.now() + n * 1000) };
	    var directionsService = new google.maps.DirectionsService();
	    directionsService.route(directionsRequest, function (response, status) {
	        if (status == google.maps.DirectionsStatus.OK) {
	            if (jQuery("#map").length > 0) {
	                updateFormHiddenFields(response);
	                updatePriceEstimate();
	            }
	            directionsDisplay.setDirections(response);
	            if (!triggeredFromDrag) {
	                map.setCenter(response.routes[0].bounds.getCenter());
	                map.fitBounds(response.routes[0].bounds);
	                google.maps.event.trigger(map, "resize");
	            }
	        }
	    });
	}
	function updateFormHiddenFields(response) {
	    jQuery("#HalioDistance").val(response.routes[0].legs[0].distance.value);
	    jQuery("#HalioPrettyDistance").val(response.routes[0].legs[0].distance.text);
	    jQuery("#HalioDuration").val(response.routes[0].legs[0].duration.value);
	    jQuery("#HalioPrettyDuration").val(response.routes[0].legs[0].duration.text);
	    jQuery("#HalioStartingLat").val(response.routes[0].legs[0].start_location.lat);
	    jQuery("#HalioStartingLong").val(response.routes[0].legs[0].start_location.lng);
	    jQuery("#HalioDestinationLat").val(response.routes[0].legs[0].end_location.lat);
	    jQuery("#HalioDestinationLong").val(response.routes[0].legs[0].end_location.lng);
	    jQuery(".journey-stats .duration").html(response.routes[0].legs[0].duration.text);
	    jQuery(".journey-stats .distance").html(response.routes[0].legs[0].distance.text);
	}
	function updatePriceEstimate() {
	    if (
	        jQuery(originInputSelector).val().length == 0 ||
	        jQuery(destinationInputSelector).val().length == 0 ||
	        jQuery("#HalioVehicleType option:selected").attr("disabled") == "disabled" ||
	        jQuery("#HalioNoOfOccupants option:selected").attr("disabled") == "disabled" ||
	        jQuery("#HalioDirection option:selected").attr("disabled") == "disabled" ||
	        jQuery("#HalioPickupTime").val().length == 0
	    ) {
	        return;
	    }
		    // $$$$$
		    var $estimateCostButton = jQuery(".initial-estimate-button");
		    var $recalculateButton = jQuery(".fare-recalculate-button");
		    var loadingIcon = $estimateCostButton.attr("data-disable-with");
		    var loadingText = $estimateCostButton.attr("data-estimating-text");
		    // $$$$$
	    var data = {
	        task: "halio_estimate_price",
	        vehicle_id: jQuery("#HalioVehicleType :selected").val(),
	        distance_in_meters: jQuery("#HalioDistance").val(),
	        occupants: jQuery("#HalioNoOfOccupants :selected").val(),
	        journey_direction: jQuery("#HalioDirection :selected").val(),
	        duration: jQuery("#HalioDuration").val(),
	        pick_up_time: jQuery("#HalioPickupTime").val(),
	        starting_coords: { lat: jQuery("#HalioStartingLat").val(), long: jQuery("#HalioStartingLong").val() },
	        destination_coords: { lat: jQuery("#HalioDestinationLat").val(), long: jQuery("#HalioDestinationLong").val() },
	    };
	    if (data.journey_direction == "return") {
	        data.return_pick_up_time = jQuery("#HalioReturnPickupTime").val();
	    }
		    // $$$$$
		    $estimateCostButton.html(loadingIcon + loadingText).addClass("disabled").attr("aria-disabled", "true");
		    $recalculateButton.prop("disabled", true).addClass("is-loading");
		    // $$$$$
		    jQuery.ajax({
	        data: data,
	        type: "post",
	        url: <?= json_encode($GLOBALS['defaultLinks']['ajax']) ?>,
	        success: function (return_data) {
	            jQuery(".halio-form-feedback").hide();
	            var parsed_data = JSON.parse(return_data);
		            if (parsed_data.can_book) {
		                jQuery(".halio-form-container").addClass("show-quote");
		                jQuery(".halio-left-container").addClass("show-quote");
		                jQuery("#HalioPrice").val(parseFloat(parsed_data.price).toFixed(2));
		                jQuery(".estimate-container .price").html(parseFloat(parsed_data.price).toFixed(2));
		                // $$$$$
		                $estimateCostButton.hide();
		                // $$$$$
		                jQuery(".estimate-container").slideDown();
		                jQuery(".halio-booking-button-container").show();
		            } else {
		                // $$$$$
		                $estimateCostButton.show();
		                // $$$$$
		                jQuery(".estimate-container").hide();
		                jQuery(".halio-booking-button-container").hide();
		                jQuery(".halio-form-feedback").show().html(parsed_data.message);
		            }
		        },
		        // $$$$$
		        complete: function () {
		            $estimateCostButton.html($estimateCostButton.attr("data-original-text")).removeClass("disabled").removeAttr("aria-disabled");
		            $recalculateButton.prop("disabled", false).removeClass("is-loading");
		        },
		        // $$$$$
		    });
	}
	function updateMaxOccupants() {
	    var max = jQuery("#HalioVehicleType :selected").attr("data-max-occupants");
	    var currentlySelected = jQuery("#HalioNoOfOccupants").val();
	    if (currentlySelected > max) {
	        currentlySelected = max;
	    }
	    jQuery("#HalioNoOfOccupants").empty();
	    for (var i = 1; i <= max; i++) {
	        jQuery("#HalioNoOfOccupants").append('<option value="' + i + '">' + i + "</option>");
	    }
	    jQuery('#HalioNoOfOccupants option[value="' + currentlySelected + '"]').attr("selected", "selected");
	}
	function pricingConditionChangeInputState(value) {
	    if (value == "fixed") {
	        jQuery(".halio__ppc--increase-amount").attr("disabled", "disabled");
	        jQuery(".halio__ppc--increase-multiplier").attr("disabled", "disabled");
	        jQuery(".halio__ppc--fixed-amount").attr("disabled", false);
	    } else {
	        jQuery(".halio__ppc--increase-amount").attr("disabled", false);
	        jQuery(".halio__ppc--increase-multiplier").attr("disabled", false);
	        jQuery(".halio__ppc--fixed-amount").attr("disabled", "disabled");
	    }
	}
	function ppcTogglePickUpMap(value) {
	    if (value == "specific_area") {
	        jQuery(".new-ppc-pick-up-area-map").slideDown(400, function () {
	            triggerDrawingMapResize(pickUpMap, puOriginalPolygon, ".halio__ppc--pick-up-coordinates");
	        });
	    } else {
	        jQuery(".new-ppc-pick-up-area-map").slideUp();
	    }
	}
	function ppcToggleDropOffMap(value) {
	    if (value == "specific_area") {
	        jQuery(".new-ppc-drop-off-area-map").slideDown(400, function () {
	            triggerDrawingMapResize(dropOffMap, doOriginalPolygon, ".halio__ppc--drop-off-coordinates");
	        });
	    } else {
	        jQuery(".new-ppc-drop-off-area-map").slideUp();
	    }
	}
	function toggleAcceptanceAreaMap(value) {
	    if (value == "1") {
	        jQuery(".acceptance-region-map").slideDown(400, function () {
	            triggerDrawingMapResize(map, originalPolygon, ".halio__setting--acceptance-region");
	        });
	    } else {
	        jQuery(".acceptance-region-map").slideUp();
	    }
	}
	function updateErrorFields() {
	    var fields = ["#HalioStartingAddress", "#HalioDestinationAddress", "#HalioVehicleType", "#HalioNoOfOccupants", "#HalioDirection", "#HalioPickupTime", "#HalioReturnPickupTime"];
	    for (var i = 0; i < fields.length; i++) {
	        var $el = jQuery(fields[i]);
	        if ($el.length > 0) {
	            $el.parents(".form-group").removeClass("has-error");
	            if ($el.is("select")) {
	                if (jQuery(fields[i] + " :selected").attr("disabled") == "disabled") {
	                    $el.parents(".form-group").addClass("has-error");
	                }
	            } else {
	                if (fields[i] == "#HalioReturnPickupTime") {
	                    if (jQuery("#HalioDirection").val() == "return" && $el.val().length == 0) {
	                        $el.parents(".form-group").addClass("has-error");
	                    }
	                } else if (
	                    (fields[i] == "#HalioStartingAddress" && (typeof startingAutocomplete.getPlace() == "undefined" || $el.val().length == 0)) ||
	                    (fields[i] == "#HalioDestinationAddress" && (typeof destinationAutocomplete.getPlace() == "undefined" || $el.val().length == 0))
	                ) {
	                    $el.parents(".form-group").addClass("has-error");
	                } else if ($el.val().length == 0) {
	                    $el.parents(".form-group").addClass("has-error");
	                }
	            }
	        }
	    }
	}
	var minDate = new Date();
	if (jQuery("#HalioMinuteBuffer").length && jQuery("#HalioMinuteBuffer").val().length > 0) {
	    var minuteBuffer = parseInt(jQuery("#HalioMinuteBuffer").val());
	    minDate = new Date(minDate.getFullYear(), minDate.getMonth(), minDate.getDate(), minDate.getHours(), minDate.getMinutes() + minuteBuffer, 0, 0);
	}
	if (jQuery(window).width() >= 800) {
	    var dateTimePickerPosition = "left";
	} else {
	    var dateTimePickerPosition = "right";
	}
	var dateTimeOptions = {
	    format: "d/m/Y H:i:s",
	    sideBySide: true,
	    useCurrent: true,
	    minDate: minDate,
	    showClose: true,
	    showClear: true,
	    onChangeDateTime: function() {
	    	updateErrorFields();
	    },
	    widgetPositioning: { horizontal: dateTimePickerPosition },
	    icons: { up: "fa fa-arrow-up", down: "fa fa-arrow-down", previous: "fa fa-chevron-left", next: "fa fa-chevron-right" },
	};
	
	// ***** 
	// jQuery("#HalioPickupTime").datetimepicker(dateTimeOptions);
	// jQuery("#HalioPickupTime").val("");
	// jQuery("#HalioReturnPickupTime").datetimepicker(dateTimeOptions);
	// jQuery("#HalioReturnPickupTime").val("");
	
	let datePickerLoaded = false;
	let datePickerLoading = false;
	let datePickerCssLoaded = false;

	function loadDatePickerCSS() {

		if (datePickerCssLoaded)
			return;

		const css = document.createElement("link");

		css.rel = "stylesheet";
		css.href = "<?= $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css";

		document.head.appendChild(css);

		datePickerCssLoaded = true;
	}

	function loadDatePicker(callback) {

		if (datePickerLoaded) {
			callback();
			return;
		}

		if (datePickerLoading)
			return;

		datePickerLoading = true;

		const script = document.createElement("script");

		script.src = "<?= $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js";

		script.onload = function () {

			datePickerLoaded = true;
			datePickerLoading = false;

			callback();

		};

		script.onerror = function () {

			datePickerLoading = false;

			console.error("Failed to load DateTimePicker.");

		};

		document.body.appendChild(script);

	}

	// $("#HalioPickupTime,#HalioReturnPickupTime")
	// .one("focus", function () {

	// 	let input = this;

	// 	loadDateTimePicker(function(){

	// 		$(input)
	// 			.datetimepicker(dateTimeOptions)
	// 			.datetimepicker("show");

	// 	});

	// });

	let datePickerInitialised = false;
	function initDatePickers() {

		if (datePickerInitialised) return;
		
		datePickerInitialised = true;

		$("#HalioPickupTime").datetimepicker(dateTimeOptions).val("");

		$("#HalioReturnPickupTime").datetimepicker(dateTimeOptions).val("");

	}

	$("#HalioPickupTime,#HalioReturnPickupTime")
	.one("focus", function () {

		const input = this;

		loadDatePickerCSS();

		loadDatePicker(function () {

			initDatePickers();

			$(input).trigger("focus");

		});

	});
	
	// ***** 
	
	
		jQuery(".estimate-cost").click(function (e) {
		    e.preventDefault();
		    updatePriceEstimate();
		});
		// $$$$$
		jQuery(".fare-recalculate-button").click(function () {
		    updatePriceEstimate();
		});
		// $$$$$
	jQuery("#HalioVehicleType").change(function () {
	    updateMaxOccupants();
	    updatePriceEstimate();
	});
	jQuery("#HalioNoOfOccupants").change(updatePriceEstimate);
	jQuery("#HalioDirection").change(function () {
	    updatePriceEstimate();
	    if (jQuery(this).val() == "return") {
	        jQuery(".return-pick-up-time").show();
	    } else {
	        jQuery(".return-pick-up-time").hide();
	    }
	});
	jQuery(".halio__ppc--increase-or-fixed").change(function () {
	    pricingConditionChangeInputState(this.value);
	});
	jQuery(".halio__ppc--pick-up-area-selector").change(function () {
	    ppcTogglePickUpMap(this.value);
	});
	jQuery(".halio__ppc--drop-off-area-selector").change(function () {
	    ppcToggleDropOffMap(this.value);
	});
	jQuery(".halio__setting--enforce-rejection-region").change(function () {
	    toggleAcceptanceAreaMap(this.value);
	});
	jQuery(".halio__settings--maximum-fare.edit").keypress(function (e) {
	    var charCode = e.which ? e.which : e.keyCode;
	    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
	        return false;
	    }
	    if (charCode == 46 && this.value.indexOf(".") > -1) {
	        return false;
	    }
	    return true;
	});
	jQuery(".halio__settings--minimum-fare.edit").keypress(function (e) {
	    var charCode = e.which ? e.which : e.keyCode;
	    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
	        return false;
	    }
	    if (charCode == 46 && this.value.indexOf(".") > -1) {
	        return false;
	    }
	    return true;
	});
	jQuery(".halio__settings--enforce-maximum-fare").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__settings--maximum-fare").attr("disabled", false);
	    } else {
	        jQuery(".halio__settings--maximum-fare").attr("disabled", "disabled");
	    }
	});
	jQuery(".halio__settings--enforce-minimum-fare").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__settings--minimum-fare").attr("disabled", false);
	    } else {
	        jQuery(".halio__settings--minimum-fare").attr("disabled", "disabled");
	    }
	});
	jQuery(".halio__setting--enforce-minimum-distance").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__setting--minimum-distance").attr("disabled", false);
	        jQuery(".halio__setting--minimum-distance-error-message").attr("disabled", false);
	    } else {
	        jQuery(".halio__setting--minimum-distance").attr("disabled", "disabled");
	        jQuery(".halio__setting--minimum-distance-error-message").attr("disabled", "disabled");
	    }
	});
	jQuery(".halio__setting--enforce-maximum-distance").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__setting--maximum-distance").attr("disabled", false);
	        jQuery(".halio__setting--maximum-distance-error-message").attr("disabled", false);
	    } else {
	        jQuery(".halio__setting--maximum-distance").attr("disabled", "disabled");
	        jQuery(".halio__setting--maximum-distance-error-message").attr("disabled", "disabled");
	    }
	});
	jQuery(".halio__setting--title-or-image").change(function () {
	    if (this.value == "title") {
	        jQuery(".halio__setting--form-title").attr("disabled", false);
	        jQuery(".halio__setting--form-image-url").attr("disabled", "disabled");
	    } else {
	        jQuery(".halio__setting--form-title").attr("disabled", "disabled");
	        jQuery(".halio__setting--form-image-url").attr("disabled", false);
	    }
	});
	jQuery(".halio__setting--can-edit-vehicle-type").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__setting--default-vehicle-id").attr("disabled", "disabled");
	    } else {
	        jQuery(".halio__setting--default-vehicle-id").attr("disabled", false);
	    }
	});
	jQuery(".halio__setting--enforce-rejection-region").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__setting--acceptance-region-error-message").attr("disabled", false);
	    } else {
	        jQuery(".halio__setting--acceptance-region-error-message").attr("disabled", "disabled");
	    }
	});
	jQuery(".halio__settings--enforce-autocomplete-restriction").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__settings--autocomplete-country").attr("disabled", false);
	    } else {
	        jQuery(".halio__settings--autocomplete-country").attr("disabled", "disabled");
	    }
	});
	jQuery("#HalioStartingAddressSelect").change(function () {
	    jQuery(this).siblings(".overlay").children(".letter").addClass("green");
	});
	jQuery("#HalioDestinationAddressSelect").change(function () {
	    jQuery(this).siblings(".overlay").children(".letter").addClass("green");
	});
	jQuery("#HalioPickupTime").focusout(function () {
	    if (
	        (jQuery("#HalioDirection").length > 0 && jQuery("#HalioDirection :selected").val() == "return" && jQuery("#HalioReturnPickupTime").val().length > 0) ||
	        (jQuery("#HalioDirection").length > 0 && jQuery("#HalioDirection :selected").val() == "one_way")
	    ) {
	        setDirectionsOnMap(false);
	    }
	});
	jQuery("textarea").css("overflow", "hidden");
	jQuery("textarea").keyup(function (e) {
	    while (jQuery(this).outerHeight() < this.scrollHeight + parseFloat(jQuery(this).css("borderTopWidth")) + parseFloat(jQuery(this).css("borderBottomWidth"))) {
	        jQuery(this).height(jQuery(this).height() + 1);
	    }
	});
	jQuery("#HalioReturnPickupTime").focusout(function () {
	    setDirectionsOnMap(false);
	});


		// $$$$$
		jQuery(".estimate-cost, .fare-recalculate-button").click(updateErrorFields);
		// $$$$$
	jQuery("#HalioVehicleType").change(updateErrorFields);
	jQuery("#HalioNoOfOccupants").change(updateErrorFields);
	jQuery("#HalioDirection").change(updateErrorFields);
	jQuery(".halio__new--vat-all-day").change(function () {
	    if (this.value == "1") {
	        jQuery(".halio__new--vat-start-time." + jQuery(this).attr("data-day")).attr("disabled", "disabled");
	        jQuery(".halio__new--vat-end-time." + jQuery(this).attr("data-day")).attr("disabled", "disabled");
	    } else {
	        jQuery(".halio__new--vat-start-time." + jQuery(this).attr("data-day")).attr("disabled", false);
	        jQuery(".halio__new--vat-end-time." + jQuery(this).attr("data-day")).attr("disabled", false);
	    }
	});

	




	let mapsLoaded = false;
	let mapsLoading = false;

	function loadMaps() {

		if (mapsLoaded || mapsLoading)
			return;

		mapsLoading = true;

		window.initMap = function () {

			mapsLoaded = true;

			originalInitMap();

		};

		let s = document.createElement("script");

		s.src =
			"https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS["googleapi"] ?>&libraries=places&callback=initMap&language=<?= in_array($GLOBALS["CCpu"]->lang, array("en", "de", "es", "it"), true) ? $GLOBALS["CCpu"]->lang : "en"; ?>";

		s.async = true;

		s.defer = true;

		document.head.appendChild(s);

	}

	if ($("#HalioStartingAddress,#HalioDestinationAddress").length) {
		loadMaps();
	}

	$("#HalioStartingAddress,#HalioDestinationAddress")
	.one("focus", function () {

		loadMaps();

	});

	</script>
 <!-- <script defer type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS['googleapi'] ?>&libraries=places&callback=initMap&language=<?= $GLOBALS['CCpu']->lang; ?>" ></script>	 -->
	
