

<?php require_once('config.php') ?>


<?php include ROOT_PATH . 'includes/header.php'; ?>

<body class="home">


      <header class="mega-nav mega-nav--desktop@md position-relative js-mega-nav mega-nav--desktop backdrop-blur-10 m3-tweaks" class="js" data-theme="dark">
        <!--
        To activate hover again, add data-hover="on" in the header tag: 
        <header class="mega-nav mega-nav--desktop@md position-relative js-mega-nav mega-nav--desktop m3-tweaks" data-hover="on" class="js" data-theme="dark"></header>
        -->
        <nav class="navbar bg-transparent navbar-top navbar-transparent-no-sticky full-width-pull-menu white-link no-transition">
            <div class="mega-nav__container">
            
                <!-- 👇 logo --> 
                <a class="logo" href="<?= BASE_URL ?>index.php" class="mega-nav__logo">
                    <img src="<?= BASE_URL ?>images/munoz-logo-horizontal-white-06.svg" data-rjs="<?= BASE_URL ?>images/munoz-logo-horizontal-white-06.svg" alt="Michelle Muñoz">
                </a>
                
                <!-- 👇  Hamburger in mobile -->
                <div class="mega-nav__icon-btns mega-nav__icon-btns--mobile">
                    <button class="mega-nav__icon-btn mega-nav__icon-btn--menu" aria-label="Toggle menu"
                    aria-controls="mega-nav-navigation"><svg class="icon" viewBox="0 0 24 24">
                        <g class="icon__group" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10"
                        stroke-width="2">
                        <path d="M1 6h22"></path>
                        <path d="M1 12h22"></path>
                        <path d="M1 18h22"></path>
                        </g>
                    </svg></button>
                </div><!--mega-nav__icon-btns mega-nav__icon-btns--mobile-->
                        
            
                <div class="mega-nav__nav js-mega-nav__nav" id="mega-nav-navigation" role="navigation" aria-label="Main">
                    <div class="mega-nav__nav-inner"  style="justify-content: flex-end!important;">
                        <ul class="mega-nav__items">


                            <!-- 👇 Single links -->
                            <li class="mega-nav__item"><a href="<?= BASE_URL ?>about.php" class="mega-nav__control" title="Design<>Code">Design<>Code</a></li>
                            <li class="mega-nav__item"><a href="<?= BASE_URL ?>resume.php" class="mega-nav__control" title="Resumé">Resumé</a></li>
         
                                        
                            <!-- 👇 Mega Menu: Button-->
                            <li class="mega-nav__item js-mega-nav__item">
                            <button class="mega-nav__control js-mega-nav__control">Featured Projects 
                                <i class="mega-nav__arrow-icon" aria-hidden="true">    
                                <svg class="icon" viewBox="0 0 16 16">
                                    <g class="icon__group" fill="none" stroke="currentColor" stroke-linecap="square"
                                    stroke-miterlimit="10" stroke-width="2">
                                    <path d="M2 2l12 12"></path>
                                    <path d="M14 2L2 14"></path>
                                    </g>
                                </svg>
                                </i>
                            </button>
                                <!-- Mega Menu: Dropdown -->
                                <div class="mega-nav__sub-nav-wrapper">

                                        <div class="mega-nav__sub-nav mega-nav__sub-nav--layout-3">
                                            <?php include ROOT_PATH . 'includes/global-nav-menu-cards.php'; ?>
                                        </div>
                                </div>
                            </li><!--mega-nav__item js-mega-nav__item-->

                            <li class="mega-nav__item"><a href="<?= BASE_URL ?>about.php" class="mega-nav__control" title="Design<>Code">LinkedIn</a></li>
                            <li class="mega-nav__item"><a href="<?= BASE_URL ?>about.php" class="mega-nav__control" title="Design<>Code">Contact</a></li>
                        </ul>
                    </div><!--mega-nav__nav-inner-->
                </div><!--mega-nav__nav js-mega-nav__nav-->
            

            </div><!--mega-nav__container-->
        </nav>

      </header>

       
  <section id="home-hero-opener" class="p-0 position-relative color-around-svg" style="visibility: visible; z-index: 10; ">
        <div id="hero-statement-wrapper" class="container-fluid h-100">
          <div class="row h-100 m-0 p-0">
            <div class="col col-12 col-xxl-9 col-xl-11 col-lg-12 d-flex justify-content-center flex-column text-left text-md-start">
              <div class="hero-statement">
                <div class="col col-12 col-xxl-8 col-xl-11 col-lg-12 sm-margin-20px-bottom statement-wrapper">
                  <div class="fpo-text-box">
                    <img src="images/fpo/fpo-hero-text-02.png" />
                  </div>

                </div>
              </div>
              <!-- <div class="blurred-panel"></div> -->
          </div>
        </div>


    <div class="home-grid-bottom">
      <div class="container">
        <div class="col col-12 col-md-6 col-left">San Juan, Puerto Rico</div>
        <div class="col col-12 col-md-6 col-right">18º28'00 N, 066º06'51 W</div>
      </div>
    </div>

    <!-- <div class="homepage-hero-video">
        <div id="video-container"></div>
        <video autoplay="autoplay" muted="muted" loop="loop" playsinline>
            <source src="https://m3orange.com/portfolio/portfolio-assets/animations/meshic-poly-anim-square-260921.mp4" type="video/mp4">
        </video>
    </div> -->
    <!-- <div class="jumbo-name"><img src="<?= BASE_URL ?>images/footer-big-name-03b.svg"/></div> -->

        
        <!-- <div class="blob-vector-01"></div> -->
  </section>
