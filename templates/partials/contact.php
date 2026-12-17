<?php global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks; ?> 



<!-- Get in Touch -->

<div class="contact">

        <div class="container pb-md-5 position-relative">

            <img fetchpriority="high" src="<?= $GLOBALS['imageurl'] ?>/contact_bg.png" alt="Get in Touch, Most reliable Disney Paris Cab" class="contact_bg" width="640" height="484">

            <div class="row align-items-center pb-5">

                <div class="col-md-6">

                    <p class="ft_robot pt-5 pb-1 cl2 text-uppercase let_spacing"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_LETS']?></p>

                    <h2 class="ft_dmsans cl2 text-uppercase"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GETINTOUCH']?></h2>

                    <p class="ft_robot py-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A24']?></p>

                    <form class="mt-3" id="contactingenquiry1" method="post">

                        <div class="row g-4 text-start">

                            <div class="col-md-6">

                                <input type="text" class="form-control ft_robot" name="name" id="nameenquiry1" placeholder="Full name">

                            </div>

                            <div class="col-md-6">

                                <input type="email" class="form-control ft_robot" id="email" placeholder="Email Address">

                            </div>

                            <div class="col-12">

                                <input id="serviceenquiry" class="form-control ft_robot" name="service" type="text" placeholder="Message">

                            </div>

                            <div class="col-12">

                                <input id="phoneenquiry1" class="form-control ft_robot" name="phone" type="tel" placeholder="Phone number">

                            </div>

                            <div class="col-12">

                                <div class="d-flex gap-3">

                                    <input class="form-control ft_robot w-50" type="text" name="captcha" id="captchacontact" placeholder="Captcha">

                                    <div class="">

                                        <img id="captcha_imgbootom" src="<?= $GLOBALS['weburl']; ?>captcha.php" alt="Disney24Cab: captcha" width="80" height="50" /> 

                                    </div>

                                    <a href="#" class="btn" onclick="document.getElementById('captcha_imgbootom').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>

                                </div>

                            </div>

                            <div class="col-12">

                                <button type="submit" onclick="saveEnquiry(event)" class="btn text-capitalize mt-3 text-white w-100 ft_robot"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU38']?></button>

                            </div>

                        </div>  

                    </form>

                </div>

                <div class="col-md-1"></div>

                <div class="col-md-4">

                    <p class="ft_robot pt-5 pb-1 cl2 text-uppercase let_spacing"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A25']?></p>

                    <!--<p class="ft_robot py-md-4">19 Rue de Meaux, 77230 Dammartin en Geôle, France</p>-->

                    <a class="main_clr ft_robot phone_number" href="tel:+33 695 839 938">+33 695 839 938</a> <br>

                    <a class="ft_robot email_id cl2 pt-3 pb-4 d-inline-block" href="mailto:booking@disney24cab.com">booking@disney24cab.com</a>

                    <!--<ul class="d-flex align-items-center head_top_social">-->

                    <!--    <li class="me-2 ms-0">-->

                    <!--        <a href="#">-->

                    <!--            <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 52 52" fill="none">-->

                    <!--            <path d="M52 26C52 38.9777 42.4917 49.7341 30.0625 51.6841V33.5156H36.1207L37.2734 26H30.0625V21.123C30.0625 19.0663 31.07 17.0625 34.2997 17.0625H37.5781V10.6641C37.5781 10.6641 34.6023 10.1562 31.7576 10.1562C25.8192 10.1562 21.9375 13.7556 21.9375 20.2719V26H15.3359V33.5156H21.9375V51.6841C9.50828 49.7341 0 38.9777 0 26C0 11.6411 11.6411 0 26 0C40.3589 0 52 11.6411 52 26Z" fill="#1877F2"/>-->

                    <!--            <path d="M36.1207 33.5156L37.2734 26H30.0625V21.1229C30.0625 19.0667 31.0698 17.0625 34.2996 17.0625H37.5781V10.6641C37.5781 10.6641 34.6028 10.1562 31.7581 10.1562C25.8191 10.1562 21.9375 13.7556 21.9375 20.2719V26H15.3359V33.5156H21.9375V51.684C23.2613 51.8917 24.6179 52 26 52C27.3821 52 28.7387 51.8917 30.0625 51.684V33.5156H36.1207Z" fill="white"/>-->

                    <!--            </svg>-->

                    <!--        </a>-->

                    <!--    </li>-->

                    <!--    <li class="me-2 ms-0">-->

                    <!--        <a href="#">-->

                    <!--        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 52 52" fill="none">-->

                    <!--        <g clip-path="url(#clip0_13_536)">-->

                    <!--        <path d="M26 0C11.6411 0 0 11.6411 0 26C0 40.3589 11.6411 52 26 52C40.3589 52 52 40.3589 52 26C52 11.6411 40.3589 0 26 0Z" fill="black"/>-->

                    <!--        <path d="M28.8444 23.647L39.9747 10.709H37.3372L27.6727 21.9429L19.9538 10.709H11.0509L22.7234 27.6967L11.0509 41.2642H13.6886L23.8945 29.4008L32.0462 41.2642H40.9491L28.8437 23.647H28.8444ZM14.6389 12.6946H18.6902L37.3384 39.3689H33.2871L14.6389 12.6946Z" fill="white"/>-->

                    <!--        </g>-->

                    <!--        <defs>-->

                    <!--        <clipPath id="clip0_13_536">-->

                    <!--        <rect width="52" height="52" fill="white"/>-->

                    <!--        </clipPath>-->

                    <!--        </defs>-->

                    <!--        </svg>-->

                    <!--        </a>-->

                    <!--    </li>-->

                    <!--    <li class="me-2 ms-0">-->

                    <!--        <a href="#">-->

                    <!--                                        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 52 52" fill="none">-->

                    <!--        <path d="M26 52C40.3594 52 52 40.3594 52 26C52 11.6406 40.3594 0 26 0C11.6406 0 0 11.6406 0 26C0 40.3594 11.6406 52 26 52Z" fill="#0B69C7"/>-->

                    <!--        <path d="M20.1843 16.5476C20.1849 17.2503 19.9772 17.9373 19.5872 18.5218C19.1973 19.1063 18.6427 19.5619 17.9937 19.8311C17.3447 20.1003 16.6304 20.1709 15.9413 20.034C15.2521 19.8971 14.6191 19.5589 14.1222 19.062C13.6254 18.5652 13.2871 17.9321 13.1502 17.243C13.0133 16.5538 13.0839 15.8396 13.3531 15.1905C13.6223 14.5415 14.078 13.987 14.6625 13.597C15.247 13.2071 15.934 12.9993 16.6366 13C17.5772 13.0009 18.4791 13.375 19.1442 14.0401C19.8093 14.7052 20.1834 15.607 20.1843 16.5476Z" fill="white"/>-->

                    <!--        <path d="M18.5045 21.5767H14.7687C14.2832 21.5767 13.8895 21.9703 13.8895 22.4559V38.1209C13.8895 38.6064 14.2832 39.0001 14.7687 39.0001H18.5045C18.9901 39.0001 19.3837 38.6064 19.3837 38.1209V22.4559C19.3837 21.9703 18.9901 21.5767 18.5045 21.5767Z" fill="white"/>-->

                    <!--        <path d="M38.9146 30.608V38.1925C38.9146 38.4066 38.8295 38.6119 38.6781 38.7634C38.5267 38.9148 38.3213 38.9998 38.1072 38.9998H34.0977C33.8836 38.9998 33.6782 38.9148 33.5268 38.7634C33.3754 38.6119 33.2903 38.4066 33.2903 38.1925V30.844C33.2903 29.7459 33.6085 26.0546 30.4235 26.0546C27.9535 26.0546 27.4506 28.593 27.3446 29.7322V38.2096C27.3401 38.4195 27.254 38.6195 27.1046 38.767C26.9551 38.9146 26.754 38.9981 26.544 38.9998H22.6646C22.5584 39.0003 22.4532 38.9797 22.3551 38.9393C22.2569 38.8989 22.1677 38.8394 22.0926 38.7644C22.0176 38.6893 21.9581 38.6001 21.9177 38.502C21.8773 38.4038 21.8567 38.2986 21.8572 38.1925V22.3872C21.8567 22.2809 21.8773 22.1755 21.9177 22.0772C21.958 21.9788 22.0174 21.8894 22.0924 21.8141C22.1675 21.7388 22.2566 21.679 22.3548 21.6382C22.453 21.5974 22.5582 21.5764 22.6646 21.5764H26.544C26.6516 21.5746 26.7586 21.5942 26.8585 21.6341C26.9585 21.6741 27.0495 21.7335 27.1262 21.809C27.203 21.8845 27.2639 21.9745 27.3055 22.0737C27.3471 22.173 27.3685 22.2796 27.3685 22.3872V23.7556C28.2853 22.3872 29.6469 21.3198 32.5446 21.3198C38.9522 21.3164 38.9146 27.3135 38.9146 30.608Z" fill="white"/>-->

                    <!--        </svg>-->

                    <!--        </a>-->

                    <!--    </li>-->

                    <!--    <li class="m-0">-->

                    <!--        <a href="#">-->

                    <!--            <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 52 52" fill="none">-->

                    <!--            <path d="M26 52C40.3594 52 52 40.3594 52 26C52 11.6406 40.3594 0 26 0C11.6406 0 0 11.6406 0 26C0 40.3594 11.6406 52 26 52Z" fill="#FF0000"/>-->

                    <!--            <path d="M34.5082 16.2192H17.4919C16.8118 16.2192 16.1385 16.3532 15.5103 16.6136C14.8821 16.8739 14.3113 17.2555 13.8306 17.7365C13.3499 18.2175 12.9687 18.7885 12.7088 19.4169C12.4489 20.0453 12.3153 20.7187 12.3158 21.3987V30.6013C12.3153 31.2814 12.4489 31.9548 12.7088 32.5832C12.9687 33.2116 13.3499 33.7826 13.8306 34.2636C14.3113 34.7446 14.8821 35.1262 15.5103 35.3865C16.1385 35.6468 16.8118 35.7808 17.4919 35.7808H34.5082C35.1882 35.7808 35.8615 35.6468 36.4897 35.3865C37.118 35.1262 37.6887 34.7446 38.1694 34.2636C38.6501 33.7826 39.0313 33.2116 39.2912 32.5832C39.5511 31.9548 39.6847 31.2814 39.6842 30.6013V21.3987C39.6847 20.7187 39.5511 20.0453 39.2912 19.4169C39.0313 18.7885 38.6501 18.2175 38.1694 17.7365C37.6887 17.2555 37.118 16.8739 36.4897 16.6136C35.8615 16.3532 35.1882 16.2192 34.5082 16.2192ZM22.3942 30.1942V21.8058L29.6058 26L22.3942 30.1942Z" fill="white"/>-->

                    <!--            </svg>-->

                    <!--        </a>-->

                    <!--    </li>-->

                    <!--</ul>-->

                </div>

            </div>

        </div>

    </div>







