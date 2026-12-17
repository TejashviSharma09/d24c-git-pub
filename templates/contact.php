<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end();
?>
<?php $this->push('csshead') ?>
<!--<link href="<?= $GLOBALS['cssurl']; ?>bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>animate.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>icofont.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>-->
<!--<link href="<?= $GLOBALS['cssurl']; ?>slick.css" rel="stylesheet" async="async" type="text/css"/>-->
<link href="<?= $GLOBALS['cssurl']; ?>style.css" rel="stylesheet" async="async" type="text/css"/>
<!--<link href="<?= $GLOBALS['cssurl']; ?>responsive.css" rel="stylesheet" async="async" type="text/css"/>-->
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images6.jpg','header'=>'Contact Us']) ?> 


<!-- Container -->
<section class="contactwrap clearfix">
    <div class="container">
               <div class="row mb-5">
            <div class="col-lg-4 col-md-4 col-12">
                <div class="mailbx clearfix position-relative">
                    <span>
                        <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5011 0.587733C13.158 2.5248 15.1691 5.24637 16.8814 7.74711L18.2235 9.71996C18.6403 10.329 18.831 11.0645 18.7627 11.7992C18.6943 12.534 18.3712 13.2217 17.8491 13.7434L14.9966 16.5954L15.2974 17.2347C16.0336 18.7259 17.3043 20.8733 19.2165 22.7872C20.5369 24.0874 22.0255 25.2051 23.6426 26.1103L24.4146 26.5247L25.1025 26.8654L25.4096 27.0064L28.2601 24.1544C28.7839 23.6313 29.4749 23.3087 30.2123 23.2431C30.9497 23.1773 31.6868 23.3726 32.2949 23.7947L34.428 25.2733C36.8514 26.9769 39.3821 28.9182 41.349 31.4378C41.689 31.8751 41.9053 32.3957 41.9753 32.9451C42.0452 33.4945 41.9662 34.0526 41.7466 34.5611C39.9859 38.6687 35.5303 42.1664 30.896 41.9939L30.2648 41.9602L29.7747 41.9181L29.232 41.8551L28.6409 41.7752L27.9993 41.6678L27.3134 41.5333L26.5856 41.3713L25.8156 41.1737L25.0057 40.9423L24.1601 40.6689C20.2767 39.3522 15.3479 36.7653 10.2907 31.7091C5.2356 26.6551 2.6481 21.7272 1.33121 17.8446L1.05774 16.9992L0.826338 16.1895L0.628595 15.4196L0.46451 14.692C0.417116 14.464 0.372936 14.2355 0.33198 14.0063L0.226797 13.3648L0.142651 12.7738L0.0816453 12.2312L0.039572 11.7411L0.00591373 11.1102C-0.164482 6.49148 3.37176 2.0053 7.46126 0.253321C7.95347 0.0408257 8.49247 -0.0400778 9.02535 0.0185496C9.55831 0.0771769 10.0669 0.273321 10.5011 0.587733ZM8.55096 4.39036C6.29584 5.56816 4.11225 8.26029 4.21112 10.9545L4.25319 11.6444L4.29947 12.0755L4.36048 12.5593L4.44462 13.0914L4.55191 13.6739L4.68865 14.3007L4.85694 14.9738L5.05889 15.6867L5.2987 16.4397C5.38706 16.6963 5.47962 16.9592 5.58059 17.2284L5.90456 18.0529L6.2748 18.9089C7.5959 21.8156 9.75008 25.2186 13.2694 28.7351C16.7868 32.2518 20.1905 34.4076 23.0978 35.7284L23.9539 36.0986L24.7786 36.4225C25.0478 36.5234 25.3108 36.616 25.5675 36.7042L26.3205 36.944L27.0358 37.146L27.7069 37.3142L28.3337 37.451L28.9165 37.5582L29.4508 37.6423L29.9346 37.7055L30.3638 37.7475L31.0537 37.7895C33.7128 37.8884 36.4265 35.7179 37.6003 33.4927C36.1025 31.7365 34.2429 30.2958 32.1918 28.8445L30.6183 27.7488L30.2186 28.1673L29.3645 29.099L28.9123 29.5743C27.6795 30.83 26.2406 31.8963 24.5156 31.2001L24.0402 31.0004L23.4596 30.7395L23.1356 30.586L22.4245 30.2305L21.6441 29.8099C19.669 28.711 17.8524 27.349 16.244 25.7612C14.6559 24.1531 13.2936 22.3369 12.1945 20.3622L11.7738 19.5841L11.4161 18.871L11.0038 17.9667L10.8019 17.4871C10.1476 15.8697 11.048 14.5047 12.1987 13.3228L12.6699 12.86L13.8417 11.7811L14.2624 11.3815L13.2674 9.92397C11.7885 7.77865 10.3433 5.84368 8.54885 4.38826L8.55096 4.39036ZM31.8384 1.75502C32.3537 1.75509 32.851 1.94422 33.236 2.28654C33.6211 2.62886 33.867 3.10056 33.9273 3.61217L33.9421 3.85825V8.06469H38.1494C38.6856 8.06529 39.2013 8.27055 39.5912 8.63855C39.9811 9.00659 40.2156 9.50952 40.2471 10.0446C40.2785 10.5798 40.1044 11.1068 39.7602 11.5178C39.4161 11.9289 38.9279 12.1931 38.3955 12.2564L38.1494 12.2711H33.9421V16.4776C33.9415 17.0137 33.7362 17.5293 33.3681 17.9191C33 18.3089 32.4969 18.5434 31.9617 18.5749C31.4265 18.6063 30.8994 18.4322 30.4882 18.0881C30.077 17.744 29.8128 17.256 29.7495 16.7237L29.7348 16.4776V12.2711H25.5274C24.9913 12.2705 24.4755 12.0653 24.0857 11.6973C23.6958 11.3293 23.4612 10.8263 23.4297 10.2912C23.3983 9.75606 23.5725 9.2291 23.9166 8.818C24.2607 8.40692 24.7489 8.14273 25.2813 8.07942L25.5274 8.06469H29.7348V3.85825C29.7348 3.30043 29.9564 2.76548 30.3509 2.37104C30.7454 1.97661 31.2804 1.75502 31.8384 1.75502Z" fill="#E95440"/>
                            </svg>

                    </span>
                    <h3>CALL US</h3>
                    <p>We are available by phone 24 hours a day for any information you may need.</p>
                    <p><a href="tel:+33695839938">+33 695 839 938</a></p>
                    <p><a href="tel:+442031292797">+44 203 129 2797</a></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12">
              <div class="mailbx clearfix position-relative">
                    <span>
                        <svg width="44" height="43" viewBox="0 0 44 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.1 30H10V33.1H13.1V30Z" fill="#E95440"/>
                            <path d="M13.1 20H10V23.1H13.1V20Z" fill="#E95440"/>
                            <path d="M33.1 10H20V13.1H33.1V10Z" fill="#E95440"/>
                            <path d="M13.1 10H10V13.1H13.1V10Z" fill="#E95440"/>
                            <path d="M33.1 20H20V23.1H33.1V20Z" fill="#E95440"/>
                            <path d="M43.1 4C43.1 1.8 41.3 0 39.1 0H4C1.8 0 0 1.8 0 4V39C0 41.2 1.8 43 4 43H39C41.2 43 43 41.2 43 39V4H43.1ZM40 40H3.1V3.1H40V40Z" fill="#E95440"/>
                            <path d="M33.1 30H20V33.1H33.1V30Z" fill="#E95440"/>
                            </svg>
                    </span>
                    <h3>FILL THE FORM</h3>
                <p>If you have any special requests or want to make your booking with us? Fill the form and contact us now.</p>
                <p><a href="mailto:booking@disney24cab.com">booking@disney24cab.com</a></p>
                  <!--<p><a href="#"><img src="asset/image/facebook.svg" alt=""/></a> <a href="#"><img src="asset/image/twitter.svg" alt=""/></a> <a href="#"><img src="asset/image/linkedin.svg" alt=""/></a> <a href="#"><img src="asset/image/youtube.svg" alt=""/></a></p>-->
                    
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12">
              <div class="mailbx clearfix position-relative">
                    <span>
                        <svg width="49" height="42" viewBox="0 0 49 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.07351 13.6735C1.87351 12.4735 2.07351 11.2735 2.77351 10.2735C3.47351 9.27354 4.47351 8.57354 5.67351 8.37354L36.9735 2.07354C38.1735 1.87354 39.3735 2.07354 40.3735 2.77354C41.3735 3.47354 42.0735 4.47354 42.2735 5.67354L46.7735 28.0735C46.9735 29.2735 46.7735 30.4735 46.0735 31.4735C45.3735 32.4735 44.3735 33.1735 43.1735 33.3735L11.9735 39.5735C10.7735 39.7735 9.57351 39.5735 8.57351 38.8735C7.57351 38.1735 6.87351 37.0735 6.67351 35.8735L2.07351 13.6735Z" stroke="#E95440" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2.07324 13.6735L24.8732 23.0735L42.2732 5.47354" stroke="#E95440" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <h3>Send us an email</h3>
                <p>Would you like to contact us? We are also available by email.</p>
                  <!--<p><a href="mailto:disney24cab@gmail.com">disney24cab@gmail.com</a></p>-->
                  <p><a href="mailto:booking@disney24cab.com">booking@disney24cab.com</a></p>
                  <p>Business hours :<strong>24 h -7 days</strong></p>
                    
                </div>
            </div>
        </div>
        
        <h2 class="text-center">Enquiry Now !</h2>
        <form id="contactingenquiry" method="post" class="form__wrapp detail__form d-flex flex-column gap-4 pt-3 mt-0">
            <div class="row">
                <div class="col-lg-4 col-md-4 col-12 mb-3">
                    <label class="mb-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU121']?></label>
                    <input class="form-control" placeholder="Name" type="text" name="name" id="nameenquiry">
                </div>
                <div class="col-lg-4 col-md-4 col-12 mb-3">
                    <label class="mb-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU122']?></label>
                    <input class="form-control" placeholder="Email"  type="text" name="email" id="emailenquiry">

                </div>
                <div class="col-lg-4 col-md-4 col-12 mb-3">
                    <label class="mb-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU123']?></label>
                    <input class="form-control" placeholder="Phone"  type="text" name="phone" id="phoneenquiry">
                </div>
                <div class="col-lg-12 col-md-12 col-12 mb-3">
                    <label class="mb-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU124']?></label>
                    <textarea class="form-control h-200 message" placeholder="Message"  name="message" id="messageenquiry"></textarea>
                </div>
                <div class="col-lg-12 col-md-12 col-12 mb-3">
                    <label class="mb-2" style="    display: block;">Image Captcha</label>
                    <input class="form-control w-50" placeholder="Captcha"  type="text" name="captcha" id="captcha" placeholder="Captcha" style="display: inline-block;">
                    <a class="btn-primary" style="padding: 17px 16px;" href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                    <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php" class="img-fluid" style="float: right;width: 80px;height: 50px; border-radius: 5px; margin-top: 5px;">
                </div>
                <div class="col-lg-12 col-md-12 col-12 mb-3">
                    <button type="submit"  onclick="saveEnquiry1(event)" class="btn-primary w-100 py-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU125']?></button>
                </div>
            </div>
        </form>        
    </div>
