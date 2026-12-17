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

<?php $this->insert('partials/bannerArea',['image'=>$GLOBALS['imageurl'].'disney24cab-banner-images4.jpg','header'=>'About Us']) ?> 




<!-- Container -->
<section class="aboutwrap clearfix">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center>
                  <img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/highest-icon.svg" alt="Professional Chauffeurs, You Can Rely On"/>
                </center>
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A70']?></h3>
              <p> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A71']?></p>
            </div>
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center>
                  <img src="https://www.disney24cab.com/assets/images/sustainable-icon.svg" alt="Always On Time"/>
                </center>
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A72']?></h3>
              <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A73']?></p>
            </div>
            <div class="col-lg-4 col-md-4 col-12 text-center">
                <center>
                  <img src="https://www.disney24cab.com/assets/images/reliable-icon.svg" alt="Travel in Comfort and Style"/>
                </center>
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A74']?></h3>
              <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A75']?></p>
            </div>
        </div>
    </div>
</section>
<div class="icons_details">
        <div class="container pb-5">
            <div class="">
                <ul class="row g-4 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 text-center fw-semibold justify-content-center">
                    <li class="px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65" fill="none">
                        <circle cx="32.5" cy="32.5" r="31.75" fill="white" stroke="#E95440" stroke-width="1.5"></circle>
                        <path d="M31.2731 22.8457C32.2866 22.8939 33.2974 22.985 34.3252 23.1691C38.0423 23.8351 40.0126 24.8556 44.0217 26.133L46.6919 36.0986C46.2259 36.5365 44.7803 37.7326 42.7659 37.8711C42.8958 37.527 42.9237 37.1305 42.8447 36.7069C42.732 36.1023 42.397 35.4373 41.8249 34.7989C41.5276 34.4673 41.2508 34.2362 40.9212 33.9593L31.6201 26.1476C31.4494 26.0043 31.2684 25.8958 31.0806 25.8183C30.515 25.5855 29.9186 25.6485 29.3632 25.8943C28.8421 26.125 28.3556 26.5198 27.9728 26.9757C26.8821 28.2742 26.8766 30.2085 24.7611 30.7765C24.4928 30.8486 24.2547 30.8576 24.0709 30.8081C23.9342 30.7713 23.8339 30.701 23.788 30.6009C23.6328 30.2629 24.3807 28.9295 24.4758 28.5288C24.5776 28.1003 24.6298 27.6358 24.627 27.2941C24.6029 24.2725 28.9781 22.9852 31.2731 22.8457Z" fill="#E95440"></path>
                        <path d="M31.9152 43.5439C31.7968 43.7254 31.6373 43.8492 31.454 43.9207C31.2606 43.9963 31.0356 44.0162 30.7988 43.9867C30.4832 43.9475 30.1532 43.8215 29.8488 43.623L17.6616 35.672L20.2143 26.1452L24.7508 24.8408C24.1941 25.5205 23.8541 26.3358 23.8618 27.3C23.8641 27.5805 23.8182 27.9749 23.7286 28.3517C23.5281 29.1959 22.6952 30.0551 23.0918 30.9188C23.2392 31.2395 23.5148 31.4526 23.8727 31.5489C24.1836 31.6326 24.5589 31.6248 24.959 31.5173C27.4923 30.8371 27.391 28.8601 28.5606 27.4675C28.8724 27.0963 29.2619 26.7776 29.672 26.5962C30.0479 26.4298 30.4383 26.3817 30.7893 26.5262C30.9032 26.5731 31.0166 26.642 31.1281 26.7355L38.666 33.0665C39.4445 33.7203 40.5523 34.5249 41.2547 35.3088C41.729 35.838 42.0034 36.3719 42.0916 36.8448C42.2585 37.7398 41.7589 38.241 40.9078 38.2867C40.5289 38.307 40.0697 38.2402 39.5331 38.0643L34.7809 33.8071C34.6236 33.6663 34.3817 33.6798 34.2409 33.8372C34.1001 33.9945 34.1135 34.2363 34.2709 34.3771L38.9765 38.5926C39.3332 41.5885 36.7863 40.9163 36.328 40.7722L31.9766 36.8164C31.8201 36.674 31.5776 36.6854 31.4351 36.8419C31.2926 36.9984 31.304 37.241 31.4606 37.3834L35.6251 41.1693C36.0094 41.813 34.609 43.6202 32.7294 42.5895L29.1618 39.5175C29.0019 39.3791 28.7602 39.3965 28.6218 39.5564C28.4835 39.7164 28.501 39.9581 28.6609 40.0965L32.0466 43.012C32.1799 43.1268 31.9949 43.4217 31.9152 43.5439Z" fill="#E95440"></path>
                        <path d="M16.867 35.6748C16.8476 35.7162 16.8362 35.7598 16.8325 35.8036L16.6812 36.3678C16.5904 36.7071 16.3686 36.9786 16.0847 37.1427C16.0756 37.148 16.0663 37.1528 16.0577 37.1587C15.7793 37.3103 15.4443 37.36 15.1149 37.2717L11.9477 36.4231C11.9421 36.4216 11.9366 36.4198 11.931 36.4185C11.5985 36.3248 11.333 36.106 11.1723 35.8275C11.0084 35.5437 10.9523 35.1973 11.0435 34.857C11.0452 34.8505 11.0472 34.8441 11.0487 34.8376L14.2343 22.9485C14.3251 22.6092 14.5469 22.3377 14.8309 22.1736C14.8399 22.1684 14.8493 22.1636 14.8579 22.1576C15.1364 22.006 15.4714 21.9563 15.8007 22.0446L18.9682 22.8932C19.3074 22.9842 19.5789 23.2059 19.7429 23.4899C19.7483 23.4991 19.7532 23.5083 19.759 23.5169C19.9106 23.7954 19.9602 24.1304 19.872 24.4598L19.5472 25.6723C19.5265 25.715 19.5137 25.7618 19.5102 25.81L16.867 35.6748Z" fill="#E95440"></path>
                        <path d="M47.5164 36.2127C47.5191 36.1376 47.4996 36.0619 47.4584 35.9963L44.7396 25.8494C44.7418 25.774 44.7214 25.7007 44.683 25.6382L44.367 24.4588C44.2787 24.1294 44.3284 23.7944 44.4801 23.5159C44.4859 23.5074 44.4916 23.4985 44.4968 23.4894C44.6609 23.2055 44.9316 22.9833 45.2709 22.8924L48.4383 22.0436C48.7677 21.9553 49.1027 22.005 49.3812 22.1567C49.3898 22.1626 49.3986 22.1682 49.4077 22.1734C49.6917 22.3375 49.9138 22.6083 50.0047 22.9475L53.1975 34.863C53.2857 35.1924 53.2361 35.5274 53.0844 35.8059C53.0785 35.8144 53.0729 35.8232 53.0676 35.8324C52.9036 36.1163 52.6328 36.3385 52.2935 36.4294L49.1261 37.2781C48.7967 37.3663 48.4617 37.3167 48.1832 37.1651C48.1748 37.1592 48.1659 37.1535 48.1567 37.1483C47.8728 36.9843 47.6506 36.7135 47.5597 36.3742L47.5164 36.2127Z" fill="#E95440"></path>
                        </svg><p class="ft_dmsans cl3 mt-3 fw-semibold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A76']?></p></li>
                                    <li class="px-3"><svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65" fill="none">
                        <circle cx="32.5" cy="32.5" r="31.75" fill="white" stroke="#E95440" stroke-width="1.5"></circle>
                        <path d="M26.6506 43.7149L23.8053 39.1426L21.2313 39.8612C18.738 40.5616 17 42.8605 17 45.4455V49.2661C17 49.6694 17.33 49.9995 17.7334 49.9995H29.2393L29.793 44.9578C28.6373 45.2779 27.3374 44.8224 26.6506 43.7149Z" fill="#E95440"></path>
                        <path d="M44.166 39.8583L41.5957 39.1396L38.7504 43.7193C38.0494 44.8449 36.7032 45.2812 35.6044 44.955L36.1581 50.0003H47.664C48.0673 50.0003 48.3973 49.6703 48.3973 49.267V45.4463C48.3974 42.8613 46.6594 40.5623 44.166 39.8583Z" fill="#E95440"></path>
                        <path d="M35.567 43.3509C36.2109 43.792 37.0928 43.6066 37.5042 42.9439L39.7202 39.3759L36.7105 37.5147L32.7031 41.3875H32.6973L32.3256 41.6414L32.696 41.3876L28.689 37.5146L25.6785 39.3758L27.8952 42.9438C28.3065 43.6065 29.1878 43.7918 29.8317 43.3508L30.2103 43.0913L31.3479 44.229L30.7723 49.465H34.6259L34.0502 44.2327L35.1903 43.0926L35.567 43.3509Z" fill="#E95440"></path>
                        <path d="M23.8093 21.3634C24.209 20.9418 24.7774 20.6851 25.397 20.6851H39.9939C40.6135 20.6851 41.1818 20.9417 41.5852 21.3671C41.5974 21.3259 42.1188 20.5235 41.7649 19.5338C41.2307 18.0304 40.0378 18.2506 33.5736 15.1815C33.0199 14.9395 32.3856 14.9395 31.8319 15.1815C25.2684 18.2962 24.1698 18.0401 23.637 19.5301C23.2756 20.5406 23.7964 21.3187 23.8093 21.3634Z" fill="#E95440"></path>
                        <path d="M39.9934 22.1519H25.3965C25.0592 22.1519 24.7658 22.3792 24.6851 22.7092C24.4604 23.6137 24.4357 24.2233 24.4357 25.0229C24.4357 25.5363 24.6394 26.0356 25.091 26.4152C25.264 32.3967 27.2372 34.2769 29.9103 36.5473C30.4911 37.0438 31.232 37.3171 31.9963 37.3171H33.4117C34.1761 37.3171 34.917 37.0437 35.497 36.5478C38.1086 34.3222 40.1148 32.517 40.3085 26.4124C40.7063 26.0747 40.9649 25.5726 40.9649 24.9972C40.9649 24.3519 40.9649 23.7468 40.7045 22.7055C40.6241 22.3792 40.3307 22.1519 39.9934 22.1519ZM34.5451 35.4322C34.2296 35.702 33.8271 35.8505 33.4117 35.8505H31.9964C31.5811 35.8505 31.1786 35.7021 30.8615 35.4308C28.7579 33.6455 26.8385 32.2109 26.5739 26.8488H26.6357L28.3553 28.5171C29.1033 29.2431 30.0897 29.6428 31.1347 29.6428H34.2696C35.311 29.6428 36.2972 29.2431 37.0452 28.5208L38.7722 26.8488H38.8242C38.5573 31.981 36.8692 33.453 34.5451 35.4322Z" fill="#E95440"></path>
                        </svg><p class="ft_dmsans cl3 mt-3 fw-semibold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A91']?></p>
                    </li>
                    <li class="px-3"><svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65" fill="none">
                <circle cx="32.5" cy="32.5" r="31.75" fill="white" stroke="#E95440" stroke-width="1.5"></circle>
                <path d="M32.902 25.832C29.2248 25.832 26.2333 28.8235 26.2333 32.5005C26.2333 36.1778 29.2248 39.1693 32.902 39.1693C36.579 39.1693 39.5705 36.1778 39.5705 32.5005C39.5705 28.8235 36.579 25.832 32.902 25.832ZM36.8613 31.2447L32.0839 36.0221C31.8833 36.2226 31.6203 36.323 31.3575 36.323C31.0948 36.323 30.832 36.2229 30.6315 36.0221L28.8058 34.1964C28.4048 33.7956 28.4048 33.1454 28.8058 32.7443C29.2066 32.3432 29.8569 32.3432 30.2579 32.7443L31.3575 33.8439L35.4092 29.7926C35.81 29.3915 36.4602 29.3915 36.8613 29.7926C37.2623 30.1934 37.2623 30.8436 36.8613 31.2447Z" fill="#E95440"></path>
                <path d="M47.7696 24.4964L47.7686 24.4692C47.7533 24.133 47.7432 23.7773 47.7371 23.3816C47.7085 21.4517 46.1744 19.8554 44.2443 19.7476C40.2202 19.523 37.1072 18.2108 34.4473 15.6182L34.4246 15.5966C33.5571 14.8011 32.2484 14.8011 31.3805 15.5966L31.3578 15.6182C28.6979 18.2108 25.5849 19.523 21.5608 19.7478C19.631 19.8554 18.0967 21.4517 18.0681 23.3818C18.0622 23.7749 18.0518 24.1306 18.0366 24.4692L18.035 24.5324C17.9567 28.6359 17.8595 33.7428 19.568 38.3781C20.5074 40.9272 21.9301 43.143 23.7964 44.9644C25.9219 47.0387 28.706 48.6854 32.071 49.8587C32.1805 49.8969 32.2943 49.9279 32.4102 49.9511C32.5736 49.9837 32.7381 50 32.9026 50C33.0671 50 33.2318 49.9837 33.395 49.9511C33.5109 49.9279 33.6254 49.8967 33.7354 49.8582C37.0965 48.6828 39.8776 47.0352 42.0013 44.9612C43.8668 43.1392 45.2895 40.9229 46.2297 38.3733C47.9445 33.7241 47.8476 28.6076 47.7696 24.4964ZM32.902 41.223C28.0923 41.223 24.1796 37.3103 24.1796 32.5006C24.1796 27.6909 28.0923 23.7781 32.902 23.7781C37.7115 23.7781 41.6245 27.6909 41.6245 32.5006C41.6245 37.3103 37.7115 41.223 32.902 41.223Z" fill="#E95440"></path>
                </svg><p class="ft_dmsans cl3 mt-3 fw-semibold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A92']?></p></li>
                            <li class="px-3"><svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65" fill="none">
                <circle cx="32.5" cy="32.5" r="31.75" fill="white" stroke="#E95440" stroke-width="1.5"></circle>
                <path d="M47.1493 30.4374L44.7623 28.0508C44.1957 27.4842 43.7315 26.3646 43.7315 25.5618V22.1865C43.7315 20.5809 42.4198 19.2692 40.8146 19.2683H37.438C36.636 19.2683 35.5152 18.8032 34.9486 18.2371L32.5619 15.8505C31.4279 14.7165 29.5712 14.7165 28.4372 15.8505L26.0505 18.2388C25.4835 18.8054 24.3614 19.2692 23.5611 19.2692H20.1858C18.5824 19.2692 17.269 20.5809 17.269 22.1865V25.5618C17.269 26.3616 16.8048 27.4846 16.2382 28.0508L13.8511 30.4375C12.7163 31.5715 12.7163 33.4282 13.8511 34.564L16.2382 36.9507C16.8052 37.5172 17.269 38.6398 17.269 39.4397V42.815C17.269 44.4189 18.5824 45.7323 20.1858 45.7323H23.5612C24.3632 45.7323 25.484 46.1965 26.0506 46.7627L28.4373 49.1501C29.5713 50.2833 31.428 50.2833 32.562 49.1501L34.9486 46.7627C35.5157 46.1961 36.6361 45.7323 37.4381 45.7323H40.8147C42.4199 45.7323 43.7316 44.4189 43.7316 42.815V39.4397C43.7316 38.6364 44.1962 37.5168 44.7624 36.9507L47.1494 34.564C48.2825 33.4282 48.2825 31.5714 47.1493 30.4374ZM28.1843 39.0628L21.7491 32.6267L23.8115 30.5647L28.1848 34.938L37.1874 25.9377L39.2493 27.9997L28.1843 39.0628Z" fill="#E95440"></path>
                </svg><p class="ft_dmsans cl3 mt-3 fw-semibold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A93']?></p></li>
                            <li class="px-3"><svg xmlns="http://www.w3.org/2000/svg" width="65" height="65" viewBox="0 0 65 65" fill="none">
                <circle cx="32.5" cy="32.5" r="31.75" fill="white" stroke="#E95440" stroke-width="1.5"></circle>
                <path d="M21.75 49C23.8181 49 25.5625 47.3181 25.5625 45.25C25.5625 43.1819 23.8181 41.4375 21.75 41.4375C19.6819 41.4375 18 43.1819 18 45.25C18 47.3181 19.6819 49 21.75 49Z" fill="#E95440"></path>
                <path d="M18.9375 35.75H20.8125C26.5078 35.75 31.25 40.4919 31.25 46.1875V48.0625C31.25 48.5803 31.6697 49 32.1875 49H34.0625C34.5803 49 35 48.5803 35 48.0625V46.1875C35 38.4209 28.5791 32 20.8125 32H18.9375C18.4197 32 18 32.4197 18 32.9375V34.8125C18 35.3303 18.4197 35.75 18.9375 35.75Z" fill="#E95440"></path>
                <path d="M18.9375 28.25H20.8125C30.6501 28.25 38.75 36.3499 38.75 46.1875V48.0625C38.75 48.5803 39.1697 49 39.6875 49H41.5625C42.0803 49 42.5 48.5803 42.5 48.0625V46.1875C42.5 34.2788 32.7212 24.5 20.8125 24.5H18.9375C18.4197 24.5 18 24.9197 18 25.4375V27.3125C18 27.8303 18.4197 28.25 18.9375 28.25Z" fill="#E95440"></path>
                <path d="M20.8125 17H18.9375C18.4197 17 18 17.4197 18 17.9375V19.8125C18 20.3303 18.4197 20.75 18.9375 20.75H20.8125C34.7922 20.75 46.25 32.2078 46.25 46.1875V48.0625C46.25 48.5803 46.6697 49 47.1875 49H49.0625C49.5803 49 50 48.5803 50 48.0625V46.1875C50 30.1367 36.8633 17 20.8125 17Z" fill="#E95440"></path>
                </svg><p class="ft_dmsans cl3 mt-3 fw-semibold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A94']?></p></li>
                </ul>
            </div>
        </div>
    </div>

