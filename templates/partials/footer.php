<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;




$getBookings = $Db->getall("SELECT title__ as title ,id FROM ws_booking WHERE active=1 ORDER BY sort DESC");
$getBooking ='';

foreach($getBookings as $key=>$booking){

  $blink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['booking']][$booking['id']];

  $getBooking .= '<li><a href="'.$blink.'" class="dropdown-item">'.$booking['title'].'</a></li>';

}


?>

<!-- Footer Start -->
<footer>
  <div class="footer_top py-5" style="background-color: #151E22;">
    <div class="container pt-3">
        <div class="row text-white text-start">
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="https://www.disney24cab.com/" class="mb-3">
                    <img fetchpriority="high" src="<?= $GLOBALS['imageurl'] ?>logo.webp" alt="Disney24Cab: Disney Private Transfer Services" width="150" height="60">
                </a>
                <p class="ft_robot cl6 pt-4 mt-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A62']?> <br> <br>
                <?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A63']?></p>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="ps-lg-4"> 
                    <h6 class="mb-4 fw-bold ft_robot main_clr"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOKING_H']?></h6>
                    <ul class="footer_top_list ps-3 d-flex flex-column">
                        <?php echo $getBooking; ?>
                    </ul>
                </div>
            </div>
            <!-- <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="mb-4 fw-bold ft_robot main_clr">Services</h6>
                <ul class="footer_top_list ps-3 d-flex flex-column gap-2">
                    <li>
                        <a href="">Chauffeur Service</a>
                    </li>
                    <li>
                        <a href="">Private Jet Services</a>
                    </li>
                    <li>
                        <a href="">Personal Concierge Services</a>
                    </li>
                    <li>
                        <a href="">Airport Transfer Chauffeur Service</a>
                    </li>
                    <li>
                        <a href="">V-class Chauffeur Hire</a>
                    </li>
                        <li>
                        <a href="">VIP Hotel Transfer Chauffeur Service</a>
                    </li>
                        <li>
                        <a href="">Maybach Chauffeur Service</a>
                    </li>
                        <li>
                        <a href="">Benz S-Class Chauffeur Service</a>
                    </li>
                        <li>
                        <a href="">More Services</a>
                    </li>
                </ul>
            </div> -->
            <div class="col-lg-2 col-md-6 mb-4 contacter">
                <h6 class="mb-4 fw-bold ft_robot main_clr"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU41']?></h6>
                <ul class="footer_top_list ps-3 d-flex flex-column">
                    <li><a href="<?= $defaultLinks['tours']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_CITY_TOURS']?></a></li>
                    <li><a href="<?= $defaultLinks['excursion']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EXCURSION_FRANCE']?></a></li>
                    <li><a href="<?= $defaultLinks['booking']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A2']?></a></li>
                    <li><a href="<?= $defaultLinks['faq']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FAQ11']?></a></li>
                    <li><a href="<?= $defaultLinks['rates']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PARIS_EAGLE_A3']?></a></li>
                    <li><a href="<?= $defaultLinks['blog']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BLOG']?></a></li>
                    <li><a href="<?= $defaultLinks['contact']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU116']?></a></li>
                    <li><a href="<?= $defaultLinks['about']; ?>">About Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mt-4">
              <h6 class="mb-4 fw-bold ft_robot main_clr"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BIPEC1']?></h6>
              <ul class="footer_top_list ps-3 d-flex flex-column">
                <li>
  <a href="https://share.google/Jt3vGIq7CS9DQLRE6" 
     target="_blank" 
     rel="noopener noreferrer"
     title="Disneyland Paris Cab By Disney24Cab">
    19 rue de Meaux, 77230 <br>Dammartin en Goele
  </a>
</li>
                <!--<li><a href="tel:+33 698842828">+33 698842828</a></li>-->
                <li><a href="tel:+33 695839938">+33 695839938</a></li>
                <li><a href="tel:+442031292797">UK: +442031292797</a></li>
                <li><a href="mailto:booking@disney24cab.com">booking@disney24cab.com</a></li>
              </ul><br>
        </div>
        </div>
    </div>
</div>
<div class="copyrights py-4" style="background-color: #111517;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12">
                <p class="mb-0 ft_roboto"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COPYRIGHTPEC']?> &copy; <?= date("Y",time()) ?>. <?=$GLOBALS['ar_define_langterms']['MSG_ALL_ARRPEC']?>   |  <a href="<?= $GLOBALS['defaultLinks']['terms'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COOKIE-POLICY']?></a>   |    <a href="<?= $GLOBALS['defaultLinks']['privacypolicy'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PRIVACY-POLICY']?></a>  |    <a href="https://www.cubicalseo.com/service/seo"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DBCPEC']?></a></p>
            </div>
        </div>
    </div>
</div>
</footer>
  <!-- Sticky -->
    