<!-- <div class="animated-gradient-layer"></div> -->
  <div class="static-bg bg-static-gradients-11"></div>


<style>

  .seeking-text{
font-family: var(--alt-text-2);
    font-size: 40px;
    color: #FFF;
    margin-top: 80px!important;
  }

  .fpo-text-box{
    padding: 40px;
    border: 1px solid rgba(255,255,255,1.0);
    width: 60%;
  }

  .static-bg{
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
    z-index: 1;
  }

  .blob-vector-01{
    background: url(images/vectors/blob.svg);
    background-size: cover;
    z-index: 10;
    position: absolute;
    top: 5%;
    left: 5%;
    width: 100%;
    height: 100%;
        mix-blend-mode: overlay;
        opacity: 0.5;
}


  .home-hero-gradient-01{
    background: url(images/temp-home-hero-gradient-bgt-01.jpg);
    background-size: cover;
  }

    .animated-gradient-layer {
background: linear-gradient(225deg, #1c1c1c 0%, #555454 50%);
    background-size: 100% 100%;
    animation: gradient-shift 10s ease alternate infinite;
    overflow: hidden;
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0px;
    z-index: 3;
    left: 0px;
    mix-blend-mode: multiply;
    /* backdrop-filter: blur(10px); */
    opacity: 0.2;
}

@keyframes gradient-shift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/*

.animated-gradient-layer-02 {
  position: relative;
  background: linear-gradient(222deg, #360033 0%, #0b8793 50%, #d4145a 100%);
  background-size: 200% 200%;
  animation: gradient-slide 11s ease alternate infinite;
  overflow: hidden;
      position: absolute;
    top: 0px;
    z-index: 3;
    left: 0px;
    mix-blend-mode: multiply;
}

.animated-gradient-layer-02::before {
  content: "";
  position: absolute;
  inset: 0;
  opacity: 0.35;
  filter: contrast(120%) brightness(100%);
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='1'/%3E%3C/svg%3E");
  mix-blend-mode: overlay;
  pointer-events: none;
}

@keyframes gradient-slide {
  0% { background-position: 0% 0%; }
  100% { background-position: 100% 0%; }
}

*/


.jumbo-name{
    position: absolute;
    z-index: 10;
    /* border: 1px solid white; */
    bottom: -40px;
}
.home-grid-top a{
  text-decoration: none;
  padding-bottom: 1px;
}
.home-grid-top a:hover, 
.home-grid-top a:active {
  color: #FFF!important;
    padding-bottom: 1px;
  border-bottom: 1px solid #FFF;
}
/* #home-hero-opener {background-color: #000000f5;} */
.hero-statement{ z-index: 20;}

#hero-statement-wrapper.container-fluid { /* border: 1px dashed rgb(255 196 0); */max-width: 90%; z-index: 1000;}

#hero-statement-wrapper.container-fluid .col{padding: 0px;}

.homepage-hero-video { 
  position: absolute; 
  top: 2%; 
  right: 0%; 
  z-index: 1;
}

.homepage-hero-video #video-container{
  width: 100%;
  height: 100%;
  background-color: transparent;
  position: relative;
  top: 0;
  left: 0;
  z-index: 10;
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
  background-image: url("https://m3orange.com/portfolio/portfolio-assets/animations/meshic-poly-anim-square-260921.mp4");
}

.homepage-hero-video video{
  /* position: absolute; */
    position: relative;
  top: 0;
  left: 0;
  z-index: 5;
  /* width: 100%;
  height: 100%; It was stretching almost to viewport's edges. */ 
  /* width: 1200px; */
  height: auto;
  object-fit: cover;

}


