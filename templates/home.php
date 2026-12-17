<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$getTours = $Db->getall("SELECT title__ as title, id FROM ws_tours WHERE active=1 ORDER BY sort DESC");
$firstTourLink = !empty($getTours)
    ? $GLOBALS['Pagelinks'][$GLOBALS['writelink']['tour']][$getTours[0]['id']]
    : '/tours/';

$this->layout('layouts/homelayout', ['title' => 'User Profile']) 

?>

<?php

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end();

?>
<?php $this->push('csshead') ?>


<!--<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<!--<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link
    rel="preload"
    as="image"
    href="/assets/images/disney24cab-home-banner.jpeg"
    fetchpriority="high"> 

<!--<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />-->

<?php $this->end() ?>


<?php  $this->insert('partials/header') ?> 

<!-- $$$$$ -->
<div class="home_banner py-5" id="bannerForm">
    <!-- $$$$$ hero image as a real <img>: desktop fills the band, mobile shows the whole photo $$$$$ -->
    <img
        class="home_banner__image"
        src="<?= $GLOBALS['imageurl']; ?>disney24cab-home-banner.jpeg"
        width="1600"
        height="862"
        alt="Disney24Cab Paris Disney taxi transfer service"
        fetchpriority="high"
        loading="eager"
        decoding="async">
<!-- $$$$$ -->
    <div class="container py-lg-4">
        <div class="row g-4">
            <div class="col-md-7 col-lg-7 pb-4 text-center text-lg-start home_banner__copy">
                <h1 class="ft_dmsans text-capitalize text-white fw-bold lh-1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEBANNER']?> </h1>
                <p class="text-white lg:py-3 ft_dmsans mb-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BANNERP']?></p>

                                <!--<a href="#" class="btn text-capitalize m-0 text-white w-auto ft_dmsans">View More Fleet<svg class="ms-3" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">-->
                <!--<path d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z" fill="white"></path>-->
                <!--</svg></a>-->
            </div>
            <div class="col-md-5 col-lg-5">
				<?php  $this->insert('partials/heroarea_home_new',['layout'=>$this,'flash'=>$flash]) ?>
            </div>
        </div>
    </div><!--.container-->
</div>

<section class="pricing-strip py-5  d-none" style="background: #f2f2f2; border-bottom: 2px solid #a8a7a7;">

  <div class="container">

    <h2 class="text-center fw-bold mb-1" style="color:#e95440; font-size:1.3rem; text-transform:uppercase; letter-spacing:1px;">

      <?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEPRICE1']?>

    </h2>

    <?php /* ?> 
    <div class="row g-3 d-md-none justify-content-center text-center mb-3">
        <div class="col-12">
            <div class="price-card mobile-menu-card">
                <div class="price-route">Explore France Tours &amp; Excursions:</div>
                <a href="<?= $defaultLinks['excursion'] ?>" class="btn btn-sm btn-primary fw-semibold">View More</a>
            </div>
        </div>
      <div class="col-12">
          <div class="price-card mobile-menu-card">
              <div class="price-route">Explore Paris: Personalized Private Tours</div>
              <a href="<?= $firstTourLink ?>" class="btn btn-sm btn-primary fw-semibold">View More</a>
            </div>
        </div>
    </div>
    <?php */ ?> 

    <p class="text-center text-muted mb-3" style="color:#000000; font-size:1.1rem; letter-spacing:1px;"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_HOMEPRICE2']?></p>

    

    <div class="row g-3 justify-content-center text-center">



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">✈️ CDG → Disneyland</div>

          <div class="price-amount">from <strong>€70</strong></div>

          <div class="price-time">⏱ 45–60 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100">Book Now</a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">✈️ Orly → Disneyland</div>

          <div class="price-amount">from <strong>€80</strong></div>

          <div class="price-time">⏱ 40–55 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100">Book Now</a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">✈️ Beauvais → Disneyland</div>

          <div class="price-amount">from <strong>€150</strong></div>

          <div class="price-time">⏱ 75–90 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100">Book Now</a>

        </div>

      </div>



      <div class="col-6 col-md-3">

        <div class="price-card">

          <div class="price-route">🏙️ Paris City → Disneyland</div>

          <div class="price-amount">from <strong>€80</strong></div>

          <div class="price-time">⏱ 35–50 min</div>

          <a href="#bannerForm" style="font-size:14px; padding:9px 1rem" class="btn btn-sm btn-primary mt-2 fw-semibold w-100">Book Now</a>

        </div>

      </div>



    </div>

  </div>

</section>

