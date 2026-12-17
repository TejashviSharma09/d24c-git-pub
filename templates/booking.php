
<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;

$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end();
?>
<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>

<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images-booking-page.webp','header'=>'Booking']) ?> 



  <!-- content wrapper start -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4 gx-lg-5">
                    
                        <?php
                            $query ="SELECT                             
                                    ar.title__ as title,ar.text4__ as text,ar.text2_file as image,ar.text2_file_alt as alt, ar.id
                                    FROM ws_booking as ar where  ar.active=1 ORDER BY ar.id ASC ";                 
                            $bookings = $Db->getall($query);   
                            foreach($bookings as $booking){
                        ?> 
                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="blog__card">
                                <a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']] ?>" class="d-block thumbnail mb-4">
                                    <img fetchpriority="high" loading="eager" src="<?= $GLOBALS['uploadbookingurl'].$booking['image']; ?>" alt="thumbnail" class="img-fluid w-100 transition" />
                                </a> 
                                <h3 class="lead-sm fw-semibold title mb-2">
                                    <a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']] ?>" ><?=$booking['title']?></a>
                                </h3>
                                <p class="small mb-4"><?= (substr(strip_tags($booking['text']),0,70) !='')?substr(strip_tags($booking['text']),0,70).'...':''; ?></p> 
                              <p><a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']] ?>" class="btn btn-primary fs-6 py-2 rounded-pill">Read more...</a></p>
                            </div>
                        </div><!--.col-->
                        <?php } ?>
                    
                </div><!--.row-->
            </div><!--.container-->
        </section>
        <!-- content wrapper end -->
<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php  $this->insert('partials/faq',['faq_type'=>'inner']) ?>
         
<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" as="script"></script> 
  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" as="script"></script>  

<?php $this->end() ?>

