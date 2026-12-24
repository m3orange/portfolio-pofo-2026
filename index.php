<?php require_once('config.php') ?>

<?php include ROOT_PATH . 'includes/header.php'; ?>

<body class="home">


  <!-- To be updated ---- Begin--->
  <div class="hinge" id="hinge">
    <?php include ROOT_PATH . 'includes/global-nav-new-hinge.php'; ?>


    <!-- Each page's hero section---- Begin ---->
    <main class="hinge__page">
      <section id="home-hero-opener" class="p-0">
        <div id="hero-statement-wrapper" class="container-fluid h-100">
          <div class="row h-100 m-0 p-0 ">
            <img class="hinge__photo" src="<?= BASE_URL ?>images/bg-gradients/floating-abstracts-06.jpg" alt="">
            <div class="col col-12 col-xxl-9 col-lg-12 d-flex justify-content-center flex-column text-left text-md-start">

              <!-- <div class="hinge__shade"></div> -->
              <div class=""> <!--hinge__hero-->
                <div class="hero-statement-v2 wow fadeInUp">
                  <div class="col col-12 col-lg-8 col-md-12 sm-margin-20px-bottom statement-wrapper">
                    <h1>Senior Product Designer</h1>
                    <h2>with <span class="text-emphasis">20+ years of experience</span> transforming complex data and workflows into
                      <span class="text-emphasis">user-centered experiences with real impact.</span>
                    </h2>
                    <h4>Seeking a position in design engineering.</h4>
                  </div>
                </div>
              </div>
              <!-- This is the button to show/hide work pages 
              <button class="hinge__catch" type="button" aria-label="Close menu" tabindex="-1"></button>
              -->
            </div>


          </div>
        </div>
        <div class="home-grid-bottom">
          <div class="container">
            <div class="col col-12 col-md-6 col-left">San Juan, Puerto Rico</div>
            <div class="col col-12 col-md-6 col-right">18º28'00 N, 066º06'51 W</div>
          </div>
        </div>
      </section>
    </main>
    <!-- Each page's hero section---- End ---->

<!-- <div class="animated-gradient-layer"></div> -->

  </div>
  <!-- To be updated ----End--->




  <div id="pagetop"></div>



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
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas Design System</span>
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
                      <div class="portfolio-img bg-deep-pink"><img src="<?= BASE_URL ?>projects/home-projects/home-admin.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Admin Module</span>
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
                      <div class="portfolio-img bg-deep-pink"><img src="<?= BASE_URL ?>projects/home-projects/home-citybox-ui.png" alt="" /></div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas UI</span>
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
                      <div class="portfolio-img bg-deep-pink"><img src="<?= BASE_URL ?>projects/home-projects/home-musicasa.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Musicasa</span>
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
                      <div class="portfolio-img bg-deep-pink"><img src="<?= BASE_URL ?>projects/home-projects/home-map-tools.png" alt="" />
                      </div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Map Tools</span>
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
                      <div class="portfolio-img bg-deep-pink"><img src="<?= BASE_URL ?>projects/home-projects/home-idd.png" alt="" /></div>
                      <figcaption>
                        <div class="portfolio-hover-main text-left">
                          <div class="portfolio-hover-box align-bottom featured-work-thumbs">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-black margin-25px-bottom separator-line-horrizontal-medium-light2">
                              </div>
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">IDD</span>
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