<!DOCTYPE html>
<html lang="{{ $currentLocale ?? 'en' }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}" @include('gvps.appearance-attributes')>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", __("client.my_account")) - {{ company_name() }}</title>
    @include('partials.seo-meta')
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if(!empty($customFavicon))
    <link rel="icon" href="{{ $customFavicon }}" type="image/png">
    @endif
    @if(!empty($themeCssVars))
    <style id="theme-vars">{!! $themeCssVars !!}</style>
    @endif
    <style>
        /* =================================================================
           GVPS THEME · client area shell + components
           shadcn structure on the GitHub Primer palette.
           ================================================================= */
        *{box-sizing:border-box;margin:0;padding:0}
        :root{
            --primary: var(--theme-primary, #1f2328);
            --primary-light: var(--theme-primary-light, #f6f8fa);
            --primary-dark: var(--theme-primary-dark, #0d1117);
            --accent: var(--theme-accent, #0969da);
            --accent-dark: var(--theme-accent-dark, #0550ae);
            --danger: var(--theme-danger, #cf222e);
            --warning: var(--theme-warning, #9a6700);
            --success: var(--theme-success, #1a7f37);
            --bg: #f6f8fa;
            --card: #ffffff;
            --border: #d0d7de;
            --border-muted: #d8dee4;
            --text: #1f2328;
            --muted: #59636e;
            --subtle: #818b98;
            --radius: 8px;
            --radius-sm: 6px;
            --shadow: 0 1px 0 rgba(31,35,40,.04);
            --shadow-md: 0 3px 6px rgba(140,149,159,.15);
            --shadow-lg: 0 8px 24px rgba(140,149,159,.2);
            --ring: 0 0 0 3px rgba(9,105,218,.3);
            --font-sans: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif;
            --font-mono: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, "Liberation Mono", monospace;
        }
        body{
            font-family: var(--font-sans);
            font-size: 14px;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── NAVBAR ─── */
        .pn-navbar{background:var(--card);border-bottom:1px solid var(--border);box-shadow:none;position:sticky;top:0;z-index:1000}
        .pn-navbar-inner{max-width:1440px;margin:0 auto;padding:0 24px;display:flex;align-items:center;height:56px;gap:8px}
        .pn-brand{color:var(--text);font-size:17px;font-weight:800;letter-spacing:-.03em;text-decoration:none;flex-shrink:0;display:flex;align-items:center;gap:7px}
        .pn-brand img{max-height:30px}
        .pn-brand-dot{width:7px;height:7px;background:#2da44e;border-radius:50%;display:inline-block;box-shadow:0 0 0 3px rgba(45,164,78,.15)}
        .pn-nav{display:flex;align-items:center;gap:2px;flex:1;padding:0 12px;min-width:0}
        .pn-nav-item{position:relative}
        .pn-nav-link{display:flex;align-items:center;gap:5px;padding:6px 10px;font-size:13px;font-weight:500;color:var(--muted);text-decoration:none;border-radius:var(--radius-sm);transition:background .12s,color .12s;white-space:nowrap;cursor:pointer;border:none;background:none;font-family:inherit}
        .pn-nav-link:hover{color:var(--text);background:var(--bg)}
        .pn-nav-link.active{color:var(--text);background:#eaeef2;font-weight:600}
        .pn-chevron{width:11px;height:11px;transition:transform .15s;opacity:.7}
        .pn-nav-item:hover .pn-chevron,.pn-nav-item.open .pn-chevron{transform:rotate(180deg)}
        .pn-dropdown{display:none;position:absolute;top:calc(100% + 6px);left:0;min-width:220px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-lg);z-index:999;padding:6px;overflow:hidden}
        .pn-nav-item:hover .pn-dropdown,.pn-nav-item.open .pn-dropdown{display:block}
        .pn-dropdown::before{content:"";position:absolute;top:-8px;left:0;right:0;height:8px}
        .pn-dropdown a{display:flex;align-items:center;gap:9px;padding:7px 10px;font-size:13px;font-weight:500;color:var(--text);text-decoration:none;border-radius:var(--radius-sm);transition:background .1s,color .1s}
        .pn-dropdown a:hover{background:var(--bg);color:var(--accent)}
        .pn-dropdown a svg{color:var(--muted);flex-shrink:0}
        .pn-dropdown a:hover svg{color:var(--accent)}
        .pn-dropdown .sep{height:1px;background:var(--border-muted);margin:5px 0}
        .pn-nav-right{display:flex;align-items:center;gap:8px;margin-left:auto;flex-shrink:0}
        .pn-user-btn{display:flex;align-items:center;gap:7px;padding:4px 9px 4px 4px;background:var(--bg);border:1px solid var(--border);border-radius:999px;font-size:13px;font-weight:600;color:var(--text);cursor:pointer;text-decoration:none;transition:background .12s,border-color .12s}
        .pn-user-btn:hover{background:#eaeef2;border-color:var(--border)}
        .pn-avatar{width:26px;height:26px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0}
        .pn-hamburger{display:none;background:var(--card);border:1px solid var(--border);border-radius:var(--radius-sm);padding:7px 9px;cursor:pointer;flex-direction:column;gap:4px}
        .pn-hamburger span{display:block;width:16px;height:2px;background:var(--muted);transition:all .2s;border-radius:1px}
        .pn-mobile-menu{display:none;background:var(--card);border-top:1px solid var(--border);padding:10px 0;max-height:calc(100vh - 56px);overflow-y:auto}
        .pn-mobile-menu a{display:block;padding:9px 24px;font-size:13.5px;font-weight:500;color:var(--text);text-decoration:none}
        .pn-mobile-menu a:hover{background:var(--bg);color:var(--accent)}
        .pn-mobile-sec{padding:10px 24px 4px;font-size:10.5px;font-weight:700;color:var(--subtle);text-transform:uppercase;letter-spacing:.07em;margin-top:6px}
        .pn-mobile-guest{display:flex;gap:8px;padding:10px 24px 4px}
        .pn-mobile-guest .btn{flex:1;justify-content:center}
        @media(max-width:960px){.pn-nav{display:none}.pn-hamburger{display:flex}.pn-mobile-menu.open{display:block}}
        @media(max-width:600px){
            .pn-navbar-inner{padding:0 12px;gap:6px}
            .pn-brand{min-width:0;flex-shrink:1;font-size:16px}
            .pn-brand-text{overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
            .pn-nav-right{gap:6px;min-width:0}
            .pn-user-name,.pn-lang-name{display:none}
            .pn-nav-right .pn-guest-btn{display:none !important}
            .pn-user-btn{padding:4px 6px}
        }
        .pn-navbar.pn-compact .pn-nav{display:none}
        .pn-navbar.pn-compact .pn-hamburger{display:flex}
        .pn-navbar.pn-compact .pn-mobile-menu.open{display:block}

        /* ─── LAYOUT ─── */
        .pn-main{max-width:1280px;margin:0 auto;padding:28px 24px 48px;width:100%;flex:1}
        .pn-footer{background:var(--card);border-top:1px solid var(--border);padding:18px 24px;text-align:center;font-size:12.5px;color:var(--muted);margin-top:auto}
        .pn-footer a{color:var(--accent);text-decoration:none}
        .pn-footer a:hover{text-decoration:underline}

        /* ─── CARDS ─── */
        .pn-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);margin-bottom:20px}
        .pn-card-header{padding:14px 20px;border-bottom:1px solid var(--border-muted);display:flex;align-items:center;justify-content:space-between;gap:12px;background:transparent}
        .pn-card-title{font-size:14px;font-weight:600;color:var(--text)}
        .pn-card-body{padding:20px 24px}
        .pn-card-body-flush{padding:0}

        /* ─── PAGE HEADER ─── */
        .pn-page-header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px;flex-wrap:wrap}
        .pn-page-title{font-size:22px;font-weight:700;color:var(--text);letter-spacing:-.02em}
        .pn-page-subtitle{font-size:13px;color:var(--muted);margin-top:2px}

        /* ─── BUTTONS ─── */
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:32px;padding:0 12px;font-size:13px;font-weight:600;border-radius:var(--radius-sm);border:1px solid var(--border);background:var(--card);color:var(--text);cursor:pointer;text-decoration:none;transition:background .12s,border-color .12s,color .12s;line-height:1.2;white-space:nowrap;box-shadow:0 1px 0 rgba(31,35,40,.04);font-family:inherit}
        .btn:hover{background:var(--bg)}
        .btn:focus-visible{outline:none;box-shadow:var(--ring)}
        .btn-primary{background:#2da44e;border-color:rgba(31,35,40,.15);color:#fff}
        .btn-primary:hover{background:#2c974b;color:#fff}
        .btn-accent{background:var(--accent);border-color:rgba(31,35,40,.15);color:#fff}
        .btn-accent:hover{background:var(--accent-dark);color:#fff}
        .btn-outline{background:var(--card);color:var(--text);border:1px solid var(--border)}
        .btn-outline:hover{border-color:var(--accent);color:var(--accent);background:rgba(9,105,218,.06)}
        .btn-danger{background:var(--danger);border-color:rgba(31,35,40,.15);color:#fff}
        .btn-danger:hover{background:#a40e26;color:#fff}
        .btn-success{background:var(--success);border-color:rgba(31,35,40,.15);color:#fff}
        .btn-success:hover{background:#1a7f37;color:#fff}
        .btn-default{background:var(--card);color:var(--text);border:1px solid var(--border)}
        .btn-default:hover{background:var(--bg);border-color:var(--muted)}
        .btn-sm{height:28px;padding:0 10px;font-size:12.5px}
        .btn-xs{height:24px;padding:0 8px;font-size:12px}
        .btn svg,.btn i{flex-shrink:0;line-height:1}
        .btn.submitting{opacity:.6;cursor:progress}
        .text-danger{color:var(--danger)}

        /* ─── BADGES ─── */
        .badge{display:inline-flex;align-items:center;gap:4px;padding:1px 8px;font-size:11.5px;font-weight:600;border-radius:999px;line-height:18px;border:1px solid transparent}
        .badge-active,.badge-paid{background:#dafbe1;color:#1a7f37}
        .badge-pending{background:#fff8c5;color:#9a6700}
        .badge-unpaid{background:#fff1e5;color:#bc4c00}
        .badge-overdue{background:#ffebe9;color:#cf222e}
        .badge-suspended,.badge-terminated,.badge-cancelled{background:var(--bg);color:var(--muted)}
        .badge-closed{background:var(--bg);color:var(--muted)}
        .badge-open{background:#ddf4ff;color:#0969da}
        .badge-answered,.badge-in-progress{background:#ddf4ff;color:#0969da}
        .badge-customer-reply{background:#fbefff;color:#8250df}
        .badge-low{background:#dafbe1;color:#1a7f37}
        .badge-medium{background:#fff8c5;color:#9a6700}
        .badge-high{background:#ffebe9;color:#cf222e}
        .badge-yes{background:#dafbe1;color:#1a7f37}
        .badge-no{background:var(--bg);color:var(--muted)}

        /* ─── TABLES ─── */
        .pn-table{width:100%;border-collapse:collapse}
        .pn-table th{padding:9px 16px;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;background:var(--bg);border-bottom:1px solid var(--border-muted);text-align:left;white-space:nowrap}
        .pn-table td{padding:11px 16px;font-size:13px;color:var(--text);border-bottom:1px solid var(--border-muted);vertical-align:middle}
        .pn-table tbody tr:last-child td{border-bottom:none}
        .pn-table tbody tr:hover td{background:var(--bg)}
        .pn-table a{color:var(--accent);text-decoration:none;font-weight:500}
        .pn-table a:hover{text-decoration:underline}
        @media(max-width:768px){.pn-table{display:block;overflow-x:auto;-webkit-overflow-scrolling:touch}}

        /* ─── FORMS ─── */
        .form-group{margin-bottom:16px}
        .form-label,.pn-label{display:block;font-size:12.5px;font-weight:600;color:var(--text);margin-bottom:5px}
        .form-label .req{color:var(--danger)}
        .form-control,.pn-input{width:100%;max-width:100%;min-width:0;height:34px;padding:6px 11px;font-size:13.5px;color:var(--text);background:var(--card);border:1px solid var(--border);border-radius:var(--radius-sm);transition:border-color .12s,box-shadow .12s;outline:none;font-family:inherit}
        .form-control:focus,.pn-input:focus{border-color:var(--accent);box-shadow:var(--ring)}
        textarea.form-control,textarea.pn-input{resize:vertical;min-height:120px;line-height:1.6;height:auto}
        select.form-control{cursor:pointer;height:34px}
        .form-hint{font-size:12px;color:var(--muted);margin-top:4px}
        .form-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        @media(max-width:600px){.form-grid-2{grid-template-columns:minmax(0,1fr)}}
        input[type=checkbox],input[type=radio]{accent-color:var(--accent)}

        /* ─── ALERTS ─── */
        .pn-alert{padding:11px 14px;border-radius:var(--radius-sm);font-size:13.5px;margin-bottom:14px;display:flex;align-items:flex-start;gap:9px;border:1px solid transparent}
        .pn-alert-success{background:#dafbe1;border-color:#a7e3b8;color:#1a7f37}
        .pn-alert-error{background:#ffebe9;border-color:#ffc1bc;color:#a40e26}
        .pn-alert-danger{background:#ffebe9;border-color:#ffc1bc;color:#a40e26}
        .pn-alert-info{background:#ddf4ff;border-color:#a5d6ff;color:#0969da}
        .pn-alert-warning{background:#fff8c5;border-color:#eac54f;color:#7d4e00}
        .pn-alert ul{padding-left:16px;margin:4px 0 0}
        .pn-alert ul li{margin-bottom:2px}

        /* ─── STAT CARDS ─── */
        .pn-stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
        @media(max-width:800px){.pn-stat-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:480px){.pn-stat-grid{grid-template-columns:1fr 1fr}}
        .pn-stat{display:flex;flex-direction:column;padding:16px 18px;cursor:pointer;text-decoration:none;color:inherit;transition:box-shadow .15s,border-color .15s;margin-bottom:0}
        .pn-stat:hover{box-shadow:var(--shadow-md);border-color:var(--border)}
        .pn-stat-icon{width:34px;height:34px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;margin-bottom:10px;flex-shrink:0;border:1px solid var(--border-muted)}
        .pn-stat-icon svg{width:17px;height:17px}
        .pn-stat-val{font-size:24px;font-weight:700;color:var(--text);letter-spacing:-.02em;line-height:1}
        .pn-stat-lbl{font-size:12px;font-weight:500;color:var(--muted);margin-top:4px}
        .pn-stat-icon-blue{background:#ddf4ff;color:#0969da}
        .pn-stat-icon-green{background:#dafbe1;color:#1a7f37}
        .pn-stat-icon-orange{background:#fff8c5;color:#9a6700}
        .pn-stat-icon-red{background:#ffebe9;color:#cf222e}

        /* ─── TWO COL ─── */
        .pn-2col{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
        @media(max-width:768px){.pn-2col{grid-template-columns:minmax(0,1fr)}}

        /* ─── PROGRESS BARS ─── */
        .pn-progress-wrap{background:#eaeef2;border-radius:999px;height:7px;overflow:hidden}
        .pn-progress-fill{height:100%;border-radius:999px;transition:width .4s}

        /* ─── EMPTY STATE ─── */
        .pn-empty{text-align:center;padding:48px 24px;color:var(--muted)}
        .pn-empty-icon{font-size:36px;margin-bottom:12px;opacity:.45}
        .pn-empty p{font-size:13.5px;margin-bottom:14px}

        /* ─── BREADCRUMB ─── */
        .ds-crumbs{display:flex;align-items:center;flex-wrap:wrap;gap:6px;font-size:12px;color:var(--muted);margin-bottom:10px}
        .ds-crumbs a{display:inline-flex;align-items:center;gap:4px;color:var(--accent);text-decoration:none}
        .ds-crumbs a:hover{text-decoration:underline}
        .pn-back{display:inline-flex;align-items:center;gap:6px;color:var(--accent);font-size:13px;font-weight:500;text-decoration:none;margin-bottom:16px}
        .pn-back:hover{text-decoration:underline}
        .pn-back svg{width:14px;height:14px}

        /* ─── QUICK ACTIONS ─── */
        .pn-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:6px}

        /* ─── DETAIL LIST ─── */
        .pn-detail-list{list-style:none}
        .pn-detail-list li{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--border-muted);font-size:13px}
        .pn-detail-list li:last-child{border-bottom:none}
        .pn-detail-list .key{color:var(--muted);font-weight:500}
        .pn-detail-list .val{font-weight:600;color:var(--text);text-align:right}

        /* ─── TICKET MESSAGES ─── */
        .pn-msg{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);margin-bottom:12px;overflow:hidden;box-shadow:var(--shadow)}
        .pn-msg.staff{border-left:3px solid var(--accent)}
        .pn-msg-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 16px;border-bottom:1px solid var(--border-muted);background:var(--bg)}
        .pn-msg.staff .pn-msg-head{background:#ddf4ff}
        .pn-msg-author{font-size:13px;font-weight:600;color:var(--text)}
        .pn-msg.staff .pn-msg-author{color:var(--accent)}
        .pn-msg-date{font-size:12px;color:var(--muted)}
        .pn-msg-body{padding:14px 16px;font-size:13.5px;line-height:1.7;color:var(--text);white-space:pre-wrap}

        /* ─── GATEWAY TABS ─── */
        .gw-tabs{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px}
        .gw-tab{padding:7px 14px;border:1px solid var(--border);border-radius:var(--radius-sm);cursor:pointer;font-size:13px;font-weight:600;color:var(--muted);background:var(--card);transition:all .12s}
        .gw-tab:hover{border-color:var(--accent);color:var(--accent)}
        .gw-tab.active{background:var(--text);border-color:var(--text);color:#fff}
        .gw-panel{display:none}.gw-panel.active{display:block}
        .gw-form-box{background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px}

        /* ─── PRODUCT CARDS ─── */
        .pn-product-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
        @media(max-width:900px){.pn-product-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:560px){.pn-product-grid{grid-template-columns:1fr}}
        .pn-product-card{display:flex;flex-direction:column;padding:20px;transition:box-shadow .15s,border-color .15s;position:relative;margin-bottom:0}
        .pn-product-card:hover{box-shadow:var(--shadow-md)}
        .pn-product-card.featured{border-color:var(--accent);box-shadow:0 0 0 1px var(--accent)}
        .pn-product-price{font-size:24px;font-weight:700;color:var(--text);letter-spacing:-.02em;margin:6px 0 2px}
        .pn-product-price .cycle{font-size:12.5px;font-weight:400;color:var(--muted)}
        .pn-popular{position:absolute;top:-1px;right:16px;background:var(--accent);color:#fff;font-size:10px;font-weight:700;padding:2px 9px;border-radius:0 0 6px 6px;letter-spacing:.03em;text-transform:uppercase}

        /* ─── CHECKOUT ─── */
        .pn-checkout-grid{display:grid;grid-template-columns:1fr 320px;gap:20px}
        @media(max-width:900px){.pn-checkout-grid{grid-template-columns:minmax(0,1fr)}}
        .pn-pay-option{border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 14px;cursor:pointer;margin-bottom:8px;display:flex;align-items:center;gap:10px;transition:all .12s}
        .pn-pay-option:hover{border-color:var(--accent);background:rgba(9,105,218,.04)}
        .pn-pay-option.selected{border-color:var(--accent);background:rgba(9,105,218,.06);box-shadow:0 0 0 1px var(--accent)}
        .pn-pay-option input[type=radio]{margin:0;accent-color:var(--accent)}

        /* ─── AMOUNT PRESETS ─── */
        .pn-amount-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px}
        .pn-amount-btn{padding:8px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:13.5px;font-weight:600;color:var(--text);background:var(--card);cursor:pointer;text-align:center;transition:all .12s}
        .pn-amount-btn:hover,.pn-amount-btn.selected{border-color:var(--accent);background:rgba(9,105,218,.06);color:var(--accent)}

        /* ─── AFFILIATE ─── */
        .pn-aff-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px}
        @media(max-width:768px){.pn-aff-grid{grid-template-columns:repeat(2,1fr)}}
        .pn-aff-stat{text-align:center;padding:16px}
        .pn-aff-val{font-size:24px;font-weight:700;color:var(--text);letter-spacing:-.02em}
        .pn-aff-lbl{font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.04em;margin-top:4px}

        /* ─── WELCOME BANNER ─── */
        .pn-welcome{background:radial-gradient(600px 260px at 100% 0%,rgba(56,139,253,.28),transparent 65%),#0d1117;border:1px solid #30363d;border-radius:var(--radius);padding:22px 24px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;color:#f0f6fc}
        .pn-welcome-text h2{font-size:19px;font-weight:700;color:#f0f6fc;letter-spacing:-.02em}
        .pn-welcome-text p{font-size:13px;color:#9198a1;margin-top:3px}
        .pn-welcome-credit{background:rgba(240,246,252,.06);border:1px solid rgba(240,246,252,.14);border-radius:var(--radius-sm);padding:10px 16px;text-align:right}
        .pn-welcome-credit .credit-lbl{font-size:10.5px;color:#9198a1;font-weight:600;text-transform:uppercase;letter-spacing:.05em}
        .pn-welcome-credit .credit-val{font-size:20px;font-weight:700;color:#f0f6fc;letter-spacing:-.02em}

        /* ─── CART ─── */
        .pn-cart-grid{display:grid;grid-template-columns:1fr 300px;gap:20px}
        @media(max-width:900px){.pn-cart-grid{grid-template-columns:minmax(0,1fr)}}
        .pn-order-row{display:flex;justify-content:space-between;gap:12px;padding:7px 0;font-size:13px;border-bottom:1px solid var(--border-muted)}
        .pn-order-row:last-child{border-bottom:none;font-weight:700;font-size:14.5px;padding-top:10px}
        .pn-order-row .key{color:var(--muted)}

        /* ─── MISC ─── */
        .pn-section-title{font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:10px}
        .pn-code{background:var(--bg);padding:2px 7px;border-radius:5px;font-family:var(--font-mono);font-size:12px;color:var(--text);border:1px solid var(--border-muted)}
        .link{color:var(--accent);text-decoration:none;font-weight:500}
        .link:hover{text-decoration:underline}
        .text-muted{color:var(--muted)}
        .text-sm{font-size:12.5px}
        .mt-16{margin-top:16px}
        .mt-24{margin-top:24px}
        .mb-16{margin-bottom:16px}
        .mb-24{margin-bottom:24px}
        .flex{display:flex}
        .items-center{align-items:center}
        .gap-8{gap:8px}
        .gap-12{gap:12px}
        .gap-16{gap:16px}
        .w-full{width:100%}
        code{font-family:var(--font-mono)}

        /* ─── DARK MODE (GitHub dark) ─── */
        :root[data-theme="dark"]{
            --bg:#0d1117; --card:#161b22; --border:#30363d; --border-muted:#21262d;
            --text:#e6edf3; --muted:#9198a1; --subtle:#6e7681;
            --primary:#f0f6fc; --primary-light:#21262d; --primary-dark:#ffffff;
            --accent:#58a6ff; --accent-dark:#79c0ff;
            --danger:#f85149; --warning:#d29922; --success:#3fb950;
            --shadow:0 1px 0 rgba(1,4,9,.4);
            --shadow-md:0 3px 6px rgba(1,4,9,.5);
            --shadow-lg:0 8px 24px rgba(1,4,9,.6);
            --ring:0 0 0 3px rgba(88,166,255,.3);
        }
        :root[data-theme="dark"] body{background:var(--bg) !important;color:var(--text) !important}
        :root[data-theme="dark"] .pn-navbar{background:#010409 !important;border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-brand{color:#f0f6fc}
        :root[data-theme="dark"] .pn-nav-link.active{background:#21262d;color:#f0f6fc}
        :root[data-theme="dark"] .pn-nav-link:hover{background:#161b22;color:#f0f6fc}
        :root[data-theme="dark"] .pn-dropdown,
        :root[data-theme="dark"] .pn-mobile-menu{background:#161b22 !important;border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-dropdown a{color:#e6edf3 !important}
        :root[data-theme="dark"] .pn-dropdown a:hover{background:#21262d !important}
        :root[data-theme="dark"] .pn-card{background:#161b22 !important;border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-card-header{border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-table th{background:#161b22 !important;border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-table td{border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-table tbody tr:hover td{background:#21262d !important}
        :root[data-theme="dark"] .form-control,
        :root[data-theme="dark"] .pn-input{background:#0d1117 !important;border-color:#3d444d !important;color:#e6edf3 !important}
        :root[data-theme="dark"] .pn-footer{background:#010409 !important;border-color:var(--border) !important;color:var(--muted) !important}
        :root[data-theme="dark"] .pn-card-title,
        :root[data-theme="dark"] .pn-page-title,
        :root[data-theme="dark"] .pn-stat-val,
        :root[data-theme="dark"] .pn-detail-list .val{color:#e6edf3 !important}
        :root[data-theme="dark"] .pn-detail-list li{border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-msg{background:#161b22 !important;border-color:var(--border) !important}
        :root[data-theme="dark"] .pn-msg-head{background:#0d1117 !important}
        :root[data-theme="dark"] .pn-msg.staff .pn-msg-head{background:rgba(56,139,253,.15) !important}
        :root[data-theme="dark"] .pn-msg-body{color:#c9d1d9 !important}
        :root[data-theme="dark"] .btn{background:#21262d;border-color:#3d444d;color:#e6edf3}
        :root[data-theme="dark"] .btn:hover{background:#30363d}
        :root[data-theme="dark"] .btn-primary{background:#238636;border-color:rgba(240,246,252,.1);color:#fff}
        :root[data-theme="dark"] .btn-primary:hover{background:#2ea043}
        :root[data-theme="dark"] .btn-outline{background:transparent;border-color:#3d444d;color:#e6edf3}
        :root[data-theme="dark"] .btn-outline:hover{border-color:#58a6ff;color:#58a6ff;background:rgba(56,139,253,.1)}
        :root[data-theme="dark"] .btn-danger{background:#da3633;color:#fff}
        :root[data-theme="dark"] .btn-success{background:#238636;color:#fff}
        :root[data-theme="dark"] .badge-active,:root[data-theme="dark"] .badge-paid{background:rgba(46,160,67,.15) !important;color:#3fb950 !important}
        :root[data-theme="dark"] .badge-pending{background:rgba(187,128,9,.15) !important;color:#d29922 !important}
        :root[data-theme="dark"] .badge-unpaid{background:rgba(219,109,40,.15) !important;color:#db6d28 !important}
        :root[data-theme="dark"] .badge-overdue{background:rgba(248,81,73,.15) !important;color:#f85149 !important}
        :root[data-theme="dark"] .badge-suspended,:root[data-theme="dark"] .badge-terminated,
        :root[data-theme="dark"] .badge-cancelled,:root[data-theme="dark"] .badge-closed{background:#21262d !important;color:var(--muted) !important}
        :root[data-theme="dark"] .badge-open,:root[data-theme="dark"] .badge-answered,
        :root[data-theme="dark"] .badge-in-progress{background:rgba(56,139,253,.15) !important;color:#58a6ff !important}
        :root[data-theme="dark"] .badge-customer-reply{background:rgba(188,140,255,.15) !important;color:#bc8cff !important}
        :root[data-theme="dark"] .badge-low,:root[data-theme="dark"] .badge-yes{background:rgba(46,160,67,.15) !important;color:#3fb950 !important}
        :root[data-theme="dark"] .badge-medium{background:rgba(187,128,9,.15) !important;color:#d29922 !important}
        :root[data-theme="dark"] .badge-high{background:rgba(248,81,73,.15) !important;color:#f85149 !important}
        :root[data-theme="dark"] .pn-alert-success{background:rgba(46,160,67,.15) !important;border-color:rgba(46,160,67,.4) !important;color:#3fb950 !important}
        :root[data-theme="dark"] .pn-alert-error,:root[data-theme="dark"] .pn-alert-danger{background:rgba(248,81,73,.15) !important;border-color:rgba(248,81,73,.4) !important;color:#f85149 !important}
        :root[data-theme="dark"] .pn-alert-info{background:rgba(56,139,253,.15) !important;border-color:rgba(56,139,253,.4) !important;color:#58a6ff !important}
        :root[data-theme="dark"] .pn-alert-warning{background:rgba(187,128,9,.15) !important;border-color:rgba(187,128,9,.4) !important;color:#d29922 !important}
        :root[data-theme="dark"] .pn-welcome{background:radial-gradient(600px 260px at 100% 0%,rgba(56,139,253,.2),transparent 65%),#010409}
        :root[data-theme="dark"] .gw-tab.active{background:#f0f6fc;border-color:#f0f6fc;color:#0d1117}
        :root[data-theme="dark"] .pn-progress-wrap{background:#30363d}
        :root[data-theme="dark"] .pn-user-btn{background:#161b22;border-color:#30363d;color:#e6edf3}
        :root[data-theme="dark"] .pn-user-btn:hover{background:#21262d}
        :root[data-theme="dark"] .pn-avatar{background:#1f6feb}
        :root[data-theme="dark"] .dark-toggle{border-color:#30363d !important;color:#9198a1 !important}

        /* Dark mode toggle button */
        .dark-toggle{transition:all .15s}
        .dark-toggle:hover{border-color:var(--accent) !important;color:var(--accent) !important}
    </style>
    {{-- GVPS appearance layer: style/scheme attributes + switcher assets.
         Kept after the shell styles so its component layer wins ties. --}}
    @include('gvps.appearance-head')
    @yield("styles")

    @if(($textDirection ?? 'ltr') === 'rtl')
    <link rel="stylesheet" href="{{ asset('css/rtl.css') }}">
    @endif
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    @include('partials.dialog-boot')
    @include('partials.locale-alternates')
</head>
<body>
@if(session('impersonating_admin_id'))
<div style="background:#d29922;color:#1f2328;padding:8px 16px;text-align:center;font-weight:600;font-size:13px;position:sticky;top:0;z-index:9999;">
    {{ __("client.impersonation.viewing_as") }} {{ auth()->user()->full_name ?? auth()->user()->email }}.
    <a href="{{ route('admin.clients.stop-impersonation') }}" style="color:#1f2328;text-decoration:underline;margin-left:10px;">
        &larr; {{ __("client.impersonation.return_to_admin") }}
    </a>
</div>
@endif

<nav class="pn-navbar">
    <div class="pn-navbar-inner">
        <a href="{{ route("client.home") }}" class="pn-brand">@if(!empty($customLogo))<img src="{{ $customLogo }}" alt="{{ company_name() }}">@else <span class="pn-brand-text">{{ company_name() }}</span> <span class="pn-brand-dot"></span>@endif</a>

        <div class="pn-nav">
            <div class="pn-nav-item">
                <a href="{{ route("client.home") }}" class="pn-nav-link {{ request()->routeIs("client.home") ? "active" : "" }}">{{ __('client.nav.dashboard') }}</a>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.services.*") || request()->routeIs("client.store*") ? "active" : "" }}">{{ __('client.nav.services') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.services.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/></svg>
                        {{ __('client.nav.my_services') }}
                    </a>
                    <a href="{{ route("client.store") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('client.nav.order_new_service') }}
                    </a>
                    @guest
                    @php $navGroups = \App\Models\ProductGroup::where('hidden', 0)->orderBy('sort_order')->get(); @endphp
                    @if($navGroups->isNotEmpty())
                    <div class="sep"></div>
                    @foreach($navGroups as $navGroup)
                    <a href="{{ route("client.store") }}?kategori={{ $navGroup->slug }}">{{ $navGroup->name }}</a>
                    @endforeach
                    @endif
                    @endguest
                </div>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.domains.*") ? "active" : "" }}">{{ __('client.nav.domains') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.domains.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                        {{ __('client.nav.my_domains') }}
                    </a>
                    <a href="{{ url('/') }}"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> {{ __('client.nav.home_site') }}</a>
                    <a href="{{ url('/client/domain-search') }}"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35"/></svg> {{ __('client.nav.register_domain') }}</a>
                    <a href="{{ url('/client/domain-pricing') }}"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg> {{ __('client.nav.domain_pricing') }}</a>
                </div>
            </div>
            <div class="pn-nav-item">
                <a href="{{ route("client.ssl.index") }}" class="pn-nav-link {{ request()->routeIs("client.ssl.*") ? "active" : "" }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>{{ __('client.nav.ssl') }}
                </a>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.invoices.*") || request()->routeIs("client.funds.*") || request()->routeIs("client.quotes.*") || request()->routeIs("client.payment-methods.*") || request()->routeIs("client.emails.*") ? "active" : "" }}">{{ __('client.nav.billing') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.invoices.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('client.nav.invoices') }}
                    </a>
                    <a href="{{ route("client.funds.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('client.nav.add_funds') }}
                    </a>
                    <div class="sep"></div>
                    <a href="{{ route("client.quotes.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ __('client.nav.quotes') }}
                    </a>
                    <a href="{{ route("client.payment-methods.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        {{ __('client.nav.payment_methods') }}
                    </a>
                    <a href="{{ route("client.emails.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ __('client.nav.email_history') }}
                    </a>
                </div>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.tickets.*") || request()->routeIs("client.kb.*") || request()->routeIs("client.announcements.*") || request()->routeIs("client.contact") || request()->routeIs("client.downloads.*") ? "active" : "" }}">{{ __('client.nav.support') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.tickets.create") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('client.nav.open_ticket') }}
                    </a>
                    <a href="{{ route("client.tickets.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        {{ __('client.nav.my_tickets') }}
                    </a>
                    <div class="sep"></div>
                    @if(kb_enabled())
                    <a href="{{ route("client.kb.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        {{ __('client.nav.knowledge_base') }}
                    </a>
                    @endif
                    <a href="{{ route("client.announcements.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        {{ __('client.nav.announcements') }}
                    </a>
                    <a href="{{ route("client.network-status") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                        {{ __('client.nav.network_status') }}
                    </a>
                </div>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.account.*") ? "active" : "" }}">{{ __('client.nav.account') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.account.profile") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ __('client.nav.edit_profile') }}
                    </a>
                    <a href="{{ route("client.account.password") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        {{ __('client.nav.change_password') }}
                    </a>
                    <a href="{{ route("client.account.contacts") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ __('client.nav.contacts') }}
                    </a>
                    @if(\App\Support\ClientPermissions::ownsActiveAccount(auth()->user()))
                    <a href="{{ route("client.account.users") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        {{ __('client.nav.account_users') }}
                    </a>
                    @endif
                    <a href="{{ route("client.account.security") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        {{ __('client.nav.security') }}
                    </a>
                    <div class="sep"></div>
                    <a href="{{ route("client.affiliates.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        {{ __('client.nav.affiliates') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="pn-nav-right">
            @include("client.layouts.partials.language-selector")
            @include("client.layouts.partials.currency-selector")
            @if($darkModeEnabled ?? false)
            <button onclick="toggleDarkMode()" class="dark-toggle" title="{{ __('client.toggle_dark_mode') }}" style="background:none;border:1px solid var(--border);border-radius:6px;padding:5px 9px;cursor:pointer;color:var(--muted);font-size:15px;">
                <i class="ri-sun-line" id="lightIcon" style="display:none;"></i>
                <i class="ri-moon-line" id="darkIcon"></i>
            </button>
            @endif
            @include('gvps.appearance-toggle')
            @auth
            <div class="pn-nav-item">
                <a class="pn-user-btn pn-nav-link">
                    <div class="pn-avatar">{{ initial(auth()->user()->first_name, "U") }}</div>
                    <span class="pn-user-name">{{ auth()->user()->first_name }}</span>
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </a>
                <div class="pn-dropdown" style="right:0;left:auto;min-width:190px;">
                    <a href="{{ route("client.account.profile") }}">{{ __('client.nav.my_profile') }}</a>
                    <div class="sep"></div>
                    <a href="{{ route("client.funds.index") }}">{{ __('client.nav.add_funds') }}</a>
                    <div class="sep"></div>
                    <form method="POST" action="{{ route("client.logout") }}" style="padding:0;">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:8px;width:100%;padding:7px 10px;font-size:13px;font-weight:500;color:var(--danger);background:none;border:none;cursor:pointer;border-radius:6px;text-align:left;font-family:inherit;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            {{ __('client.nav.sign_out') }}
                        </button>
                    </form>
                </div>
            </div>
            @else
            <a href="{{ route("client.login") }}" class="btn btn-outline btn-sm pn-guest-btn">{{ __('common.actions.login') }}</a>
            <a href="{{ route("client.register") }}" class="btn btn-primary btn-sm pn-guest-btn">{{ __('client.nav.get_started') }}</a>
            @endauth
        </div>

        <button class="pn-hamburger" onclick="document.getElementById('pnMobileMenu').classList.toggle('open')">
            <span></span><span></span><span></span>
        </button>
    </div>

    <div id="pnMobileMenu" class="pn-mobile-menu">
        @guest
        <div class="pn-mobile-guest">
            <a href="{{ route("client.login") }}" class="btn btn-outline btn-sm">{{ __('common.actions.login') }}</a>
            <a href="{{ route("client.register") }}" class="btn btn-primary btn-sm">{{ __('client.nav.get_started') }}</a>
        </div>
        @endguest
        <div class="pn-mobile-sec">Appearance</div>
        <div class="pn-mobile-appear">@include('gvps.appearance-toggle')</div>
        <a href="{{ route("client.home") }}">{{ __('client.nav.dashboard') }}</a>
        <div class="pn-mobile-sec">{{ __('client.nav.services') }}</div>
        <a href="{{ route("client.services.index") }}" style="padding-left:36px">{{ __('client.nav.my_services') }}</a>
        <a href="{{ route("client.store") }}" style="padding-left:36px">{{ __('client.nav.order_new') }}</a>
        <div class="pn-mobile-sec">{{ __('client.nav.billing') }}</div>
        <a href="{{ route("client.invoices.index") }}" style="padding-left:36px">{{ __('client.nav.invoices') }}</a>
        <a href="{{ route("client.funds.index") }}" style="padding-left:36px">{{ __('client.nav.add_funds') }}</a>
        <div class="pn-mobile-sec">{{ __('client.nav.support') }}</div>
        <a href="{{ route("client.tickets.create") }}" style="padding-left:36px">{{ __('client.nav.open_ticket') }}</a>
        <a href="{{ route("client.tickets.index") }}" style="padding-left:36px">{{ __('client.nav.my_tickets') }}</a>
        @if(kb_enabled())
        <a href="{{ route("client.kb.index") }}" style="padding-left:36px">{{ __('client.nav.knowledge_base') }}</a>
        @endif
        <a href="{{ route("client.announcements.index") }}" style="padding-left:36px">{{ __('client.nav.announcements') }}</a>
        <div class="pn-mobile-sec">{{ __('client.nav.account') }}</div>
        <a href="{{ route("client.account.profile") }}" style="padding-left:36px">{{ __('client.nav.profile') }}</a>
        <a href="{{ route("client.account.password") }}" style="padding-left:36px">{{ __('client.nav.password') }}</a>
        <a href="{{ route("client.account.contacts") }}" style="padding-left:36px">{{ __('client.nav.contacts') }}</a>
        @auth
        <div style="padding:12px 24px 8px;">
            <form method="POST" action="{{ route("client.logout") }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm" style="width:100%;justify-content:center;">{{ __('client.nav.sign_out') }}</button>
            </form>
        </div>
        @endauth
    </div>
</nav>

<div class="pn-main">
    @if(session("success"))
        <div class="pn-alert pn-alert-success">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session("success") }}
        </div>
    @endif
    @if(session("error"))
        <div class="pn-alert pn-alert-error">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session("error") }}
        </div>
    @endif
    @if($errors->any())
        <div class="pn-alert pn-alert-error">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                @foreach($errors->all() as $validationError)
                    <div>{{ $validationError }}</div>
                @endforeach
            </div>
        </div>
    @endif
    @if(session("info"))
        <div class="pn-alert pn-alert-info">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session("info") }}
        </div>
    @endif
    @if(session("warning"))
        <div class="pn-alert pn-alert-warning">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            {{ session("warning") }}
        </div>
    @endif

    @if(auth()->check()
        && \App\Http\Controllers\Client\EmailVerificationController::required()
        && ! auth()->user()->hasVerifiedEmail()
        && ! request()->routeIs('client.verification.*'))
        <div class="pn-alert pn-alert-warning">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>
                {{ __('client.email_verify.banner', ['email' => auth()->user()->email]) }}
                <a href="{{ route('client.verification.notice') }}" style="text-decoration:underline;font-weight:600;">{{ __('client.email_verify.banner_link') }}</a>
            </span>
        </div>
    @endif

    @auth
        @foreach(app(\App\Http\Controllers\Client\WithdrawalController::class)->openOrders() as $withdrawable)
            <div class="pn-alert pn-alert-info">
                <span>
                    {{ __('client.withdrawal.banner', ['order' => $withdrawable->order_num, 'date' => $withdrawable->created_at->format(date_fmt()), 'until' => $withdrawable->created_at->copy()->addDays(\App\Http\Controllers\Client\WithdrawalController::DAYS)->format(date_fmt())]) }}
                    <a href="{{ route('client.withdrawal.show', $withdrawable) }}" style="text-decoration:underline;font-weight:600;">{{ __('client.withdrawal.link') }}</a>
                </span>
            </div>
        @endforeach
    @endauth

    @yield("content")
</div>

<footer class="pn-footer">
    <span>&copy; {{ date("Y") }} {{ company_name() }}. {{ __('client.footer.all_rights_reserved') }}</span>
    &nbsp;&middot;&nbsp;
    <a href="{{ route("client.contact") }}">{{ __('client.nav.contact') }}</a>
    &nbsp;&middot;&nbsp;
    <a href="{{ route("client.announcements.index") }}">{{ __('client.nav.announcements') }}</a>
    @if(kb_enabled())
    &nbsp;&middot;&nbsp;
    <a href="{{ route("client.kb.index") }}">{{ __('client.nav.knowledge_base') }}</a>
    @endif
</footer>

@yield("scripts")
@stack('scripts')
<script>
// Fold the bar into the menu button when it does not fit the window.
(function () {
    var bar = document.querySelector(".pn-navbar"), inner = bar && bar.querySelector(".pn-navbar-inner");
    if (!inner) return;
    function fit() {
        bar.classList.remove("pn-compact");
        if (inner.scrollWidth > inner.clientWidth + 1) bar.classList.add("pn-compact");
    }
    fit();
    window.addEventListener("resize", fit);
    window.addEventListener("load", fit);
})();
// Dropdown click toggle for mobile/touch
document.querySelectorAll(".pn-nav-item > .pn-nav-link, .pn-nav-item > button.pn-nav-link").forEach(function(link) {
    link.addEventListener("click", function(e) {
        var item = this.closest(".pn-nav-item");
        if (item.querySelector(".pn-dropdown")) {
            e.preventDefault();
            document.querySelectorAll(".pn-nav-item.open").forEach(function(el) {
                if (el !== item) el.classList.remove("open");
            });
            item.classList.toggle("open");
        }
    });
});
document.addEventListener("click", function(e) {
    if (!e.target.closest(".pn-nav-item")) {
        document.querySelectorAll(".pn-nav-item.open").forEach(function(el) { el.classList.remove("open"); });
    }
});
</script>

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
<script>
function toggleDarkMode(){var d=document.documentElement.getAttribute('data-theme')==='dark';var n=d?'light':'dark';document.documentElement.setAttribute('data-theme',n);document.cookie='pnlcs_theme='+n+';path=/;max-age=31536000;SameSite=Lax';var li=document.getElementById('lightIcon'),di=document.getElementById('darkIcon');if(li&&di){li.style.display=d?'':'none';di.style.display=d?'none':'';}}
(function(){var m=document.cookie.match(/pnlcs_theme=(\w+)/);if(m&&m[1]==='dark'){document.documentElement.setAttribute('data-theme','dark');var li=document.getElementById('lightIcon'),di=document.getElementById('darkIcon');if(li)li.style.display='';if(di)di.style.display='none';}})();
</script>
{!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
<script>
document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('form').forEach(function(f){
        f.addEventListener('submit',function(){
            var btn=f.querySelector('button[type=submit],input[type=submit]');
            if(btn&&!btn.disabled){btn.disabled=true;btn.classList.add('submitting');
            setTimeout(function(){btn.disabled=false;btn.classList.remove('submitting');},5000);}
        });
    });
});
</script>