.hero-statement h1{font-size: 70px; line-height: 1.4em;}
#home-hero-opener{    height: 100vh!important;}



/* #FF0000 | RED | Extra Extra Large | .col-xxl | 1400px and beyond | Large Desktops */
@media (min-width: 1400px) {
    .hero-statement h1{
      font-size: 70px; 
      line-height: 1.4em;
    }

    #home-hero-opener{
      height: 100vh!important;
    }
}

/* #2596CA | BLUE | Extra Large | .col-xl  | 1200px to 1399px | Large Desktops */
@media (min-width: 1200px) and (max-width: 1399px) {
    .hero-statement h1{
        font-size: 58px; 
      line-height: 1.4em;
    }

    #home-hero-opener{
      height: 80vh!important;
    }
    .homepage-hero-video video{
      max-width: 800px;
    }
    
    .homepage-hero-video { 
      top: 16%;
      left: 38%;
    }

}

/* #FF7700 | ORANGE | Large | .col-lg  | 992px to 1199px | Laptops (?) */
@media (min-width: 992px) and (max-width: 1199px) {
    .hero-statement h1{
        font-size: 58px; 
        line-height: 1.4em;
    }
      #home-hero-opener{
        height: 80vh!important;
      }

      .homepage-hero-video { 
        bottom: 76%;
        left: 25%;
      }
}

/* ##7E1FD4 | PURPLE | Medium | .col-md | 768px to 991px | Tablets */
@media (min-width: 768px) and (max-width: 991px) {
      .hero-statement h1{
        font-size: 46px; 
        line-height: 1.4em;
      }

      #home-hero-opener{
        height: 80vh!important;
      }
      .homepage-hero-video { 
        bottom: 75%;
        left: 27%;
      }

}


/* #479A09 | GREEN | Extra Small (no infix – <576px) and Small (.col-sm - 576px up to 767px ) */
@media (max-width: 767px) {

      .hero-statement h1{
          font-size: 34px; 
          line-height: 1.4em;
      }

      #home-hero-opener{
        height: 100vh!important;
      }

      .homepage-hero-video { 
        top: 28%;
        right: -13%;
      }

     .homepage-hero-video video{
      max-width: 1000px;
    }
}

/* ----------- 
Specifically for tablets
This is iPad Pro 10.5" 
Source: https://css-tricks.com/snippets/css/media-queries-for-standard-devices/
----------- */

/* Portrait and Landscape */
@media only screen 
  and (min-device-width: 834px) 
  and (max-device-width: 1112px)
  and (-webkit-min-device-pixel-ratio: 2) {

}

/* Landscape */
/* Declare the same value for min- and max-width to avoid colliding with desktops */
/* Source: https://medium.com/connect-the-dots/css-media-queries-for-ipad-pro-8cad10e17106*/
@media only screen 
  and (min-device-width: 1112px) 
  and (max-device-width: 1112px) 
  and (orientation: landscape) 
  and (-webkit-min-device-pixel-ratio: 2) {
    .hero-statement h1{color: rgba(255,255,255,0.5); font-size: 57px;}
}

/* Portrait */
/* Declare the same value for min- and max-width to avoid colliding with desktops */
/* Source: https://medium.com/connect-the-dots/css-media-queries-for-ipad-pro-8cad10e17106*/
@media only screen 
  and (min-device-width: 834px) 
  and (max-device-width: 834px) 
  and (orientation: portrait) 
  and (-webkit-min-device-pixel-ratio: 2) {
        .hero-statement h1{color: rgba(255,255,255,0.2); font-size: 50px;}

}





    /* #FF0000 | RED | Extra Extra Large | .col-xxl | 1400px and beyond | Large Desktops */
    @media (min-width: 1400px) {
    }

    /* #2596ca | BLUE | Extra Large | .col-xl  | 1200px to 1399px | Large Desktops */
    @media (min-width: 1200px) and (max-width: 1399px) {
    }

    /* #FF7700 | ORANGE | Large | .col-lg  | 992px to 1199px | Laptops (?) */
    @media (min-width: 992px) and (max-width: 1199px) {
    }

    /* #7e1fd4 | PURPLE | Medium | .col-md | 768px to 991px | Tablets */
    @media (min-width: 768px) and (max-width: 991px) {
    }

    /* #479a09 | GREEN | Extra Small (no infix – <576px) and Small (.col-sm - 576px up to 767px ) */
    @media (max-width: 767px) {
    }





</style>





    <?php include ROOT_PATH . 'home/home-accordion-intro.php'; ?>



