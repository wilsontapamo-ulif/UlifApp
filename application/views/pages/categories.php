<div class="page_services">

<style>
.page_services{
    --primary:#E09620;
    --primary-dark:#b9760f;
    --primary-soft:#fdf1de;
    --ink:#22242a;
    --ink-soft:#5b5f6a;
    --bg-alt:#f7f7f9;
    --radius:14px;
    --shadow:0 10px 30px rgba(20,20,30,.08);
    --shadow-hover:0 18px 42px rgba(20,20,30,.13);
    color:var(--ink);
    overflow-x:hidden;
    margin-top:0 !important;
    padding-top:0 !important;
}

/* ---------- HERO ---------- */
.page_services .hero_services{
    position:relative;
    min-height:340px;
    display:flex;
    align-items:center;
    background:#1b1c20 url('<?=base_url().'importations/assets/img/service.png'?>') center center / cover no-repeat;
}
.page_services .hero_services::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(115deg, rgba(15,15,18,.82) 0%, rgba(15,15,18,.55) 55%, rgba(224,150,32,.35) 100%);
}
.page_services .hero_services .hero_inner{
    position:relative;
    z-index:2;
    width:100%;
    padding:90px 0 70px;
}
.page_services .hero_eyebrow{
    display:inline-block;
    font-size:13px;
    letter-spacing:.14em;
    text-transform:uppercase;
    color:var(--primary);
    font-weight:700;
    margin-bottom:14px;
}
.page_services .hero_services h1{
    color:#fff;
    font-weight:800;
    font-size:clamp(30px, 4vw, 46px);
    line-height:1.15;
    margin-bottom:16px;
}
.page_services .hero_services p{
    color:rgba(255,255,255,.85);
    font-size:clamp(15px, 1.6vw, 18px);
    max-width:560px;
    margin:0;
}

/* ---------- SHARED ---------- */
.page_services section{
    padding:70px 0;
}
.page_services section.alt{
    background:var(--bg-alt);
}
.page_services .eyebrow{
    display:inline-flex;
    align-items:center;
    gap:8px;
    font-size:12.5px;
    font-weight:700;
    letter-spacing:.12em;
    text-transform:uppercase;
    color:var(--primary-dark);
    margin-bottom:10px;
}
.page_services .eyebrow::before{
    content:"";
    width:22px;
    height:2px;
    background:var(--primary);
    display:inline-block;
}

.page_services .titre_section{
    position:relative;
    display:inline-block !important;
    text-align:left !important;
    width:fit-content;
    max-width:100%;
    font-weight:800;
    font-size:clamp(24px, 3vw, 32px);
    color:var(--ink);
    line-height:1.25;
    padding-bottom:16px;
    margin-bottom:20px;
}
.page_services .titre_section::after{
    content:"";
    position:absolute;
    left:0;
    bottom:0;
    width:48px;
    height:3px;
    border-radius:2px;
    background:var(--primary);
}

.page_services p{
    color:var(--ink-soft);
    line-height:1.75;
    font-size:15.5px;
}
.page_services ol,
.page_services ul{
    margin:0;
    padding-left:0;
    list-style:none;
    text-align:left;
}
.page_services ol li,
.page_services ul li{
    position:relative;
    padding:10px 0 10px 30px;
    color:var(--ink-soft);
    line-height:1.6;
    border-bottom:1px solid rgba(0,0,0,.06);
}
.page_services ol li:last-child,
.page_services ul li:last-child{
    border-bottom:none;
}
.page_services ol li::before{
    content:"✓";
    position:absolute;
    left:0;
    top:10px;
    width:20px;
    height:20px;
    color:var(--primary);
    font-weight:800;
    font-size:14px;
}
.page_services ul li::before{
    content:"";
    position:absolute;
    left:2px;
    top:19px;
    width:7px;
    height:7px;
    border-radius:50%;
    background:var(--primary);
}

.page_services .media_frame{
    position:relative;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:var(--shadow);
    line-height:0;
}
.page_services .media_frame img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:transform .5s ease;
}
.page_services .media_frame:hover img{
    transform:scale(1.04);
}