<!-- Sticky -->
<div class="whatsappdesk">
    <a href="https://wa.me/+33695839938" title="Ask for help!"target="_blank" class="whatsapp-color">
    <svg version="1.1" id="fi_733641" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve" width="20" height="20" fill="#fff">
                    <g>
                        <g>
                            <path d="M256.064,0h-0.128C114.784,0,0,114.816,0,256c0,56,18.048,107.904,48.736,150.048l-31.904,95.104l98.4-31.456
                                C155.712,496.512,204,512,256.064,512C397.216,512,512,397.152,512,256S397.216,0,256.064,0z M405.024,361.504
                                c-6.176,17.44-30.688,31.904-50.24,36.128c-13.376,2.848-30.848,5.12-89.664-19.264C189.888,347.2,141.44,270.752,137.664,265.792
                                c-3.616-4.96-30.4-40.48-30.4-77.216s18.656-54.624,26.176-62.304c6.176-6.304,16.384-9.184,26.176-9.184
                                c3.168,0,6.016,0.16,8.576,0.288c7.52,0.32,11.296,0.768,16.256,12.64c6.176,14.88,21.216,51.616,23.008,55.392
                                c1.824,3.776,3.648,8.896,1.088,13.856c-2.4,5.12-4.512,7.392-8.288,11.744c-3.776,4.352-7.36,7.68-11.136,12.352
                                c-3.456,4.064-7.36,8.416-3.008,15.936c4.352,7.36,19.392,31.904,41.536,51.616c28.576,25.44,51.744,33.568,60.032,37.024
                                c6.176,2.56,13.536,1.952,18.048-2.848c5.728-6.176,12.8-16.416,20-26.496c5.12-7.232,11.584-8.128,18.368-5.568
                                c6.912,2.4,43.488,20.48,51.008,24.224c7.52,3.776,12.48,5.568,14.304,8.736C411.2,329.152,411.2,344.032,405.024,361.504z"></path>
                        </g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    </svg>
                        </a>
</div>  

<div id="main-div">
                          <div id="main-button" class="wave">
                            <svg id="fi_2983720" enable-background="new 0 0 512.012 512.012" height="20" viewBox="0 0 512.012 512.012" width="20" xmlns="http://www.w3.org/2000/svg" fill="#fff" class=""><g><path d="m333.201 115.038c-28.905-59.021-89.37-98.042-157.193-98.042-97.047 0-176 78.505-176 175 0 26.224 5.63 51.359 16.742 74.794l-16.451 82.265c-2.094 10.472 7.144 19.728 17.618 17.656l83.279-16.465c11.213 5.319 22.813 9.364 34.732 12.151-26.717-126.541 69.199-245.321 197.273-247.359z"></path><path d="m495.266 394.79c2.874-6.061 5.373-12.237 7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148 75.486-183.148 174.804 0 96.414 78.361 174.857 174.743 174.997 26.143-.035 51.201-5.663 74.568-16.747 91.207 18.032 84.094 16.75 86.189 16.75 9.479 0 16.56-8.686 14.709-17.941z"></path></g></svg>
                          </div>
                          <a href="tel:+33695839938" target="_blank" class="telegram-color">
                              <svg version="1.1" id="fi_483947" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 384 384" style="enable-background:new 0 0 384 384;" xml:space="preserve" width="16" height="20" fill="#fff">
                    <g>
                        <g>
                            <path d="M353.188,252.052c-23.51,0-46.594-3.677-68.469-10.906c-10.719-3.656-23.896-0.302-30.438,6.417l-43.177,32.594
                                c-50.073-26.729-80.917-57.563-107.281-107.26l31.635-42.052c8.219-8.208,11.167-20.198,7.635-31.448
                                c-7.26-21.99-10.948-45.063-10.948-68.583C132.146,13.823,118.323,0,101.333,0H30.813C13.823,0,0,13.823,0,30.813
                                C0,225.563,158.438,384,353.188,384c16.99,0,30.813-13.823,30.813-30.813v-70.323C384,265.875,370.177,252.052,353.188,252.052z"></path>
                        </g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    </svg>
      </a>
      <a href="mailto:booking@disney24cab.com" target="_blank" class="messenger-color">
          <svg id="fi_11502370" enable-background="new 0 0 512 512" height="20" viewBox="0 0 512 512" width="20" xmlns="http://www.w3.org/2000/svg" fill="#fff"><path clip-rule="evenodd" d="m62.843 98.364 138.32 138.38c30.168 30.11 79.482 30.136 109.675 0l138.32-138.38c1.393-1.393 1.19-3.687-.426-4.814-14.108-9.839-31.273-15.672-49.763-15.672h-285.936c-18.491 0-35.656 5.834-49.764 15.672-1.616 1.127-1.819 3.421-.426 4.814zm-36.964 66.667c0-14.54 3.605-28.278 9.955-40.353.993-1.889 3.51-2.271 5.019-.762l136.569 136.569c43.247 43.31 113.885 43.335 157.158 0l136.569-136.569c1.509-1.509 4.026-1.127 5.019.762 6.349 12.075 9.955 25.814 9.955 40.353v181.937c0 48.093-39.121 87.154-87.154 87.154h-285.936c-48.032 0-87.154-39.061-87.154-87.154z" fill-rule="evenodd"></path></svg>
      </a>



</div>
    
    