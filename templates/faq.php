<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php  $this->push('meta'); 
$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
 $this->end() ?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?php echo $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>

<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images1.jpg','header'=>$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU33']]) ?> 


<?php $this->insert('partials/faq') ?> 

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?php echo $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>
