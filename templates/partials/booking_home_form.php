<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;


$layout->push('aftercsshead'); 
?>

<!--<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet"  type="text/css" />-->
<?php 

$layout->end();

// ***** 
/*
$layout->push('afterscriptsbottom');
?>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 
<?php 

$layout->end();
*/
// ***** 

$packagequery = "SELECT active,id,title_".$CCpu->lang." as title   FROM ws_package where active='1'";
        
$packages = $Db->getall($packagequery); 
?>
<div id="map" class="d-hide" style="display:none;height: 0px;width: 0px;"></div>

<div class="formtabs clearfix bg-white p-4 rounded-4" >
	<?php
		if ( isset($flash) && !empty($flash) ) {
	      ?><div class="alert alert-<?= $flash['type']; ?>" role="alert">
	      	<?=
	        	$flash['message'];
			?></div><?php
	    }
	?>
	<form action="" class="form__wrapp" id="one-Way-Cont" method="POST"> 
		<input type="hidden" id="HalioDistance" name="halio_distance_in_meters"> 
		<input type="hidden" id="HalioPrettyDistance" name="halio_distance"> 
		<input type="hidden" id="HalioDuration" name="halio_duration_in_seconds"> 
		<input type="hidden" id="HalioPrettyDuration" name="halio_duration"> 
		<input type="hidden" id="HalioStartingLat" name="halio_starting_coords_lat"> 
		<input type="hidden" id="HalioStartingLong" name="halio_starting_coords_long"> 
		<input type="hidden" id="HalioDestinationLat" name="halio_destination_coords_lat"> 
		<input type="hidden" id="HalioDestinationLong" name="halio_destination_coords_long"> 
		<input type="hidden" id="HalioMapStartingCountry" value="France"> 
		<input type="hidden" id="HalioUnitSystem" value="kilometers"> 
		<input type="hidden" id="HalioPrice" name="halio_price"> 
		<input type="hidden" id="HalioMinuteBuffer" name="halio_minute_buffer" value="138">
		<input type="hidden" id="HalioAutocompleteRestriction" value="FR"> 
		<div class="row">
			<div class=" col-lg-2 col-md-3 col-12">
				<div class="form-group d-flex align-items-center"> 
					<label>Address</label>
					<input id="HalioStartingAddress" name="halio_starting_address" type="text" class="pickup form-control" placeholder="Address, airport, hotel,..."  />    
				</div> 
			</div>

			<div class=" col-lg-2 col-md-3 col-12"> 
				<div class="form-group d-flex align-items-center"> 
					<label>Destination</label>
					<input id="HalioDestinationAddress" name="halio_destination_address" type="text" placeholder="Address, airport, hotel,..." class="destionation form-control"/>
				</div>
			</div>
			<div class=" col-lg-3 col-md-3 col-6">
				<div class="row g-4">
					<div class="col-6">
						<div class="form-group d-flex align-items-center"> 
							<label>No. of Pass.</label>
							<select name="halio_vehicle_id" id="HalioVehicleType" class="form-select">
								<option value="Select" selected="selected" disabled>No. of Passengers</option>
								<?
								foreach($packages as $key=>$package){                                        
                                   echo '<option value="'.$package['id'].'"> '.$package['title'].' </option>';
								}
                                    ?>
                                   
							</select>
						</div>
					</div><!--.col-->
					<div class="col-6">
						<div class="form-group d-flex align-items-center"> 
							<label>Direction</label>
							<select name="type" id="HalioDirection" name="halio_direction" class="form-select">
								<option value="Select" selected="selected" disabled>Direction</option>
								<option value="one_way"> One Way </option>
								<option value="return"> Return</option>
							</select>
						</div>
					</div><!--.col-->
				</div><!--.row-->
			</div><!--.mb--> 

			<div class=" col-lg-2 col-md-2 col-6"> 
				<div class="form-group d-flex align-items-center"> 
					<label>Date</label>
					<div class="d-flex align-items-center w-100">
						<div class="form-icon pt-0"> 
							<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 21" width="21" height="21"><path d="M7.57 11.9c0-.24-.2-.44-.46-.44H5.53c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.24-.2-.44-.45-.44H9.49c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.24-.2-.44-.45-.44h-1.58c-.26 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm-7.91 3.97c0-.25-.2-.46-.46-.46H5.53c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.25-.2-.46-.45-.46H9.49c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.25-.2-.46-.45-.46h-1.58c-.26 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46z" fill="#C6C6C6"></path><path d="M18.32 3.1v2.42c0 1.1-.9 1.98-1.98 1.98h-1.25c-1.1 0-2-.88-2-1.98V3.1H7.46v2.43c0 1.1-.9 1.98-1.99 1.98H4.22c-1.1 0-1.98-.88-1.98-1.98V3.1A1.8 1.8 0 0 0 .5 4.9v14.17c0 1 .8 1.8 1.8 1.8h15.96c1 0 1.8-.81 1.8-1.8V4.9a1.8 1.8 0 0 0-1.74-1.79m-.58 15.09c0 .43-.35.77-.78.77H3.56a.8.8 0 0 1-.77-.77v-7.32c0-.43.34-.78.77-.78h13.4c.43 0 .78.35.78.78z" fill="#C6C6C6"></path><path d="M4.22 6.2h1.23c.38 0 .68-.3.68-.68V1.55c0-.37-.3-.67-.68-.67H4.22c-.38 0-.68.3-.68.67v3.97c0 .38.3.68.68.68m10.85 0h1.24c.37 0 .67-.3.67-.68V1.55c0-.37-.3-.67-.67-.67h-1.24c-.37 0-.68.3-.68.67v3.97c0 .38.3.68.68.68" fill="#C6C6C6"></path></svg>
						</div>
						<div class="col px-0"> 
							<input type="text" id="HalioPickupTime" name="halio_pick_up_time"  placeholder="DD/MM/YYYY @ 00:00" class="date form-control" autocomplete="off"/>
						</div> 												
					</div>
				</div>
			</div>
			<div class="return-pick-up-time col-lg-2 col-md-2 col-6" style="display: none;"> 
				<div class="form-group d-flex align-items-center"> 
					<label>Date</label>
					<div class="d-flex align-items-center w-100">
						<div class="form-icon pt-0"> 
							<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 21" width="21" height="21"><path d="M7.57 11.9c0-.24-.2-.44-.46-.44H5.53c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.24-.2-.44-.45-.44H9.49c-.25 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.24-.2-.44-.45-.44h-1.58c-.26 0-.46.2-.46.45v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm-7.91 3.97c0-.25-.2-.46-.46-.46H5.53c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46H7.1c.25 0 .46-.2.46-.46zm3.95 0c0-.25-.2-.46-.45-.46H9.49c-.25 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46zm3.96 0c0-.25-.2-.46-.45-.46h-1.58c-.26 0-.46.2-.46.46v1.58c0 .25.2.46.46.46h1.58c.25 0 .45-.2.45-.46z" fill="#C6C6C6"></path><path d="M18.32 3.1v2.42c0 1.1-.9 1.98-1.98 1.98h-1.25c-1.1 0-2-.88-2-1.98V3.1H7.46v2.43c0 1.1-.9 1.98-1.99 1.98H4.22c-1.1 0-1.98-.88-1.98-1.98V3.1A1.8 1.8 0 0 0 .5 4.9v14.17c0 1 .8 1.8 1.8 1.8h15.96c1 0 1.8-.81 1.8-1.8V4.9a1.8 1.8 0 0 0-1.74-1.79m-.58 15.09c0 .43-.35.77-.78.77H3.56a.8.8 0 0 1-.77-.77v-7.32c0-.43.34-.78.77-.78h13.4c.43 0 .78.35.78.78z" fill="#C6C6C6"></path><path d="M4.22 6.2h1.23c.38 0 .68-.3.68-.68V1.55c0-.37-.3-.67-.68-.67H4.22c-.38 0-.68.3-.68.67v3.97c0 .38.3.68.68.68m10.85 0h1.24c.37 0 .67-.3.67-.68V1.55c0-.37-.3-.67-.67-.67h-1.24c-.37 0-.68.3-.68.67v3.97c0 .38.3.68.68.68" fill="#C6C6C6"></path></svg>
						</div>
						<div class="col px-0"> 
							<input type="text" id="HalioReturnPickupTime" name="halio_return_pick_up_time"  placeholder="DD/MM/YYYY @ 00:00" class="date form-control" autocomplete="off"/>
						</div> 												
					</div>
				</div>
			</div>
			<div class="col-lg-3 col-md-2 col-12">
				<button href="#" type="button" class="btn btn-primary booking-button text-uppercase rounded-pill estimate-cost fs-5 fw-bold w-50 pull-left" data-disable-with="<i class='fa fa-refresh fa-spin'></i>" data-original-text="Your Travel Fare" data-estimating-text="Estimating...">Search</button>

				<span class="estimate-container pull-right fw-bold fs-5 pt-3" style=" display: none; ">
					<div class="halio-price-container text-center"> 
						<span class="currency"><?= $_SESSION['currency'] ?></span> <span class="price">0.00</span>
					</div>
					<ul class="journey-stats center"></ul>
				</span>
				<div class="center halio-booking-button-container" style="display: none;"> 
					<input type="submit" value="I BOOK NOW !!" class="btn  btn-primary w-100">
				</div>		
			</div>
		</div>
		<div class="alert alert-warning halio-form-feedback" role="alert" style="display: none;"></div>

		
	</form> 
</div><!--.formtabs-->

<?php
    $layout->push('afterscriptsbottom');
    	// echo $layout->fetch('partials/commonbookingjs');
    echo $layout->fetch('partials/commonbookingjs1');
    $layout->end(); 
?>