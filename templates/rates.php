<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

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

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images3.jpg','header'=>'Rates']) ?> 


<!-- Table Slider Heading -->
<br> <h2 class="ft_dmsans mb-5 main_clr text-center">Paris Charles de Gaulle, Orly, Beauvais Airport To Disney Taxi Transfer Rates</h2>
<!-- Blog Detail Start --> 
<section class="blogdetail clearfix">
    <div class="container text-center">
       <div class="tableview clearfix mb-4 text-center">
                        <table>
                             <thead>
                            <tr>
                                <th>No. of Passengers</th>
                                <th>CDG - DISNEY</th>
                                <th>ORLY - DISNEY</th>
                                <th>PARIS - DISNEY</th>
                                <th>BEAUVAIS - DISNEY</th>
                            </tr>
                        </thead>
                          <tbody>
                            <tr>
                              <td>Passenger 01</td>
                              <td>70€</td>
                              <td>80€</td>
                              <td>80€</td>
                              <td>150€</td>
                            </tr>
                            <tr>
                              <td>Passengers 02</td>
                              <td>70€</td>
                              <td>80€</td>
                              <td>80€</td>
                              <td>150€</td>
                            </tr>
                            <tr>
                              <td>Passengers 03</td>
                              <td>70€</td>
                              <td>80€</td>
                              <td>80€</td>
                              <td>150€</td>
                            </tr>
                            <tr>
                              <td>Passengers 04</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>90€</td>
                              <td>155€</td>
                            </tr>
                            <tr>
                              <td>Passengers 05</td>
                              <td>85€</td>
                              <td>90€</td>
                              <td>90€</td>
                              <td>160€</td>
                            </tr>
                            <tr>
                              <td>Passengers 06</td>
                              <td>85€</td>
                              <td>95€</td>
                              <td>95€</td>
                              <td>165€</td>
                            </tr>
                            <tr>
                              <td>Passengers 07</td>
                              <td>90€</td>
                              <td>100€</td>
                              <td>100€</td>
                              <td>170€</td>
                            </tr>
                            <tr>
                              <td>Passengers 08</td>
                              <td>95€</td>
                              <td>105€</td>
                              <td>105€</td>
                              <td>175€</td>
                            </tr>
                          </tbody>
                    </table>
       </div>

       <div class="tableview clearfix mb-4">
                        <table>
                           <thead>
                            <tr>
                                <th>No. of Passengers</th>
                                <th>CDG - PARIS</th>
                                <th>CDG - ORLY</th>
                                <th>BEAUVAIS - PARIS</th>
                                <th>ORLY - PARIS</th>
                            </tr>
                        </thead>
                          <tbody>
                            <tr>
                              <td>Passenger 01</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>150€</td>
                              <td>70€</td>
                            </tr>
                            <tr>
                              <td>Passengers 02</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>150€</td>
                              <td>70€</td>
                            </tr>
                            <tr>
                              <td>Passengers 03</td>
                              <td>75€</td>
                              <td>85€</td>
                              <td>150€</td>
                              <td>70€</td>
                            </tr>
                            <tr>
                              <td>Passengers 04</td>
                              <td>85€</td>
                              <td>90€</td>
                              <td>155€</td>
                              <td>75€</td>
                            </tr>
                            <tr>
                              <td>Passengers 05</td>
                              <td>90€</td>
                              <td>95€</td>
                              <td>160€</td>
                              <td>80€</td>
                            </tr>
                            <tr>
                              <td>Passengers 06</td>
                              <td>95€</td>
                              <td>100€</td>
                              <td>165€</td>
                              <td>85€</td>
                            </tr>
                            <tr>
                              <td>Passengers 07</td>
                              <td>100€</td>
                              <td>100€</td>
                              <td>170€</td>
                              <td>90€</td>
                            </tr>
                            <tr>
                              <td>Passengers 08</td>
                              <td>105€</td>
                              <td>105€</td>
                              <td>175€</td>
                              <td>90€</td>
                            </tr>
                          </tbody>
                    </table>
       </div>

       <div class="tableview clearfix mb-4">
                        <table>
                             <thead>
                            <tr>
                                <th>No. of Passengers</th>
                                <th>PARIS - VERSAILLES</th>
                                <th>CDG - VERSAILLES</th>
                                <th>PARIS - ASTERIX</th>
                                <th>DISNEY - VERSAILLES</th>
                            </tr>
                        </thead>
                          <tbody>
                            <tr>
                              <td>Passenger 01</td>
                              <td>65€</td>
                              <td>95€</td>
                              <td>80€</td>
                              <td>110€</td>
                            </tr>
                            <tr>
                              <td>Passengers 02</td>
                              <td>65€</td>
                              <td>95€</td>
                              <td>80€</td>
                              <td>110€</td>
                            </tr>
                            <tr>
                              <td>Passengers 03</td>
                              <td>65€</td>
                              <td>95€</td>
                              <td>80€</td>
                              <td>110€</td>
                            </tr>
                            <tr>
                              <td>Passengers 04</td>
                              <td>70€</td>
                              <td>100€</td>
                              <td>85€</td>
                              <td>115€</td>
                            </tr>
                            <tr>
                              <td>Passengers 05</td>
                              <td>75€</td>
                              <td>105€</td>
                              <td>90€</td>
                              <td>115€</td>
                            </tr>
                            <tr>
                              <td>Passengers 06</td>
                              <td>75€</td>
                              <td>110€</td>
                              <td>95€</td>
                              <td>120€</td>
                            </tr>
                            <tr>
                              <td>Passengers 07</td>
                              <td>75€</td>
                              <td>115€</td>
                              <td>105€</td>
                              <td>125€</td>
                            </tr>
                            <tr>
                              <td>Passengers 08</td>
                              <td>75€</td>
                              <td>115€</td>
                              <td>110€</td>
                              <td>125€</td>
                            </tr>
                          </tbody>
                        </table>
       </div>

       <p>At Disney24Cab, we have a vision of providing transparent and affordable charges at all-inclusive rates without compromising the quality and comfort. Whether you are travelling as an individual, couple, family, or group, our prices are affordable and consistent for all categories of passengers. Disneyland Paris Transfers start as low as EUR70, as rides to central Paris, Orly Airport or CDG Airport can be offered at EUR75.</p>
       <p>In contrast to ordinary cabs, our personal Disneyland Paris transfers will have a door-to-door service, licensed chauffeurs, air-conditioned cars, and luggage handling is free of charge. No extra fees or surge fees mean that you can enjoy your trip safely and cost-effectively.</p>
       <p>We will provide you with all the comfort, time-conscious, and affordable rides at prices that will suit your traveling needs. Whether doing business or having leisure, we make sure that you have high-quality comfort at the most reasonable price.</p>

    </div>
    
    

</section>   <?php $this->insert('partials/faq',['faq_type'=>'inner']) ?>

<?php $this->insert('partials/footer') ?>


<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<?php $this->end() ?>

