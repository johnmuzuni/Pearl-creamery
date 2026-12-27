<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pearl Creamery | Pure. Creamy. Delicious.</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/pearl.css" rel="stylesheet">
</head>
<body>
  <div class="trust-bar">
    <div class="container">
      <span><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Made fresh in Kampala</span>
      <span class="trust-divider" aria-hidden="true"></span>
      <span>Delivered chilled to your door</span>
      <a href="tel:+256780457866">Questions? Call <?= CONTACT_PHONE ?></a>
    </div>
  </div>

  <nav class="navbar sticky-top pc-nav">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="#top">
        <span class="brand-mark">P</span>
        <span class="brand-lockup"><span class="brand-name d-block">Pearl Creamery</span><small class="brand-sub">GOODNESS IN EVERY SPOON</small></span>
      </a>
      <div class="nav-actions">
        <a class="nav-link" href="#catalog">Our yoghurt</a>
        <a class="nav-link" href="#how-it-works">How it works</a>
        <button class="btn btn-pearl cart-trigger" data-bs-toggle="offcanvas" data-bs-target="#cartPanel" aria-label="Open cart">
          <i class="bi bi-bag" aria-hidden="true"></i><span class="cart-label">Cart</span><span id="cartCount" class="cart-count">0</span>
        </button>
      </div>
    </div>
  </nav>

  <main>
  <header id="top" class="hero">
    <div class="container">
      <div class="hero-layout">
        <div class="hero-content">
          <p class="eyebrow"><span></span> A LITTLE JOY, MADE FRESH</p>
          <h1>Make room<br>for <em>something</em><br><em>good.</em></h1>
          <p class="hero-copy">Creamy, feel-good yoghurt made fresh in Kampala. Choose your favourite, place your order, and we’ll bring it to your door.</p>
          <div class="hero-actions">
            <a href="#catalog" class="btn btn-pearl btn-lg">Find your flavour <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello Pearl Creamery, I would like to order yoghurt.') ?>" class="whatsapp-link" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> Order on WhatsApp</a>
          </div>
          <div class="hero-note"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> No account needed. Just good yoghurt.</div>
        </div>
        <div class="hero-visual">
          <div class="hero-image-wrap">
            <img class="hero-image" src="assets/img/bowl.jpg" alt="Creamy Pearl yoghurt topped with fresh strawberries and blueberries">
            <div class="image-caption"><span>Simple ingredients.</span><span>So much goodness.</span></div>
          </div>
          <div class="fresh-stamp" aria-label="Freshly made with care">
            <span class="stamp-top">FRESHLY MADE</span>
            <i class="bi bi-heart-fill" aria-hidden="true"></i>
            <span class="stamp-bottom">WITH CARE</span>
          </div>
          <div class="weather-card" id="weatherCard" aria-live="polite">
            <span class="weather-icon"><i class="bi bi-sun" aria-hidden="true"></i></span>
            <span class="weather-details"><span class="weather-place" id="wxPlace">Kampala</span><span id="wxMsg">A little sunshine calls for a cool, creamy treat.</span></span>
            <span class="temp" id="wxTemp" aria-label="Current temperature">--</span>
            </div>
        </div>
      </div>
    </div>
  </header>

  <section class="promise-strip" aria-label="The Pearl Creamery difference">
    <div class="container">
      <div><i class="bi bi-droplet-half" aria-hidden="true"></i><span>Freshly made</span></div>
      <div><i class="bi bi-heart" aria-hidden="true"></i><span>Made with care</span></div>
      <div><i class="bi bi-snow" aria-hidden="true"></i><span>Delivered chilled</span></div>
      <div><i class="bi bi-geo-alt" aria-hidden="true"></i><span>Proudly Kampala</span></div>
    </div>
  </section>

  <section id="catalog" class="catalog-section">
    <div class="container">
      <div class="section-heading">
        <div>
          <p class="eyebrow"><span></span> THE GOOD STUFF</p>
          <h2>Find your happy.</h2>
          <p class="section-copy">A little something for every mood. Made fresh, ready when you are.</p>
        </div>
        <span class="catalog-aside"><i class="bi bi-snow2" aria-hidden="true"></i> Kept cold. Delivered fresh.</span>
      </div>
      <div id="productGrid" class="row g-4"><p class="text-muted">Loading our good stuff&hellip;</p></div>
    </div>
  </section>

  <section id="how-it-works" class="how-section">
    <div class="container">
      <div class="how-intro">
        <p class="eyebrow"><span></span> EASY AS ONE, TWO, THREE</p>
        <h2>Goodness is<br><em>on its way.</em></h2>
        <p>Skip the queues. Your next favourite is only a few taps away.</p>
      </div>
      <div class="steps-grid">
        <article class="step-card"><span class="step-number">01</span><span class="step-icon"><i class="bi bi-hand-index-thumb" aria-hidden="true"></i></span><h3>Pick your favourites</h3><p>Explore the menu and add a little joy to your cart.</p></article>
        <article class="step-card"><span class="step-number">02</span><span class="step-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><h3>Tell us where</h3><p>Checkout as a guest and share your delivery details.</p></article>
        <article class="step-card"><span class="step-number">03</span><span class="step-icon"><i class="bi bi-box2-heart" aria-hidden="true"></i></span><h3>Enjoy the good stuff</h3><p>We’ll bring your yoghurt to you, fresh and chilled.</p></article>
      </div>
    </div>
  </section>
  </main>

  <footer class="pc-footer">
    <div class="container">
      <div class="footer-main">
        <div class="footer-brand">
          <a class="navbar-brand d-inline-flex align-items-center gap-2 m-0" href="#top">
            <span class="brand-mark">P</span>
            <span class="brand-lockup"><span class="brand-name d-block">Pearl Creamery</span><small class="brand-sub">GOODNESS IN EVERY SPOON</small></span>
          </a>
          <p>Fresh yoghurt, made with care in Kampala.</p>
        </div>
        <div class="footer-contact">
          <span class="footer-label">SAY HELLO</span>
          <a href="tel:+256780457866"><?= CONTACT_PHONE ?></a>
          <div class="social-links">
            <a class="social-btn social-wa" href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" rel="noopener" aria-label="Pearl Creamery on WhatsApp"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
            <a class="social-btn social-ig" href="<?= htmlspecialchars(INSTAGRAM_URL, ENT_QUOTES) ?>" target="_blank" rel="noopener" aria-label="Pearl Creamery on Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="footer-links">
          <span class="footer-label">GOOD TO KNOW</span>
          <a href="#catalog">Shop yoghurt</a>
          <a href="admin/login.php"><i class="bi bi-lock" aria-hidden="true"></i> Staff login</a>
        </div>
      </div>
      <div class="footer-bottom"><span>&copy; <?= date('Y') ?> Pearl Creamery</span><span>Natural. Fresh. Real.</span></div>
    </div>
  </footer>

  <a class="wa-float" href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello Pearl Creamery!') ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>

  <!-- Cart -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="cartPanel">
    <div class="offcanvas-header"><h5 class="font-serif fw-bold mb-0">Your cart</h5><button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
    <div class="offcanvas-body d-flex flex-column">
      <div id="cartItems" class="flex-grow-1"></div>
      <div class="border-top pt-3">
        <div class="d-flex justify-content-between fw-bold fs-5 mb-3"><span>Total</span><span id="cartTotal">UGX 0</span></div>
        <button id="checkoutBtn" class="btn btn-pearl w-100 py-2" data-bs-toggle="modal" data-bs-target="#checkoutModal" data-bs-dismiss="offcanvas" disabled>Checkout as guest</button>
      </div>
    </div>
  </div>

  <!-- Guest checkout -->
  <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="coTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title font-serif fw-bold" id="coTitle">Delivery details</h5><button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body">
        <form id="orderForm" novalidate>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="fName">Full name</label><input class="form-control" id="fName" required autocomplete="name"></div>
            <div class="col-md-6"><label class="form-label" for="fPhone">Phone number</label><input class="form-control" id="fPhone" type="tel" placeholder="0780 457866" required autocomplete="tel"></div>
            <div class="col-12"><label class="form-label" for="fEmail">Email <span class="text-muted">(optional)</span></label><input class="form-control" id="fEmail" type="email" autocomplete="email"></div>
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-end mb-1"><label class="form-label mb-0" for="fAddress">Delivery address</label>
                <button type="button" class="btn btn-sm btn-outline-pearl" id="gpsBtn">Use my location</button></div>
              <textarea class="form-control" id="fAddress" rows="2" required placeholder="Street, area, landmark"></textarea>
              <div class="form-text" id="gpsStatus"></div>
            </div>
            <div class="col-12"><label class="form-label" for="fNotes">Delivery notes <span class="text-muted">(optional)</span></label><input class="form-control" id="fNotes" placeholder="Gate colour, floor, who to ask for"></div>
            <div class="col-12">
              <p class="form-label mb-2">Payment</p>
              <div class="btn-group w-100" role="group">
                <input type="radio" class="btn-check" name="pay" id="payCod" value="cod" checked><label class="btn btn-outline-pearl" for="payCod">Cash on delivery</label>
                <input type="radio" class="btn-check" name="pay" id="payMomo" value="mobile_money"><label class="btn btn-outline-pearl" for="payMomo">Mobile Money (MTN / Airtel)</label>
              </div>
              <div class="form-text" id="payHelp">Pay the rider when your yoghurt arrives.</div>
            </div>
          </div>
          <div id="formError" class="alert alert-danger mt-3 d-none" role="alert"></div>
        </form>
        <div id="orderDone" class="text-center py-4 d-none">
          <h4 class="font-serif fw-bold">Order received</h4>
          <p class="mb-1">Your reference is</p>
          <p class="order-code" id="doneCode"></p>
          <p class="text-muted">We will call you on the number you gave to confirm delivery.</p>
          <a class="btn btn-pearl" id="waLink" target="_blank" rel="noopener">Message us on WhatsApp</a>
        </div>
      </div>
      <div class="modal-footer justify-content-between" id="coFooter">
        <span class="fw-bold" id="coTotal">UGX 0</span>
        <button class="btn btn-pearl px-4" id="placeBtn" form="orderForm" type="submit">Place order</button>
      </div>
    </div></div>
  </div>

  <script>window.PC = { whatsapp: "<?= WHATSAPP_NUMBER ?>" };</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
