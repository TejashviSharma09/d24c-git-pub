<?php 

if($block == 'left'){
     if(!empty($text)){ ?>

        <div class="row mb-4">
            <div class="col-lg-6 col-md-6 col-12">
               <img fetchpriority="high" loading="eager" src="<?= $imageurl.$image ?>" class="img-fluid" alt="<?php echo $title ?>" />
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <h3><?= $title ?></h3>
                <p><?= html_entity_decode($text) ?></p>
            </div>
        </div>
  	<?php } 
} 


if($block == 'right'){
     if(!empty($text)){ ?>
        <div class="row mb-4">
            <div class="col-lg-6 col-md-6 col-12">
                <h3><?= $title ?></h3>
                <p><?= html_entity_decode($text) ?></p>
            </div>
             <div class="col-lg-6 col-md-6 col-12">
                <img fetchpriority="high" loading="eager" src="<?= $imageurl.$image ?>" class="img-fluid" alt="<?php echo (!empty($imagealt)?$imagealt:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$pageId]) ?>" />
            </div>
        </div>
    <?php } 
} 



if($block == 'row'){ ?>
    <<section class="bg-light py-5 airportmore">
        <div class="container">
        <h2><?= $title ?></h2> 
        <p>
            <?= html_entity_decode($text) ?>
        </div>     
    </div>
<?php } ?>