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

<div id="pagetop"></div>