<style>
  #home-ux-process-timeline{
    background-color: #4A4A4A;
  }

  .my-process-intro{
    color: #FFF;
    font-size: 21px;
    line-height: 1.3em;
    font-family: var(--ibm-sans-body-01)
    }

  .my-process-intro h6{
    font-size: 1.6em;
    font-family: var(--archivo-headers-01);
    line-height: 1.2em;
    padding-right: 50px;
    font-weight: 500 !important;
    font-family: var(--alt-text-2)!important;
  }

</style>


    <div id="anchor-02" class="anchor-wrapper">
    <section id="home-projects-grid-01" class="wow fadeIn padding-90px-top md-padding-50px-top sm-padding-30px-top section-with-border-top">
      <!-- start filter content -->
      <div class="container-fluid padding-five-lr md-padding-30px-lr">
        <div class="row" style="row-gap:40px;">
          <div class="col col-12 col-lg-4 section-divider-numbered-02 p-0">
            <div class="big-number text-white">02</div>
            <div class="big-section-title">
              <h4 class="text-white">Featured Work</h4>
            </div>
          </div>
          <div class="col-12 px-3 p-md-0">
            <div class="filter-content overflow-hidden">
              <ul class="portfolio-grid work-2col hover-option2 gutter-large">
                <li class="grid-sizer"></li>
                <!-- start portfolio item -->
                <li class="grid-item wow fadeIn last-paragraph-no-margin" data-wow-delay="0.2s">
                  <a href="<?= BASE_URL ?>projects/atlas-design-system/index.php">
                    <figure>
                      <div class="portfolio-img bg-deep-pink"><img src="<?= BASE_URL ?>projects/home-projects/home-atlas.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas Design System</span>
                              <p>Design system for a geospatial visualization tool handling big data and complex workflows</p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                <!-- end portfolio item -->


                <!-- start portfolio item -->
                <li class="grid-item wow fadeIn last-paragraph-no-margin" data-wow-delay="0.2s">
                  <a href="<?= BASE_URL ?>projects/admin/index.php">
                    <figure>
                      <div class="portfolio-img bg-deep-pink"><img
                          src="<?= BASE_URL ?>projects/home-projects/home-admin.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Admin Module</span>
                              <p>Handling roles and permissions in a SaaS account administrative platform</p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                <!-- end portfolio item -->

                <!-- start portfolio-item item -->
                <li class="grid-item wow fadeIn last-paragraph-no-margin" data-wow-delay="0.4s">
                  <a href="<?= BASE_URL ?>projects/atlas-ui/index.php">
                    <figure>
                      <div class="portfolio-img bg-deep-pink"><img
                          src="<?= BASE_URL ?>projects/home-projects/home-citybox-ui.png" alt="" /></div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas UI</span>
                              <p>Redefining user experience in a geospatial visualization and analytics tool</p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                <!-- end portfolio item -->

                <!-- start portfolio-item item -->
                <li class="grid-item wow fadeIn last-paragraph-no-margin" data-wow-delay="0.4s">
                  <a href="<?= BASE_URL ?>projects/musicasa/index.php">
                    <figure>
                      <div class="portfolio-img bg-deep-pink"><img
                          src="<?= BASE_URL ?>projects/home-projects/home-musicasa.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Musicasa</span>
                              <p>Marketplace that matches emerging music artists with home owners wanting to host concerts
                              </p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                <!-- end portfolio item -->

                <!-- start portfolio item -->
                <li class="grid-item wow fadeIn last-paragraph-no-margin" data-wow-delay="0.6s">
                  <a href="<?= BASE_URL ?>projects/map-tools/index.php">
                    <figure>
                      <div class="portfolio-img bg-deep-pink"><img
                          src="<?= BASE_URL ?>projects/home-projects/home-map-tools.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Map Tools</span>
                              <p>Reassessing the user experience through mapping and data analysis environments
                              </p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                <!-- end portfolio item -->

                <!-- start portfolio item -->
                <li class="grid-item wow fadeIn last-paragraph-no-margin" data-wow-delay="0.6s">
                  <a href="<?= BASE_URL ?>projects/idd/index.php">
                    <figure>
                      <div class="portfolio-img bg-deep-pink"><img
                          src="<?= BASE_URL ?>projects/home-projects/home-idd.png" alt="" /></div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">IDD</span>
                              <p>Incident-management platform for monitoring satellite-imagery data pipelines</p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                <!-- end portfolio item -->

              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- end filter content -->
    </section>
  </div>

  <!-- start footer -->
  <?php include_once("includes/global-footer.php"); ?>


</body>

</html>