<?php require_once('config.php') ?>

<?php include ROOT_PATH . 'includes/header.php'; ?>

<body class="about">

    <!-- start header -->
    <?php include ROOT_PATH . 'includes/global-nav.php'; ?>
    <!-- end header -->

 <section id="home-hero-opener" class="p-0 position-relative wow color-around-svg">

        <div class="container h-100 hero-statement">
          <div class="row h-100"> <!-- m-0 p-0-->

<div class="col col-12 col-md-10 d-flex flex-column about-intro-text"> <!--text-left text-md-start justify-content-center -->
<div class="breadcrumb-about-page">Technical Knowledge</div>
<h1>I'm fluent in code.</h1>
<h6>
I trained myself extensively in hands-on front-end programming to understand how my designs would be built, and to make sure that my work was always rooted in reality.
</h6>
</div>


          </div>
        </div>

  </section>

  <style>


.about-intro-text{
    justify-content: center;
}

    h1{ }


    .about-intro-text h1, .about-intro-text h6{
color: white !important;
font-weight: 500 !important;
    font-family: var(--alt-text-2) !important;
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

/* .about .hero-statement .col{
    border: 1px solid rgba(255,255,255,0.2);
} */

.about #home-hero-opener{
    background-repeat: no-repeat !important;
}
.breadcrumb-about-page{
    font-size: 14px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.7);
    padding: 0px;
    margin: 0 0 20px 0;
}

/*

.row-for-hero-statement{border: 1px solid yellow;}
#home-hero-opener .container{border: 1px solid green;}

*/

  </style>

 <section id="unicorn" class="wow fadeIn section-with-border-top">
  <div class="container">
   <div class="row">


    <div class="col col-12 col-lg-4 section-divider-numbered-02" style="flex-direction: column; justify-content: space-between!important;">
        <div class="row" style="flex-direction: column;">
            <div class="big-number">01</div>
            <img src="<?= BASE_URL ?>about/brad-frost-tweet-03.png" style="max-width: 75%; margin-top: 30px;">
        </div>
            
    </div>

    <div class="col col-12 col-lg-8">
     <div class="home-strong-areas-tabs tab-content">

<div class="col col-12 p-0 wow fadeIn" data-wow-delay="0s">
    <div class="unicorn-intro">
    Just like an architect needs to understand engineering principles in load bearing or material mechanics, I needed to understand how my work would be implemented. 
    </div>



        <p style="margin-bottom: 15px; font-size: 20px;">I set out to learn how to code and, as a result, my skillset's range is wider than the average designer (I'm often called a 🦄). I've gained a more comprehensive insight into what goes on in the development process, and more importantly, I'm able to have deeper conversations with engineers without getting lost in [code] translation.</p>
        <p style="margin-bottom: 15px; font-size: 20px;">Whether it's about asking the right questions about constraints, or negotiating tradeoffs that work well for everyone, I'm often able to get better outcomes in what I'm trying to achieve.</p>




    <div class="full-stack-lifecycle-diagram">
        <img src="<?= BASE_URL ?>about/fs-designer-lifecycle-rev.png">
    </div>
    <div class="i-built-this-website">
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
                        <!-- <h6>Add Statemment - Nam metus dolor, facilisis nec commodo vitae, dignissim placerat sapien. Aliquam ac bibendum turpis. Donec vel pharetra tellus, facilisis egestas dolor. Fusce bibendum felis ut tempor blandit. Sed sagittis venenatis dui id semper. Suspendisse nec blandit lorem. Nam a lacus pretium, lacinia nunc non, dignissim ligula.</h6> -->
                    </div>

                    <!-- <img src="<?= BASE_URL ?>about/uxe-venn-diagram.png"> -->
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
                        <h4 class="text-white">Engineering Explorations</h4></div>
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