<?php // $this->insert('partials/homeOffer') ?>
<?php  $this->insert('partials/homeIcon') ?> 
<br> <h2 class="ft_dmsans mb-5 main_clr text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_TABLE-HOME']?></h2>
<!-- Table Slider Section -->
<div class="table-slider-container">
    <button class="table-slider-arrow prev">❮</button>
    <button class="table-slider-arrow next">❯</button>
    
    <div class="table-slider-wrapper">
        <!-- Table 1 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>CDG - DISNEY</th>
                    </tr>
                </thead>
                <tbody>
                   <tr><td>Passenger 01</td><td>70€</td></tr>
                    <tr><td>Passenger 02</td><td>70€</td></tr>
                    <tr><td>Passenger 03</td><td>70€</td></tr>
                    <tr><td>Passenger 04</td><td>75€</td></tr>
                    <tr><td>Passenger 05</td><td>85€</td></tr>
                    <tr><td>Passenger 06</td><td>85€</td></tr>
                    <tr><td>Passenger 07</td><td>90€</td></tr>
                    <tr><td>Passenger 08</td><td>95€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 2 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>ORLY - DISNEY</th>
                    </tr>
                </thead>
                <tbody>
                   <tr><td>Passenger 01</td><td>80€</td></tr>
                    <tr><td>Passenger 02</td><td>80€</td></tr>
                    <tr><td>Passenger 03</td><td>80€</td></tr>
                    <tr><td>Passenger 04</td><td>85€</td></tr>
                    <tr><td>Passenger 05</td><td>90€</td></tr>
                    <tr><td>Passenger 06</td><td>95€</td></tr>
                    <tr><td>Passenger 07</td><td>100€</td></tr>
                    <tr><td>Passenger 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 3 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>PARIS - DISNEY</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>80€</td></tr>
                    <tr><td>Passenger 02</td><td>80€</td></tr>
                    <tr><td>Passenger 03</td><td>80€</td></tr>
                    <tr><td>Passenger 04</td><td>90€</td></tr>
                    <tr><td>Passenger 05</td><td>90€</td></tr>
                    <tr><td>Passenger 06</td><td>95€</td></tr>
                    <tr><td>Passenger 07</td><td>100€</td></tr>
                    <tr><td>Passenger 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 4 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>BEAUVAIS - DISNEY</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>150€</td></tr>
                    <tr><td>Passenger 02</td><td>150€</td></tr>
                    <tr><td>Passenger 03</td><td>150€</td></tr>
                    <tr><td>Passenger 04</td><td>155€</td></tr>
                    <tr><td>Passenger 05</td><td>160€</td></tr>
                    <tr><td>Passenger 06</td><td>165€</td></tr>
                    <tr><td>Passenger 07</td><td>170€</td></tr>
                    <tr><td>Passenger 08</td><td>175€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 5 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>CDG - PARIS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>75€</td></tr>
                    <tr><td>Passenger 02</td><td>75€</td></tr>
                    <tr><td>Passenger 03</td><td>75€</td></tr>
                    <tr><td>Passenger 04</td><td>85€</td></tr>
                    <tr><td>Passenger 05</td><td>90€</td></tr>
                    <tr><td>Passenger 06</td><td>95€</td></tr>
                    <tr><td>Passenger 07</td><td>100€</td></tr>
                    <tr><td>Passenger 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 6 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>CDG - ORLY</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>85€</td></tr>
                    <tr><td>Passenger 02</td><td>85€</td></tr>
                    <tr><td>Passenger 03</td><td>85€</td></tr>
                    <tr><td>Passenger 04</td><td>90€</td></tr>
                    <tr><td>Passenger 05</td><td>95€</td></tr>
                    <tr><td>Passenger 06</td><td>100€</td></tr>
                    <tr><td>Passenger 07</td><td>100€</td></tr>
                    <tr><td>Passenger 08</td><td>105€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 7 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>BEAUVAIS - PARIS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>150€</td></tr>
                    <tr><td>Passenger 02</td><td>150€</td></tr>
                    <tr><td>Passenger 03</td><td>150€</td></tr>
                    <tr><td>Passenger 04</td><td>155€</td></tr>
                    <tr><td>Passenger 05</td><td>160€</td></tr>
                    <tr><td>Passenger 06</td><td>165€</td></tr>
                    <tr><td>Passenger 07</td><td>170€</td></tr>
                    <tr><td>Passenger 08</td><td>175€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 8 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>ORLY - PARIS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>70€</td></tr>
                    <tr><td>Passenger 02</td><td>70€</td></tr>
                    <tr><td>Passenger 03</td><td>70€</td></tr>
                    <tr><td>Passenger 04</td><td>75€</td></tr>
                    <tr><td>Passenger 05</td><td>80€</td></tr>
                    <tr><td>Passenger 06</td><td>85€</td></tr>
                    <tr><td>Passenger 07</td><td>90€</td></tr>
                    <tr><td>Passenger 08</td><td>90€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 9 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>PARIS - VERSAILLES</th>
                    </tr>
                </thead>
                <tbody>
                   <tr><td>Passenger 01</td><td>65€</td></tr>
                    <tr><td>Passenger 02</td><td>65€</td></tr>
                    <tr><td>Passenger 03</td><td>65€</td></tr>
                    <tr><td>Passenger 04</td><td>70€</td></tr>
                    <tr><td>Passenger 05</td><td>75€</td></tr>
                    <tr><td>Passenger 06</td><td>75€</td></tr>
                    <tr><td>Passenger 07</td><td>75€</td></tr>
                    <tr><td>Passenger 08</td><td>75€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 10 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>CDG - VERSAILLES</th>
                    </tr>
                </thead>
                <tbody>
                   <tr><td>Passenger 01</td><td>95€</td></tr>
                    <tr><td>Passenger 02</td><td>95€</td></tr>
                    <tr><td>Passenger 03</td><td>95€</td></tr>
                    <tr><td>Passenger 04</td><td>100€</td></tr>
                    <tr><td>Passenger 05</td><td>105€</td></tr>
                    <tr><td>Passenger 06</td><td>110€</td></tr>
                    <tr><td>Passenger 07</td><td>115€</td></tr>
                    <tr><td>Passenger 08</td><td>115€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 11 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>PARIS - ASTERIX</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>80€</td></tr>
                    <tr><td>Passenger 02</td><td>80€</td></tr>
                    <tr><td>Passenger 03</td><td>80€</td></tr>
                    <tr><td>Passenger 04</td><td>85€</td></tr>
                    <tr><td>Passenger 05</td><td>90€</td></tr>
                    <tr><td>Passenger 06</td><td>95€</td></tr>
                    <tr><td>Passenger 07</td><td>105€</td></tr>
                    <tr><td>Passenger 08</td><td>110€</td></tr>
                </tbody>
            </table>
        </div>
        
        <!-- Table 12 -->
        <div class="table-slide">
            <table class="table-slider-table">
                <thead>
                    <tr>
                        <th>Passengers</th>
                        <th>DISNEY - VERSAILLES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Passenger 01</td><td>110€</td></tr>
                    <tr><td>Passenger 02</td><td>110€</td></tr>
                    <tr><td>Passenger 03</td><td>110€</td></tr>
                    <tr><td>Passenger 04</td><td>115€</td></tr>
                    <tr><td>Passenger 05</td><td>115€</td></tr>
                    <tr><td>Passenger 06</td><td>120€</td></tr>
                    <tr><td>Passenger 07</td><td>125€</td></tr>
                    <tr><td>Passenger 08</td><td>125€</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderWrapper = document.querySelector('.table-slider-wrapper');
    const slides = document.querySelectorAll('.table-slide');
    const prevBtn = document.querySelector('.table-slider-arrow.prev');
    const nextBtn = document.querySelector('.table-slider-arrow.next');
    
    let currentSlideIndex = 0;
    let slidesPerView = 4; // Default for desktop
    
    function updateSlidesPerView() {
        if (window.innerWidth <= 768) {
            slidesPerView = 1; // Mobile
        } else {
            slidesPerView = 4; // Desktop
        }
        goToSlide(currentSlideIndex);
    }
    
    function goToSlide(index) {
        // Calculate the maximum index based on slides per view
        const maxIndex = Math.max(0, slides.length - slidesPerView);
        
        // Ensure index is within bounds
        currentSlideIndex = Math.max(0, Math.min(index, maxIndex));
        
        // Calculate the translation percentage
        const translateX = -(currentSlideIndex * (100 / slidesPerView));
        sliderWrapper.style.transform = `translateX(${translateX}%)`;
    }
    
    function nextSlide() {
        goToSlide(currentSlideIndex + 1);
    }
    
    function prevSlide() {
        goToSlide(currentSlideIndex - 1);
    }
    
    // Event listeners
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Handle window resize
    window.addEventListener('resize', updateSlidesPerView);
    
    // Initialize
    updateSlidesPerView();
});
</script>

<?php  $this->insert('partials/homePageServices') ?> 
<?php  $this->insert('partials/homeFleet') ?> 
<?php  $this->insert('partials/whyChoose') ?> 

<?php  $this->insert('partials/homeVehicles') ?> 

<?php // $this->insert('partials/homeComfort') ?> 
<?php  $this->insert('partials/extraTemplate') ?> 

<?php // $this->insert('partials/recentpost') ?> 

<?php  $this->insert('partials/faq',['faq_type'=>'inner']) ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
	<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js"></script> 
	<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>datetimepicker/jquery.datetimepicker.full.js"></script> 
	<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js"></script> 
	<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js"></script> 
	<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.min.js"></script> 
	<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js"></script>
	

<?php $this->end() ?>
