<?php 

global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout',['page_data'=>$pageData]) 

?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['blogurl'].($page_data['image']?$page_data['image']:''),'ogtype'=>'blog']);

 $this->end() ?>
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

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['blogurl'].$page_data['image'],'header'=>$page_data['title']]) ?> 

<!-- Blog Detail Start --> 
<section class="blogdetail clearfix">
    <div class="container">
        <div class="row">
             <div class="col-lg-4 col-md-4 col-12 formtabs order-lg-2">
                <div style="border:1px solid #eee; border-radius: 10px;"><?php  $this->insert('partials/heroarea_home_new',['layout'=>$this]) ?></div>
            </div>
            <div class="col-lg-8 col-md-8 col-12 order-lg-1">
                <div class="blogIndent clearfix">
                    <?=$page_data['text']?> 
                </div>
            </div>
           
        </div>
    </div>
</section>

<?php $this->insert('partials/recentpost') ?> 

<?php $this->insert('partials/faq',['layout'=>$this,'faq_type'=>'blog']) ?>

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>

<?php $this->end() ?>





