<?php require_once( '../../config.php' ) ?>

<?php require_once '../../db-config.php';

$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);

// Project info
$stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
$stmt->execute([5]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

// Tags (decoded from the LONGTEXT JSON cell)
$tags = json_decode($project['tags'], true);
if (!is_array($tags)) {
    $tags = []; // fallback if the cell is empty or malformed
}

// Assets by type
function getAssets($pdo, $project_id, $type) {
    $stmt = $pdo->prepare('SELECT * FROM project_assets WHERE project_id = ? AND display_type = ? ORDER BY sort_order ASC');
    $stmt->execute([$project_id, $type]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$hero     = getAssets($pdo, 1, 'hero');
$grid     = getAssets($pdo, 1, 'grid');
$single   = getAssets($pdo, 1, 'single');
$lightbox = getAssets($pdo, 1, 'lightbox');
$slideshow = getAssets($pdo, 1, 'slideshow');
?>

<?php include ROOT_PATH . 'includes/header.php'; ?>


<body class="usic">

    <!-- start header -->


              <ul class="portfolio-grid work-2col hover-option2 gutter-medium">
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
                              <span class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas</span>
                              <p>Design system for a geospatial imagery application</p>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>
                </li>
                </ul>



                <ul class="portfolio-grid work-4col hover-option2 gutter-large w-100">
                    <li class="grid-sizer"></li>
                    <li class="grid-item grid-item-double"> <!--grid-item-double-->
                        <div class="captions-image-grid plus-adjust">Group Exercises</div>
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" data-group="grid-01" class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" class="project-img-gallery" />
                                </div>
                                <!-- <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption> -->
                            </figure>
                        </a>
                    </li>
                    </ul>




    
    <section id="home-projects-grid-01"
      class="wow fadeIn padding-90px-top md-padding-50px-top sm-padding-30px-top section-with-border-top">
      <!-- start filter content -->
      <div class="container-fluid padding-five-lr md-padding-30px-lr">
        <div class="row" style="row-gap:40px;">
          <div class="col col-12 col-lg-4 section-divider-numbered-02 p-0">
            <div class="big-number text-white">04</div>
            <div class="big-section-title">
              <h4 class="text-white">Featured Work</h4>
            </div>
          </div>
          <div class="col-12 px-3 p-md-0">
            <div class="filter-content overflow-hidden">
              <ul class="portfolio-grid work-2col hover-option2 gutter-medium">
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
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas</span>
                              <p>Design system for a geospatial imagery application</p>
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
                 <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" data-group="grid-01" class="lightbox-group-gallery-item">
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
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Admin
                                Module</span>
                              <p>Account & user management module for a geospatial insight platform</p>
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
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Atlas
                                UI</span>
                              <p>UI redesign for a geospatial visualization and analytics tool </p>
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
                              <p>Marketplace connecting emerging musicians with home concerts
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
                                class="line-height-normal text-white-2 margin-5px-bottom d-block featured-work-title">Map
                                Tools</span>
                              <p>Ideal state visualization for satellite imagery visualization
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
                              <p>Incident management platform</p>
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


    <section class="wow fadeIn workshop-grid" style="padding: 70px 0;">
        <div class="container-fluid padding-two-lr margin-six-bottom  md-padding-30px-lr wow fadeInUp">

      <div class="row">
        <div class="col col-12 col-xxl-9 col-xl-9 col-lg-11 col-md-12 anchor-links-content">
          <h5>Client Workshop</h5><h6></h6>
        </div>
      </div>
            <div class="row mx-0">
                <ul class="portfolio-grid work-4col hover-option2 gutter-large w-100 gallery-01">
                    <li class="grid-sizer"></li>
                    <li class="grid-item grid-item-double"> <!--grid-item-double-->
                        <div class="captions-image-grid plus-adjust">Group Exercises</div>
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" data-group="grid-01" class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                    <li class="grid-item wow"> <!--grid-item-double-->
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/02.jpg" data-group="grid-01"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/02.jpg" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                    <li class="grid-item wow"> <!--grid-item-double-->
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/03.jpg" data-group="grid-01"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/03.jpg" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                    <li class="grid-item wow"> <!--grid-item-double-->
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/04.jpg" data-group="grid-01"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/04.jpg" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                    <li class="grid-item wow"> <!--grid-item-double-->
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/05.jpg" data-group="grid-01"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/05.jpg" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>

                    
                </ul>
            </div>


        </div>
    </section>





    <section class="wow fadeIn workshop-grid" style="padding: 70px 0;">
        <div class="container-fluid padding-two-lr margin-six-bottom  md-padding-30px-lr wow fadeInUp">


            <div class="row mx-0">
                <ul class="portfolio-grid work-4col hover-option2 gutter-large w-100 gallery-02">
                    <li class="grid-sizer"></li>
                    <li class="grid-item grid-item-double"> <!--grid-item-double-->
                        <div class="captions-image-grid plus-adjust">Group Exercises</div>
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" data-group="grid-02"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                    <li class="grid-item grid-item-double wow"> <!--grid-item-double-->
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/proto-personas-04.png" data-group="grid-02"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/proto-personas-04.png" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                    <li class="grid-item wow grid-item-double"> <!--grid-item-double-->
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/proto-personas-04.png" data-group="grid-02"
                            class="lightbox-group-gallery-item">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="<?= BASE_URL ?>projects/cx-roadmap/assets/proto-personas-04.png" class="project-img-gallery" />
                                </div>
                                <figcaption>
                                    <div class="portfolio-hover-main text-center">
                                        <div class="portfolio-hover-box vertical-align-middle">
                                            <div class="portfolio-hover-content position-relative">
                                                <i class="ti-zoom-in text-white-2 fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </figcaption>
                            </figure>
                        </a>
                    </li>


                 
                </ul>
            </div>


        </div>
    </section>
    <?php include ROOT_PATH . 'includes/pagination-projects.php'; ?>

    <!-- start footer -->
    <?php include ROOT_PATH . 'includes/global-footer.php'; ?>
    
</body>

</html>