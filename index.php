

<?php require_once('config.php') ?>


<?php include ROOT_PATH . 'includes/header.php'; ?>

<body class="home">
  
<!-- All Hinge HTML that Claude extracted --- Begin --->
  <div class="hinge" id="hinge">
    <!-- Menu: revealed when the page tips back -->
    <nav class="hinge__menu" id="hinge-menu" aria-label="Main">
      <ol class="hinge__links">
        <li class="hinge__mask">
          <a class="hinge__rise" style="--i:0" href="#work">
            <span class="hinge__link">
              <span class="hinge__num" aria-hidden="true"><span>01</span><span>→</span></span>
              <span class="hinge__label">Home</span>
            </span>
          </a>
        </li>
        <li class="hinge__mask">
          <a class="hinge__rise" style="--i:1" href="#studio">
            <span class="hinge__link">
              <span class="hinge__num" aria-hidden="true"><span>02</span><span>→</span></span>
              <span class="hinge__label">Design<>Code</span>
            </span>
          </a>
        </li>
        <li class="hinge__mask">
          <a class="hinge__rise" style="--i:2" href="#process">
            <span class="hinge__link">
              <span class="hinge__num" aria-hidden="true"><span>03</span><span>→</span></span>
              <span class="hinge__label">Résumé</span>
            </span>
          </a>
        </li>
        <li class="hinge__mask">
          <a class="hinge__rise" style="--i:3" href="#journal">
            <span class="hinge__link">
              <span class="hinge__num" aria-hidden="true"><span>04</span><span>→</span></span>
              <span class="hinge__label">Work</span>
            </span>
          </a>
        </li>
      </ol>

      
      <div class="hinge__side">
        <div class="hinge__mask">
          <div class="hinge__rise" style="--i:2">
            <div class="hinge__eyebrow">Say hello</div>
            <a class="hinge__email" href="mailto:hello@yourstudio.com">hello@yourstudio.com</a>
          </div>
        </div>
        <div class="hinge__mask">
          <div class="hinge__rise" style="--i:3">
            <div class="hinge__eyebrow">Language</div>
            <span class="hinge__lang" role="group" aria-label="Language">
              <span class="hinge__lang-pill" aria-hidden="true"></span>
              <button type="button" aria-pressed="true">EN</button>
              <button type="button" aria-pressed="false">ES</button>
              <button type="button" aria-pressed="false">DE</button>
            </span>
          </div>
        </div>
        <div class="hinge__mask">
          <div class="hinge__rise" style="--i:4">
            <div class="hinge__eyebrow">Follow</div>
            <span class="hinge__social">
              <a href="#" target="_blank" rel="noopener noreferrer">Instagram <span aria-hidden="true">↗</span></a>
              <a href="#" target="_blank" rel="noopener noreferrer">LinkedIn <span aria-hidden="true">↗</span></a>
              <a href="#" target="_blank" rel="noopener noreferrer">Pinterest <span aria-hidden="true">↗</span></a>
            </span>
          </div>
        </div>
      </div>
    </nav>

    <!-- Top bar stays on top of everything -->
    <header class="hinge__bar">
      <a class="hinge__logo" href="<?= BASE_URL ?>index.php" class="mega-nav__logo">
          <img src="<?= BASE_URL ?>images/mmunoz-logo/mmunoz-logo-horizontal-white.svg" data-rjs="<?= BASE_URL ?>images/munoz-logo-horizontal-white-06.svg" alt="Michelle Muñoz">
      </a>

      <button class="hinge__toggle" type="button" aria-expanded="false" aria-controls="hinge-menu" aria-label="Open menu">
        <span class="hinge__glass" aria-hidden="true"></span>
        <span class="hinge__solid" aria-hidden="true"></span>
        <span class="hinge__word" aria-hidden="true"><span>Menu</span><span>Close</span></span>
        <span class="hinge__icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 18 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <line x1="3" y1="6" x2="15" y2="6" />
            <line x1="3" y1="12" x2="15" y2="12" />
          </svg>
        </span>
      </button>
    </header>

    <!-- Your page content: this is what tips back -->
    <main class="hinge__page">
      <img class="hinge__photo" src="<?= BASE_URL ?>images/bg-gradients/floating-abstracts-06.jpg" alt="">
      <div class="hinge__shade"></div>
      <div class="hinge__hero">


      <div class="fpo-text-box">
        <img src="images/fpo/fpo-hero-text-02.png" />
        <!-- <div class="seeking-text">Seeking a position in design engineering</div> -->
      </div>

        <!-- <h1>Spaces shaped by light</h1>
        <p>An architecture and interiors studio designing calm homes, schools and workplaces.<small>Est. 2012 · Copenhagen</small></p> -->
      </div>
      <button class="hinge__catch" type="button" aria-label="Close menu" tabindex="-1"></button>
    </main>


  </div>

  <!-- All Hinge HTML that Claude extracted --- End --->

  <div id="pagetop"></div>

       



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