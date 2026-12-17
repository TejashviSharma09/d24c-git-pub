<?php global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks; ?>
<style>
div.veh_services ul.row li h3.veh_services_title {
    font-size: 20px !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
    color: #fff !important;
    text-transform: none !important;
    margin: 20px 0 12px !important;
    min-height: 52px;
    display: flex !important;
    align-items: center;
    justify-content: center;
}
div.veh_services ul.row li h3.veh_services_title a {
    font-size: inherit !important;
    font-weight: inherit !important;
    color: #fff !important;
    text-decoration: none !important;
    transition: color .25s ease;
}
div.veh_services ul.row li h3.veh_services_title a:hover,
div.veh_services ul.row li h3.veh_services_title a:focus {
    color: #E95440 !important;
}
div.veh_services ul.row li p {
    font-size: 16px;
    line-height: 1.6;
    margin: 0;
    max-width: 300px;
}
@media (max-width: 767px) {
    div.veh_services ul.row li h3.veh_services_title { min-height: 0; }
}
</style>
<div class="veh_services py-5">
<h2 style="font-size:26px; font-weight:700; color:#fff; text-align:center; margin:0 0 16px; line-height:1.3; font-family:'DM Sans', sans-serif;">Transfers by Disney24Cab</h2>
    <div class="container pt-sm-5 pb-3 position-relative">

        <ul class="row g-0 row-cols-1 row-cols-sm-2 row-cols-md-4 justify-content-center list-unstyled">

            <!-- 1 : CDG (plane taking off) -->
            <li class="d-flex flex-column align-items-center mb-5 text-center px-3">
                <svg class="veh_icon" xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70" fill="none" aria-hidden="true">
                    <circle cx="35" cy="35" r="35" fill="#22343A"/>
                    <g transform="translate(17.5 17.5) scale(1.4583)" fill="none" stroke="#E95440" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                    </g>
                </svg>
                <h3 class="veh_services_title ft_dmsans">
                    <a href="/cdg-to-disneyland-paris-transfer/" title="CDG Airport to Disneyland Paris Transfer">CDG to Disneyland Paris Taxi</a>
                </h3>
                <p class="ft_dmsans mb-0">Reliable private transfers from Charles de Gaulle Airport directly to your Disneyland Paris hotel in private car.</p>
            </li>

            <!-- 2 : Orly (plane landing) -->
            <li class="d-flex flex-column align-items-center mb-5 text-center px-3">
                <svg class="veh_icon" xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70" fill="none" aria-hidden="true">
                    <circle cx="35" cy="35" r="35" fill="#22343A"/>
                    <g transform="translate(17.5 17.5) scale(1.4583)" fill="none" stroke="#E95440" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <g transform="translate(2.8 20) scale(.8 -.8)" stroke-width="1.875">
                            <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                        </g>
                        <path d="M3 21.5h18"/>
                    </g>
                </svg>
                <h3 class="veh_services_title ft_dmsans">
                    <a href="/transfers-from-orly-airport-to-disneyland-paris/" title="Orly Airport to Disneyland Paris Transfer">Orly to Disney Taxi Transfer</a>
                </h3>
                <p class="ft_dmsans mb-0">Comfortable door-to-door service from Orly Airport to Disneyland Paris, designed for a smooth arrival.</p>
            </li>

            <!-- 3 : Paris (Eiffel Tower) -->
            <li class="d-flex flex-column align-items-center mb-5 text-center px-3">
                <svg class="veh_icon" xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70" fill="none" aria-hidden="true">
                    <circle cx="35" cy="35" r="35" fill="#22343A"/>
                    <g transform="translate(17.5 17.5) scale(1.4583)" fill="none" stroke="#E95440" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v4"/>
                        <path d="M10.5 6h3"/>
                        <path d="M10.5 6 6 22"/>
                        <path d="M13.5 6 18 22"/>
                        <path d="M8.5 13h7"/>
                        <path d="M8.2 22c0-3 1.6-5 3.8-5s3.8 2 3.8 5"/>
                        <path d="M4 22h16"/>
                    </g>
                </svg>
                <h3 class="veh_services_title ft_dmsans">
                    <a href="/paris-to-disneyland-taxi-transfer/" title="Paris to Disneyland Taxi Transfer">Paris to Disney Private Taxi</a>
                </h3>
                <p class="ft_dmsans mb-0">Convenient private travel from central Paris to the Disney parks, available 24/7 with fixed prices.</p>
            </li>

            <!-- 4 : Chauffeur (steering wheel) -->
            <li class="d-flex flex-column align-items-center mb-5 text-center px-3">
                <svg class="veh_icon" xmlns="http://www.w3.org/2000/svg" width="70" height="70" viewBox="0 0 70 70" fill="none" aria-hidden="true">
                    <circle cx="35" cy="35" r="35" fill="#22343A"/>
                    <g transform="translate(17.5 17.5) scale(1.4583)" fill="none" stroke="#E95440" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9.5"/>
                        <circle cx="12" cy="12" r="2.3"/>
                        <path d="M2.5 12h7.2"/>
                        <path d="M14.3 12h7.2"/>
                        <path d="M12 14.3v7.2"/>
                    </g>
                </svg>
                <h3 class="veh_services_title ft_dmsans">
                    <a href="/disneyland-paris-chauffeur-service/" title="Disneyland Paris Chauffeur Service">Private Chauffeur Services</a>
                </h3>
                <p class="ft_dmsans mb-0">Professional, licensed chauffeurs and premium vehicles for airport, hotel and city transfers in and around Paris.</p>
            </li>

        </ul>
    </div>
</div>