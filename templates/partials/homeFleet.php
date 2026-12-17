<?php global $CCpu, $Main, $Db, $templates, $pageData, $defaultLinks; ?>
<!-- Our Fleet -->
<div class="our_fleet py-5">
    <div class="container mt-lg-5">
        <div class="fleet_head d-flex justify-content-center justify-content-md-between">
            <h2 class="ft_dmsans main_clr text-center">Our Fleet</h2>
            <a href="https://www.disney24cab.com/booknow/"
                class="btn text-capitalize m-0 text-white ft_dmsans d-none d-md-inline-flex">Book Now <svg class="ms-3"
                    xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">
                    <path
                        d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z"
                        fill="white"></path>
                </svg></a>
        </div>
        <div class="py-5 our_fleet_slider">
            <div class="col-lg-4 mb-4 text-center">
                <h5 class="ft_dmsans cl3"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_PECABB31'] ?></h5>
                <p class="ft_dmsans cl4 py-3"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_MERCEDES-BENZV-CLASS'] ?></p>
                <img loading="lazy" decoding="async" src="<?= $GLOBALS['imageurl'] ?>/v-class-fleet.webp"
                    alt="v-class-fleet" width="350" height="130">
                <ul class="d-flex py-4 gap-3 justify-content-center">
                    <li class="d-flex gap-2">
                        <div class="passenger__icon"></div>
                        <p class="ft_dmsans cl4">Passengers: 8</p>
                    </li>
                    <li class="d-flex gap-2">
                        <div class="ac__icon"></div>
                        <p class="ft_dmsans cl4">Luggage: 8</p>
                    </li>
                </ul>
                <!--<a href="#" class="btn text-capitalize m-0 text-white bg_cl3 ft_dmsans">-->
                <!--    Book Now -->
                <!--    <svg class="ms-3" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="white">-->
                <!--    <path d="M9.63002 3.50492L1.35883 11.7761L0 10.4173L8.27023 2.14609H0.981166V0.224121H11.552V10.795H9.63002V3.50492Z" fill="white"></path>-->
                <!--    </svg>-->
                <!--</a>-->
            </div>
            <div class="col-lg-4 mb-4 text-center">
                <h5 class="ft_dmsans cl3"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_FIRST-CLASS'] ?></h5>
                <p class="ft_dmsans cl4 py-3"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_MERCEDES-BENZ-S-CLASS'] ?></p>
                <img loading="lazy" decoding="async" src="<?= $GLOBALS['imageurl'] ?>/s-class.webp"
                    alt="<?= $GLOBALS['ar_define_langterms']['MSG_ALL_FIRST-CLASS'] ?>, <?= $GLOBALS['ar_define_langterms']['MSG_ALL_MERCEDES-BENZ-S-CLASS'] ?>"
                    width="350" height="130">
                <ul class="d-flex py-4 gap-3 justify-content-center">
                    <li class="d-flex gap-2">
                        <div class="passenger__icon"></div>
                        <p class="ft_dmsans cl4">Passengers: 2</p>
                    </li>
                    <li class="d-flex">
                        <div class="travel__bag__icon"></div>
                        <p class="ft_dmsans cl4">Luggage: 2</p>
                    </li>

                </ul>


            </div>
            <div class="col-lg-4 mb-4 text-center">
                <h5 class="ft_dmsans cl3"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_ECONOMICCLASS'] ?></h5>
                <p class="ft_dmsans cl4 py-3">Volkswagen Passat</p>
                <img loading="lazy" decoding="async" src="<?= $GLOBALS['imageurl'] ?>/vw-Passat.webp"
                    alt="<?= $GLOBALS['ar_define_langterms']['MSG_ALL_ECONOMICCLASS'] ?>, vw-Passat" width="350"
                    height="130">
                <ul class="d-flex py-4 gap-3 justify-content-center">
                    <li class="d-flex gap-2">
                        <div class="passenger__icon"></div>
                        <p class="ft_dmsans cl4">Passengers: 3</p>
                    </li>
                    <li class="d-flex">
                        <div class="travel__bag__icon"></div>
                        <p class="ft_dmsans cl4">Luggage: 2</p>
                    </li>

                </ul>

            </div>
            <div class="col-lg-4 mb-4 text-center">
                <h5 class="ft_dmsans cl3"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_ECONOMYSUV'] ?></h5>
                <p class="ft_dmsans cl4 py-3">Toyota RAV-4</p>
                <img loading="lazy" decoding="async" src="<?= $GLOBALS['imageurl'] ?>/toyota-rav4.webp"
                    alt="<?= $GLOBALS['ar_define_langterms']['MSG_ALL_ECONOMYSUV'] ?>, toyota-rav4" width="350"
                    height="130">
                <ul class="d-flex py-4 gap-3 justify-content-center">
                    <li class="d-flex gap-2">
                        <div class="passenger__icon"></div>
                        <p class="ft_dmsans cl4">Passengers: 3</p>
                    </li>
                    <li class="d-flex">
                        <div class="travel__bag__icon"></div>
                        <p class="ft_dmsans cl4">Luggage: 2</p>
                    </li>

                </ul>

            </div>
        </div>
    </div>
</div>