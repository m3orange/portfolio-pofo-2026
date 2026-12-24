<?php require_once('config.php') ?>

<?php include ROOT_PATH . 'includes/header.php'; ?>

<body class="about">

<!-- To be updated ---- Begin--->
  <div class="hinge" id="hinge">
    <?php include ROOT_PATH . 'includes/global-nav-new-hinge.php'; ?>



        <!-- Each page's hero section---- Begin ---->
        <main class="hinge__page">
            <section id="home-hero-opener" class="p-0 position-relative wow color-around-svg bg-static-gradients-01">
                <div class="container h-100 hero-statement">
                    <div class="row h-100"> <!-- m-0 p-0-->
                    <div class="col col-12 col-md-10 d-flex flex-column about-intro-text"> 
                        <div class="hero-statement">
                            <div class="breadcrumb-secondary-pages">Technical Knowledge</div>
                            <h1>I'm fluent in code.</h1>
                        </div>
                    </div>
                    </div>
                </div>
            </section>
        </main>
        <!-- Each page's hero section---- End ---->

        

  </div>
<!-- To be updated ----End--->

  <div id="pagetop"></div>


 <section id="unicorn" class="wow fadeIn section-with-border-top" style="border: 0px;">
  <div class="container">
   <div class="row" style="height: 100%;">


    <div class="col col-12 col-lg-4 section-divider-numbered-02" style="flex-direction: column; justify-content: space-between!important; flex-direction: column;">
        <div class="row" style="flex-direction: column;  height: 100%; ">
            <div class="big-number">01</div>
            <img src="<?= BASE_URL ?>about/brad-frost-tweet-03.png" style="max-width: 75%; margin-top: 30px;">
        </div>
            
    </div>

    <div class="col col-12 col-lg-8">
     <div class="home-strong-areas-tabs tab-content">

<div class="col col-12 p-0 wow fadeIn" data-wow-delay="0s">
    <div class="unicorn-intro">
    Just like an architect needs to understand engineering principles in load bearing or material mechanics, I needed to understand how my work would be implemented to make sure that my work was always rooted in reality.
    </div>

        <p style="margin-bottom: 15px; font-size: 20px;">
        I trained myself extensively in hands-on front-end programming and, as a result, my skillset's range is wider than the average designer (I'm often called a 🦄). I've gained a more comprehensive insight into what goes on in the development process, and more importantly, I'm able to have deeper conversations with engineers without getting lost in [code] translation.</p>


<style>
    .full-stack-lifecycle-diagram .portfolio-grid.work-1col li{
        background-color: rgba(0,0,0,0.8)!important;
    }
        .full-stack-lifecycle-diagram .portfolio-grid.work-1col li,
        .full-stack-lifecycle-diagram .portfolio-grid.work-1col ul,
        .full-stack-lifecycle-diagram .portfolio-grid.gutter-large{
        padding: 0px!important;
        margin: 0px!important;
    }





.about .video-background-container {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    display: flex;
    /* align-items: flex-end; */
    /* justify-content: center; */
}

.about .hero-statement .row{
    display: flex !important;
    flex-direction: row !important;
    padding: 80px 0 0 0;
}


.about #home-hero-opener{
    background-repeat: no-repeat !important;
}


  </style>


    <div class="full-stack-lifecycle-diagram">
    <ul class="portfolio-grid work-1col hover-option2 gutter-large w-100" style="position: relative; height: 757.984px;">
        <li class="grid-sizer" style="position: absolute; left: 0%; top: 0px;"></li>
        <li class="grid-item grid-item-double" style="position: absolute; left: 0%; top: 0px;"> 
            <a href="<?= BASE_URL ?>images/endtoend-lifecycle-white.png" data-group="two-columns-zoom-animation" class="lightbox-group-gallery-item">
            <figure> 
                <div class="portfolio-img" style="background-color: ;">
                <img src="<?= BASE_URL ?>images/endtoend-lifecycle-white.png" >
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
    <div class="col col-12 col-lg-9 col-md-12 i-built-this-website">
        <p>I built this website myself. I built it over a template and using this stack: PHP, CSS, Javascript, Bootstrap, SQL with PHPMyAdmin & Strapi</p>
    </div>
</div>


     </div>
    
    </div>
   
    </div><!--row-->
  </div>
 </section>


  <section id="toolset" class="wow fadeIn section-with-border-top">
    <div class="container">
        <div class="row">
            <div class="col col-12 col-lg-3 section-divider-numbered-02 p-0" style="flex-direction: column; justify-content: space-between;">
                <div class="row p-0" style="flex-direction: column; column-gap: 20px; margin-left: 0px; margin-right: 0px;">
                    <div class="big-number">02</div>
                    <div class="big-section-title">
                        <h4>My Toolkit</h4>
                    </div>
                </div>
            </div>

        <div class="col col-12 col-lg-9" style="display: flex;">
            <?php include ROOT_PATH . 'about/knowledge-skills-column.php'; ?>
        </div>

        </div>
    </div>
 </section>

 <div class="ux-eng-bg-color">

  <section id="ux-eng" class="wow fadeIn section-with-border-top">
    <div class="container">
        <div class="row">
            <div class="col col-12 section-divider-numbered-02 p-0" style="flex-direction: column; justify-content: space-between;">
                <div class="row" style="flex-direction: column; column-gap: 20px; margin-left: 0px; margin-right: 0px;">
                    <div class="big-number text-white">03</div>
                    <div class="big-section-title text-white">
                        <h4 class="text-white" style="margin-bottom: 10px;">Engineering Explorations</h4>
                        <h6 class="text-white">Self-initiated projects to understand code at a granular level</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
 </section>


    <?php include ROOT_PATH . 'about/inc-engineering-projects.php'; ?>
</div>

    <!-- start footer -->
    <?php include ROOT_PATH . 'includes/global-footer.php'; ?>

</body>

</html>