</section>



<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>
<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script"></script> 
<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>form.js" as="script"></script> 
  <script type="text/javascript" src="<?php echo $GLOBALS['jsurl']; ?>blocks.js" as="script"></script>  
  <script type="text/javascript">
    function saveEnquiry1(e) {
        e.preventDefault();
        let error = false;
        let form = $('#contactingenquiry');
        if ($.trim($('#nameenquiry').val()) == '') {
            form.find('#nameenquiry').parents('.form-group').addClass('has-error');
            error =true;
        }else{
            form.find('#nameenquiry').parents('.form-group').removeClass('has-error');
        }
        if ($.trim(form.find('#emailenquiry').val()) == '' || !isEmail($.trim(form.find('#emailenquiry').val()))){
            form.find('#emailenquiry').parents('.form-group').addClass('has-error');
            error =true;
        }else{
            form.find('#emailenquiry').parents('.form-group').removeClass('has-error');
        }

        if ($.trim($('#phoneenquiry').val()) == '') {
          form.find('#phoneenquiry').parents('.form-group').addClass('has-error');
          error =true;
        }else{
            form.find('#phoneenquiry').parents('.form-group').removeClass('has-error');
        }

        if ($.trim($('#messageenquiry').val()) == '') {
          form.find('#messageenquiry').parents('.form-group').addClass('has-error');
          error =true;
        }else{
            form.find('#messageenquiry').parents('.form-group').removeClass('has-error');
        }

        if ($.trim($('#captcha').val()) == '') {
            $('#captcha').parents('.form-group').addClass('has-error');
            error =true;
        }else{
            $('#captcha').parents('.form-group').removeClass('has-error');
        }

        if (!error) {
            let fd = new FormData(form[0]);
            fd.append('task', 'contact-us');
            ajaxSend(fd, function (callback) {
                try {
                 let data = JSON.parse(callback);

                 if (data['type'] === 'error'){
                    alert(data.text);
                    return;

                 }if (data['type'] === 'ok')                     

                    alert('Thank You For Contacting Us!');

                    document.getElementById('nameenquiry').value = '';

                    document.getElementById('emailenquiry').value = '';

                    document.getElementById('phoneenquiry').value = '';

                    document.getElementById('messageenquiry').value = '';

                    document.getElementById('captcha').value = '';
                    document.getElementById('captcha_img').attr("src",'<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random());

                } catch (e) {

                };

            }, true);

        }      

    }
  </script>

<?php $this->end() ?>

