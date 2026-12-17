<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$getBookings = $Db->getall("SELECT title__ as title ,id FROM ws_booking WHERE active=1 ORDER BY sort DESC");
$getBooking ='';

foreach($getBookings as $key=>$booking){

  $blink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']];

  $getBooking .= '<a href="'.$blink.'" class="dropdown-item">'.$booking['title'].'</a>';

}


$getTours = $Db->getall("SELECT title__ as title ,id FROM ws_tours WHERE active=1 ORDER BY sort DESC");
$getTour ='';

foreach($getTours as $key=>$tour){

  $tlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['tour']][$tour['id']];

  $getTour .= '<a href="'.$tlink.'" class="dropdown-item">'.$tour['title'].'</a>';

}
?>

<!-- Header Start -->
<header>
    <nav class="navbar navbar-expand-lg">
			<div class="container-fluid">
				<a class="navbar-brand p-0" href="<?= $GLOBALS['weburl'] ?>"><img fetchpriority="high" src="<?= $GLOBALS['imageurl']; ?>logo.svg" alt="Disney24Cab - Paris Disney Private Cab Service" width="125" 
    height="70"></a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
 
				<div class="collapse navbar-collapse" id="navbarSupportedContent">
					<ul class="navbar-nav">
					    <li class="nav-item">
							<a class="nav-link" href="<?= $GLOBALS['weburl'] ?>">Home</a>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="/tours/" aria-bs-expanded="true" aria-expanded="false"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_CITY_TOURSH']?> </a>
							<div class="dropdown-menu">
                                <?php echo $getTour; ?>
							</div>
							</li>
						<li class="nav-item">
                            <a href="<?= $defaultLinks['excursion'] ?>" class="nav-link"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EXCURSION_H']?></a>
            </li>
						<li class="nav-item dropdown">
      				<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="<?= $defaultLinks['booking'] ?>" aria-bs-expanded="true"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKING_H']?></a>
      				<div class="dropdown-menu">
      					<?php echo $getBooking; ?>
					</div>
      			</li>
						 
						<li class="nav-item">
              <a class="nav-link pr-0 mr-0" href="<?= $defaultLinks['rates'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_RATES_H']?></a>
            </li>
						<li class="nav-item">
              <a class="nav-link " href="<?= $defaultLinks['contact'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CONTACT_US_H']?></a>
            </li>
            
					</ul>
					                                        
					<ul class="navbar-nav align-items-center ms-auto"> 
					<li class="nav-item dropdown">
             <span style="font-size: 12px; position: absolute; top: 0px; left: 38px;">Call Us Anytime</span>
             <a href="tel:+33695839938" style="margin-top: 10px;" class="nav-link"><img src="<?= $GLOBALS['imageurl']; ?>call.svg" alt="call" width="20" height="20" loading="eager" /> +33 695839938</a>
         </li>
            <li class="nav-item dropdown">
                          <span class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="true">
                            <img fetchpriority="high" src="<?= $GLOBALS['imageurl'].'flag/'.$CCpu->lang.'.png' ?>" alt="" width="30px" /><?= strtoupper($CCpu->lang) ?></span>

                          <div class="dropdown-menu">
                              <?
                                $ArrLangs = get_list_lang_public();
                                foreach ( $ArrLangs['lang'] as $code => $Data ) {
                                  if( $Data['cur_lang'] == 1 ) {
                                    $langact  = $Data['code'];
                                    continue;
                                  }
                              ?>
                                  <a class="dropdown-item" href="<?=$Data['href']?>">
                                    <?= strtoupper($code); ?> <span><img src="<?= $GLOBALS['imageurl'].'flag/'.$code.'.png' ?>" alt=""/></span>
                                  </a>                              
                              <?                             
                                }
                              ?>
                          </div>
                        </li>

             <li class="nav-item dropdown">
                          <span class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-bs-expanded="true"><?= $_SESSION['currency'] ?></span>  
                            <div class="dropdown-menu">
                              <?php                    

                                foreach($GLOBALS['currency'] as $key=>$lang){

                              ?>

                                <a onclick="changeCurrency('<?= $key ?>')" class="dropdown-item" href="javascript:void()"><?= $lang ?></a>

                                

                              <?}?> 
                            </div>
                        </li>
               <a href="<?= $defaultLinks['booknow'] ?>" class="btn btn-primary fw-bold py-2 fs-6 rounded-pill px-4"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A4']?></a>
            
          </ul>

				</div>
			</div>
		</nav>
</header>



