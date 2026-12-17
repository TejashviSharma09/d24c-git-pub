<?php 
global $CCpu , $Main , $Db, $templates,$pageData;
$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php  
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end() 
 ?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<!--<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?php echo $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>-->
<link async="async" rel="stylesheet" href="<?php echo $GLOBALS['cssurl']; ?>intlTelInput.css">
<link href="<?php echo $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>
<!--<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>-->
<link href="<?php echo $GLOBALS['cssurl']; ?>datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 


<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images1.jpg','header'=>$pageData['pageData']['title_'.$CCpu->lang]]) ?> 

<!-- Booking  -->
<section class="bookingwrap clearfix" style="background-color: black;"> <br> 
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-5 col-12">
                <div class="formtabs clearfix">
                    <?php $this->insert('partials/heroarea_home_new',["layout"=>$this]) ?>      
                </div>
            </div>
        </div>
    </div>
    <br> 
</section>

<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
    <script src="<?php echo $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
    <script src="<?php echo $GLOBALS['jsurl']; ?>intlTelInput.js" as="script"></script>
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>