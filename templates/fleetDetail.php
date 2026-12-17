<?php 

global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout',['page_data'=>$pageData]) 

?>

<?php  

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

 ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="<?= $GLOBALS['weburl']; ?>images/favicon.png" />

<!--<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<!--<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<!--<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<!--<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<!--<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<!--<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['fleeturl'].$page_data['image'],'header'=>$page_data['title']]) ?> 
 <!-- Our Fleet -->
<section class="fleetdetail clearfix">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-12">
                <div class="fleet__card clearfix">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="facility clearfix">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/icon/seat.svg" alt=""/></center>
                                <p>Select No. of Passengers Upto 24</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="facility clearfix">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/icon/wifi.svg" alt=""/></center>
                                <p>Onboard WiFi</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="facility clearfix">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/icon/suitcase.svg" alt=""/></center>
                                <p>Choose No. of Suitcases</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="facility clearfix">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/icon/water.svg" alt=""/></center>
                                <p>Free bottled water</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="facility clearfix">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/icon/child-seat.svg" alt=""/></center>
                                <p>Child seat available on request</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-6">
                            <div class="facility clearfix">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/icon/newspaper.svg" alt=""/></center>
                                <p>Daily newspaper</p>
                            </div>
                        </div>
                    </div>
                    <div class="fleetindent clearfix">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-12">
                                 <div class="fleetb">
                                       <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/arrow-check.svg" alt="">
                                       Minimum charge <span>£140.00</span>
                                   </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                  <div class="fleetb">
                                   <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/arrow-check.svg" alt="">
                                   Hourly rate (within m25) <span>£55.00 per hour (minimum 4 hours)</span>
                               </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="fleetb">
                                   <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/arrow-check.svg" alt="">
                                   Full day hire (10 hours) <span>£520.00 inc 100 miles, (additional mile £3.00 per mile)</span>
                               </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="fleetwrap clearfix">
                    <?=$page_data['text']?> 
                </div>
                <div class="fleetwrap clearfix">
                    <?=$page_data['text1']?> 
                </div>
                <div class="fleet-facility clearfix">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/vehicles.svg" alt=""/>
                                <h4>S-Class for Wedding</h4>
                                <p>Our company LBT offers wedding car hire as well as highly qualified chauffeur wedding services in London. We will help you create an impeccable atmosphere for the special day.</p>
                                <button type="button" class="btn-primary">Book Now</button>
                          </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/vehicles.svg" alt=""/>
                                <h4>S-Class for Tourist tours and events</h4>
                                <p>By using the services of our company and hiring an S-Class chauffeur, you will become familiar with the flair and traditions of London, and select the most appropriate tour and leisure route for you.</p>
                                <button type="button" class="btn-primary">Book Now </button>
                          </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/vehicles.svg" alt=""/>
                                <h4>S-Class for Airport transfer</h4>
                                <p>We guarantee a high-quality chauffeur service and offer full airport transfer service. Your personal chauffeur will be waiting for you in any of the major London airports’ arrivals halls with your name board.</p>
                                <button type="button" class="btn-primary">Book Now</button>
                          </div>
                          <div class="col-lg-6 col-md-6 col-12">
                                <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/vehicles.svg" alt=""/>
                                <h4>S-Class for Wedding</h4>
                                <p>Our company LBT offers wedding car hire as well as highly qualified chauffeur wedding services in London. We will help you create an impeccable atmosphere for the special day.</p>
                                <button type="button" class="btn-primary">Book Now</button>
                          </div>
                        </div>
                </div>  
            </div>
            <div class="col-lg-4 col-md-4 col-12">
                <div class="form_tab">
                    <div style="border:1px solid #eee; border-radius: 10px;"><?php  $this->insert('partials/heroarea_home_new',['layout'=>$this]) ?></div>
                </div>
                
                <div class="AdditionalInformation clearfix">
                    <h3>Additional Information</h3>
                    <ul>
                        <li>Transfers from London to other cities calculated from £3.00 per mile</li>
                        <li>All trips calculated from central London W1J</li>
                        <li>Hourly hire is calculated base to base</li>
                        <li>All airport meet and greet services include 60 minutes waiting time after landing and £8.50 parking charge. Thereafter waiting time charges apply at £10.00 per 15-minute increments.</li>
                        <li>Online quotations do not take into account public and bank holidays such as Christmas Day or New Years Eve. On Christmas Day, Boxing Day and New Year’s Day there will be a 100% surcharge on all journeys. All other Bank Holidays will be subject to a 25% surcharge.</li>
                        <li>Parking charges, if occurring, are passed on at client’s cost.</li>
                    </ul>
                </div>
                
                <div class="AdditionalInformation clearfix">
                    <h3>Book a chauffeur hire</h3>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="cardhire clearfix text-center">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/booking-online.svg" alt=""/></center>
                                <p>Easy chauffeured cars booking online</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="cardhire clearfix text-center">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/vehicles.svg" alt=""/></center>
                                <p>Big Fleet Of <br>Vehicles</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="cardhire clearfix text-center">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/vip-chauffeur.svg" alt=""/></center>
                                <p>Professional VIP Сhauffeurs</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="cardhire clearfix text-center">
                                <center><img fetchpriority="high" loading="eager" src="<?= $GLOBALS['imageurl']; ?>/online-payment.svg" alt=""/></center>
                                <p>Online Payment</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->insert('partials/whyChoose') ?> 

<?php $this->insert('partials/recentpost') ?> 

<?php $this->insert('partials/faq',['layout'=>$this,'faq_type'=>'inner']) ?>

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>

<?php $this->end() ?>





