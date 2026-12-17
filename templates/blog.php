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

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images3.jpg','header'=>'Blogs']) ?> 

<!-- Blogs -->
<section class="Blogswrap clearfix">
    <div class="container">
       <div class="row"> 
       <div class="col-lg-3 col-md-4 col-12 order-lg-2">
        	<div style="border:1px solid #eee; border-radius: 10px;"><?php  $this->insert('partials/heroarea_home_new',['layout'=>$this,'flash'=>$flash]) ?></div>
        </div>
        <div class="col-lg-9 col-md-8 col-12 order-lg-1">
            <div class="row">
            	<?php  									
					foreach ($blogelement as $elm) {	
						$orgDate= $elm['date']; 
						$newDate = date("F jS, Y", strtotime($orgDate));  
												
				?>
				<div class="col-lg-6 col-md-6 col-12 mb-4">
                    <div class="blog-header">
                    <img fetchpriority="high" loading="eager" src="<?php echo $GLOBALS['blogurl'].$elm['image']; ?>" alt="<?php echo $elm['page_title']; ?>" class="img-fluid">
                    </div>
                    <!--<small>Transportation - By admin - 21/07/2024</small>--><br>
                    <h2><a href="<?= $GLOBALS['weburl'].ltrim($elm['cpu'],'/'); ?>"><?php echo $elm['page_title']; ?></a></h2>
                    <p><?php echo trim_text($elm['text'], 300).'...'; ?></p>
                </div>
               
            	<?php   
					}
				 	paginate( $Paginator )
				 ?>
            </div>
        </div>
        
    </div>
</div>


<?php $this->insert('partials/footer') ?>    
<?php $this->push('scriptsbottom') ?>
    <script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<?php $this->end() ?>