<?php $layout->push('afterscriptsbottom') ?>

  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js"></script> 

  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" ></script>  

  <script type="text/javascript">

    function saveEnquiry( e ) {

        e.preventDefault()

      let error = false;

      let form = $('#contactingenquiry1');

      if ($.trim($('#nameenquiry1').val()) == '') {

          alert('Name Field is Required');

          return false;

      }

      if ($.trim($('#serviceenquiry').val()) == '') {

          alert('Service Field is Required');

          return false;

      }

      if ($.trim($('#phoneenquiry1').val()) == '') {

          alert('phone Field is Required');

          return false;

      }      



      if ($.trim($('#captchacontact').val()) == '') {



          alert('captcha Field is Required');



          return false;



        } 

      if (!error) {

         let fd = new FormData(form[0]);

         fd.append('task', 'contact');

         ajaxSend(fd, function (callback) {

             try {

                 let data = JSON.parse(callback);

                 if (data['type'] === 'error'){

                    alert(data.text);

                    return;

                 }if (data['type'] === 'ok')                     

                    alert('Thank You For Contacting Us!');

                    document.getElementById('nameenquiry1').value = '';

                    document.getElementById('serviceenquiry').value = '';

                    document.getElementById('phoneenquiry1').value = '';

             } catch (e) {

             };

         }, true);

       }      

    }

  </script>

<?php $layout->end() ?>

