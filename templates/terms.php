<?php 
global $pageData,$CCpu;
$this->layout('layouts/headerfooterlayout', ['title' => 'User Profile']) ?>
<?php  
	$this->push('meta'); 
	$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
 	$this->end() 
 ?>
<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="<?= $GLOBALS['weburl']; ?>images/favicon.png" />
<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet"  type="text/css"/>

<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 
<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'home_banner.png','header'=>$pageData['pageData']['title_'.$CCpu->lang]]) ?> 

<section class="py-5 privacyPage">
    <div class="container">
        
 <div class="row align-items-center justify-content-between">
<!--<div class="normalpagestatic clearfix">-->
	<div class="container">
	   
		<?php 

		echo $pageData['pageData']['text_'.$CCpu->lang]; 

		?>
	</div>
</div>

    </div>
</section>





<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>
<?php $this->end() ?>