<!-- Why choose Disney24Cab ride? -->
<div class="why_choose py-5">
        <div class="container py-sm-4">
            <h2 class="ft_dmsans mb-5 pb-3 main_clr text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A77']?></h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4 col-sm-6">
                    <div class="mb-4">
                    <div class="text-center mb-4 pb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="43" height="40" viewBox="0 0 43 40" fill="none">
                        <path d="M0 18H8V40H0V18ZM30 2.5C31.3 0.98 33.32 0 35.4 0C39.1 0 42 2.9 42 6.6C42 11.14 36.18 16.4 30 22C23.82 16.38 18 11.12 18 6.6C18 2.9 20.9 0 24.6 0C26.68 0 28.7 0.98 30 2.5ZM38 30H24L19.82 28.54L20.48 26.66L24 28H29.64C30.94 28 32 26.94 32 25.64C32 24.66 31.38 23.78 30.46 23.42L15.94 18H12V36.04L26 40L42.02 34C42 31.8 40.22 30 38 30Z" fill="#E95440"></path>
                        </svg>
                    </div>
                    <div class=""><h6 class="text-white ft_dmsans text-center my-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL__DISNEY_A78']?>
</h6></div>
                    <p class="ft_dmsans text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A79']?></p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="mb-4">
                    <div class="text-center mb-4 pb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="40" viewBox="0 0 45 40" fill="none">
                        <path d="M9.5 40C8.25 40 7.1875 39.5625 6.3125 38.6875C5.4375 37.8125 5 36.75 5 35.5C5 34.625 5.25 33.802 5.75 33.0312C6.25 32.2605 6.91667 31.7082 7.75 31.375L17.5 27.5V21.875C15.25 24.5 12.6354 26.5105 9.65625 27.9062C6.67708 29.302 3.45832 30 0 30V25C2.83332 25 5.40625 24.4167 7.71875 23.25C10.0312 22.0833 12.125 20.4167 14 18.25L17.375 14.25C17.875 13.6667 18.4582 13.2292 19.125 12.9375C19.7918 12.6458 20.5 12.5 21.25 12.5H23.75C24.5 12.5 25.2082 12.6458 25.875 12.9375C26.5418 13.2292 27.125 13.6667 27.625 14.25L31 18.25C32.875 20.4167 34.9688 22.0833 37.2812 23.25C39.5938 24.4167 42.1668 25 45 25V30C41.5418 30 38.323 29.302 35.3438 27.9062C32.3645 26.5105 29.75 24.5 27.5 21.875V27.5L37.25 31.375C38.0832 31.7082 38.75 32.2605 39.25 33.0312C39.75 33.802 40 34.625 40 35.5C40 36.75 39.5625 37.8125 38.6875 38.6875C37.8125 39.5625 36.75 40 35.5 40H17.5V38.75C17.5 37.6668 17.8542 36.7708 18.5625 36.0625C19.2708 35.3542 20.1668 35 21.25 35H28.75C29.125 35 29.427 34.8855 29.6562 34.6562C29.8855 34.427 30 34.125 30 33.75C30 33.375 29.8855 33.073 29.6562 32.8438C29.427 32.6145 29.125 32.5 28.75 32.5H21.25C19.5 32.5 18.0208 33.1042 16.8125 34.3125C15.6042 35.5208 15 37 15 38.75V40H9.5ZM22.5 10C21.125 10 19.948 9.51042 18.9688 8.53125C17.9895 7.55208 17.5 6.375 17.5 5C17.5 3.625 17.9895 2.44793 18.9688 1.46875C19.948 0.489575 21.125 0 22.5 0C23.875 0 25.052 0.489575 26.0312 1.46875C27.0105 2.44793 27.5 3.625 27.5 5C27.5 6.375 27.0105 7.55208 26.0312 8.53125C25.052 9.51042 23.875 10 22.5 10Z" fill="#E95440"></path>
                        </svg>
                    </div>
                    <div class=""><h6 class="text-white ft_dmsans text-center my-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A80']?></h6></div>
                    <p class="ft_dmsans text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A81']?></p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="mb-4">
                    <div class="text-center mb-4 pb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="40" viewBox="0 0 45 40" fill="none">
                        <path d="M22.8772 0H22.1287L15.9766 12.2807H29.0292L22.8772 0ZM32.9357 12.2807H45.0059L38.8772 0H26.807L32.9357 12.2807ZM44.4444 15.7895H24.2573V40L44.4444 15.7895ZM20.7485 40V15.7895H0.561403L20.7485 40ZM12.0702 12.2807L18.1988 0H6.12865L0 12.2807H12.0702Z" fill="#CD4C3B"></path>
                        </svg>
                    </div>
                    <div class=""><h6 class="text-white ft_dmsans text-center my-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A82']?></h6></div>
                    <p class="ft_dmsans text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A83']?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
      
