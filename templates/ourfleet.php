<?php $this->layout('layouts/homelayout') ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end();

?>

<?php $this->push('csshead') ?>
<!--<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>-->
<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>
<!--<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>-->
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'fleet-bg.png','header'=>'Our Fleet']) ?> 

 <!-- Our Fleet -->
 <section class="OurFleet clearfix">
    <div class="container">
        <h2>Our Limousine Fleet</h2>
        <div class="small-txt mb-5">Take the stress out of your airport journey with Disney24Cab private limousine services at affordable rates. Book us and get a private transfer waiting for you at the location to get you to the desired destination on-time. Choose from our wide variety of latest luxury fleets that can be tailored according to your needs. Our Disney24Cab Limousine service can be hired on hourly-basis or one-way transfer to get around the city with a locally-knowledgeable driver.</div>
        <div class="row">
            <?php 
                foreach($cars as $key=>$car){
            ?>
                <div class="col-lg-4 mb-4 text-center">
                    <!-- <h5 class="ft_dmsans cl3">Business Class</h5> -->
                    <p class="ft_dmsans cl4 py-3"><?php echo $car['title'] ?></p>
                    <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['carurl'].$car['image']; ?>" alt="">
                    <ul class="d-flex py-4 gap-3 justify-content-center">
                        <li class="d-flex gap-2">
                            <div class="passenger__icon"></div>
                            <p class="ft_dmsans cl4">Passengers: <?php echo $car['capacity'] ?></p>
                        </li>
                        <li class="d-flex gap-2">
                            <div class="passenger__icon"></div>
                            <p class="ft_dmsans cl4">Luggage: <?php echo $car['luggage'] ?></p>
                        </li>
                        <li class="d-flex gap-2">
                            <div class="ac__icon"></div>
                            <p class="ft_dmsans cl4">AC: Yes</p>
                        </li>
                    </ul>
                    <a href="#" class="btn text-capitalize m-0 text-white bg_cl3 ft_dmsans">
                        Book Now 
                        <svg class="ms-3" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">
                        <path d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z" fill="white"></path>
                        </svg>
                    </a>
                </div>
                <?php } ?>
            </div>
    </div>
 </section>

<?php $this->insert('partials/homeComfort') ?>

<?php $this->insert('partials/faq',['layout'=>$this,'faq_type'=>'inner']) ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>