.page_services .btn_join_us{
    background:var(--primary);
    border:1px solid var(--primary);
    color:#fff !important;
    font-weight:700;
    padding:12px 30px;
    border-radius:8px;
    letter-spacing:.02em;
    box-shadow:none;
    transition:background .2s ease, border-color .2s ease;
    display:inline-block;
}
.page_services .btn_join_us:hover{
    background:var(--primary-dark);
    border-color:var(--primary-dark);
    color:#fff;
    text-decoration:none;
}

.page_services .row_intro{
    margin-bottom:36px;
}

/* ---------- FORMATIONS CONTENT CARD ---------- */
.page_services .formation_card{
    max-width:980px;
    margin:0 auto;
    display:flex;
    align-items:center;
    gap:56px;
    background:#fff;
    border:1px solid rgba(20,20,30,.06);
    border-radius:var(--radius);
    box-shadow:0 8px 26px rgba(20,20,30,.07);
    padding:44px;
    transition:box-shadow .3s ease, transform .3s ease;
}
.page_services .formation_card:hover{
    box-shadow:0 14px 34px rgba(20,20,30,.1);
    transform:translateY(-4px);
}
.page_services .formation_card .col_media,
.page_services .formation_card .col_text{
    flex:1 1 0;
    min-width:0;
}
.page_services .formation_card .media_frame{
    box-shadow:none;
}

/* ---------- CARD GRID (coaching / seminaires) ---------- */
.page_services .card_grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:26px;
    align-items:stretch;
    max-width:1120px;
    margin:0 auto;
}