<!-- Showcase some impressive numbers. -->
<!--<section class="showcaseWrap clearfix text-center">-->
<!--    <div class="container">-->
<!--        <h2>Remarkable Figures That Tell Disney24Cab Story</h2>-->
<!--        <ul>-->
<!--            <li class="position-relative">-->
<!--                <span><img src="asset/image/vehicle-icon.svg" alt=""/></span>-->
<!--                13 <div>Vehicles</div>-->
<!--            </li>-->
<!--            <li class="position-relative">-->
<!--                <span><img src="asset/image/award-icon.svg" alt=""/></span>-->
<!--                13 <div>Awards</div>-->
<!--            </li>-->
<!--            <li class="position-relative">-->
<!--                <span><img src="asset/image/happy-icon.svg" alt=""/></span>-->
<!--                1.5k <div>Happy Customer</div>-->
<!--            </li>-->
<!--        </ul>-->
<!--    </div>-->
<!--</section>         -->

<!-- Why choose Disney24Cab -->
<section class="Aboutchoose text-center clearfix">
    <div class="container">
        <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A84']?></h2>
        <div class="small-txt mb-5"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A85']?></div>

        <div class="row">
            <div class="col-lg-4 col-md-4 col-12 mb-3">
                <div class="light-bg p-4 radius-10">
                    <center><img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/global-connection.svg" alt="Best Chauffeurs at your Service"/></center>
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A86']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A87']?>
</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 mb-3">
                <div class="light-bg p-4 radius-10">
                    <center><img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/dollar-symbol.svg" alt="Simple and Quick Booking"/></center>
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A88']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A89']?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 mb-3">
                <div class="light-bg p-4 radius-10">
                    <center><img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/flexibility.svg" alt="Punctuality is our Priority"/></center>
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A90']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A95']?> </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-12 mb-3">
                <div class="light-bg p-4 radius-10">
                    <center><img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/customer-service.svg" alt="Comfort for Families and Kids"/></center>
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A96']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A98']?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 mb-3">
                <div class="light-bg p-4 radius-10">
                    <center><img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/luggage.svg" alt="Trusted by Travellers"/></center>
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A99']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A100']?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 mb-3">
                <div class="light-bg p-4 radius-10">
                    <center><img fetchpriority="high" loading="eager" src="https://www.disney24cab.com/assets/images/sustainable.svg" alt="Clear and Fair Pricing"/></center>
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A101']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A102']?></p>
                </div>
            </div>
        </div>
    </div>
