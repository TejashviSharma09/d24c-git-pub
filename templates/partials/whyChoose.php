<?php global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks; ?> 
<!-- Why choose -->
<div class="why_choose py-5">
        <div class="container py-sm-4">
            <h2 class="ft_dmsans mb-5 pb-3 main_clr text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A5']?></h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4 col-sm-6">
                    <div class="mb-4">
                    <div class="text-center mb-4 pb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="43" height="40" viewBox="0 0 43 40" fill="none">
                        <path d="M0 18H8V40H0V18ZM30 2.5C31.3 0.98 33.32 0 35.4 0C39.1 0 42 2.9 42 6.6C42 11.14 36.18 16.4 30 22C23.82 16.38 18 11.12 18 6.6C18 2.9 20.9 0 24.6 0C26.68 0 28.7 0.98 30 2.5ZM38 30H24L19.82 28.54L20.48 26.66L24 28H29.64C30.94 28 32 26.94 32 25.64C32 24.66 31.38 23.78 30.46 23.42L15.94 18H12V36.04L26 40L42.02 34C42 31.8 40.22 30 38 30Z" fill="#E95440"/>
                        </svg>
                    </div>
                    <div class=""><h6 class="text-white ft_dmsans text-center my-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_B109']?></h6></div>
                    <p class="ft_dmsans text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_B110']?></p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="mb-4">
                    <div class="text-center mb-4 pb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="40" viewBox="0 0 45 40" fill="none">
                        <path d="M9.5 40C8.25 40 7.1875 39.5625 6.3125 38.6875C5.4375 37.8125 5 36.75 5 35.5C5 34.625 5.25 33.802 5.75 33.0312C6.25 32.2605 6.91667 31.7082 7.75 31.375L17.5 27.5V21.875C15.25 24.5 12.6354 26.5105 9.65625 27.9062C6.67708 29.302 3.45832 30 0 30V25C2.83332 25 5.40625 24.4167 7.71875 23.25C10.0312 22.0833 12.125 20.4167 14 18.25L17.375 14.25C17.875 13.6667 18.4582 13.2292 19.125 12.9375C19.7918 12.6458 20.5 12.5 21.25 12.5H23.75C24.5 12.5 25.2082 12.6458 25.875 12.9375C26.5418 13.2292 27.125 13.6667 27.625 14.25L31 18.25C32.875 20.4167 34.9688 22.0833 37.2812 23.25C39.5938 24.4167 42.1668 25 45 25V30C41.5418 30 38.323 29.302 35.3438 27.9062C32.3645 26.5105 29.75 24.5 27.5 21.875V27.5L37.25 31.375C38.0832 31.7082 38.75 32.2605 39.25 33.0312C39.75 33.802 40 34.625 40 35.5C40 36.75 39.5625 37.8125 38.6875 38.6875C37.8125 39.5625 36.75 40 35.5 40H17.5V38.75C17.5 37.6668 17.8542 36.7708 18.5625 36.0625C19.2708 35.3542 20.1668 35 21.25 35H28.75C29.125 35 29.427 34.8855 29.6562 34.6562C29.8855 34.427 30 34.125 30 33.75C30 33.375 29.8855 33.073 29.6562 32.8438C29.427 32.6145 29.125 32.5 28.75 32.5H21.25C19.5 32.5 18.0208 33.1042 16.8125 34.3125C15.6042 35.5208 15 37 15 38.75V40H9.5ZM22.5 10C21.125 10 19.948 9.51042 18.9688 8.53125C17.9895 7.55208 17.5 6.375 17.5 5C17.5 3.625 17.9895 2.44793 18.9688 1.46875C19.948 0.489575 21.125 0 22.5 0C23.875 0 25.052 0.489575 26.0312 1.46875C27.0105 2.44793 27.5 3.625 27.5 5C27.5 6.375 27.0105 7.55208 26.0312 8.53125C25.052 9.51042 23.875 10 22.5 10Z" fill="#E95440"/>
                        </svg>
                    </div>
                    <div class=""><h6 class="text-white ft_dmsans text-center my-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_IUHUHIUHIU']?></h6></div>
                    <p class="ft_dmsans text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_B102']?></p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="mb-4">
                    <div class="text-center mb-4 pb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="40" viewBox="0 0 45 40" fill="none">
                        <path d="M22.8772 0H22.1287L15.9766 12.2807H29.0292L22.8772 0ZM32.9357 12.2807H45.0059L38.8772 0H26.807L32.9357 12.2807ZM44.4444 15.7895H24.2573V40L44.4444 15.7895ZM20.7485 40V15.7895H0.561403L20.7485 40ZM12.0702 12.2807L18.1988 0H6.12865L0 12.2807H12.0702Z" fill="#CD4C3B"/>
                        </svg>
                    </div>
                    <div class=""><h6 class="text-white ft_dmsans text-center my-3"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_AAAAAGGGG']?></h6></div>
                    <p class="ft_dmsans text-center"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISNEY_A97']?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
