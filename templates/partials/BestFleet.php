  <!-- Comfort and Safety -->
<?php if(isset($cars) && !empty($cars)){ ?>
<section class="homesafetytrip clearfix text-center">
  <div class="container">
    <h2>Our Fleet</h2>
    <div class="slider fleet-slider">
        <?php 
          foreach($cars as $key=>$car){
        ?>
              <div>
                  <div class="fleetView clearfix">
                    <a href="<?= $GLOBALS['defaultLinks']['booknow']; ?>">Book now </a>
                    <div class="car-box">
                      <center><img fetchpriority="high" src="<?= $GLOBALS['carurl'].$car['image']; ?>" alt="<?php echo $car['title'] ?>"/></center>
                    </div>
                    <h3><?php echo $car['title_class'] ?></h3>
                    <p><?php echo $car['title'] ?></p>
                    <ul>
                       <li><span><center><img fetchpriority="high" src="<?= $GLOBALS['weburl'] ?>images/two-users.svg" alt=""/></center></span> Passengers - <?php echo $car['capacity'] ?></li>
                       <li><span><center><img fetchpriority="high" src="<?= $GLOBALS['weburl'] ?>images/luggage-bag.svg" alt=""/></center></span> Luggage - <?php echo $car['luggage'] ?></li>
                     </ul>
                  </div>
              </div>
        <?php 
          } 
        ?>
    </div>
  </div>
</section>
<?php } ?>

