// $$$$$ debounce equalizer to reduce forced reflow on resize
jQuery(document).ready(function() {
  equalizer();
});

var equalizerResizeTimer;
jQuery(window).resize(function() {
  clearTimeout(equalizerResizeTimer);
  equalizerResizeTimer = setTimeout(equalizer, 150);
});


function equalizer() {
  var max = -1;
  $(".what_we_offer p").css('min-height','auto');
  $('.what_we_offer p').each(function() {

      var minHeight = $(this).innerHeight();
      max = minHeight > max ? minHeight : max;

  });
  $(".what_we_offer p").css('min-height', max);

}

  var max = -1;
  $(".notre_mission_box p").css('min-height','auto');
  $('.notre_mission_box p').each(function() {

      var minHeight = $(this).innerHeight();
      max = minHeight > max ? minHeight : max;

  });
  $(".notre_mission_box p").css('min-height', max);



// $$$$$ lazy-load Slick CSS/JS only when slider sections approach the viewport
var slickAssetsLoading = false;
var slickAssetsLoaded = false;
var slickAssetsCallbacks = [];

function epGetAssetBaseUrl(type) {
  var scripts = document.getElementsByTagName('script');
  for (var i = 0; i < scripts.length; i++) {
    var src = scripts[i].getAttribute('src') || '';
    if (src.indexOf('/assets/js/custom.js') !== -1) {
      // $$$$$ strip optional query strings before deriving Slick asset URLs
      var assetRoot = src.split('/assets/js/custom.js')[0];
      return type === 'css' ? assetRoot + '/assets/css/' : assetRoot + '/assets/js/';
    }
  }
  return type === 'css' ? '/assets/css/' : '/assets/js/';
}

function epLoadSlickAssets(callback) {
  if (slickAssetsLoaded && $.fn.slick) {
    callback();
    return;
  }

  slickAssetsCallbacks.push(callback);

  if (slickAssetsLoading) {
    return;
  }

  slickAssetsLoading = true;

  if (!document.querySelector('link[data-ep-slick-css="1"]')) {
    var slickCss = document.createElement('link');
    slickCss.rel = 'stylesheet';
    slickCss.href = epGetAssetBaseUrl('css') + 'slick.css';
    slickCss.setAttribute('data-ep-slick-css', '1');
    document.head.appendChild(slickCss);
  }

  var slickScript = document.createElement('script');
  slickScript.src = epGetAssetBaseUrl('js') + 'slick.min.js';
  slickScript.async = true;
  slickScript.setAttribute('data-ep-slick-js', '1');
  slickScript.onload = function() {
    slickAssetsLoaded = true;
    slickAssetsLoading = false;
    while (slickAssetsCallbacks.length) {
      slickAssetsCallbacks.shift()();
    }
  };
  document.body.appendChild(slickScript);
}

function epInitServicesSlider() {
  var slider = $('.services_slider');
  if (!slider.length || slider.data('ep-slick-initialized')) {
    return;
  }
  slider.data('ep-slick-initialized', true);
  slider.slick({
    dots: true,
    arrows: false,
    autoplay: true,
    slidesToShow: 4,
    responsive: [
      {
        breakpoint: 999,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
}

function epInitFleetSlider() {
  var slider = $('.our_fleet_slider');
  if (!slider.length || slider.data('ep-slick-initialized')) {
    return;
  }
  slider.data('ep-slick-initialized', true);
  slider.slick({
    dots: true,
    arrows: true,
    autoplay: true,
    slidesToShow: 3,
    responsive: [
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
}

function epObserveSlickSlider(selector, initCallback) {
  var element = document.querySelector(selector);
  if (!element) {
    return;
  }

  if (!('IntersectionObserver' in window)) {
    jQuery(window).on('load', function() {
      epLoadSlickAssets(initCallback);
    });
    return;
  }

  var observer = new IntersectionObserver(function(entries) {
    if (entries[0].isIntersecting) {
      observer.disconnect();
      epLoadSlickAssets(initCallback);
    }
  }, {
    rootMargin: '300px 0px'
  });

  observer.observe(element);
}

jQuery(function() {
  epObserveSlickSlider('.services_slider', epInitServicesSlider);
  epObserveSlickSlider('.our_fleet_slider', epInitFleetSlider);
});

var mainDiv = document.getElementById('main-button');
// $$$$$ guard floating action button binding when absent
if (mainDiv) {
mainDiv.addEventListener('click', function(){
  this.children.item(0).classList.toggle('fa-times');
  this.classList.toggle('open');
});
}

