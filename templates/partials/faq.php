<?php global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks;
 ?>
 <?php
    if(isset($faq_type) && $faq_type != 'inner'){
        $dataget=mysqli_query($db,"SELECT * FROM ws_faq where active='1' and faq_title='".$page_data['id']."' and page_type='".$faq_type."' and active='1'");   
         $faqschemavalidate = ["@context"=>"https://schema.org","@type"=>"FAQPage"];
    }else if(isset($faq_type) && $faq_type == 'inner'){
        $dataget=mysqli_query($db,"SELECT * FROM ws_footer_faq where active='1' limit 5"); 
    }else{
        $dataget=mysqli_query($db,"SELECT * FROM ws_footer_faq where active='1'");     
    }                    
    $rowcount=mysqli_num_rows($dataget);     
if($rowcount>0){    
?>
        <!-- FAQs Start -->
    <div class="faq py-md-5">
        <div class="container py-sm-5">
            <div class="row g-4 <?= (isset($faq_type))?'justify-content-between':'justify-content-center' ?> ">
        <? if(isset($faq_type)){ ?>
                <div class="col-md-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="75" height="71" viewBox="0 0 75 71" fill="none">
                        <path d="M54.2914 69.9581L44.6849 60.3515H19.5254C14.6317 60.3515 10.6502 56.3701 10.6502 51.4763V19.5256C10.6502 14.6318 14.6317 10.6504 19.5254 10.6504H65.6765C70.5703 10.6504 74.5517 14.6318 74.5517 19.5256V51.4763C74.5517 56.3701 70.5703 60.3515 65.6765 60.3515H60.3514V67.4482C60.3514 68.8895 59.4923 70.1764 58.161 70.7284C57.719 70.9113 57.2557 71 56.7978 71C55.8747 71 54.973 70.6379 54.2914 69.9581Z" fill="#E95440"/>
                        <path d="M69.2266 40.8261V11.403C68.1367 10.9255 66.9403 10.6504 65.6765 10.6504H19.5254C14.6317 10.6504 10.6502 14.6318 10.6502 19.5256V51.4763C10.6502 56.3701 14.6317 60.3515 19.5254 60.3515H26.7463L32.0714 55.0264H55.0263C62.856 55.0264 69.2266 48.6558 69.2266 40.8261Z" fill="#E95440"/>
                        <path d="M17.754 60.3496C17.296 60.3496 16.8327 60.2609 16.3907 60.078C15.0594 59.526 14.2003 58.2391 14.2003 56.7978V49.7011H8.87521C3.98142 49.7011 0 45.7197 0 40.8259V8.87521C0 3.98142 3.98142 0 8.87521 0H55.0263C59.9201 0 63.9015 3.98142 63.9015 8.87521V40.8259C63.9015 45.7197 59.9201 49.7011 55.0263 49.7011H29.8668L20.2603 59.3077C19.5787 59.9875 18.6752 60.3496 17.754 60.3496Z" fill="#FFAF7D"/>
                        <path d="M31.9507 31.9512C30.9691 31.9512 30.1757 31.156 30.1757 30.1761V28.8094C30.1757 26.2302 31.6401 23.8836 34.095 22.5328C35.8434 21.5654 36.7203 19.5703 36.273 17.5716C35.9109 15.99 34.6009 14.6783 33.0122 14.3162C31.7537 14.0268 30.4899 14.2611 29.4568 14.9711C28.4308 15.6758 27.7421 16.7817 27.5682 18.0029C27.4279 18.9721 26.5511 19.6519 25.557 19.5081C24.5879 19.3679 23.9133 18.4697 24.0518 17.4988C24.3695 15.2977 25.605 13.3097 27.4457 12.0459C29.3059 10.7696 31.5673 10.3507 33.8003 10.8548C36.7345 11.5258 39.0651 13.8546 39.7343 16.7888C40.5331 20.346 38.9568 23.8996 35.8114 25.6409C34.505 26.3598 33.7258 27.5438 33.7258 28.8094V30.1761C33.7258 31.156 32.9323 31.9512 31.9507 31.9512Z" fill="white"/>
                        <path d="M31.9507 39.0511C32.9311 39.0511 33.7258 38.2563 33.7258 37.276C33.7258 36.2957 32.9311 35.501 31.9507 35.501C30.9704 35.501 30.1757 36.2957 30.1757 37.276C30.1757 38.2563 30.9704 39.0511 31.9507 39.0511Z" fill="white"/>
                    </svg>
                    <p class="ft_robot pt-4 pb-1 cl2 text-uppercase let_spacing"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FREQUENTLY']?></p>
                    <h2 class="ft_dmsans cl2 text-uppercase"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ASKEDQUESTIONS']?></h2>
                    <a href="<?= $defaultLinks['faq']; ?>" class="btn text-capitalize mt-5 text-white w-auto ft_dmsans d-none d-md-inline-flex">
                        <?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A22']?>
                        <svg class="ms-3" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">
                        <path d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z" fill="white"></path>
                        </svg>
                    </a>
                </div>
                
        <? }  ?>
                <div class="col-md-7">
                    <div class="accordion" id="accordionfaq">
                        <?php
                            $i=1;    
                            foreach($dataget as $value){
                                if(isset($faq_type)){
                                        $faqschemavalidate["mainEntity"][]=[
                                        "@type"=>"Question",
                                        "name"=>$value['title_'.$CCpu->lang],
                                        "acceptedAnswer"=>[
                                            "@type"=>"Answer",
                                            "text"=> $value['text_'.$CCpu->lang]
                                        ]
                                    ];
                                }
                        ?>
                                <div class="accordion-item border-0 bg-transparent border-bottom">
                                    <h2 class="accordion-header" id="heading<?php echo $i; ?>"> 
                                        <button class="cl7 accordion-button bg-transparent ft_robot cl2 py-4 <?php echo ($i>1)?'collapsed':''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>" aria-expanded="false" aria-controls="faq<?php echo $i; ?>">
                                            <?php echo $value['title_'.$CCpu->lang];?>
                                        </button>                            
                                    </h2>
                                    <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo ($i == 1)?'show':''; ?>" aria-labelledby="heading<?php echo $i; ?>" data-bs-parent="#accordionfaq">
                                        <div class="accordion-body ft_robot pt-0 cl8">
                                            <?php echo $value['text_'.$CCpu->lang];?>
                                        </div>
                                    </div>
                                </div>
                        <?php
                             $i++;   
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php  if(isset($faq_type)){ ?>            
        <div class="d-md-none text-center">
            <a href="#" class="btn text-capitalize mt-5 text-white w-auto ft_dmsans">
                <?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A22']?>
                <svg class="ms-3" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">
                <path d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z" fill="white"></path>
                </svg>
            </a>
        </div>
<?php 
}
if(isset($faq_type) && $faq_type != 'inner'){
    $layout->push('scripthead') ?>
    <script type="application/ld+json">
         <?php echo json_encode($faqschemavalidate); ?>
    </script>
    <?php $layout->end() ?>

<?php } } ?>


