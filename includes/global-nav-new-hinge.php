  <!-- Hinge navigation items --- Begin --->
    <nav class="hinge__menu" id="hinge-menu" aria-label="Main">
      <div class="hinge__col">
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
            <a class="hinge__rise" style="--i:1" href="<?= BASE_URL ?>about.php">
              <span class="hinge__link">
                <span class="hinge__num" aria-hidden="true"><span>02</span><span>→</span></span>
                <span class="hinge__label">Design&lt;&gt;Code</span>
              </span>
            </a>
          </li>
          <li class="hinge__mask">
            <a class="hinge__rise" style="--i:2" href="<?= BASE_URL ?>resume.php">
              <span class="hinge__link">
                <span class="hinge__num" aria-hidden="true"><span>03</span><span>→</span></span>
                <span class="hinge__label">Résumé</span>
              </span>
            </a>
          </li>
          <!-- 04: Featured Work, opens a sublist of projects -->
          <li class="hinge__mask hinge__has-sub">
            <button class="hinge__rise hinge__sub-toggle" style="--i:3" type="button" aria-expanded="false" aria-controls="hinge-work">
              <span class="hinge__link"><span class="hinge__num" aria-hidden="true"><span>04</span><span>→</span></span><span class="hinge__label">Featured Work</span><span class="hinge__chev" aria-hidden="true">+</span></span>
            </button>
            <div class="hinge__sub" id="hinge-work">
              <div class="hinge__sub-inner">
                <ul class="hinge__sublinks">
                  <li><a class="hinge__sublink" href="<?= BASE_URL ?>projects/atlas-ui/index.php" data-preview="<?= BASE_URL ?>projects/home-projects/home-citybox-ui.png"><img class="hinge__subthumb" src="<?= BASE_URL ?>projects/home-projects/home-citybox-ui.png" alt=""><span>Atlas UI</span></a></li>
                  <li><a class="hinge__sublink" href="<?= BASE_URL ?>projects/atlas-design-system/index.php" data-preview="<?= BASE_URL ?>projects/home-projects/home-atlas.png"><img class="hinge__subthumb" src="<?= BASE_URL ?>projects/home-projects/home-atlas.png" alt=""><span>Atlas Design System</span></a></li>
                  <li><a class="hinge__sublink" href="<?= BASE_URL ?>projects/admin/index.php" data-preview="<?= BASE_URL ?>projects/home-projects/home-admin.png"><img class="hinge__subthumb" src="<?= BASE_URL ?>projects/home-projects/home-admin.png" alt=""><span>Admin Platform</span></a></li>
                  <li><a class="hinge__sublink" href="<?= BASE_URL ?>projects/musicasa/index.php" data-preview="<?= BASE_URL ?>projects/home-projects/home-musicasa.png"><img class="hinge__subthumb" src="<?= BASE_URL ?>projects/home-projects/home-musicasa.png" alt=""><span>Musicasa</span></a></li>
                  <li><a class="hinge__sublink" href="<?= BASE_URL ?>projects/map-tools/index.php" data-preview="<?= BASE_URL ?>projects/home-projects/home-map-tools.png"><img class="hinge__subthumb" src="<?= BASE_URL ?>projects/home-projects/home-map-tools.png" alt=""><span>Map Tools</span></a></li>
                  <li><a class="hinge__sublink" href="<?= BASE_URL ?>projects/idd/index.php" data-preview="<?= BASE_URL ?>projects/home-projects/home-idd.png"><img class="hinge__subthumb" src="<?= BASE_URL ?>projects/home-projects/home-idd.png" alt=""><span>IDD</span></a></li>
                </ul>
              </div>
            </div>
          </li>
        </ol>
      <!-- Desktop hover preview: one image, follows the cursor -->
      <figure class="hinge__preview" aria-hidden="true"><img alt=""></figure>
      </div><!--hinge__col-->
      <div class="hinge__side">
        <div class="hinge__mask">
          <div class="hinge__rise" style="--i:2">
            <div class="hinge__eyebrow">Connect</div>
            <a class="hinge__email" href="mailto:michellemunoz.design@gmail.com">michellemunoz.design@gmail.com</a>
          </div>
        </div>
        <!-- <div class="hinge__mask">
          <div class="hinge__rise" style="--i:3">
            <div class="hinge__eyebrow">Language</div>
            <span class="hinge__lang" role="group" aria-label="Language">
              <span class="hinge__lang-pill" aria-hidden="true"></span>
              <button type="button" aria-pressed="true">EN</button>
              <button type="button" aria-pressed="false">ES</button>
              <button type="button" aria-pressed="false">DE</button>
            </span>
          </div>
        </div> -->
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
      </div><!--hinge__side-->
    </nav>
    
 
    <!-- Top bar stays on top of everything -->
    <header class="hinge__bar">
      <a class="hinge__logo" href="<?= BASE_URL ?>index.php">
        <!-- <img src="<?= BASE_URL ?>images/mmunoz-logo/mmunoz-logo-horizontal-white.svg" data-rjs="<?= BASE_URL ?>images/munoz-logo-horizontal-white-06.svg" alt="Michelle Muñoz"> -->

        <img src="<?= BASE_URL ?>images/mmunoz-logo/munoz-logo-symbol-white.svg" data-rjs="<?= BASE_URL ?>images/mmunoz-logo/munoz-logo-symbol-only.svg" alt="Michelle Muñoz">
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

    <!-- This is the button to show/hide work pages -->
    <button class="hinge__catch" type="button" aria-label="Close menu" tabindex="-1"></button>
    </header>
  <!-- Hinge navigation items --- Begin --->