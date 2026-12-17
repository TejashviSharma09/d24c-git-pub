<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;


$this->layout('layouts/destination', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadtoururl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

 $this->end()

  ?>

<?php $this->push('csshead') ?>
<!--<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>-->
<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>
<!--<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>-->
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php  $this->insert('partials/bannerArea',['image'=>((!empty($page_data['text1_file']))?$GLOBALS['uploadtoururl'].$page_data['text1_file']:$GLOBALS['imageurl'].'common/contact-banner.png'),'header'=>$page_data['banner_text'],'form'=>true]) ?>
<!-- header wrapper end -->


<!-- Blog Detail Start --> 
<section class="blogdetail clearfix">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-12">
                <div class="blogIndent clearfix">

                    <h4 class="fs-4 mt-4 fw-bold text-dark"><?= ((!empty($page_data['title']))?$page_data['title']:'') ?></h4>
                    
                    <?= ((!empty($page_data['text']))?$page_data['text']:'') ?>
                    
                    <img fetchpriority="high" loading="eager" src="<?= ((!empty($page_data['text2_file']))?$GLOBALS['uploadtoururl'].$page_data['text2_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="<?= !empty($page_data['text2_file_alt'])?$page_data['text2_file_alt']:$page_data['banner_text'] ?>" class="img-fluid w-100 object-fit-cover rounded-4 my-4">
                    
                    <h4 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title1']))?$page_data['title1']:'') ?></h4>
                    
                    <?= ((!empty($page_data['text1']))?$page_data['text1']:'') ?>

                    <h4 class="fs-4 mt-4 fw-bold text-dark mb-3"><?= ((!empty($page_data['title2']))?$page_data['title2']:'') ?></h4>
                    
                    <?= ((!empty($page_data['text2']))?$page_data['text2']:'') ?>
                    
                    <img fetchpriority="high" loading="eager" src="<?= ((!empty($page_data['text3_file']))?$GLOBALS['uploadtoururl'].$page_data['text3_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>" alt="<?= !empty($page_data['text3_file_alt'])?$page_data['text3_file_alt']:$page_data['banner_text'] ?>" class="img-fluid w-100 object-fit-cover rounded-4 my-4">
                    
                    <h4 ><?= ((!empty($page_data['title3']))?$page_data['title3']:'') ?></h4>
                    
                    <?= ((!empty($page_data['text3']))?$page_data['text3']:'') ?>

                    <?= ((!empty($page_data['text4']))?$page_data['text4']:'') ?>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 formtabs">
                <?php $this->insert('partials/formTour',['layout'=>$this,'type'=>'T']) ?>
            </div>

        </div>
    </div>
</section>

<?php $this->insert('partials/recentpost') ?> 

<?php $this->insert('partials/faq',['faq_type'=>'tour','page_data'=>$page_data,'layout'=>$this]) ?>    

<?php $this->insert('partials/contact',['layout'=>$this]) ?>  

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

