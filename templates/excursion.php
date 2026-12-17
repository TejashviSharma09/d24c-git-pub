<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;

$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php  

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

 ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="<?= $GLOBALS['weburl']; ?>images/favicon.png" />

<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />

    

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

<?php  $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images2.jpg','header'=>$pageData['pageData']['title_'.$CCpu->lang]]) ?>


<!-- Blog Detail Start --> 
<section class="blogdetail clearfix">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-12 formtabs order-lg-2">
                <?php $this->insert('partials/formTour',['layout'=>$this,'type'=>'E']) ?>
            </div>
            <div class="col-lg-8 col-md-8 col-12 order-lg-1">
                <div class="blogIndent clearfix">
                    <?php echo $pageData['page_text'] ?>
                </div>
            </div>
            
        </div>
    </div>
</section>

<?php  $this->insert('partials/recentpost') ?>

<?php  $this->insert('partials/faq',['faq_type'=>'inner']) ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>


<?php $this->insert('partials/footer') ?>


<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<?php $this->end() ?>