.page_services .service_card{
    position:relative;
    height:100%;
    display:flex;
    flex-direction:column;
    background:#fff;
    border:1px solid rgba(20,20,30,.06);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    overflow:hidden;
    transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.page_services .service_card:hover{
    transform:translateY(-6px);
    box-shadow:var(--shadow-hover);
    border-color:rgba(224,150,32,.22);
}

/* ---- Card header: image with overlay, number on the left ---- */
.page_services .card_header{
    position:relative;
    height:172px;
    flex-shrink:0;
    overflow:hidden;
}
.page_services .card_header::before{
    content:"";
    position:absolute;
    inset:0;
    z-index:1;
    background:linear-gradient(180deg, rgba(0,0,0,.5) 0%, rgba(0,0,0,.22) 55%, rgba(0,0,0,.12) 100%);
}
.page_services .card_header .card_header_bg{
    position:absolute;
    inset:0;
    z-index:0;
    background-size:cover;
    background-position:center;
    transition:transform .6s ease;
}
.page_services .service_card:hover .card_header .card_header_bg{
    transform:scale(1.06);
}
.page_services .card_header_content{
    position:relative;
    z-index:2;
    height:100%;
    padding:16px 16px;
    display:flex;
    align-items:flex-start;
    justify-content:flex-start;
}
.page_services .card_number{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:32px;
    height:32px;
    border-radius:50%;
    background:#fff;
    color:var(--primary);
    font-size:12.5px;
    font-weight:800;
    letter-spacing:.02em;
    box-shadow:0 2px 8px rgba(0,0,0,.2);
    flex-shrink:0;
}

/* ---- Card body: title + CTA row (Contactez-nous + Voir plus) ---- */
.page_services .service_card .card_body{
    display:flex;
    flex-direction:column;
    flex:1 1 auto;
    padding:22px 24px 24px;
    text-align:left;
}
.page_services .service_card .card_body .titre_section{
    font-size:19px;
    padding-bottom:10px;
    margin-bottom:0;
}

.page_services .service_card .card_body .card_cta{
    margin-top:auto;
    padding-top:18px;
    display:flex;
    align-items:stretch;
    justify-content:space-between;
    gap:12px;
    flex-wrap:nowrap;
    text-align:left;
}

/* Les deux boutons partagent EXACTEMENT le même modèle de boîte
   (hauteur, line-height, box-sizing, centrage interne) pour éviter
   tout décalage vertical causé par des styles externes qui pourraient
   s'appliquer au bouton "Contactez-nous". */
.page_services .service_card .card_body .card_cta .btn_join_us,
.page_services .service_card .card_body .card_cta .card_more_btn{
    box-sizing:border-box !important;
    height:42px !important;
    min-height:42px !important;
    max-height:42px !important;
    margin:0 !important;
    line-height:1 !important;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    vertical-align:middle !important;
}

.page_services .service_card .card_body .card_cta .btn_join_us{
    padding:0 22px !important;
    font-size:14px !important;
    flex-shrink:1;
    white-space:nowrap;
}

.page_services .card_more_btn{
    gap:6px;
    padding:0 14px !important;
    background:transparent;
    border:1px solid rgba(20,20,30,.16);
    color:var(--ink-soft);
    font-weight:600;
    font-size:13.5px;
    border-radius:8px;
    cursor:pointer;
    white-space:nowrap;
    flex-shrink:0;
    transition:background .2s ease, border-color .2s ease, color .2s ease;
}

.page_services .card_more_btn:hover{
    background:var(--bg-alt);
    border-color:rgba(20,20,30,.28);
    color:var(--ink);
}
.page_services .card_more_btn svg{
    display:block;
    transition:transform .2s ease;
}
.page_services .card_more_btn[aria-expanded="true"] svg{
    transform:rotate(180deg);
}

/* ---------- Detail popover (discrete, anchored under the trigger) ---------- */
.page_services .card_popover{
    position:fixed;
    z-index:1000;
    width:320px;
    max-width:calc(100vw - 32px);
    max-height:70vh;
    overflow-y:auto;
    -webkit-overflow-scrolling:touch;
    background:#fff;
    border-radius:14px;
    border-top:3px solid var(--primary);
    box-shadow:0 18px 46px rgba(20,20,30,.2);
    padding:22px 22px 20px;
    text-align:left;
    opacity:0;
    visibility:hidden;
    transform:translateY(6px);
    transition:opacity .2s ease, transform .2s ease, visibility .2s ease;
    pointer-events:none;
}
.page_services .card_popover.is-open{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
    pointer-events:auto;
}
.page_services .card_popover_close{
    position:absolute;
    top:14px;
    right:14px;
    width:28px;
    height:28px;
    border-radius:50%;
    border:none;
    background:var(--bg-alt);
    color:var(--ink-soft);
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    transition:background .2s ease, color .2s ease;
}
.page_services .card_popover_close:hover{
    background:var(--primary-soft);
    color:var(--primary-dark);
}
.page_services .card_popover_title{
    font-weight:800;
    font-size:16.5px;
    color:var(--ink);
    margin:0 30px 12px 0;
}
.page_services .card_popover p{
    font-size:14.5px;
    line-height:1.7;
    margin-bottom:10px;
}
.page_services .card_popover ul li,
.page_services .card_popover ol li{
    font-size:14px;
    line-height:1.6;
    padding:6px 0 6px 24px;
    border-bottom:none;
}

.page_services .contact_block{
    margin-top:8px;
    margin-bottom:0;
    padding:14px 16px;
    background:var(--primary-soft);
    border-left:3px solid var(--primary);
    border-radius:8px;
    text-align:left;
}
.page_services .contact_block h5{
    font-weight:800;
    color:var(--ink);
    margin-bottom:7px;
    font-size:14.5px;
}
.page_services .contact_block strong{
    color:var(--primary-dark);
}
.page_services .contact_block p{
    font-size:14.5px;
    margin-bottom:5px;
}
.page_services .contact_block ul{
    margin:5px 0;
}
.page_services .contact_block ul li{
    border-bottom:none;
    padding:3px 0 3px 22px;
    font-weight:600;
    color:var(--ink);
    font-size:14.5px;
}

/* ---------- SCROLL REVEAL ---------- */
.page_services .reveal{
    opacity:0;
    transform:translateY(28px);
    transition:opacity .7s ease, transform .7s ease;
}
.page_services .reveal.is-visible{
    opacity:1;
    transform:translateY(0);
}

@media (prefers-reduced-motion: reduce){
    .page_services .reveal{
        opacity:1;
        transform:none;
        transition:none;
    }
    .page_services .card_popover{
        transition:none;
    }
}

/* ---------- RESPONSIVE ---------- */
@media (max-width:991px){
    .page_services .formation_card{
        flex-direction:column;
        gap:28px;
        text-align:left;
        padding:32px;
    }
    .page_services section{
        padding:56px 0;
    }
}
@media (max-width:767px){
    .page_services .card_grid{
        display:flex;
        flex-direction:column;
        align-items:stretch;
    }
    .page_services .service_card{
        height:auto;
    }
    /* Boutons un peu réduits dès que les cartes passent en pleine largeur */
    .page_services .service_card .card_body .card_cta .btn_join_us,
    .page_services .service_card .card_body .card_cta .card_more_btn{
        height:40px !important;
        min-height:40px !important;
        max-height:40px !important;
    }
    .page_services .service_card .card_body .card_cta .btn_join_us{
        padding:0 18px !important;
        font-size:13.5px !important;
    }
    .page_services .card_more_btn{
        padding:0 12px !important;
        font-size:13px;
    }
}
@media (max-width:575px){
    .page_services .hero_services{
        min-height:260px;
    }
    .page_services .hero_services .hero_inner{
        padding:60px 0 44px;
    }
    .page_services section{
        padding:44px 0;
    }
    .page_services .formation_card{
        padding:24px;
    }
    .page_services .card_grid{
        gap:22px;
    }
    .page_services .card_header{
        height:150px;
    }
    .page_services .card_popover{
        width:calc(100vw - 32px);
    }
    .page_services .service_card .card_body .card_cta{
        gap:8px;
    }
    /* Boutons encore plus compacts sur très petit écran */
    .page_services .service_card .card_body .card_cta .btn_join_us,
    .page_services .service_card .card_body .card_cta .card_more_btn{
        height:36px !important;
        min-height:36px !important;
        max-height:36px !important;
    }
    .page_services .service_card .card_body .card_cta .btn_join_us{
        padding:0 14px !important;
        font-size:12.5px !important;
    }
    .page_services .card_more_btn{
        padding:0 10px !important;
        font-size:12px;
        gap:4px;
    }
    .page_services .card_more_btn svg{
        width:12px;
        height:12px;
    }
}
</style>

<!-- ============ HERO ============ -->
<div class="hero_services">
    <div class="hero_inner">
        <div class="container">
            <span class="hero_eyebrow"><?=t("discover")?></span>
            <h1><?="Nos services"?></h1>
            <p><?=t("Découvrez nos services")?></p>
        </div>
    </div>
</div>

<!-- ============ FORMATIONS ============ -->
<section>
    <div class="container">
        <div class="row_intro reveal">
            <span class="eyebrow"><?=t("discover")?></span><br/>
            <h2 class="titre_section"><?=t("discover_cats")?></h2>
        </div>

        <div class="formation_card reveal">
            <div class="col_media">
                <div class="media_frame">
                    <img class="img-fluid" src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="img_about">
                </div>
            </div>
            <div class="col_text">
                <h2 class="titre_section"><?=t("more_than_8")?></h2>
                <ol>
                    <li><?=t("t1")?></li>
                    <li><?=t("t2")?></li>
                    <li><?=t("t3")?></li>
                    <li><?=t("t4")?></li>
                    <li><?=t("t5")?></li>
                    <li><?=t("t6")?></li>
                    <li><?=t("t7")?></li>
                    <li><?=t("t8")?></li>
                </ol>
                <p class="text-md-left text-center mt-3">
                    <a href="<?=base_url().$lg.'/shop/'?>" class="btn btn-lg btn_join_us"><?=t("discover")?></a>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============ COACHING / SEMINAIRES (cards) ============ -->
<section class="alt">
    <div class="container">
        <div class="row_intro reveal">
            <span class="eyebrow"><?=t("contact_us_2")?></span><br/>
            <h2 class="titre_section"><?=t("need_a_coach")?></h2>
        </div>

        <div class="card_grid">

            <!-- Coaching personnel -->
            <div class="service_card reveal">
                <div class="card_header">
                    <div class="card_header_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>')"></div>
                    <div class="card_header_content">
                        <span class="card_number">01</span>
                    </div>
                </div>
                <div class="card_body">
                    <h2 class="titre_section"><?=t("c1")?></h2>
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        <button type="button" class="card_more_btn" aria-expanded="false" aria-label="Voir plus"
                                data-popover-target="popover-coaching-personnel"
                                onclick="togglePopover('popover-coaching-personnel')"
                                onmouseenter="hoverOpenPopover('popover-coaching-personnel')"
                                onmouseleave="hoverMaybeClosePopover('popover-coaching-personnel')">
                            <span>Voir plus</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Coaching entreprises -->
            <div class="service_card reveal">
                <div class="card_header">
                    <div class="card_header_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>')"></div>
                    <div class="card_header_content">
                        <span class="card_number">02</span>
                    </div>
                </div>
                <div class="card_body">
                    <h2 class="titre_section"><?=t("c2")?></h2>
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        <button type="button" class="card_more_btn" aria-expanded="false" aria-label="Voir plus"
                                data-popover-target="popover-coaching-entreprises"
                                onclick="togglePopover('popover-coaching-entreprises')"
                                onmouseenter="hoverOpenPopover('popover-coaching-entreprises')"
                                onmouseleave="hoverMaybeClosePopover('popover-coaching-entreprises')">
                            <span>Voir plus</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Seminaires -->
            <div class="service_card reveal">
                <div class="card_header">
                    <div class="card_header_bg" style="background-image:url('<?=base_url().'importations/assets/img/seminaires.jpg'?>')"></div>
                    <div class="card_header_content">
                        <span class="card_number">03</span>
                    </div>
                </div>
                <div class="card_body">
                    <h2 class="titre_section"><?=t("seminars_part")?></h2>
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        <button type="button" class="card_more_btn" aria-expanded="false" aria-label="Voir plus"
                                data-popover-target="popover-seminaires"
                                onclick="togglePopover('popover-seminaires')"
                                onmouseenter="hoverOpenPopover('popover-seminaires')"
                                onmouseleave="hoverMaybeClosePopover('popover-seminaires')">
                            <span>Voir plus</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============ DETAIL POPOVERS (outside the cards, viewport-fixed, positioned via JS) ============ -->
<div class="card_popover" id="popover-coaching-personnel"
     onmouseenter="cancelPopoverClose()" onmouseleave="hoverMaybeClosePopover('popover-coaching-personnel')">
    <button type="button" class="card_popover_close" aria-label="Fermer" onclick="closePopover('popover-coaching-personnel')">
        <svg width="12" height="12" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 5L15 15M15 5L5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    </button>
    <h3 class="card_popover_title"><?=t("c1")?></h3>
    <p><?=t("cd1")?></p>
</div>

<div class="card_popover" id="popover-coaching-entreprises"
     onmouseenter="cancelPopoverClose()" onmouseleave="hoverMaybeClosePopover('popover-coaching-entreprises')">
    <button type="button" class="card_popover_close" aria-label="Fermer" onclick="closePopover('popover-coaching-entreprises')">
        <svg width="12" height="12" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 5L15 15M15 5L5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    </button>
    <h3 class="card_popover_title"><?=t("c2")?></h3>
    <p><?=t("cd2")?></p>
    <ul>
        <li><?=t("cd21")?></li>
        <li><?=t("cd22")?></li>
        <li><?=t("cd23")?></li>
        <li><?=t("cd24")?></li>
    </ul>
    <p><?=t("cd25")?></p>
</div>

<div class="card_popover" id="popover-seminaires"
     onmouseenter="cancelPopoverClose()" onmouseleave="hoverMaybeClosePopover('popover-seminaires')">
    <button type="button" class="card_popover_close" aria-label="Fermer" onclick="closePopover('popover-seminaires')">
        <svg width="12" height="12" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 5L15 15M15 5L5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    </button>
    <h3 class="card_popover_title"><?=t("seminars_part")?></h3>
    <p><?=t("sp_1")?></p>
    <div class="contact_block">
        <h5><?=t("contact_us_2")?></h5>
        <p class="mb-1"><?=t("sp_2")?> <strong>contact@ulif.app</strong></p>
        <p class="mb-1"><?=t("call")?></p>
        <ul>
            <li>(+237) 655 662 728</li>
            <li>(+237) 651 648 287</li>
        </ul>
        <p class="mb-0"><?=t("call_2")?></p>
    </div>
</div>

<script>
var openPopoverId = null;
var popoverCloseTimer = null;

function isFinePointer(){
    return window.matchMedia('(hover:hover) and (pointer:fine)').matches;
}

function getPopoverTrigger(id){
    return document.querySelector('[data-popover-target="' + id + '"]');
}

function positionPopover(id){
    var popover = document.getElementById(id);
    var btn = getPopoverTrigger(id);
    if(!popover || !btn) return;

    var rect = btn.getBoundingClientRect();
    var popoverWidth = popover.offsetWidth || 320;
    var viewportWidth = window.innerWidth;
    var viewportHeight = window.innerHeight;

    var left = rect.right - popoverWidth;
    if(left < 12) left = 12;
    if(left + popoverWidth > viewportWidth - 12) left = viewportWidth - popoverWidth - 12;

    var top = rect.bottom + 10;
    var estimatedHeight = popover.offsetHeight || 200;
    if(top + estimatedHeight > viewportHeight - 12){
        top = rect.top - estimatedHeight - 10;
        if(top < 12) top = 12;
    }

    popover.style.left = left + 'px';
    popover.style.top = top + 'px';
}

function openPopover(id){
    closeAllPopovers(id);
    var popover = document.getElementById(id);
    if(!popover) return;
    popover.classList.add('is-open');
    positionPopover(id);
    // Toujours démarrer le contenu en haut, jamais scrollé automatiquement en bas
    popover.scrollTop = 0;
    openPopoverId = id;
    var btn = getPopoverTrigger(id);
    if(btn){ btn.setAttribute('aria-expanded', 'true'); }
}

function closePopover(id){
    var popover = document.getElementById(id);
    if(!popover) return;
    popover.classList.remove('is-open');
    var btn = getPopoverTrigger(id);
    if(btn){ btn.setAttribute('aria-expanded', 'false'); }
    if(openPopoverId === id){ openPopoverId = null; }
}

function closeAllPopovers(exceptId){
    document.querySelectorAll('.page_services .card_popover.is-open').forEach(function(p){
        if(p.id !== exceptId){ closePopover(p.id); }
    });
}

function togglePopover(id){
    var popover = document.getElementById(id);
    if(!popover) return;
    if(popover.classList.contains('is-open')){
        closePopover(id);
    } else {
        openPopover(id);
    }
}

function cancelPopoverClose(){
    if(popoverCloseTimer){
        clearTimeout(popoverCloseTimer);
        popoverCloseTimer = null;
    }
}

function hoverOpenPopover(id){
    if(!isFinePointer()) return;
    cancelPopoverClose();
    openPopover(id);
}
function hoverMaybeClosePopover(id){
    if(!isFinePointer()) return;
    cancelPopoverClose();
    popoverCloseTimer = setTimeout(function(){
        closePopover(id);
    }, 250);
}

document.addEventListener('click', function(e){
    if(!openPopoverId) return;
    var popover = document.getElementById(openPopoverId);
    var btn = getPopoverTrigger(openPopoverId);
    var clickedInsidePopover = popover && popover.contains(e.target);
    var clickedTrigger = btn && btn.contains(e.target);
    if(!clickedInsidePopover && !clickedTrigger){
        closePopover(openPopoverId);
    }
});

// Ferme le popover si on scrolle la PAGE, mais pas si le scroll se
// produit à l'intérieur du popover lui-même (sinon il se fermait tout
// seul dès qu'on essayait de lire son contenu en scrollant).
window.addEventListener('scroll', function(e){
    if(!openPopoverId) return;
    var popover = document.getElementById(openPopoverId);
    if(popover && e.target && (e.target === popover || (popover.contains && popover.contains(e.target)))){
        return;
    }
    closePopover(openPopoverId);
}, true);

window.addEventListener('resize', function(){
    if(openPopoverId){ closePopover(openPopoverId); }
});

document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && openPopoverId){
        closePopover(openPopoverId);
    }
});

(function(){
    var items = document.querySelectorAll('.page_services .reveal');
    if(!('IntersectionObserver' in window)){
        items.forEach(function(el){ el.classList.add('is-visible'); });
        return;
    }
    var observer = new IntersectionObserver(function(entries, obs){
        entries.forEach(function(entry){
            if(entry.isIntersecting){
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold:0.15, rootMargin:'0px 0px -60px 0px' });

    items.forEach(function(el){ observer.observe(el); });
})();
</script>

</div>