</section>
     
<!-- Comfort, safety -->
<div class="comfrot py-5" style="background-image: url(https://disney24cab.com/assets/images/disney24cab-banner-images2.jpg);background-size: cover;background-repeat: no-repeat;">
        <div class="container py-sm-5">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-11">
                    <h3 class="ft_bebas text-uppercase text-white mb-3 fw-bold"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A103']?></h3>
                    <p class="text-white mb-4"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A104']?> </p>
                    <a href="/booknow/" class="btn text-capitalize m-0 text-white w-auto ft_dmsans">Book Now <svg class="ms-3" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">
                    <path d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z" fill="white"></path>
                    </svg></a>
                </div>
            </div>
        </div>
</div>
     
<!-- Safety and Licensing -->
<section class="safetywrap clearfix">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-lg-6 col-md-6 col-12">
                <img fetchpriority="high" loading="eager" src="https://disney24cab.com/assets/images/disney24cab-booking-page-image2.jpg" alt="" class="img-fluid">
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="safteyBx clearfix">
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A105']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A106']?></p>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_B105']?></p>
                </div>
            </div>
        </div>
         <div class="row align-items-center mb-4">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="safteyBx clearfix">
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A107']?></h3>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A108']?></p>
                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_B108']?></p>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <img fetchpriority="high" loading="eager" src="https://disney24cab.com/assets/images/disney24cab-booking-page-image8.jpg" alt="" class="img-fluid">
            </div>
            
        </div>
    </div>
</section>     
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
     
<?php  $this->insert('partials/faq',['faq_type'=>'inner']) ?>

<?php $this->insert('partials/footer') ?>


<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['jsurl']; ?>jquery.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>bootstrap.bundle.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['jsurl']; ?>custom.js" as="script" ></script>

<?php $this->end() ?>

