<?php 
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;


$this->layout('layouts/destination', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadbookingurl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

 $this->end()

  ?>

<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>


<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 


<!-- Inner Heroarea -->
<section class="updated__search__wrapper inner__banner clearfix" style="background: url(<?= ((!empty($page_data['text_file']))?$GLOBALS['uploadbookingurl'].$page_data['text_file']:$GLOBALS['imageurl'].'common/contact-banner.png'); ?>); background-size: cover;">
    <div class="container">
        <h1 class="mb-4"><?php echo $page_data['banner_text']; ?></h1>
        <!-- <div class="formtabs clearfix bg-white p-4 rounded-4"> -->
                <?php  $this->insert('partials/booking_home_form',['layout'=>$this,'flash'=>$flash]) ?>
            
        <!-- </div> -->
    </div>
</section>      
    
    
<!-- Blog Detail Start --> 
<section class="airdetailwrap clearfix">
    <div class="container">
        <?php 
            $this->insert('partials/leftrightblock',[
                    'block'=>'left',
                    'imageurl'=>((!empty($page_data['text1_file']))?$GLOBALS['uploadbookingurl']:$GLOBALS['imageurl']),
                    'image'=>((!empty($page_data['text1_file']))?$page_data['text1_file']:'common/contact-banner.png'),
                    'imagealt'=>!empty($page_data['text1_file_alt'])?$page_data['text1_file_alt']:$page_data['banner_text'],
                    'text'=>((!empty($page_data['text']))?$page_data['text']:''),
                    'title'=>((!empty($page_data['title']))?$page_data['title']:'')
                ]) 
        ?> 
        <?php 
            $this->insert('partials/leftrightblock',[
                    'block'=>'right',
                    'imageurl'=>((!empty($page_data['text2_file']))?$GLOBALS['uploadbookingurl']:$GLOBALS['imageurl']),
                    'image'=>((!empty($page_data['text2_file']))?$page_data['text2_file']:'common/contact-banner.png'),
                    'imagealt'=>!empty($page_data['text2_file_alt'])?$page_data['text2_file_alt']:$page_data['banner_text'],
                    'text'=>((!empty($page_data['text1']))?$page_data['text1']:''),
                    'title'=>((!empty($page_data['title1']))?$page_data['title1']:'')
                ]) 
        ?> 

        <?php 
            $this->insert('partials/leftrightblock',[
                    'block'=>'left',
                    'imageurl'=>((!empty($page_data['text3_file']))?$GLOBALS['uploadbookingurl']:$GLOBALS['imageurl']),
                    'image'=>((!empty($page_data['text3_file']))?$page_data['text3_file']:'common/contact-banner.png'),
                    'imagealt'=>!empty($page_data['text3_file_alt'])?$page_data['text3_file_alt']:$page_data['banner_text'],
                    'text'=>((!empty($page_data['text2']))?$page_data['text2']:''),
                    'title'=>((!empty($page_data['title2']))?$page_data['title2']:'')
                ]) 
        ?> 
        <?php 
            $this->insert('partials/leftrightblock',[
                    'block'=>'right',
                    'imageurl'=>((!empty($page_data['text4_file']))?$GLOBALS['uploadbookingurl']:$GLOBALS['imageurl']),
                    'image'=>((!empty($page_data['text4_file']))?$page_data['text4_file']:'common/contact-banner.png'),
                    'imagealt'=>!empty($page_data['text4_file_alt'])?$page_data['text4_file_alt']:$page_data['banner_text'],
                    'text'=>((!empty($page_data['text3']))?$page_data['text3']:''),
                    'title'=>((!empty($page_data['title3']))?$page_data['title3']:'')
                ]) 
        ?> 

        
    </div>
</section>

<?php 
    $this->insert('partials/leftrightblock',[
        'block'=>'row',
        'text'=>((!empty($page_data['text4']))?$page_data['text4']:''),
        'title'=>((!empty($page_data['title4']))?$page_data['title4']:'')
    ]) 
?> 

<div style="width: 100%; max-width: 1200px; margin: 30px auto; font-family: sans-serif; padding: 2px; box-sizing: border-box;">
    
    <h2 style="text-align: center; color: #333; margin-bottom: 25px; font-size: 28px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A109']?></h2>

    <div style="position: relative; overflow: hidden; padding: 0 50px;">
        <input type="radio" name="disney-slider" id="t-1" checked style="display:none;">
        <input type="radio" name="disney-slider" id="t-2" style="display:none;">
        <input type="radio" name="disney-slider" id="t-3" style="display:none;">

        <div class="slider-inner" style="display: flex; width: 300%; transition: transform 0.6s cubic-bezier(0.77, 0, 0.175, 1);">
            
            <div style="width: 33.33%; display: flex; flex-wrap: wrap; justify-content: space-between; box-sizing: border-box; padding: 0 5px;">
                <div style="flex: 0 0 48%; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-left: 6px solid #eb5d43; margin-bottom: 10px; min-height: 250px; display: flex; flex-direction: column;">
                    <p style="font-size: 15px; color: #555; line-height: 1.6; flex-grow: 1;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A110']?></p>
                    <strong style="color: #333; display: block; margin-top: 15px;">Annemarie M</strong>
                </div>
                <div style="flex: 0 0 48%; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-left: 6px solid #eb5d43; margin-bottom: 10px; min-height: 250px; display: flex; flex-direction: column;">
                    <p style="font-size: 15px; color: #555; line-height: 1.6; flex-grow: 1;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A112']?></p>
                    <strong style="color: #333; display: block; margin-top: 15px;">Cecille Z</strong>
                </div>
            </div>

            <div style="width: 33.33%; display: flex; flex-wrap: wrap; justify-content: space-between; box-sizing: border-box; padding: 0 5px;">
                <div style="flex: 0 0 48%; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-left: 6px solid #eb5d43; margin-bottom: 10px; min-height: 250px; display: flex; flex-direction: column;">
                    <p style="font-size: 15px; color: #555; line-height: 1.6; flex-grow: 1;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A114']?></p>
                    <strong style="color: #333; display: block; margin-top: 15px;">Mary L.</strong>
                </div>
                <div style="flex: 0 0 48%; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-left: 6px solid #eb5d43; margin-bottom: 10px; min-height: 250px; display: flex; flex-direction: column;">
                    <p style="font-size: 15px; color: #555; line-height: 1.6; flex-grow: 1;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A116']?></p>
                    <strong style="color: #333; display: block; margin-top: 15px;">Deb S.</strong>
                </div>
            </div>

            <div style="width: 33.33%; display: flex; flex-wrap: wrap; justify-content: space-between; box-sizing: border-box; padding: 0 5px;">
                <div style="flex: 0 0 48%; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-left: 6px solid #eb5d43; margin-bottom: 10px; min-height: 250px; display: flex; flex-direction: column;">
                    <p style="font-size: 15px; color: #555; line-height: 1.6; flex-grow: 1;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A118']?></p>
                    <strong style="color: #333; display: block; margin-top: 15px;">Leonard M.</strong>
                </div>
                <div style="flex: 0 0 48%; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-left: 6px solid #eb5d43; margin-bottom: 10px; min-height: 250px; display: flex; flex-direction: column;">
                    <p style="font-size: 15px; color: #555; line-height: 1.6; flex-grow: 1;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A120']?></p>
                    <strong style="color: #333; display: block; margin-top: 15px;">Shannon G</strong>
                </div>
            </div>
        </div>

        <div class="nav-btn left-btn prev-1" style="display:none;"><label for="t-3">❮</label></div>
        <div class="nav-btn right-btn next-1" style="display:none;"><label for="t-2">❯</label></div>
        
        <div class="nav-btn left-btn prev-2" style="display:none;"><label for="t-1">❮</label></div>
        <div class="nav-btn right-btn next-2" style="display:none;"><label for="t-3">❯</label></div>
        
        <div class="nav-btn left-btn prev-3" style="display:none;"><label for="t-2">❮</label></div>
        <div class="nav-btn right-btn next-3" style="display:none;"><label for="t-1">❯</label></div>

    </div>

    <style>
        /* Slider Movement */
        #t-1:checked ~ .slider-inner { transform: translateX(0); }
        #t-2:checked ~ .slider-inner { transform: translateX(-33.33%); }
        #t-3:checked ~ .slider-inner { transform: translateX(-66.66%); }

        /* Navigation Visibility */
        #t-1:checked ~ .prev-1, #t-1:checked ~ .next-1 { display: block !important; }
        #t-2:checked ~ .prev-2, #t-2:checked ~ .next-2 { display: block !important; }
        #t-3:checked ~ .prev-3, #t-3:checked ~ .next-3 { display: block !important; }

        /* Arrow Styling */
        .nav-btn { position: absolute; top: 50%; transform: translateY(-50%); z-index: 100; background: #eb5d43; width: 40px; height: 40px; border-radius: 50%; text-align: center; line-height: 40px; cursor: pointer; transition: 0.3s; }
        .nav-btn label { color: #fff; cursor: pointer; font-size: 20px; display: block; width: 100%; height: 100%; }
        .nav-btn:hover { background: #333; }
        .left-btn { left: 0; }
        .right-btn { right: 0; }

        @media (max-width: 800px) {
            .slider-inner > div { justify-content: center !important; }
            .slider-inner div[style*="flex: 0 0 48%"] { flex: 0 0 100% !important; }
            h2 { font-size: 20px !important; }
        }
    </style>
</div>

<?php $this->insert('partials/faq',['faq_type'=>'booking','page_data'=>$page_data,'layout'=>$this]) ?>    

<?php $this->insert('partials/contact',['layout'=>$this]) ?>  
<?php $this->insert('partials/trackingcode') ?>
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

