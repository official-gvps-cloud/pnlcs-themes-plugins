<style>
    /* =========================================================================
       GVPS THEME 2.0.0 · public site
       Lagom-style public sections in the design-spec palette (navy #17243A,
       accent blue #2878E5, page #F4F7FB). Same class names as the core
       stylesheet: every section keeps working. Colours tied to theme.json
       tokens still read --theme-*, so admin palette edits apply here too.
       ========================================================================= */

    /* ===== RESET & BASE ===== */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
        font-family: var(--theme-font-family, 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Noto Sans', Helvetica, Arial, sans-serif);
        color: var(--theme-text-color, #17243A);
        background: var(--theme-body-bg, #F4F7FB);
        line-height: 1.5; font-size: 16px;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    a { text-decoration: none; color: inherit; transition: color .12s; }
    ul { list-style: none; }
    img { max-width: 100%; }
    ::selection { background: rgba(40,120,229,.25); }
    .container { max-width: var(--theme-container-max-width, 1216px); margin: 0 auto; padding: 0 24px; }

    .section-title { font-size: 34px; font-weight: 700; text-align: center; margin-bottom: 10px; letter-spacing: -0.02em; line-height: 1.2; }
    .section-subtitle { text-align: center; color: var(--theme-muted-color, #66758A); font-size: 15.5px; margin-bottom: 40px; max-width: 620px; margin-left: auto; margin-right: auto; line-height: 1.6; }

    /* ===== BUTTONS (shadcn) ===== */
    .btn-primary {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        height: 40px; padding: 0 16px;
        background: var(--theme-primary, #17243A); color: #fff;
        border-radius: var(--theme-radius-sm, 6px); font-weight: 600; font-size: 14px;
        border: 1px solid rgba(23,36,58,.15); cursor: pointer;
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
        transition: background .12s, box-shadow .12s, border-color .12s;
    }
    .btn-primary:hover { background: #32383f; box-shadow: 0 3px 6px rgba(23,36,58,.15); }
    .btn-primary:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(40,120,229,.3); }

    .btn-accent {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        height: 40px; padding: 0 16px;
        background: #2878E5; color: #fff;
        border-radius: var(--theme-radius-sm, 6px); font-weight: 600; font-size: 14px;
        border: 1px solid rgba(23,36,58,.15); cursor: pointer;
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
        transition: background .12s, box-shadow .12s;
    }
    .btn-accent:hover { background: #1B5FBD; box-shadow: 0 3px 6px rgba(23,36,58,.15); }
    .btn-accent:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(40,120,229,.35); }

    .btn-outline {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        height: 40px; padding: 0 16px;
        background: transparent; color: #FFFFFF;
        border: 1px solid rgba(240,246,252,.25); border-radius: var(--theme-radius-sm, 6px);
        font-weight: 600; font-size: 14px; cursor: pointer; transition: all .12s;
    }
    .btn-outline:hover { background: rgba(240,246,252,.08); border-color: rgba(240,246,252,.4); }

    /* ===== TOP BAR ===== */
    .top-bar {
        background: #0D1521; color: #A5B2C5;
        padding: 7px 0; font-size: 12.5px;
        border-bottom: 1px solid rgba(240,246,252,.1);
        position: relative; z-index: 151;
    }
    .top-bar__inner { display: flex; align-items: center; justify-content: space-between; }
    .top-bar__left, .top-bar__right { display: flex; align-items: center; gap: 18px; }
    .top-bar__item { display: flex; align-items: center; gap: 6px; transition: color .12s; cursor: pointer; }
    .top-bar__item:hover { color: #FFFFFF; }
    .top-bar__item i { font-size: 13px; }
    .top-bar__divider { width: 1px; height: 13px; background: rgba(240,246,252,.15); }
    .top-bar__language { position: relative; }
    .top-bar__language-toggle { list-style: none; }
    .top-bar__language-toggle::-webkit-details-marker { display: none; }
    .top-bar__language-menu {
        position: absolute; right: 0; top: 100%; z-index: 50; min-width: 150px; padding: 6px;
        color: #17243A; background: #fff;
        border: 1px solid #E1E8F0; border-radius: 6px;
        box-shadow: 0 8px 24px rgba(23,36,58,.2);
    }
    .top-bar__language-option { display: block; padding: 6px 9px; white-space: nowrap; border-radius: 4px; }
    .top-bar__language-option:hover, .top-bar__language-option--active { color: #2878E5; background: #F4F7FB; }
    .top-bar__language-option--active { font-weight: 600; }

    /* ===== MAIN NAVIGATION ===== */
    .main-nav {
        background: var(--theme-nav-bg, #17243A); padding: 0;
        position: sticky; top: 0; z-index: 150;
        border-bottom: 1px solid rgba(240,246,252,.1);
        transition: box-shadow .2s;
    }
    .main-nav.scrolled { box-shadow: 0 8px 24px rgba(13,21,33,.4); }
    .main-nav__inner { display: flex; align-items: center; justify-content: space-between; height: 64px; }
    .main-nav__brand { font-size: 19px; font-weight: 800; letter-spacing: -0.03em; color: #FFFFFF; display: flex; align-items: center; gap: 6px; }
    .main-nav__brand img { height: 34px; }
    .main-nav__brand-dot { width: 7px; height: 7px; border-radius: 50%; background: #2FA866; box-shadow: 0 0 0 3px rgba(63,185,80,.2); display: inline-block; }
    .main-nav__menu { display: flex; align-items: center; gap: 2px; }
    .main-nav__item { position: relative; }
    .main-nav__link {
        display: flex; align-items: center; gap: 4px; padding: 8px 10px; margin: 0 1px;
        color: #A5B2C5; font-size: 13.5px; font-weight: 500;
        border-radius: 6px; transition: color .12s, background .12s; cursor: pointer; white-space: nowrap;
    }
    .main-nav__link:hover, .main-nav__item:hover > .main-nav__link { color: #FFFFFF; background: rgba(240,246,252,.08); }
    .main-nav__link i.ri-arrow-down-s-line { font-size: 12px; opacity: .7; }
    .main-nav__dropdown {
        position: absolute; top: 100%; left: 0; min-width: 230px;
        background: var(--theme-card-bg, #fff); border: 1px solid var(--theme-border-color, #E1E8F0);
        border-radius: 8px; box-shadow: 0 8px 24px rgba(23,36,58,.2); padding: 6px;
        opacity: 0; visibility: hidden; transform: translateY(6px);
        transition: opacity .15s, transform .15s, visibility .15s; z-index: 160;
    }
    .main-nav__item:hover > .main-nav__dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .main-nav__dropdown-link {
        display: flex; align-items: center; gap: 9px; padding: 8px 10px;
        border-radius: 6px; font-size: 13.5px; font-weight: 500;
        color: var(--theme-text-color, #17243A); transition: background .12s, color .12s;
    }
    .main-nav__dropdown-link:hover { background: var(--theme-body-bg, #F4F7FB); color: #2878E5; }
    .main-nav__dropdown-link i { font-size: 16px; color: var(--theme-muted-color, #66758A); width: 20px; text-align: center; }
    .main-nav__dropdown-link:hover i { color: #2878E5; }
    .main-nav__dropdown-badge { font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px; background: #2878E5; color: #fff; margin-left: auto; }
    .main-nav__dropdown-badge--soon { background: var(--theme-muted-color, #A5B2C5); }

    /* Mega menu */
    .main-nav__mega {
        position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(6px);
        min-width: 480px; background: var(--theme-card-bg, #fff);
        border: 1px solid var(--theme-border-color, #E1E8F0); border-radius: 8px;
        box-shadow: 0 8px 24px rgba(23,36,58,.25); padding: 16px;
        opacity: 0; visibility: hidden; transition: opacity .15s, transform .15s, visibility .15s; z-index: 160;
    }
    .main-nav__item:hover > .main-nav__mega { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
    .main-nav__mega-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; }
    .main-nav__mega-col-title { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--theme-muted-color, #66758A); padding: 6px 10px; margin-bottom: 2px; }
    .main-nav__mega-promo {
        grid-column: 1 / -1; margin-top: 12px; padding: 12px 16px;
        background: #101722; border: 1px solid #2A384C;
        border-radius: 8px; color: #FFFFFF; display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .main-nav__mega-promo-text { font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 8px; }
    .main-nav__mega-promo-text i { color: #3FBF7F; }
    .main-nav__mega-promo-btn { padding: 5px 12px; background: #2878E5; color: #fff; border-radius: 6px; font-weight: 600; font-size: 12.5px; white-space: nowrap; }
    .main-nav__mega-promo-btn:hover { background: #1B5FBD; }

    .main-nav__right { display: flex; align-items: center; gap: 10px; }
    .main-nav__cart { position: relative; color: #A5B2C5; font-size: 18px; padding: 6px; border-radius: 6px; transition: color .12s, background .12s; }
    .main-nav__cart:hover { color: #FFFFFF; background: rgba(240,246,252,.08); }
    .main-nav__login {
        padding: 5px 14px; border: 1px solid rgba(240,246,252,.2); color: #FFFFFF;
        border-radius: 6px; font-weight: 500; font-size: 13px; transition: all .12s;
    }
    .main-nav__login:hover { border-color: rgba(240,246,252,.4); background: rgba(240,246,252,.08); }
    .main-nav__hamburger { display: none; background: none; border: none; color: #FFFFFF; font-size: 22px; cursor: pointer; padding: 6px; }
    .main-nav__mobile-menu { display: none; }

    /* ===== HERO ===== */
    .hero {
        position: relative; overflow: hidden; padding: 88px 0 72px;
        background:
            radial-gradient(900px 420px at 78% -10%, rgba(40,120,229,.22), transparent 60%),
            radial-gradient(700px 380px at 12% 110%, rgba(22,132,91,.16), transparent 60%),
            linear-gradient(135deg, var(--theme-hero-bg-start, #101722) 0%, var(--theme-hero-bg-mid, #182334) 50%, var(--theme-hero-bg-end, #101722) 100%);
        color: #FFFFFF;
        border-bottom: 1px solid rgba(240,246,252,.08);
    }
    .hero::before {
        content: ''; position: absolute; inset: 0;
        background-image: linear-gradient(rgba(240,246,252,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(240,246,252,.045) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 30%, #000 30%, transparent 75%);
        mask-image: radial-gradient(ellipse 80% 70% at 50% 30%, #000 30%, transparent 75%);
        pointer-events: none;
    }
    .hero__orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: .25; pointer-events: none; }
    .hero__orb--1 { width: 400px; height: 400px; background: #2878E5; top: -100px; right: -100px; animation: orbFloat1 8s ease-in-out infinite; }
    .hero__orb--2 { width: 300px; height: 300px; background: #2ea043; bottom: -50px; left: -50px; animation: orbFloat2 10s ease-in-out infinite; }
    .hero__orb--3 { width: 200px; height: 200px; background: #6D5CE8; top: 50%; left: 50%; opacity: .15; animation: orbFloat3 12s ease-in-out infinite; }
    @keyframes orbFloat1 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-30px, 30px); } }
    @keyframes orbFloat2 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(20px, -40px); } }
    @keyframes orbFloat3 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-40px, 20px); } }

    .hero__inner { display: grid; grid-template-columns: 1.05fr .95fr; gap: 64px; align-items: center; position: relative; z-index: 2; }
    .hero__badge {
        display: inline-flex; align-items: center; gap: 7px; padding: 5px 14px;
        background: rgba(240,246,252,.06); border: 1px solid rgba(240,246,252,.14);
        border-radius: 999px; color: #c9d1d9;
        font-size: 12.5px; font-weight: 600; margin-bottom: 20px;
    }
    .hero__badge i { font-size: 13px; color: #3FBF7F; }
    .hero__title { font-size: 54px; font-weight: 800; color: #FFFFFF; line-height: 1.05; margin-bottom: 10px; letter-spacing: -0.035em; }
    .hero__title span {
        background: linear-gradient(100deg, #78AEFF 0%, #3FBF7F 100%);
        -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .hero__title-sub { font-size: 24px; font-weight: 600; color: #A5B2C5; margin-bottom: 16px; letter-spacing: -0.02em; }
    .hero__desc { font-size: 16.5px; color: #A5B2C5; line-height: 1.65; margin-bottom: 28px; max-width: 520px; }
    .hero__stats { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 30px; }
    .hero__stat {
        display: flex; align-items: center; gap: 7px; padding: 8px 14px;
        background: rgba(240,246,252,.04); border: 1px solid rgba(240,246,252,.14);
        border-radius: 6px; color: #c9d1d9; font-size: 13px; font-weight: 500;
    }
    .hero__stat i { color: #3FBF7F; font-size: 15px; }

    .hero__visual { position: relative; display: flex; align-items: center; justify-content: center; min-height: 380px; }
    .hero__visual-box {
        width: 320px; height: 320px; border-radius: 12px; position: relative;
        background: rgba(240,246,252,.03);
        border: 1px solid rgba(240,246,252,.14);
        box-shadow: 0 24px 64px rgba(13,21,33,.6);
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;
    }
    .hero__visual-icon { font-size: 56px; color: #3FBF7F; }
    .hero__visual-label { color: #A5B2C5; font-size: 13px; font-weight: 500; }
    .hero__visual-bars { display: flex; gap: 6px; align-items: flex-end; height: 60px; }
    .hero__visual-bar { width: 14px; border-radius: 3px 3px 0 0; background: #2878E5; animation: barGrow 2s ease-in-out infinite; }
    .hero__visual-bar:nth-child(1) { height: 30px; animation-delay: 0s; }
    .hero__visual-bar:nth-child(2) { height: 45px; animation-delay: .2s; background: #6D5CE8; }
    .hero__visual-bar:nth-child(3) { height: 60px; animation-delay: .4s; background: #2ea043; }
    .hero__visual-bar:nth-child(4) { height: 38px; animation-delay: .6s; }
    .hero__visual-bar:nth-child(5) { height: 52px; animation-delay: .8s; background: #6D5CE8; }
    @keyframes barGrow { 0%, 100% { opacity: .55; } 50% { opacity: 1; } }
    @keyframes float-hero { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-16px); } }
    .hero__callout {
        position: absolute; padding: 8px 14px; background: #182334;
        border: 1px solid #2A384C;
        border-radius: 8px; box-shadow: 0 8px 24px rgba(13,21,33,.5);
        font-size: 12.5px; font-weight: 600; color: #E8EEF7;
        display: flex; align-items: center; gap: 7px; white-space: nowrap;
    }
    .hero__callout i { font-size: 16px; }
    .hero__callout--1 { top: 20px; right: -20px; }
    .hero__callout--1 i { color: #3FBF7F; }
    .hero__callout--2 { bottom: 30px; left: -30px; }
    .hero__callout--2 i { color: #A5C6FF; }

    /* ===== DOMAIN SEARCH ===== */
    .domain-search { padding: 56px 0 40px; background: var(--theme-body-bg, #F4F7FB); }
    .domain-search__bar {
        display: flex; max-width: 680px; margin: 0 auto 32px;
        background: var(--theme-card-bg, #fff); border-radius: 8px;
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
        overflow: hidden;
        border: 1px solid var(--theme-border-color, #E1E8F0);
        transition: border-color .12s, box-shadow .12s;
    }
    .domain-search__bar:focus-within { border-color: #2878E5; box-shadow: 0 0 0 3px rgba(40,120,229,.3); }
    .domain-search__icon { display: flex; align-items: center; padding: 0 14px; color: var(--theme-muted-color, #66758A); font-size: 18px; }
    .domain-search__input {
        flex: 1; border: none; outline: none; padding: 15px 0; font-size: 15px;
        font-family: inherit; background: transparent; color: var(--theme-text-color, #17243A);
        min-width: 0;
    }
    .domain-search__input::placeholder { color: var(--theme-muted-color, #66758A); }
    .domain-search__btn {
        padding: 0 26px; background: #2878E5; color: #fff;
        border: none; font-size: 14px; font-weight: 600; cursor: pointer;
        transition: background .12s; font-family: inherit;
    }
    .domain-search__btn:hover { background: #1B5FBD; }
    .domain-search__extensions {
        display: flex; gap: 12px; overflow-x: auto; padding-bottom: 8px;
        scrollbar-width: thin; scrollbar-color: var(--theme-border-color, #E1E8F0) transparent;
    }
    .domain-search__ext {
        flex: 0 0 auto; padding: 14px 20px; background: var(--theme-card-bg, #fff);
        border-radius: 8px; border: 1px solid var(--theme-border-color, #E1E8F0);
        text-align: center; min-width: 116px; transition: border-color .12s, box-shadow .12s; cursor: pointer;
    }
    .domain-search__ext:hover { box-shadow: 0 8px 24px rgba(23,36,58,.2); border-color: #2878E5; }
    .domain-search__ext-name { font-size: 18px; font-weight: 700; color: var(--theme-text-color, #17243A); margin-bottom: 2px; }
    .domain-search__ext-price { font-size: 13px; color: var(--theme-muted-color, #66758A); font-weight: 500; margin-bottom: 6px; }
    .domain-search__ext-link { font-size: 12px; font-weight: 600; color: #2878E5; }

    /* ===== PROMO CARDS ===== */
    .promo-cards { padding: 40px 0 56px; }
    .promo-cards__grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .promo-card {
        padding: 24px 20px; border-radius: 8px; color: #fff; position: relative; overflow: hidden;
        transition: transform .15s, box-shadow .15s; cursor: pointer;
        border: 1px solid rgba(23,36,58,.15);
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
    }
    .promo-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(23,36,58,.3); }
    .promo-card::after {
        content: ''; position: absolute; top: -30px; right: -30px;
        width: 100px; height: 100px; border-radius: 50%;
        background: rgba(255,255,255,.08);
    }
    .promo-card--1 { background: #2878E5; }
    .promo-card--2 { background: #16845B; }
    .promo-card--3 { background: #6D5CE8; }
    .promo-card--4 { background: #17243A; }
    .promo-card__title { font-size: 16px; font-weight: 700; margin-bottom: 2px; letter-spacing: -0.01em; }
    .promo-card__subtitle { font-size: 12.5px; opacity: .8; margin-bottom: 14px; }
    .promo-card__prices { display: flex; align-items: baseline; gap: 8px; margin-bottom: 14px; }
    .promo-card__old { font-size: 13px; text-decoration: line-through; opacity: .6; }
    .promo-card__new { font-size: 26px; font-weight: 800; letter-spacing: -0.03em; }
    .promo-card__new small { font-size: 13px; font-weight: 500; }
    .promo-card__cta { padding: 6px 14px; background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.25); border-radius: 6px; font-size: 12.5px; font-weight: 600; display: inline-block; transition: background .12s; }
    .promo-card__cta:hover { background: rgba(255,255,255,.28); }

    /* ===== HOSTING PLANS ===== */
    .hosting-plans { padding: 72px 0; background: var(--theme-body-bg, #F4F7FB); }
    .hosting-plans__grid { display: grid; grid-template-columns: 280px 1fr 1fr 1fr; gap: 16px; align-items: stretch; }
    .hosting-plans__promo {
        background:
            radial-gradient(400px 200px at 100% 0%, rgba(40,120,229,.25), transparent 65%),
            #101722;
        border: 1px solid #2A384C;
        border-radius: 8px; padding: 28px 22px; color: #FFFFFF;
        display: flex; flex-direction: column; justify-content: center;
    }
    .hosting-plans__promo-icon { font-size: 40px; margin-bottom: 14px; color: #3FBF7F; }
    .hosting-plans__promo h3 { font-size: 20px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; letter-spacing: -0.02em; }
    .hosting-plans__promo p { font-size: 13.5px; color: #A5B2C5; margin-bottom: 20px; line-height: 1.6; }
    .hosting-plans__promo-btn {
        padding: 8px 16px; background: #2878E5; color: #fff;
        border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-block;
        align-self: flex-start; transition: background .12s;
    }
    .hosting-plans__promo-btn:hover { background: #1B5FBD; }

    .plan-card {
        background: var(--theme-card-bg, #fff); border-radius: 8px;
        border: 1px solid var(--theme-border-color, #E1E8F0);
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
        padding: 26px 22px; position: relative;
        transition: box-shadow .15s, border-color .15s, transform .15s;
        display: flex; flex-direction: column;
    }
    .plan-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(23,36,58,.2); }
    .plan-card--popular { border-color: #2878E5; box-shadow: 0 0 0 1px #2878E5, 0 3px 6px rgba(23,36,58,.15); }
    .plan-card__badge {
        position: absolute; top: -1px; right: 20px; padding: 3px 10px;
        background: #2878E5; color: #fff; font-size: 10.5px; font-weight: 700;
        border-radius: 0 0 6px 6px; text-transform: uppercase; letter-spacing: .04em;
    }
    .plan-card__icon { font-size: 26px; color: #2878E5; margin-bottom: 10px; }
    .plan-card__name { font-size: 17px; font-weight: 700; margin-bottom: 2px; color: var(--theme-text-color, #17243A); letter-spacing: -0.01em; }
    .plan-card__subtitle { font-size: 12.5px; color: var(--theme-muted-color, #66758A); margin-bottom: 18px; }
    .plan-card__pricing { margin-bottom: 18px; }
    .plan-card__old-price { font-size: 13px; color: var(--theme-muted-color, #66758A); text-decoration: line-through; }
    .plan-card__price { font-size: 34px; font-weight: 800; color: var(--theme-text-color, #17243A); line-height: 1; letter-spacing: -0.03em; }
    .plan-card__price small { font-size: 13px; font-weight: 500; color: var(--theme-muted-color, #66758A); }
    .plan-card__discount {
        display: inline-block; padding: 2px 8px; background: #E3F3EC;
        color: #16845B; border-radius: 999px; font-size: 11.5px; font-weight: 600; margin-top: 8px;
    }
    .plan-card__features { flex: 1; margin-bottom: 20px; }
    .plan-card__feature {
        display: flex; align-items: center; gap: 8px; padding: 8px 0;
        border-bottom: 1px solid var(--theme-border-color, #E1E8F0);
        font-size: 13px; color: var(--theme-text-color, #17243A);
    }
    .plan-card__feature:last-child { border-bottom: none; }
    .plan-card__feature i { color: #16845B; font-size: 14px; width: 18px; text-align: center; }
    .plan-card__feature span { font-weight: 500; color: var(--theme-text-color, #17243A); }
    .plan-card__cp { display: flex; align-items: center; gap: 6px; margin-bottom: 16px; font-size: 12.5px; color: var(--theme-muted-color, #66758A); font-weight: 500; }
    .plan-card__cp i { font-size: 15px; color: #2878E5; }
    .plan-card__btn {
        width: 100%; height: 38px; display: inline-flex; align-items: center; justify-content: center;
        text-align: center; border-radius: 6px;
        font-weight: 600; font-size: 13.5px; cursor: pointer; transition: background .12s, border-color .12s, color .12s; border: 1px solid transparent; font-family: inherit;
    }
    .plan-card__btn--primary { background: #2878E5; color: #fff; }
    .plan-card__btn--primary:hover { background: #1B5FBD; }
    .plan-card__btn--outline { background: transparent; color: var(--theme-text-color, #17243A); border-color: var(--theme-border-color, #E1E8F0); }
    .plan-card__btn--outline:hover { border-color: #2878E5; color: #2878E5; background: rgba(40,120,229,.06); }

    /* ===== INFRASTRUCTURE ===== */
    .infra { padding: 72px 0; }
    .infra__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .infra-card {
        background: var(--theme-card-bg, #fff); border-radius: 8px; padding: 24px;
        border: 1px solid var(--theme-border-color, #E1E8F0);
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
        transition: box-shadow .15s, transform .15s;
    }
    .infra-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(23,36,58,.2); }
    .infra-card__icon {
        width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center;
        font-size: 19px; margin-bottom: 16px; border: 1px solid var(--theme-border-color, #E1E8F0);
    }
    .infra-card__icon--1 { background: #EAF2FE; color: #2878E5; }
    .infra-card__icon--2 { background: #FBF0D9; color: #A96808; }
    .infra-card__icon--3 { background: #fbefff; color: #6D5CE8; }
    .infra-card__icon--4 { background: #E3F3EC; color: #16845B; }
    .infra-card__icon--5 { background: #ffebe9; color: #C43D4B; }
    .infra-card__icon--6 { background: #fbefff; color: #6D5CE8; }
    .infra-card__title { font-size: 15px; font-weight: 700; margin-bottom: 6px; color: var(--theme-text-color, #17243A); }
    .infra-card__desc { font-size: 13.5px; color: var(--theme-muted-color, #66758A); line-height: 1.65; }

    /* ===== STATS COUNTER ===== */
    .stats {
        padding: 56px 0;
        background:
            radial-gradient(700px 300px at 50% 120%, rgba(22,132,91,.14), transparent 65%),
            linear-gradient(135deg, var(--theme-hero-bg-start, #101722) 0%, var(--theme-hero-bg-mid, #182334) 50%, var(--theme-hero-bg-end, #101722) 100%);
        position: relative; overflow: hidden;
        border-top: 1px solid rgba(240,246,252,.08);
        border-bottom: 1px solid rgba(240,246,252,.08);
    }
    .stats::before {
        content: ''; position: absolute; inset: 0;
        background-image: linear-gradient(rgba(240,246,252,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(240,246,252,.03) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, #000 20%, transparent 80%);
        mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, #000 20%, transparent 80%);
    }
    .stats__grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; position: relative; z-index: 2; }
    .stats__item { text-align: center; }
    .stats__number { font-size: 42px; font-weight: 800; color: #FFFFFF; margin-bottom: 2px; letter-spacing: -0.03em; }
    .stats__number span { color: #3FBF7F; }
    .stats__label { font-size: 13px; color: #A5B2C5; font-weight: 500; }

    /* ===== VPS PLANS ===== */
    .vps { padding: 72px 0; background: var(--theme-body-bg, #F4F7FB); }
    .vps__layout { display: grid; grid-template-columns: 300px 1fr; gap: 32px; align-items: center; }
    .vps__visual {
        background:
            radial-gradient(400px 240px at 100% 0%, rgba(40,120,229,.3), transparent 65%),
            #101722;
        border: 1px solid #2A384C;
        border-radius: 12px; padding: 32px; display: flex; flex-direction: column; align-items: center;
        justify-content: center; min-height: 360px; color: #FFFFFF; text-align: center;
    }
    .vps__visual h3 { font-size: 20px; font-weight: 700; margin-bottom: 6px; letter-spacing: -0.02em; }
    .vps__visual p { font-size: 13px; color: #A5B2C5; }
    .vps__server-rack { display: flex; flex-direction: column; gap: 6px; width: 200px; margin: 0 auto 18px; }
    .vps__rack-unit { display: flex; align-items: center; gap: 6px; background: rgba(240,246,252,.04); border: 1px solid rgba(240,246,252,.14); border-radius: 5px; padding: 9px 10px; }
    .vps__rack-led { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
    .vps__rack-led--on { background: #2FA866; box-shadow: 0 0 6px #2FA866; }
    .vps__rack-led--blink { background: #C98A1B; box-shadow: 0 0 6px #C98A1B; animation: ledBlink 1.5s ease-in-out infinite; }
    .vps__rack-slots { flex: 1; height: 4px; background: repeating-linear-gradient(90deg, rgba(240,246,252,.15) 0px, rgba(240,246,252,.15) 8px, transparent 8px, transparent 12px); border-radius: 2px; }
    @keyframes ledBlink { 0%, 100% { opacity: 1; } 50% { opacity: .25; } }
    .vps__grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .vps-card {
        background: var(--theme-card-bg, #fff); border-radius: 8px; padding: 20px;
        border: 1px solid var(--theme-border-color, #E1E8F0); box-shadow: 0 1px 0 rgba(23,36,58,.04);
        transition: box-shadow .15s, transform .15s; position: relative;
    }
    .vps-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(23,36,58,.2); }
    .vps-card__badge {
        position: absolute; top: 12px; right: 12px; padding: 2px 8px;
        border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em;
    }
    .vps-card__badge--popular { background: #2878E5; color: #fff; }
    .vps-card__badge--value { background: #2878E5; color: #fff; }
    .vps-card__name { font-size: 16px; font-weight: 700; color: var(--theme-text-color, #17243A); margin-bottom: 10px; }
    .vps-card__specs { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
    .vps-card__spec { display: flex; align-items: center; gap: 7px; font-size: 13px; color: var(--theme-muted-color, #66758A); }
    .vps-card__spec i { color: #2878E5; font-size: 14px; width: 16px; text-align: center; }
    .vps-card__price { font-size: 24px; font-weight: 800; color: var(--theme-text-color, #17243A); letter-spacing: -0.02em; }
    .vps-card__price small { font-size: 13px; font-weight: 500; color: var(--theme-muted-color, #66758A); }
    .vps-card__btn {
        display: block; width: 100%; margin-top: 12px; padding: 8px; text-align: center;
        background: var(--theme-body-bg, #F4F7FB); color: var(--theme-text-color, #17243A);
        border: 1px solid var(--theme-border-color, #E1E8F0);
        border-radius: 6px; font-weight: 600; font-size: 12.5px; transition: all .12s;
    }
    .vps-card__btn:hover { background: #2878E5; border-color: #2878E5; color: #fff; }

    /* ===== TESTIMONIALS ===== */
    .testimonials { padding: 72px 0; }
    .testimonials__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .testimonial-card {
        background: var(--theme-card-bg, #fff); border-radius: 8px; padding: 24px;
        border: 1px solid var(--theme-border-color, #E1E8F0); box-shadow: 0 1px 0 rgba(23,36,58,.04);
        transition: box-shadow .15s, transform .15s;
    }
    .testimonial-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(23,36,58,.2); }
    .testimonial-card__stars { margin-bottom: 12px; color: #d4a72c; font-size: 15px; display: flex; gap: 2px; }
    .testimonial-card__text { font-size: 13.5px; color: var(--theme-text-color, #17243A); line-height: 1.7; margin-bottom: 18px; }
    .testimonial-card__author { display: flex; align-items: center; gap: 10px; }
    .testimonial-card__avatar {
        width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 700; color: #fff;
    }
    .testimonial-card__avatar--1 { background: #2878E5; }
    .testimonial-card__avatar--2 { background: #6D5CE8; }
    .testimonial-card__avatar--3 { background: #16845B; }
    .testimonial-card__name { font-size: 13.5px; font-weight: 600; color: var(--theme-text-color, #17243A); }
    .testimonial-card__role { font-size: 12px; color: var(--theme-muted-color, #66758A); }

    /* ===== FAQ ===== */
    .faq { padding: 72px 0; background: var(--theme-body-bg, #F4F7FB); }
    .faq__list { max-width: 760px; margin: 0 auto; }
    .faq__item {
        background: var(--theme-card-bg, #fff); border-radius: 8px;
        border: 1px solid var(--theme-border-color, #E1E8F0);
        box-shadow: 0 1px 0 rgba(23,36,58,.04);
        margin-bottom: 10px; overflow: hidden; transition: box-shadow .15s;
    }
    .faq__item:hover { box-shadow: 0 3px 6px rgba(23,36,58,.15); }
    .faq__question {
        width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 16px 20px; background: none; border: none; cursor: pointer;
        font-size: 14px; font-weight: 600; color: var(--theme-text-color, #17243A);
        text-align: left; font-family: inherit;
    }
    .faq__question i { font-size: 16px; color: var(--theme-muted-color, #66758A); transition: transform .2s; }
    .faq__answer { padding: 0 20px 18px; font-size: 13.5px; color: var(--theme-muted-color, #66758A); line-height: 1.7; }

    /* ===== CTA BANNER ===== */
    .cta-banner {
        padding: 72px 0;
        background:
            radial-gradient(700px 300px at 50% 120%, rgba(40,120,229,.22), transparent 65%),
            linear-gradient(135deg, var(--theme-hero-bg-start, #101722), var(--theme-hero-bg-end, #101722));
        text-align: center; position: relative; overflow: hidden;
        border-top: 1px solid rgba(240,246,252,.08);
    }
    .cta-banner::before {
        content: ''; position: absolute; inset: 0;
        background-image: linear-gradient(rgba(240,246,252,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(240,246,252,.03) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: radial-gradient(ellipse 70% 80% at 50% 50%, #000 20%, transparent 80%);
        mask-image: radial-gradient(ellipse 70% 80% at 50% 50%, #000 20%, transparent 80%);
    }
    .cta-banner__inner { position: relative; z-index: 2; }
    .cta-banner__title { font-size: 38px; font-weight: 800; color: #FFFFFF; margin-bottom: 12px; letter-spacing: -0.03em; }
    .cta-banner__desc { font-size: 16px; color: #A5B2C5; max-width: 520px; margin: 0 auto 28px; line-height: 1.6; }
    .cta-banner__note { font-size: 13px; color: #71809A; margin-top: 14px; }

    /* ===== FOOTER ===== */
    .footer { background: var(--theme-footer-bg, #101722); color: #A5B2C5; padding: 56px 0 0; border-top: 1px solid rgba(240,246,252,.1); }
    .footer__grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 44px; }
    .footer__brand { font-size: 18px; font-weight: 800; color: #FFFFFF; margin-bottom: 14px; display: flex; align-items: center; gap: 6px; letter-spacing: -0.02em; }
    .footer__brand-dot { width: 7px; height: 7px; background: #2FA866; border-radius: 50%; }
    .footer__desc { font-size: 13px; line-height: 1.65; margin-bottom: 18px; max-width: 300px; }
    .footer__contact-item { display: flex; align-items: center; gap: 8px; font-size: 13px; margin-bottom: 8px; }
    .footer__contact-item i { color: #71809A; font-size: 15px; width: 18px; text-align: center; }
    .footer__social { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
    .footer__social a { width: 30px; height: 30px; border-radius: 6px; display: grid; place-items: center; background: rgba(240,246,252,.06); border: 1px solid rgba(240,246,252,.1); color: inherit; font-size: 15px; text-decoration: none; transition: all .12s; }
    .footer__social a:hover { color: #FFFFFF; background: rgba(240,246,252,.12); }
    .footer__col-title { font-size: 12px; font-weight: 700; color: #FFFFFF; margin-bottom: 14px; text-transform: uppercase; letter-spacing: .06em; }
    .footer__link { display: block; font-size: 13px; margin-bottom: 8px; transition: color .12s; }
    .footer__link:hover { color: #FFFFFF; text-decoration: underline; }
    .footer__bottom {
        border-top: 1px solid rgba(240,246,252,.1); padding: 18px 0;
        display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 12.5px;
    }
    .footer__payments { display: flex; gap: 8px; align-items: center; }
    .footer__payment-icon {
        width: 38px; height: 24px; background: rgba(240,246,252,.08); border: 1px solid rgba(240,246,252,.1); border-radius: 4px;
        display: flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 700; color: #A5B2C5;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .hero__inner { grid-template-columns: 1fr; text-align: center; gap: 40px; }
        .hero__visual { display: none; }
        .hero__desc { margin-left: auto; margin-right: auto; }
        .hero__stats { justify-content: center; }
        .hosting-plans__grid { grid-template-columns: 1fr 1fr; }
        .hosting-plans__promo { grid-column: 1 / -1; }
        .vps__layout { grid-template-columns: 1fr; }
        .vps__visual { display: none; }
        .main-nav__mega { min-width: 420px; }
        .footer__grid { grid-template-columns: 1.5fr 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .section-title { font-size: 28px; }
        .top-bar__left { display: none; }
        .main-nav__menu { display: none; }
        .main-nav__hamburger { display: block; }
        .main-nav__mobile-menu {
            position: fixed; top: 64px; left: 0; right: 0; bottom: 0;
            background: var(--theme-nav-bg, #17243A); padding: 20px; overflow-y: auto; z-index: 140;
        }
        .main-nav__mobile-menu a {
            display: block; padding: 12px 0; color: #A5B2C5;
            font-size: 15px; font-weight: 500; border-bottom: 1px solid rgba(240,246,252,.08);
        }
        .main-nav__mobile-menu a:hover { color: #FFFFFF; }
        .hero { padding: 56px 0; }
        .hero__title { font-size: 34px; }
        .hero__title-sub { font-size: 19px; }
        .hero__stats { flex-direction: column; align-items: center; }
        .promo-cards__grid { grid-template-columns: 1fr 1fr; }
        .hosting-plans__grid { grid-template-columns: 1fr; }
        .infra__grid { grid-template-columns: 1fr; }
        .stats__grid { grid-template-columns: repeat(2, 1fr); gap: 28px; }
        .stats__number { font-size: 32px; }
        .vps__grid { grid-template-columns: 1fr; }
        .testimonials__grid { grid-template-columns: 1fr; }
        .footer__grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
        .promo-cards__grid { grid-template-columns: 1fr; }
        .footer__grid { grid-template-columns: 1fr; }
        .footer__bottom { flex-direction: column; gap: 10px; text-align: center; }
        .hero__title { font-size: 28px; }
        .cta-banner__title { font-size: 26px; }
        .top-bar__right { gap: 10px; }
        .top-bar__right .top-bar__divider { display: none; }
        .main-nav__brand { font-size: 17px; min-width: 0; }
        .main-nav__right { gap: 4px; }
    }

    /* ===== DARK MODE (GitHub dark) ===== */
    :root[data-theme="dark"] {
        --theme-body-bg: #101722;
        --theme-card-bg: #182334;
        --theme-text-color: #E8EEF7;
        --theme-heading-color: #E8EEF7;
        --theme-muted-color: #A5B2C5;
        --theme-border-color: #2A384C;
        --theme-input-bg: #101722;
        --theme-input-border: #3d444d;
        --theme-table-header-bg: #182334;
        --theme-card-shadow: rgba(13,21,33,.5);
        --theme-overlay-bg: rgba(13,21,33,.7);
        --theme-nav-bg: #0D1521;
        --theme-footer-bg: #0D1521;
        --theme-primary: #FFFFFF;
        --theme-primary-light: #182334;
        --theme-primary-dark: #ffffff;
        --theme-link-color: #78AEFF;
        --theme-link-hover-color: #A5C6FF;
        --theme-accent: #78AEFF;
        --theme-accent-dark: #A5C6FF;
        --theme-success: #2FA866;
        --theme-danger: #E15A6B;
        --theme-warning: #C98A1B;
        --theme-info: #78AEFF;
        --theme-badge-bg: rgba(40,120,229,.15);
    }
    :root[data-theme="dark"] body {
        background: var(--theme-body-bg) !important;
        color: var(--theme-text-color) !important;
    }
    :root[data-theme="dark"] .top-bar,
    :root[data-theme="dark"] .main-nav { background: #0D1521 !important; }
    :root[data-theme="dark"] .section-title,
    :root[data-theme="dark"] .section-subtitle { color: var(--theme-text-color); }
    :root[data-theme="dark"] .plan-card,
    :root[data-theme="dark"] .infra-card,
    :root[data-theme="dark"] .testimonial-card,
    :root[data-theme="dark"] .vps-card,
    :root[data-theme="dark"] .faq__item {
        background: var(--theme-card-bg) !important;
        border-color: var(--theme-border-color) !important;
        box-shadow: none;
    }
    :root[data-theme="dark"] .plan-card__name,
    :root[data-theme="dark"] .infra-card__title,
    :root[data-theme="dark"] .vps-card__name,
    :root[data-theme="dark"] .vps-card__price,
    :root[data-theme="dark"] .plan-card__price,
    :root[data-theme="dark"] .faq__question,
    :root[data-theme="dark"] .testimonial-card__name,
    :root[data-theme="dark"] .testimonial-card__text {
        color: var(--theme-text-color) !important;
    }
    :root[data-theme="dark"] .plan-card__subtitle,
    :root[data-theme="dark"] .plan-card__price small,
    :root[data-theme="dark"] .infra-card__desc,
    :root[data-theme="dark"] .vps-card__spec,
    :root[data-theme="dark"] .faq__answer,
    :root[data-theme="dark"] .testimonial-card__role {
        color: var(--theme-muted-color) !important;
    }
    :root[data-theme="dark"] .plan-card__feature {
        color: var(--theme-text-color) !important;
        border-color: var(--theme-border-color) !important;
    }
    :root[data-theme="dark"] .plan-card__feature span { color: var(--theme-text-color) !important; }
    :root[data-theme="dark"] .plan-card__btn--outline {
        border-color: var(--theme-border-color) !important;
        color: var(--theme-text-color) !important;
    }
    :root[data-theme="dark"] .domain-search { background: var(--theme-body-bg) !important; }
    :root[data-theme="dark"] .domain-search__bar {
        background: var(--theme-card-bg) !important;
        border-color: var(--theme-border-color) !important;
    }
    :root[data-theme="dark"] .domain-search__input { color: var(--theme-text-color) !important; }
    :root[data-theme="dark"] .domain-search__ext {
        background: var(--theme-card-bg) !important;
        border-color: var(--theme-border-color) !important;
    }
    :root[data-theme="dark"] .domain-search__ext-name { color: var(--theme-text-color) !important; }
    :root[data-theme="dark"] .hosting-plans,
    :root[data-theme="dark"] .faq,
    :root[data-theme="dark"] .vps { background: var(--theme-body-bg) !important; }
    :root[data-theme="dark"] .hero__callout {
        background: var(--theme-card-bg) !important;
        border-color: var(--theme-border-color) !important;
        color: var(--theme-text-color) !important;
    }
    :root[data-theme="dark"] .vps-card__btn {
        background: var(--theme-card-bg) !important;
        border-color: var(--theme-border-color) !important;
        color: var(--theme-text-color) !important;
    }
    :root[data-theme="dark"] .vps-card__btn:hover { background: #78AEFF !important; border-color: #78AEFF !important; color: #101722 !important; }
    :root[data-theme="dark"] .main-nav__dropdown,
    :root[data-theme="dark"] .main-nav__mega { background: var(--theme-card-bg) !important; border-color: var(--theme-border-color) !important; }
    :root[data-theme="dark"] .main-nav__dropdown-link { color: var(--theme-text-color) !important; }
    :root[data-theme="dark"] .main-nav__dropdown-link:hover { background: #21262d !important; }
    :root[data-theme="dark"] .top-bar__language-menu { background: #182334; border-color: #2A384C; color: #E8EEF7; }
    :root[data-theme="dark"] .top-bar__language-option:hover,
    :root[data-theme="dark"] .top-bar__language-option--active { background: #21262d; }
    :root[data-theme="dark"] .btn-primary { background: #FFFFFF; color: #101722; border-color: rgba(240,246,252,.15); }
    :root[data-theme="dark"] .btn-primary:hover { background: #ffffff; }
    :root[data-theme="dark"] .plan-card__discount { background: rgba(22,132,91,.15); color: #2FA866; }
    :root[data-theme="dark"] .promo-cards .promo-card--4 { background: #21262d; }

    /* Dark mode toggle button */
    .dark-toggle { transition: color .2s; }
    .dark-toggle:hover { color: #fff !important; }
</style>
