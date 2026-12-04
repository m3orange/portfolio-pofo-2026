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



    <section class="wow fadeIn workshop-grid" style="padding: 70px 0;">
        <div class="container-fluid padding-two-lr margin-six-bottom  md-padding-30px-lr wow">


            <div class="row mx-0">
                <ul class="portfolio-grid work-4col hover-option2 gutter-large w-100 gallery-01">
                    <li class="grid-sizer"></li>
                    <li class="grid-item grid-item-double"> <!--grid-item-double-->
                        <a href="projects/c4pr/01.jpg" class="lightbox-group-gallery-item" data-group="c4pr">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/c4pr/01.jpg" class="project-img-gallery" />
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
                        <a href="projects/c4pr/02.jpg" class="lightbox-group-gallery-item" data-group="c4pr">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/c4pr/02.jpg" class="project-img-gallery" />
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
                        <a href="projects/c4pr/03.jpg" class="lightbox-group-gallery-item" data-group="c4pr">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/c4pr/03.jpg" class="project-img-gallery" />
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
                        <a href="projects/c4pr/04.jpg" class="lightbox-group-gallery-item" data-group="c4pr">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/c4pr/04.jpg" class="project-img-gallery" />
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

            <div class="row mx-0">
                <ul class="portfolio-grid work-4col hover-option2 gutter-large w-100 gallery-01">
                    <li class="grid-sizer"></li>
                    <li class="grid-item grid-item-double"> <!--grid-item-double-->
                        <a href="projects/ted/01.jpg" class="lightbox-group-gallery-item" data-group="ted">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/ted/01.jpg" class="project-img-gallery" />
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
                        <a href="projects/ted/02.jpg" class="lightbox-group-gallery-item" data-group="ted">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/ted/02.jpg" class="project-img-gallery" />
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
                        <a href="projects/ted/03.jpg" class="lightbox-group-gallery-item" data-group="ted">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/ted/03.jpg" class="project-img-gallery" />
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
                        <a href="projects/ted/04.jpg" class="lightbox-group-gallery-item" data-group="ted">
                            <figure>
                                <div class="portfolio-img bg-extra-dark-gray">
                                    <img src="projects/ted/04.jpg" class="project-img-gallery" />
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
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/workshop-grid/01.jpg" data-group="another"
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
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/proto-personas-04.png" data-group="another"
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
                        <a href="<?= BASE_URL ?>projects/cx-roadmap/assets/proto-personas-04.png" data-group="another"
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