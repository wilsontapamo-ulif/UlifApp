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
    display:inline-block;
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
    left:2px;
    bottom:0;
    width:48px;
    height:3px;
    border-radius:2px;
    background:var(--primary);
}
.page_services .row_intro .titre_section::after{
    left:0;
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
/* Single, centered card holding the "Plus de 8 types de formations" block
   (image + list + button). Alone on its line, distinct from the
   pricing-style service_card used for coaching/seminaires below.
   Sober shadow — professional, not flashy. */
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
/* Cards sit on the same line on desktop and wrap onto new lines as space
   runs out, collapsing to a single column on mobile. */
.page_services .card_grid{
    display:flex;
    flex-wrap:wrap;
    align-items:stretch;
    gap:30px;
}

/* Each card: vertical stack — image on top, then title, text/list,
   and the button pinned to the bottom of the card. Pricing-card style. */
.page_services .service_card{
    flex:1 1 300px;
    max-width:380px;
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
    border-color:rgba(224,150,32,.25);
}

.page_services .service_card .card_media{
    line-height:0;
    overflow:hidden;
}
.page_services .service_card .card_media img{
    width:100%;
    height:210px;
    object-fit:cover;
    display:block;
    transition:transform .5s ease;
}
.page_services .service_card:hover .card_media img{
    transform:scale(1.05);
}

.page_services .service_card .card_body{
    display:flex;
    flex-direction:column;
    flex:1 1 auto;
    padding:30px 28px 28px;
    text-align:center;
}
.page_services .service_index{
    display:block;
    font-size:12.5px;
    font-weight:700;
    letter-spacing:.12em;
    text-transform:uppercase;
    color:var(--primary-dark);
    margin-bottom:8px;
}
.page_services .service_card .card_body .titre_section{
    font-size:20px;
    padding-bottom:12px;
    margin-bottom:14px;
    align-self:center;
}
.page_services .service_card .card_body .titre_section::after{
    left:50%;
    transform:translateX(-50%);
}
.page_services .service_card .card_body p{
    text-align:left;
}
.page_services .service_card .card_body .card_text{
    flex:1 1 auto;
    margin-bottom:20px;
}
.page_services .service_card .card_body .card_text ol li,
.page_services .service_card .card_body .card_text ul li{
    border-bottom:none;
    padding:6px 0 6px 26px;
}
.page_services .service_card .card_body .card_cta{
    margin-top:auto;
    text-align:center;
}

.page_services .contact_block{
    margin-top:6px;
    margin-bottom:18px;
    padding:16px 18px;
    background:var(--primary-soft);
    border-left:3px solid var(--primary);
    border-radius:10px;
    text-align:left;
}
.page_services .contact_block h5{
    font-weight:800;
    color:var(--ink);
    margin-bottom:8px;
    font-size:14.5px;
}
.page_services .contact_block strong{
    color:var(--primary-dark);
}
.page_services .contact_block p{
    font-size:14px;
}
.page_services .contact_block ul{
    margin:6px 0;
}
.page_services .contact_block ul li{
    border-bottom:none;
    padding:3px 0 3px 26px;
    font-weight:600;
    color:var(--ink);
    font-size:14px;
}

/* ---------- SCROLL REVEAL ---------- */
/* Formations: row_intro and formation_card each reveal as their own
   block (image/text inside formation_card move together as one unit).
   Coaching/Seminaires: each card is its own reveal unit — cards on the
   same row enter together, and on mobile each card (its own row)
   animates individually. */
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
    .page_services .service_card{
        flex:1 1 100%;
        max-width:none;
    }
}
</style>

<!-- ============ HERO ============ -->
<div class="hero_services">
    <div class="hero_inner">
        <div class="container">
            <span class="hero_eyebrow"><?=t("discover")?></span>
            <h1><?=t("services_hero_title")?></h1>
            <p><?=t("services_hero_subtitle")?></p>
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
                <div class="card_media">
                    <img class="img-fluid" src="<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>" alt="img_about">
                </div>
                <div class="card_body">
                    <span class="service_index">01</span>
                    <h2 class="titre_section"><?=t("c1")?></h2>
                    <div class="card_text">
                        <p><?=t("cd1")?></p>
                    </div>
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                    </div>
                </div>
            </div>

            <!-- Coaching entreprises -->
            <div class="service_card reveal">
                <div class="card_media">
                    <img class="img-fluid" src="<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>" alt="img_about">
                </div>
                <div class="card_body">
                    <span class="service_index">02</span>
                    <h2 class="titre_section"><?=t("c2")?></h2>
                    <div class="card_text">
                        <p><?=t("cd2")?></p>
                        <ul>
                            <li><?=t("cd21")?></li>
                            <li><?=t("cd22")?></li>
                            <li><?=t("cd23")?></li>
                            <li><?=t("cd24")?></li>
                        </ul>
                        <p><?=t("cd25")?></p>
                    </div>
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                    </div>
                </div>
            </div>

            <!-- Seminaires -->
            <div class="service_card reveal">
                <div class="card_media">
                    <img class="img-fluid" src="<?=base_url().'importations/assets/img/seminaires.jpg'?>" alt="img_about">
                </div>
                <div class="card_body">
                    <span class="service_index">03</span>
                    <h2 class="titre_section"><?=t("seminars_part")?></h2>
                    <div class="card_text">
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
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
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