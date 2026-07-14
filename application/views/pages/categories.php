<div class="page_services">

<style>
.page_services {
    --primary: #E09620;
    --primary-dark: #b9760f;
    --primary-soft: #fdf1de;
    --ink: #22242a;
    --ink-soft: #5b5f6a;
    --bg-alt: #f7f7f9;
    --radius: 14px;
    --shadow: 0 10px 30px rgba(20,20,30,.08);
    --shadow-hover: 0 18px 42px rgba(20,20,30,.13);
    color: var(--ink);
    overflow-x: hidden;
    margin-top: 0 !important;
    padding-top: 0 !important;
}

/* ---------- HERO REDESIGN ---------- */
/* Aligné avec le hero À propos : même hauteur min + mêmes paddings. */
body:has(.hero_services_v2) .ulif_header_flow_spacer {
    height: 0 !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden;
}
.page_services .hero_services_v2 {
    position: relative;
    min-height: 560px;
    display: flex;
    align-items: center;
    background-position: center 25%;
    background-size: cover;
    background-repeat: no-repeat;
    overflow: hidden;
    padding: 100px 0 60px;
}
.page_services .hero_services_v2::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 0;
    background: linear-gradient(105deg, rgba(18, 19, 22, 0.96) 0%, rgba(18, 19, 22, 0.88) 48%, rgba(18, 19, 22, 0.58) 100%);
}
.page_services .hero_services_v2 > .container {
    position: relative;
    z-index: 1;
}
.page_services .hero_services_v2 .services_hero_grid_bg {
    position: absolute;
    inset: 0;
    opacity: 0.05;
    background-size: 30px 30px;
    background-image: 
        linear-gradient(to right, #ffffff 1px, transparent 1px),
        linear-gradient(to bottom, #ffffff 1px, transparent 1px);
}
.page_services .hero_services_v2 .glowing_blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.35;
    animation: blob-pulse 10s infinite alternate ease-in-out;
}
.page_services .hero_services_v2 .glowing_blob_1 {
    width: 300px;
    height: 300px;
    background: var(--primary);
    top: -50px;
    right: 5%;
}
.page_services .hero_services_v2 .glowing_blob_2 {
    width: 250px;
    height: 250px;
    background: #8a5a10;
    bottom: -50px;
    left: 5%;
    animation-delay: -5s;
}
@keyframes blob-pulse {
    0% { transform: scale(1) translate(0, 0); opacity: 0.25; }
    50% { transform: scale(1.2) translate(30px, -20px); opacity: 0.4; }
    100% { transform: scale(0.9) translate(-10px, 30px); opacity: 0.2; }
}
.page_services .hero_services_v2 .hero_left_text {
    text-align: left;
    position: relative;
    z-index: 2;
}
.page_services .hero_services_v2 .hero_eyebrow_badge {
    display: inline-block;
    padding: 6px 18px;
    background: rgba(224, 150, 32, 0.15);
    border: 1px solid rgba(224, 150, 32, 0.3);
    color: var(--primary);
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(224,150,32,0.1);
}
.page_services .hero_services_v2 h1 {
    color: #fff;
    font-weight: 800;
    font-size: clamp(32px, 4.5vw, 48px);
    line-height: 1.15;
    margin-bottom: 20px;
    letter-spacing: -0.02em;
    text-align: left;
}

/* Typing reveal span setup */
.page_services .hero_services_v2 .services_hero_title_reveal span {
    display: inline-block;
    opacity: 0;
    transform: translateY(12px) scale(0.9);
    filter: blur(4px);
    transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                filter 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.page_services .hero_services_v2 .services_hero_title_reveal span.animated {
    opacity: 1;
    transform: translateY(0) scale(1);
    filter: blur(0);
}

.page_services .hero_services_v2 .hero_subtitle {
    color: #fff;
    font-size: clamp(16px, 2vw, 20px);
    font-weight: 600;
    line-height: 1.4;
    margin-bottom: 16px;
    text-align: left;
    background: linear-gradient(90deg, #ffffff, rgba(255, 255, 255, 0.7));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.page_services .hero_services_v2 .hero_description {
    color: rgba(255, 255, 255, 0.65);
    font-size: 15.5px;
    line-height: 1.7;
    margin-bottom: 30px;
    text-align: left;
}
.page_services .hero_services_v2 .btn_hero_cta {
    background: linear-gradient(135deg, var(--primary) 0%, #c8841a 100%);
    border: none;
    padding: 14px 36px;
    font-size: 16px;
    border-radius: 10px;
    color: #fff !important;
    font-weight: 700;
    box-shadow: 0 8px 24px rgba(224, 150, 32, 0.3);
    transition: all 0.3s ease;
    display: inline-block;
    text-decoration: none;
}
.page_services .hero_services_v2 .btn_hero_cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(224, 150, 32, 0.45);
}

/* Floating Images right column */
.page_services .hero_services_v2 .hero_right_images {
    position: relative;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.page_services .hero_services_v2 .floating_hero_images {
    position: relative;
    width: 100%;
    height: 100%;
}

/* Entrance wrapper for staggered slide-in from the right */
.page_services .hero_services_v2 .floating_img_entrance {
    position: absolute;
    opacity: 0;
    animation: slide-in-from-right 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.page_services .hero_services_v2 .floating_img_entrance_1 {
    width: 260px;
    height: 170px;
    top: 5%;
    left: 8%;
    z-index: 2;
    animation-delay: 0.2s;
}
.page_services .hero_services_v2 .floating_img_entrance_2 {
    width: 220px;
    height: 150px;
    bottom: 5%;
    right: 8%;
    z-index: 3;
    animation-delay: 0.5s;
}
.page_services .hero_services_v2 .floating_img_entrance_3 {
    width: 190px;
    height: 130px;
    top: 40%;
    left: 45%;
    z-index: 1;
    animation-delay: 0.8s;
}

@keyframes slide-in-from-right {
    0% {
        opacity: 0;
        transform: translateX(180px) scale(0.85);
        filter: blur(8px);
    }
    100% {
        opacity: 1;
        transform: translateX(0) scale(1);
        filter: blur(0);
    }
}

/* Floating card styling inside entrance wrapper */
.page_services .hero_services_v2 .floating_img_card {
    width: 100%;
    height: 100%;
    position: relative;
    border-radius: var(--radius);
    border: 2px solid rgba(224, 150, 32, 0.4);
    box-shadow: 0 15px 35px rgba(0,0,0,0.35), 0 0 15px rgba(224, 150, 32, 0.2);
    overflow: hidden;
    background: #1b1c20;
    transition: transform 0.5s ease;
}
.page_services .hero_services_v2 .floating_img_card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.85;
}
.page_services .hero_services_v2 .floating_img_card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(125deg, transparent 30%, rgba(255, 255, 255, 0.15) 40%, rgba(255, 255, 255, 0.25) 50%, transparent 60%);
    transform: translateX(-100%);
    animation: shimmer-effect 4s infinite linear;
    z-index: 1;
}
@keyframes shimmer-effect {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.page_services .hero_services_v2 .floating_img_entrance_1 .floating_img_card {
    animation: float-drift-1 6s infinite alternate ease-in-out;
}
.page_services .hero_services_v2 .floating_img_entrance_2 .floating_img_card {
    animation: float-drift-2 7s infinite alternate ease-in-out;
}
.page_services .hero_services_v2 .floating_img_entrance_3 .floating_img_card {
    animation: float-drift-3 8s infinite alternate ease-in-out;
}
@keyframes float-drift-1 {
    0% { transform: translateY(0) rotate(0deg); }
    100% { transform: translateY(-15px) rotate(2deg); }
}
@keyframes float-drift-2 {
    0% { transform: translateY(0) rotate(0deg); }
    100% { transform: translateY(12px) rotate(-3deg); }
}
@keyframes float-drift-3 {
    0% { transform: translateY(0) rotate(0deg); }
    100% { transform: translateY(-8px) rotate(1deg); }
}

/* ---------- SHARED ---------- */
.page_services section {
    padding: 80px 0;
}
.page_services section.alt {
    background: var(--bg-alt);
}
.page_services .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--primary-dark);
    margin-bottom: 10px;
}
.page_services .eyebrow::before {
    content: "";
    width: 22px;
    height: 2px;
    background: var(--primary);
    display: inline-block;
}

.page_services .titre_section {
    position: relative;
    display: inline-block;
    font-weight: 800;
    font-size: clamp(24px, 3vw, 32px);
    color: var(--ink);
    line-height: 1.25;
    padding-bottom: 16px;
    margin-bottom: 20px;
}
.page_services .titre_section::after {
    content: "";
    position: absolute;
    left: 2px;
    bottom: 0;
    width: 48px;
    height: 3px;
    border-radius: 2px;
    background: var(--primary);
}
.page_services .row_intro .titre_section::after {
    left: 0;
}

/* Centered section-intro variant, styled to echo the slogan header
   right below the hero (pill badge + centered heading). Used only for
   the Coaching/Séminaires intro block below. */
.page_services .row_intro.row_intro_center {
    text-align: center;
}
.page_services .row_intro.row_intro_center.slogan-glass-card {
    max-width: 760px;
    margin: 0 auto 36px;
    padding: 0;
    background: transparent;
    border: 0;
    border-radius: 0;
    box-shadow: none;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
}
.page_services .row_intro.row_intro_center .eyebrow {
    display: inline-flex;
    justify-content: center;
    padding: 8px 24px;
    background: rgba(224, 150, 32, 0.12);
    border: 1px solid rgba(224, 150, 32, 0.08);
    border-radius: 30px;
    color: var(--primary-dark);
    letter-spacing: 2px;
    box-shadow: 0 2px 10px rgba(224, 150, 32, 0.06);
}
.page_services .row_intro.row_intro_center .eyebrow::before {
    display: none;
}
.page_services .row_intro.row_intro_center .eyebrow {
    gap: 8px;
}
.page_services .row_intro.row_intro_center .eyebrow::before {
    content: "\201C";
    display: inline;
    color: var(--primary);
    opacity: 0.65;
}
.page_services .row_intro.row_intro_center .eyebrow::after {
    content: "\201D";
    color: var(--primary);
    opacity: 0.65;
}
/* Titre identique au grand titre juste après le hero (slogan-titre) :
   plus de trait de soulignement, taille agrandie, remplacé par une
   étoile positionnée en dessous. */
.page_services .row_intro.row_intro_center .titre_section {
    display: block;
    margin-top: 4px;
    font-family: inherit;
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    line-height: 1.2;
    color: var(--ink);
    text-transform: none;
    padding-bottom: 0;
    margin-bottom: 0;
}
.page_services .row_intro.row_intro_center .titre_section::after {
    display: none;
}
.page_services .row_intro_star {
    color: var(--primary);
    font-size: 18px;
    margin-top: 16px;
}

.page_services p {
    color: var(--ink-soft);
    line-height: 1.75;
    font-size: 15.5px;
}
.page_services ol,
.page_services ul {
    margin: 0;
    padding-left: 0;
    list-style: none;
    text-align: left;
}
.page_services ol li,
.page_services ul li {
    position: relative;
    padding: 10px 0 10px 30px;
    color: var(--ink-soft);
    line-height: 1.6;
    border-bottom: 1px solid rgba(0,0,0,.06);
}
.page_services ol li:last-child,
.page_services ul li:last-child {
    border-bottom: none;
}
.page_services ol li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 10px;
    width: 20px;
    height: 20px;
    color: var(--primary);
    font-weight: 800;
    font-size: 14px;
}
.page_services ul li::before {
    content: "";
    position: absolute;
    left: 2px;
    top: 19px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--primary);
}

.page_services .btn_join_us {
    background: var(--primary);
    border: 1px solid var(--primary);
    color: #fff !important;
    font-weight: 700;
    padding: 12px 30px;
    border-radius: 8px;
    letter-spacing: .02em;
    box-shadow: none;
    transition: background .2s ease, border-color .2s ease;
    display: inline-block;
}
.page_services .btn_join_us:hover {
    background: var(--primary-dark);
    border-color: var(--primary-dark);
    color: #fff;
    text-decoration: none;
}

.page_services .row_intro {
    margin-bottom: 36px;
}

/* ---------- BENTO GRID & FORMATIONS ---------- */
.page_services .section_formations {
    background-color: #fbf3ea !important;
    position: relative;
    overflow: hidden;
    padding: 90px 0;
    border-top: 3px solid rgba(224, 150, 32, 0.06);
    border-bottom: 3px solid rgba(224, 150, 32, 0.04);
}

/* Graphic elements in background representing wealth / finance */
.page_services .formations_bg_graphic {
    position: absolute;
    color: var(--primary);
    opacity: 0.04;
    pointer-events: none;
    z-index: 0;
}
.page_services .bg_graphic_coin {
    top: 10%;
    left: 5%;
    animation: spin-slow 22s infinite linear;
}
.page_services .bg_graphic_chart {
    bottom: 12%;
    right: 4%;
    animation: bounce-slow 6s infinite alternate ease-in-out;
}
.page_services .bg_graphic_key {
    top: 45%;
    right: 8%;
    transform: rotate(-45deg);
    animation: drift-slow 10s infinite alternate ease-in-out;
}
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
@keyframes bounce-slow {
    0% { transform: translateY(0); }
    100% { transform: translateY(-16px); }
}
@keyframes drift-slow {
    0% { transform: translate(0, 0) rotate(-45deg); }
    100% { transform: translate(12px, -12px) rotate(-38deg); }
}

/* /about Page Title Replica Slogans styling */
.page_services .slogan-badge {
    display: inline-block;
    background: rgba(224, 150, 32, 0.12);
    color: var(--primary-dark);
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 8px 24px;
    border-radius: 30px;
    margin-bottom: 20px;
    border: 1px solid rgba(224, 150, 32, 0.08);
    box-shadow: 0 2px 10px rgba(224, 150, 32, 0.06);
}
.page_services .slogan-titre {
    font-size: clamp(24px, 4vw, 42px);
    font-weight: 800;
    color: var(--ink);
    line-height: 1.2;
    margin-bottom: 20px;
}
.page_services .slogan-titre span {
    background: linear-gradient(120deg, var(--primary) 0%, var(--primary-dark) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: var(--primary);
}
.page_services .slogan-texte {
    font-size: 1.1rem;
    color: var(--ink-soft);
    max-width: 700px;
    margin: 0 auto 30px;
    line-height: 1.8;
}
.page_services .slogan-separator {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-bottom: 10px;
}
.page_services .slogan-separator span {
    display: block;
    width: 50px;
    height: 1px;
    background: rgba(224, 150, 32, 0.25);
}
.page_services .slogan-separator i {
    color: var(--primary);
    font-size: 0.9rem;
}

/* Bento Grid */
.page_services .bento_grid_container {
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    max-width: 1140px;
    margin: 40px auto 0;
    z-index: 1;
}
.page_services .bento_card {
    position: relative;
    background: rgba(255, 255, 255, 0.45);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    z-index: 1;
    overflow: hidden;
}
.page_services .bento_card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(224, 150, 32, 0.08) 0%, transparent 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}
.page_services .bento_card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(224, 150, 32, 0.08);
    border-color: rgba(224, 150, 32, 0.35);
    background: rgba(255, 255, 255, 0.65);
}
.page_services .bento_card:hover::before {
    opacity: 1;
}
.page_services .bento_card > * {
    position: relative;
    z-index: 1;
}
.page_services .bento_wide {
    grid-column: span 2;
}
.page_services .bento_narrow {
    grid-column: span 1;
}

/* Original Entrance animations for Bento Cards (using stagger delays) */
.page_services .bento_card {
    opacity: 0;
    transform: scale(0.90) translateY(45px) rotate(-1.5deg);
    filter: blur(10px);
    transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                filter 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                border-color 0.4s ease,
                background 0.4s ease,
                box-shadow 0.4s ease;
}
.page_services .bento_card.is-visible {
    opacity: 1;
    transform: scale(1) translateY(0) rotate(0deg);
    filter: blur(0);
}
.page_services .bento_card_time.is-visible { transition-delay: 0.1s; }
.page_services .bento_card_team.is-visible { transition-delay: 0.2s; }
.page_services .bento_card_entrepreneur.is-visible { transition-delay: 0.3s; }
.page_services .bento_card_child.is-visible { transition-delay: 0.15s; }
.page_services .bento_card_stress.is-visible { transition-delay: 0.25s; }
.page_services .bento_card_leadership.is-visible { transition-delay: 0.35s; }

/* Custom intersections for Desktop Center Badge surrounding radius */
@media (min-width: 992px) {
    .page_services .bento_card_time {
        border-bottom-right-radius: 65px !important;
    }
    .page_services .bento_card_team {
        border-bottom-left-radius: 65px !important;
    }
    .page_services .bento_card_stress {
        border-top-right-radius: 65px !important;
    }
    .page_services .bento_card_leadership {
        border-top-left-radius: 65px !important;
    }
}

.page_services .bento_card_header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 16px;
}
.page_services .bento_icon_wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 20px;
    transition: all 0.3s ease;
}
.page_services .bento_card:hover .bento_icon_wrapper {
    transform: scale(1.1) rotate(5deg);
    background: var(--primary);
    color: #fff;
}
.page_services .bento_card_title {
    font-size: clamp(16px, 2vw, 18px);
    font-weight: 800;
    color: var(--ink);
    margin: 0;
}
.page_services .bento_card_desc {
    font-size: 14px;
    line-height: 1.6;
    color: var(--ink-soft);
    margin-bottom: 24px;
}

/* Bento Visuals — shared hidden state & directional reveals */
.page_services [class^="bento_visual_"] {
    opacity: 0;
    filter: blur(6px);
    transition: opacity 0.7s cubic-bezier(0.16,1,0.3,1),
                transform 0.7s cubic-bezier(0.16,1,0.3,1),
                filter 0.7s cubic-bezier(0.16,1,0.3,1);
}
.page_services [class^="bento_visual_"].visual-revealed {
    opacity: 1;
    transform: translate(0,0) !important;
    filter: blur(0);
}
/* Each visual slides from a different direction */
.page_services .bento_visual_clock   { transform: translateX(-40px); }
.page_services .bento_visual_teams   { transform: translateX(40px); }
.page_services .bento_visual_growth  { transform: translateY(35px); }
.page_services .bento_visual_child   { transform: translateY(-35px); }
.page_services .bento_visual_stress  { transform: translateX(-40px); }
.page_services .bento_visual_slides  { transform: translateX(40px); }

.page_services .bento_visual_clock {
    display: flex;
    align-items: center;
    justify-content: space-around;
    padding: 16px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.page_services .clock_face {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 2px solid var(--ink-soft);
    opacity: 0.8;
}
.page_services .clock_center {
    position: absolute;
    width: 6px;
    height: 6px;
    background: var(--primary);
    border-radius: 50%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
.page_services .clock_hand {
    position: absolute;
    background: var(--ink);
    border-radius: 2px;
    transform-origin: bottom center;
    bottom: 50%;
    left: calc(50% - 1px);
}
.page_services .hour_hand {
    width: 2px;
    height: 16px;
    transform: rotate(30deg);
}
.page_services .minute_hand {
    width: 2px;
    height: 22px;
    transform: rotate(120deg);
}
.page_services .clock_stats {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
.page_services .badge_active {
    font-size: 11px;
    font-weight: 700;
    color: #53893d;
    background: rgba(83, 137, 61, 0.1);
    padding: 2px 8px;
    border-radius: 20px;
    margin-bottom: 4px;
    text-transform: uppercase;
}
.page_services .clock_time {
    font-size: 18px;
    font-weight: 800;
    color: var(--ink);
}

.page_services .bento_visual_teams {
    padding: 16px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.page_services .team_avatars {
    display: flex;
    margin-bottom: 12px;
}
.page_services .team_avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: 2px solid #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
    color: #fff;
    margin-right: -8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.page_services .team_progress_container {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.page_services .progress_label {
    font-size: 11px;
    color: var(--ink-soft);
    font-weight: 600;
}
.page_services .team_progress {
    height: 6px;
    background: rgba(0,0,0,0.06);
    border-radius: 4px;
    overflow: hidden;
}

.page_services .bento_visual_growth {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 16px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.page_services .growth_graph {
    display: flex;
    align-items: flex-end;
    gap: 6px;
    height: 50px;
    flex: 1;
}
.page_services .growth_bar {
    width: 14px;
    background: rgba(0,0,0,0.06);
    border-radius: 3px;
}
.page_services .growth_bar_animate {
    background: var(--primary);
}
.page_services .growth_metrics {
    text-align: right;
}
.page_services .growth_pct {
    display: block;
    font-size: 18px;
    font-weight: 800;
    color: var(--primary-dark);
}
.page_services .growth_lbl {
    font-size: 11px;
    color: var(--ink-soft);
    font-weight: 600;
}

.page_services .bento_visual_child {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    gap: 8px;
}
.page_services .child_stars {
    display: flex;
    gap: 6px;
}
.page_services .star_gold {
    color: #E09620;
    font-size: 18px;
}
.page_services .child_talent_label {
    font-size: 12px;
    font-weight: 700;
    color: var(--ink);
}

.page_services .bento_visual_stress {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.page_services .wave_container {
    display: flex;
    align-items: center;
    gap: 3px;
    height: 30px;
}
.page_services .stress_wave {
    width: 4px;
    background: var(--primary);
    border-radius: 10px;
    animation: wave-bounce 1.5s infinite ease-in-out;
}
.page_services .stress_wave_1 { height: 15px; animation-delay: 0.2s; }
.page_services .stress_wave_2 { height: 25px; animation-delay: 0.4s; }
@keyframes wave-bounce {
    0%, 100% { transform: scaleY(1); }
    50% { transform: scaleY(0.4); }
}
.page_services .calm_indicator {
    font-size: 12px;
    font-weight: 700;
    color: var(--primary-dark);
}

.page_services .bento_visual_slides {
    display: flex;
    gap: 20px;
    align-items: center;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    padding: 16px;
}
.page_services .slide_card_list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1.3;
}
.page_services .slide_card_item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    background: rgba(255,255,255,0.8);
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,0.05);
}
.page_services .slide_card_item.active {
    border-color: var(--primary);
    background: var(--primary-soft);
}
.page_services .slide_num {
    font-size: 10px;
    font-weight: 800;
    color: var(--primary-dark);
}
.page_services .slide_title {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--ink);
    white-space: nowrap;
}
.page_services .speaker_kpis {
    display: flex;
    gap: 12px;
    flex: 1;
}
.page_services .kpi_item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #fff;
    padding: 8px;
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,0.04);
    flex: 1;
    min-width: 50px;
}
.page_services .kpi_val {
    font-size: 14px;
    font-weight: 800;
    color: var(--primary-dark);
}
.page_services .kpi_lbl {
    font-size: 9px;
    color: var(--ink-soft);
    font-weight: 600;
}

/* Central Logo Badge */
.page_services .bento_center_badge {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0) rotate(-180deg);
    width: 90px;
    height: 90px;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 1s cubic-bezier(0.34, 1.56, 0.64, 1),
                transform 1s cubic-bezier(0.34, 1.56, 0.64, 1);
    transition-delay: 0.65s;
}
.page_services .bento_center_badge.is-visible {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1) rotate(0deg);
}

.page_services .bento_logo_wrapper {
    position: relative;
    width: 68px;
    height: 68px;
    background: #1b1c20;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.08);
    border: 2px solid var(--primary);
    z-index: 2;
    overflow: hidden;
}
.page_services .bento_logo_img {
    width: 72%;
    height: auto;
    object-fit: contain;
}
.page_services .logo_pulse_ring {
    position: absolute;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--primary);
    opacity: 0.15;
    animation: ring-pulse-1 4s infinite linear;
    z-index: 0;
}
.page_services .logo_pulse_ring_2 {
    position: absolute;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--primary);
    opacity: 0.1;
    animation: ring-pulse-2 4s infinite linear;
    z-index: 0;
}
@keyframes ring-pulse-1 {
    0% { transform: scale(0.85); opacity: 0.3; }
    50% { transform: scale(1.15); opacity: 0.1; }
    100% { transform: scale(1.4); opacity: 0; }
}
@keyframes ring-pulse-2 {
    0% { transform: scale(0.85); opacity: 0; }
    25% { transform: scale(0.85); opacity: 0.2; }
    75% { transform: scale(1.25); opacity: 0.05; }
    100% { transform: scale(1.55); opacity: 0; }
}

.page_services .bento_footer_text {
    font-size: 16px;
    color: var(--ink-soft);
    margin-bottom: 20px;
    font-weight: 500;
}
.page_services .text_orange {
    color: var(--primary);
}

/* ==================================================================
   ---------- SHOWCASE (Contactez-nous / coaching & séminaires) ----------
   Desktop: big auto-playing stage on the left + vertical trigger list
   on the right. Each trigger block fills the full height of the stage
   and shows an icon+title header plus a truncated text preview ending
   with an ellipsis and an eye icon (platform color). Clicking the eye,
   the text, or anywhere on a trigger block jumps to that slide AND
   permanently stops autoplay (assume the user is reading). Hovering
   never pauses anything anymore — only a click (on a trigger or on the
   big stage itself) stops the auto-cycling, so the intro animation
   plays uninterrupted until the user actually interacts.
   Mobile: unchanged peek-carousel with dot pager.
   ================================================================== */

.page_services .showcase_grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 28px;
    max-width: 1120px;
    margin: 0 auto;
    align-items: stretch;
}

/* ---- Left stage: crossfading full slides ---- */
.page_services .showcase_stage {
    position: relative;
    min-height: 520px;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    background: #1b1c20;
    transition: box-shadow .35s ease, transform .35s ease;
}
.page_services .showcase_stage:hover {
    box-shadow: 0 24px 54px rgba(20,20,30,.2);
    transform: translateY(-3px);
}
.page_services .showcase_slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    transform: scale(1.03);
    transition: opacity .7s ease, transform .9s ease, visibility .7s ease;
}
.page_services .showcase_slide.is-active {
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    z-index: 2;
}
.page_services .showcase_slide_bg {
    position: absolute;
    inset: 0;
    z-index: 0;
    background-size: cover;
    background-position: center;
    transform: scale(1);
    transition: transform 7s linear;
}
.page_services .showcase_slide.is-active .showcase_slide_bg {
    transform: scale(1.08);
}
/* Fond assombri davantage pour une meilleure lisibilité du texte */
.page_services .showcase_slide::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(180deg, rgba(0,0,0,.7) 0%, rgba(0,0,0,.42) 55%, rgba(0,0,0,.28) 100%);
}
.page_services .showcase_slide::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(0deg, rgba(0,0,0,.72) 0%, rgba(0,0,0,0) 46%);
}

.page_services .showcase_slide_content {
    position: relative;
    z-index: 3;
    height: 100%;
    display: flex;
    flex-direction: column;
    padding: 40px 46px 34px;
    color: #fff;
}
.page_services .showcase_slide_head {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}
.page_services .showcase_slide_icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #fff;
    color: var(--primary);
    font-size: 21px;
    box-shadow: 0 6px 16px rgba(0,0,0,.28);
    flex-shrink: 0;
}
.page_services .showcase_slide_title {
    font-size: clamp(20px, 2.4vw, 25px);
    font-weight: 800;
    color: #fff;
    margin: 0;
    text-shadow: 0 2px 8px rgba(0,0,0,.45);
}
/* Text area: scrolls internally instead of ever being cut off, exactly
   like the mobile card's behaviour. */
.page_services .showcase_slide_body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    padding-right: 6px;
}
.page_services .showcase_slide_body::-webkit-scrollbar {
    width: 6px;
}
.page_services .showcase_slide_body::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.25);
    border-radius: 4px;
}
.page_services .showcase_slide_body p {
    color: rgba(255,255,255,.88);
    font-size: 15.5px;
    line-height: 1.75;
}
.page_services .showcase_slide_body ul li,
.page_services .showcase_slide_body ol li {
    color: rgba(255,255,255,.9);
    border-bottom: 1px solid rgba(255,255,255,.16);
    font-size: 15px;
}
.page_services .showcase_slide_body ol li::before {
    color: var(--primary);
}
.page_services .showcase_slide_body ul li::before {
    background: var(--primary);
}
.page_services .showcase_slide_footer {
    margin-top: auto;
    padding-top: 22px;
    flex-shrink: 0;
}

/* ---- Right trigger list ---- */
.page_services .showcase_nav {
    display: flex;
    flex-direction: column;
    gap: 14px;
    height: 100%;
}
.page_services .showcase_nav_item {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: stretch;
    gap: 14px;
    flex: 1 1 0;
    min-height: 0;
    width: 100%;
    background: #fff;
    border: 1px solid rgba(20,20,30,.07);
    border-radius: 13px;
    box-shadow: var(--shadow);
    padding: 22px 22px;
    cursor: pointer;
    text-align: left;
    overflow: hidden; /* clip the inner fill to the rounded shape */
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}
.page_services .showcase_nav_item:hover {
    transform: translateX(-5px) scale(1.015);
    box-shadow: var(--shadow-hover);
    border-color: rgba(224,150,32,.3);
}
.page_services .showcase_nav_item.is-active {
    border-color: rgba(224,150,32,.35);
    box-shadow: 0 14px 32px rgba(224,150,32,.16);
}

/* The "battery/download" style fill: a low-contrast background that
   grows from left to right while the block is active, sitting behind
   the icon/text so the title stays readable throughout. */
.page_services .showcase_nav_fill {
    position: absolute;
    inset: 0;
    z-index: 0;
    width: 0%;
    background: linear-gradient(90deg, rgba(224,150,32,.16), rgba(224,150,32,.22));
    pointer-events: none;
}

.page_services .showcase_nav_header {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
}
.page_services .showcase_nav_icon {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 11px;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 18px;
    flex-shrink: 0;
    transition: background .25s ease, color .25s ease, transform .25s ease;
}
.page_services .showcase_nav_item.is-active .showcase_nav_icon {
    background: var(--primary);
    color: #fff;
    transform: scale(1.06);
}
.page_services .showcase_nav_item:hover .showcase_nav_icon {
    transform: scale(1.08);
}
.page_services .showcase_nav_text {
    position: relative;
    z-index: 1;
    flex: 1 1 auto;
    min-width: 0;
}
.page_services .showcase_nav_title {
    font-weight: 700;
    font-size: 15px;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Aperçu tronqué sous le titre + icône œil (couleur plateforme) */
.page_services .showcase_nav_preview {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-end;
    gap: 12px;
}
.page_services .showcase_nav_preview_text {
    flex: 1 1 auto;
    min-width: 0;
    font-size: 13px;
    line-height: 1.6;
    color: var(--ink-soft);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.page_services .showcase_nav_eye {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 13px;
    transition: background .25s ease, color .25s ease, transform .25s ease;
}
.page_services .showcase_nav_item:hover .showcase_nav_eye {
    transform: scale(1.1);
}
.page_services .showcase_nav_item.is-active .showcase_nav_eye {
    background: var(--primary);
    color: #fff;
}

/* Entrance animation for the whole showcase (stage + nav), a bit
   more expressive than a plain fade to match the rest of the page. */
.page_services .showcase_reveal_stage {
    opacity: 0;
    transform: translateY(30px) scale(.97);
    filter: blur(6px);
    transition: opacity .8s cubic-bezier(.16,1,.3,1), transform .8s cubic-bezier(.16,1,.3,1), filter .8s cubic-bezier(.16,1,.3,1);
}
.page_services .showcase_reveal_stage.is-visible {
    opacity: 1;
    transform: translateY(0) scale(1);
    filter: blur(0);
}
.page_services .showcase_reveal_nav {
    opacity: 0;
    transform: translateX(26px);
    filter: blur(4px);
    transition: opacity .6s cubic-bezier(.16,1,.3,1), transform .6s cubic-bezier(.16,1,.3,1), filter .6s cubic-bezier(.16,1,.3,1);
}
.page_services .showcase_reveal_nav.is-visible {
    opacity: 1;
    transform: translateX(0);
    filter: blur(0);
}
.page_services .showcase_nav_item:nth-child(1).is-visible { transition-delay: .08s; }
.page_services .showcase_nav_item:nth-child(2).is-visible { transition-delay: .18s; }
.page_services .showcase_nav_item:nth-child(3).is-visible { transition-delay: .28s; }

/* ---- Mobile peek-carousel (hidden on desktop) — unchanged ---- */
.page_services .showcase_mobile {
    display: none;
}
.page_services .showcase_mobile_track {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding: 4px 10% 14px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.page_services .showcase_mobile_track::-webkit-scrollbar {
    display: none;
}
.page_services .showcase_mobile_card {
    position: relative;
    flex: 0 0 80%;
    scroll-snap-align: center;
    min-height: 380px;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    background: #1b1c20;
}
.page_services .showcase_mobile_card .showcase_slide_bg {
    transition: none;
    transform: none;
}
.page_services .showcase_mobile_card::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(180deg, rgba(0,0,0,.5) 0%, rgba(0,0,0,.22) 55%, rgba(0,0,0,.12) 100%);
}
.page_services .showcase_mobile_content {
    position: relative;
    z-index: 3;
    height: 100%;
    display: flex;
    flex-direction: column;
    padding: 26px 22px 22px;
    color: #fff;
}
.page_services .showcase_mobile_head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.page_services .showcase_mobile_icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #fff;
    color: var(--primary);
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0,0,0,.25);
}
.page_services .showcase_mobile_title {
    font-size: 17px;
    font-weight: 800;
    color: #fff;
    margin: 0;
    text-shadow: 0 2px 6px rgba(0,0,0,.4);
}
.page_services .showcase_mobile_body {
    position: relative;
    flex: 1 1 auto;
    max-height: 150px;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    padding-right: 4px;
}
.page_services .showcase_mobile_body p {
    color: rgba(255,255,255,.88);
    font-size: 14px;
    line-height: 1.65;
}
.page_services .showcase_mobile_body ul li,
.page_services .showcase_mobile_body ol li {
    color: rgba(255,255,255,.9);
    border-bottom: 1px solid rgba(255,255,255,.16);
    font-size: 13.5px;
    padding: 7px 0 7px 24px;
}
.page_services .showcase_mobile_body ol li::before {
    color: var(--primary);
}
.page_services .showcase_mobile_body ul li::before {
    background: var(--primary);
}
/* Fade + hint so users understand the text area is scrollable —
   hover doesn't exist on touch, so this replaces that affordance. */
.page_services .showcase_mobile_scroll_hint {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 6px;
    font-size: 11px;
    font-weight: 600;
    color: rgba(255,255,255,.6);
    text-transform: uppercase;
    letter-spacing: .05em;
}
.page_services .showcase_mobile_scroll_hint i {
    animation: hint-bounce 1.4s infinite ease-in-out;
}
@keyframes hint-bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(3px); }
}
.page_services .showcase_mobile_footer {
    margin-top: auto;
    padding-top: 16px;
}
.page_services .showcase_mobile_footer .btn_join_us {
    width: 100%;
    text-align: center;
    padding: 11px 20px;
    font-size: 14px;
}
.page_services .showcase_mobile_dots {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 16px;
}
.page_services .showcase_dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(20,20,30,.18);
    border: none;
    padding: 0;
    cursor: pointer;
    transition: background .25s ease, width .25s ease;
}
.page_services .showcase_dot.is-active {
    background: var(--primary);
    width: 22px;
    border-radius: 5px;
}

.page_services .contact_block {
    margin-top: 8px;
    margin-bottom: 0;
    padding: 14px 16px;
    background: var(--primary-soft);
    border-left: 3px solid var(--primary);
    border-radius: 8px;
    text-align: left;
}
.page_services .contact_block h5 {
    font-weight: 800;
    color: var(--ink);
    margin-bottom: 7px;
    font-size: 14.5px;
}
.page_services .contact_block strong {
    color: var(--primary-dark);
}
.page_services .contact_block p {
    font-size: 14.5px;
    margin-bottom: 5px;
}
.page_services .contact_block ul {
    margin: 5px 0;
}
.page_services .contact_block ul li {
    border-bottom: none;
    padding: 3px 0 3px 22px;
    font-weight: 600;
    color: var(--ink);
    font-size: 14.5px;
}
.page_services .showcase_mobile_body .contact_block p,
.page_services .showcase_mobile_body .contact_block ul li {
    font-size: 13px;
}

/* ---------- SCROLL REVEAL ---------- */
.page_services .reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity .7s ease, transform .7s ease;
}
.page_services .reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

@media (prefers-reduced-motion: reduce){
    .page_services .reveal {
        opacity: 1;
        transform: none;
        transition: none;
    }
    .page_services .bento_card {
        opacity: 1;
        transform: none;
        filter: none;
        transition: none;
    }
    .page_services .bento_center_badge {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1) rotate(0deg);
        transition: none;
    }
    .page_services [class^="bento_visual_"] {
        opacity: 1;
        transform: none !important;
        filter: none;
        transition: none;
    }
    .page_services .showcase_reveal_stage,
    .page_services .showcase_reveal_nav {
        opacity: 1;
        transform: none;
        filter: none;
        transition: none;
    }
}

/* ---------- RESPONSIVE ---------- */
.coaching_tag {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(224, 150, 32, 0.08);
    border: 1px solid rgba(224, 150, 32, 0.18);
    color: var(--primary-dark);
    font-size: 12px;
    font-weight: 700;
    border-radius: 30px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 8px;
}
.divider_orange {
    width: 60px;
    height: 3px;
    background: var(--primary);
    border-radius: 2px;
}
.image_wrapper_glass {
    position: relative;
    padding: 10px;
    background: rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 18px;
    box-shadow: var(--shadow);
    overflow: hidden;
}
.image_wrapper_glass img {
    border-radius: 12px;
    transition: transform 0.5s ease;
}
.image_wrapper_glass:hover img {
    transform: scale(1.03);
}

@media (max-width: 991px) {
    .page_services section {
        padding: 56px 0;
    }
    .page_services .bento_grid_container {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .page_services .bento_center_badge {
        display: none;
    }
    .page_services .hero_services_v2 .floating_img_entrance_1 {
        width: 200px;
        height: 130px;
    }
    .page_services .hero_services_v2 .floating_img_entrance_2 {
        width: 170px;
        height: 115px;
    }
    .page_services .hero_services_v2 .floating_img_entrance_3 {
        width: 140px;
        height: 100px;
        left: 48%;
        top: 35%;
    }
    /* Showcase: stack stage above the trigger list, nav becomes a
       horizontal row of three compact tabs. */
    .page_services .showcase_grid {
        grid-template-columns: 1fr;
    }
    .page_services .showcase_nav {
        flex-direction: row;
        flex-wrap: wrap;
    }
    .page_services .showcase_nav_item {
        flex: 1 1 220px;
    }
}
@media (max-width: 767px) {
    /* Below this point, the desktop showcase gives way to the mobile
       peek-carousel described in the brief. */
    .page_services .showcase_grid {
        display: none;
    }
    .page_services .showcase_mobile {
        display: block;
    }
    .page_services .hero_services_v2 {
        min-height: auto;
        padding: 110px 0 48px;
    }
}
@media (max-width: 575px) {
    .page_services section {
        padding: 44px 0;
    }
    .page_services .bento_grid_container {
        grid-template-columns: 1fr;
        gap: 18px;
    }
    .page_services .bento_wide {
        grid-column: span 1;
    }
    .page_services .hero_services_v2 .hero_right_images {
        display: none; /* Hide floating images on very small screens for cleanliness */
    }
    .page_services .showcase_mobile_track {
        padding: 4px 6% 14px;
    }
    .page_services .showcase_mobile_card {
        flex-basis: 84%;
        min-height: 360px;
    }
}
</style>

<!-- ============ HERO ============ -->
<!-- Photo : Ninthgrid, Lagos (Nigeria), licence Pexels — https://www.pexels.com/photo/30678594/ -->
<div class="hero_services_v2" style="background-image:url('<?=base_url().'importations/assets/img/hero-liberte-financiere-afrique.jpg'?>')">
    <div class="glowing_blob glowing_blob_1"></div>
    <div class="glowing_blob glowing_blob_2"></div>
    <div class="services_hero_grid_bg"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <!-- Left aligned text -->
            <div class="col-sm-12 col-lg-6 hero_left_text" data-aos="fade-right" data-aos-duration="1000">
                <span class="hero_eyebrow_badge"><?=t("services_hero_badge")?></span>
                <h1 class="services_hero_title_reveal"><?=t("services_hero_title")?></h1>
                <p class="hero_subtitle"><?=t("services_hero_subtitle")?></p>
                <p class="hero_description"><?=t("services_hero_desc")?></p>
                <div class="hero_cta_actions">
                    <a href="#formations_bento" class="btn btn-lg btn_join_us btn_hero_cta"><?=t("discover")?></a>
                </div>
            </div>
            
            <!-- Floating Images (Right side) with entrance wrapper -->
            <div class="col-sm-12 col-lg-6 hero_right_images" data-aos="fade-left" data-aos-duration="1000">
                <div class="floating_hero_images">
                    <div class="floating_img_entrance floating_img_entrance_1">
                        <div class="floating_img_card">
                            <img src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="Formations ULiF">
                        </div>
                    </div>
                    <div class="floating_img_entrance floating_img_entrance_2">
                        <div class="floating_img_card">
                            <img src="<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>" alt="Coaching ULiF">
                        </div>
                    </div>
                    <div class="floating_img_entrance floating_img_entrance_3">
                        <div class="floating_img_card">
                            <img src="<?=base_url().'importations/assets/img/seminaires.jpg'?>" alt="Séminaires ULiF">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ FORMATIONS ============ -->
<section class="section_formations" id="formations_bento">
    <!-- Financial context vector assets in background -->
    <div class="formations_bg_graphic bg_graphic_coin" aria-hidden="true">
        <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 6v12M10 8h3a2 2 0 0 1 0 4h-3M11 12h3a2 2 0 0 1 0 4h-3" />
        </svg>
    </div>
    <div class="formations_bg_graphic bg_graphic_chart" aria-hidden="true">
        <svg width="140" height="140" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <path d="M3 3v18h18" />
            <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3" />
            <path d="M15 8h3.7V11.7" />
        </svg>
    </div>
    <div class="formations_bg_graphic bg_graphic_key" aria-hidden="true">
        <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <circle cx="7.5" cy="16.5" r="4.5" />
            <path d="M11 13l7.5-7.5M16 8l1.5 1.5M19 5l1.5 1.5" />
        </svg>
    </div>

    <div class="container">
        <!-- Section Header styled EXACTLY like the /about slogan block in image -->
        <div class="row justify-content-center text-center mb-5">
            <div class="col-sm-12 col-md-10 col-lg-8" data-aos="fade-up" data-aos-duration="800">
                <div class="slogan-badge"><?=t("discover_cats")?></div>
                <h2 class="slogan-titre">ulif.app, <span><?=t("more_than_8")?></span></h2>
                <p class="slogan-texte"><?=t("ours_trainings")?></p>
                <div class="slogan-separator">
                    <span></span>
                    <i class="fa fa-star"></i>
                    <span></span>
                </div>
            </div>
        </div>

        <!-- Bento Grid Layout -->
        <div class="bento_grid_container">
            <!-- Central ULiF Logo Badge -->
            <div class="bento_center_badge">
                <div class="logo_pulse_ring"></div>
                <div class="logo_pulse_ring_2"></div>
                <div class="bento_logo_wrapper">
                    <img src="<?=base_url().'importations/assets/img/logo2.png'?>" alt="ULiF Logo" class="bento_logo_img">
                </div>
            </div>

            <!-- Card 1: Time Management (Wide) -->
            <div class="bento_card bento_wide bento_card_time">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t1")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Maîtrisez votre temps pour libérer votre plein potentiel et atteindre vos objectifs efficacement.</p>
                    
                    <div class="bento_visual_clock">
                        <div class="clock_face">
                            <div class="clock_hand hour_hand"></div>
                            <div class="clock_hand minute_hand"></div>
                            <div class="clock_center"></div>
                        </div>
                        <div class="clock_stats">
                            <span class="badge_active">Active</span>
                            <span class="clock_time">2h 45m</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Team Management (Narrow) -->
            <div class="bento_card bento_narrow bento_card_team">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-users" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t2")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Optimisez la collaboration, la cohésion et la synergie de vos équipes.</p>
                    
                    <div class="bento_visual_teams">
                        <div class="team_avatars">
                            <span class="team_avatar" style="background: #E09620;">U</span>
                            <span class="team_avatar" style="background: #4A90E2;">L</span>
                            <span class="team_avatar" style="background: #50E3C2;">I</span>
                            <span class="team_avatar" style="background: #F5A623;">F</span>
                        </div>
                        <div class="team_progress_container">
                            <span class="progress_label">Collaboration</span>
                            <div class="team_progress">
                                <div class="progress_bar" style="width: 82%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Entrepreneurship (Narrow) -->
            <div class="bento_card bento_narrow bento_card_entrepreneur">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-rocket" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t3")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Lancez, gérez et accélérez votre projet d'entreprise avec succès.</p>
                    
                    <div class="bento_visual_growth">
                        <div class="growth_graph">
                            <div class="growth_bar" style="height: 35%"></div>
                            <div class="growth_bar" style="height: 60%"></div>
                            <div class="growth_bar growth_bar_animate" style="height: 90%"></div>
                        </div>
                        <div class="growth_metrics">
                            <span class="growth_pct">+145%</span>
                            <span class="growth_lbl">Growth</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Child Talent Management (Narrow) -->
            <div class="bento_card bento_narrow bento_card_child">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-graduation-cap" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t4")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Détectez, stimulez et développez le génie créatif de vos enfants dès le plus jeune âge.</p>
                    
                    <div class="bento_visual_child">
                        <div class="child_stars">
                            <i class="fa fa-star star_gold animate_pulse"></i>
                            <i class="fa fa-star star_gold"></i>
                            <i class="fa fa-star star_gold"></i>
                        </div>
                        <div class="child_talent_label">Génie & Innovation</div>
                    </div>
                </div>
            </div>

            <!-- Card 5: Stress Management (Narrow) -->
            <div class="bento_card bento_narrow bento_card_stress">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-leaf" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t5")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Harmonisez vos émotions, liberez les tensions et apprenez à gérer le stress au quotidien.</p>
                    
                    <div class="bento_visual_stress">
                        <div class="wave_container">
                            <div class="stress_wave stress_wave_1"></div>
                            <div class="stress_wave stress_wave_2"></div>
                        </div>
                        <span class="calm_indicator"><i class="fa fa-heartbeat animate_pulse"></i> Calm</span>
                    </div>
                </div>
            </div>

            <!-- Card 6: Leadership & Public Speaking (Wide) -->
            <div class="bento_card bento_wide bento_card_leadership">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-microphone" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t6")?> & <?=t("t7")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Affirmez votre leadership naturel et maîtrisez l'art oratoire pour convaincre et inspirer votre audience.</p>
                    
                    <div class="bento_visual_slides">
                        <div class="slide_card_list">
                            <div class="slide_card_item active">
                                <span class="slide_num">01</span>
                                <span class="slide_title">Intro to Leadership</span>
                            </div>
                            <div class="slide_card_item">
                                <span class="slide_num">02</span>
                                <span class="slide_title">Pitching & Persuasion</span>
                            </div>
                        </div>
                        <div class="speaker_kpis">
                            <div class="kpi_item">
                                <span class="kpi_val">9.8</span>
                                <span class="kpi_lbl">Impact</span>
                            </div>
                            <div class="kpi_item">
                                <span class="kpi_val">95%</span>
                                <span class="kpi_lbl">Audience</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer block of Bento section -->
        <div class="row mt-5" data-aos="fade-up" data-aos-duration="800">
            <div class="col-sm-12 text-center">
                <p class="bento_footer_text"><i class="fa fa-info-circle text_orange"></i> <?=t("t8")?></p>
                <a href="<?=base_url().$lg.'/shop/'?>" class="btn btn-lg btn_join_us"><?=t("discover")?></a>
            </div>
        </div>
    </div>
</section>

<!-- ============ COACHING / SEMINAIRES — SHOWCASE ============ -->
<section class="alt">
    <div class="container">
        <div class="row_intro row_intro_center slogan-glass-card reveal">
            <span class="eyebrow"><?=t("contact_us_2")?></span>
            <h2 class="titre_section"><?=t("need_a_coach")?></h2>
            <div class="row_intro_star" aria-hidden="true"><i class="fa fa-star"></i></div>
        </div>

        <!-- ===== DESKTOP / TABLET: auto-playing stage + trigger list ===== -->
        <div class="showcase_grid">

            <div class="showcase_stage showcase_reveal_stage" id="showcaseStage">

                <!-- Slide 1: Coaching personnel -->
                <div class="showcase_slide is-active" data-index="0">
                    <div class="showcase_slide_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>')"></div>
                    <div class="showcase_slide_content">
                        <div class="showcase_slide_head">
                            <span class="showcase_slide_icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                            <h3 class="showcase_slide_title"><?=t("c1")?></h3>
                        </div>
                        <div class="showcase_slide_body">
                            <p><?=t("cd1")?></p>
                        </div>
                        <div class="showcase_slide_footer">
                            <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Coaching entreprises -->
                <div class="showcase_slide" data-index="1">
                    <div class="showcase_slide_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>')"></div>
                    <div class="showcase_slide_content">
                        <div class="showcase_slide_head">
                            <span class="showcase_slide_icon"><i class="fa fa-building" aria-hidden="true"></i></span>
                            <h3 class="showcase_slide_title"><?=t("c2")?></h3>
                        </div>
                        <div class="showcase_slide_body">
                            <p><?=t("cd2")?></p>
                            <ul>
                                <li><?=t("cd21")?></li>
                                <li><?=t("cd22")?></li>
                                <li><?=t("cd23")?></li>
                                <li><?=t("cd24")?></li>
                            </ul>
                            <p><?=t("cd25")?></p>
                        </div>
                        <div class="showcase_slide_footer">
                            <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Séminaires -->
                <div class="showcase_slide" data-index="2">
                    <div class="showcase_slide_bg" style="background-image:url('<?=base_url().'importations/assets/img/seminaires.jpg'?>')"></div>
                    <div class="showcase_slide_content">
                        <div class="showcase_slide_head">
                            <span class="showcase_slide_icon"><i class="fa fa-bullhorn" aria-hidden="true"></i></span>
                            <h3 class="showcase_slide_title"><?=t("seminars_part")?></h3>
                        </div>
                        <div class="showcase_slide_body">
                            <p><?=t("sp_1")?></p>
                            <div class="contact_block">
                                <h5><?=t("contact_us_2")?></h5>
                                <p class="mb-1" style="color:#000;"><?=t("sp_2")?> <strong>training@ulif.app</strong></p>
                                <p class="mb-1" style="color:#000;"><?=t("call")?></p>
                                <ul>
                                    <li>(+237) 655 662 728</li>
                                    <li>(+237) 651 648 287</li>
                                </ul>
                                <p class="mb-0" style="color:#000;"><?=t("call_2")?></p>
                            </div>
                        </div>
                        <div class="showcase_slide_footer">
                            <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        </div>
                    </div>
                </div>

            </div>

            <div class="showcase_nav" id="showcaseNav">
                <button type="button" class="showcase_nav_item is-active showcase_reveal_nav" data-index="0">
                    <span class="showcase_nav_fill"></span>
                    <span class="showcase_nav_header">
                        <span class="showcase_nav_icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                        <span class="showcase_nav_text">
                            <span class="showcase_nav_title"><?=t("c1")?></span>
                        </span>
                    </span>
                    <span class="showcase_nav_preview">
                        <span class="showcase_nav_preview_text"><?=t("cd1")?></span>
                        <span class="showcase_nav_eye"><i class="fa fa-eye" aria-hidden="true"></i></span>
                    </span>
                </button>
                <button type="button" class="showcase_nav_item showcase_reveal_nav" data-index="1">
                    <span class="showcase_nav_fill"></span>
                    <span class="showcase_nav_header">
                        <span class="showcase_nav_icon"><i class="fa fa-building" aria-hidden="true"></i></span>
                        <span class="showcase_nav_text">
                            <span class="showcase_nav_title"><?=t("c2")?></span>
                        </span>
                    </span>
                    <span class="showcase_nav_preview">
                        <span class="showcase_nav_preview_text"><?=t("cd2")?></span>
                        <span class="showcase_nav_eye"><i class="fa fa-eye" aria-hidden="true"></i></span>
                    </span>
                </button>
                <button type="button" class="showcase_nav_item showcase_reveal_nav" data-index="2">
                    <span class="showcase_nav_fill"></span>
                    <span class="showcase_nav_header">
                        <span class="showcase_nav_icon"><i class="fa fa-bullhorn" aria-hidden="true"></i></span>
                        <span class="showcase_nav_text">
                            <span class="showcase_nav_title"><?=t("seminars_part")?></span>
                        </span>
                    </span>
                    <span class="showcase_nav_preview">
                        <span class="showcase_nav_preview_text"><?=t("sp_1")?></span>
                        <span class="showcase_nav_eye"><i class="fa fa-eye" aria-hidden="true"></i></span>
                    </span>
                </button>
            </div>

        </div>

        <!-- ===== MOBILE: peek-carousel + dots (unchanged) ===== -->
        <div class="showcase_mobile">
            <div class="showcase_mobile_track" id="showcaseMobileTrack">

                <div class="showcase_mobile_card">
                    <div class="showcase_slide_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>')"></div>
                    <div class="showcase_mobile_content">
                        <div class="showcase_mobile_head">
                            <span class="showcase_mobile_icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                            <h3 class="showcase_mobile_title"><?=t("c1")?></h3>
                        </div>
                        <div class="showcase_mobile_body">
                            <p><?=t("cd1")?></p>
                        </div>
                        <div class="showcase_mobile_scroll_hint"><i class="fa fa-chevron-down" aria-hidden="true"></i> Faites défiler</div>
                        <div class="showcase_mobile_footer">
                            <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        </div>
                    </div>
                </div>

                <div class="showcase_mobile_card">
                    <div class="showcase_slide_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>')"></div>
                    <div class="showcase_mobile_content">
                        <div class="showcase_mobile_head">
                            <span class="showcase_mobile_icon"><i class="fa fa-building" aria-hidden="true"></i></span>
                            <h3 class="showcase_mobile_title"><?=t("c2")?></h3>
                        </div>
                        <div class="showcase_mobile_body">
                            <p><?=t("cd2")?></p>
                            <ul>
                                <li><?=t("cd21")?></li>
                                <li><?=t("cd22")?></li>
                                <li><?=t("cd23")?></li>
                                <li><?=t("cd24")?></li>
                            </ul>
                            <p><?=t("cd25")?></p>
                        </div>
                        <div class="showcase_mobile_scroll_hint"><i class="fa fa-chevron-down" aria-hidden="true"></i> Faites défiler</div>
                        <div class="showcase_mobile_footer">
                            <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        </div>
                    </div>
                </div>

                <div class="showcase_mobile_card">
                    <div class="showcase_slide_bg" style="background-image:url('<?=base_url().'importations/assets/img/seminaires.jpg'?>')"></div>
                    <div class="showcase_mobile_content">
                        <div class="showcase_mobile_head">
                            <span class="showcase_mobile_icon"><i class="fa fa-bullhorn" aria-hidden="true"></i></span>
                            <h3 class="showcase_mobile_title"><?=t("seminars_part")?></h3>
                        </div>
                        <div class="showcase_mobile_body">
                            <p><?=t("sp_1")?></p>
                            <div style="color: #000!important;" class="contact_block">
                                <h5><?=t("contact_us_2")?></h5>
                                <p class="mb-1" style="color:#000;"><?=t("sp_2")?> <strong>training@ulif.app</strong></p>
                                <p class="mb-1" style="color:#000;"><?=t("call")?></p>
                                <ul>
                                    <li>(+237) 655 662 728</li>
                                    <li>(+237) 651 648 287</li>
                                </ul>
                                <p class="mb-0" style="color:#000;"><?=t("call_2")?></p>
                            </div>
                        </div>
                        <div class="showcase_mobile_scroll_hint"><i class="fa fa-chevron-down" aria-hidden="true"></i> Faites défiler</div>
                        <div class="showcase_mobile_footer">
                            <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                        </div>
                    </div>
                </div>

            </div>

            <div class="showcase_mobile_dots" id="showcaseMobileDots">
                <button type="button" class="showcase_dot is-active" data-index="0" aria-label="Voir 1"></button>
                <button type="button" class="showcase_dot" data-index="1" aria-label="Voir 2"></button>
                <button type="button" class="showcase_dot" data-index="2" aria-label="Voir 3"></button>
            </div>
        </div>

    </div>
</section>

<script>
/* ---------- Showcase: desktop auto-playing stage ---------- */
(function(){
    var grid = document.querySelector('.showcase_grid');
    if(!grid) return;

    var slides = grid.querySelectorAll('.showcase_slide');
    var navItems = grid.querySelectorAll('.showcase_nav_item');
    var fills = grid.querySelectorAll('.showcase_nav_fill');
    var total = slides.length;
    if(!total) return;

    var DURATION = 6000; // ms per slide
    var current = 0;
    var elapsed = 0;
    var startTs = null;
    var rafId = null;
    var isPaused = false;
    var stoppedByClick = false; // once true, autoplay never resumes

    function applyActive(){
        slides.forEach(function(s, i){ s.classList.toggle('is-active', i === current); });
        navItems.forEach(function(n, i){ n.classList.toggle('is-active', i === current); });
        fills.forEach(function(f){ f.style.width = '0%'; });
    }

    function frame(ts){
        if(startTs === null){ startTs = ts - elapsed; }
        elapsed = ts - startTs;
        var pct = Math.min(100, (elapsed / DURATION) * 100);
        if(fills[current]){ fills[current].style.width = pct + '%'; }

        if(pct >= 100){
            goTo((current + 1) % total);
            return;
        }
        if(!isPaused){ rafId = requestAnimationFrame(frame); }
    }

    function goTo(index){
        current = index;
        elapsed = 0;
        startTs = null;
        applyActive();
        if(!isPaused){
            cancelAnimationFrame(rafId);
            rafId = requestAnimationFrame(frame);
        }
    }

    function pause(){
        if(isPaused) return;
        isPaused = true;
        cancelAnimationFrame(rafId);
    }
    function resume(){
        if(isPaused === false || stoppedByClick) return;
        isPaused = false;
        startTs = null;
        rafId = requestAnimationFrame(frame);
    }

    // Seul un clic (sur un bloc de droite, ou sur le grand card à
    // gauche) arrête définitivement le défilement automatique — plus
    // aucun hover ne met en pause, pour laisser l'animation d'intro
    // se dérouler sans interruption tant que l'utilisateur n'a pas
    // explicitement cliqué quelque part.
    navItems.forEach(function(item, i){
        item.addEventListener('click', function(){
            stoppedByClick = true; // user is reading: stop cycling for good
            goTo(i);
            pause();
        });
    });

    var stageEl = document.getElementById('showcaseStage');
    if(stageEl){
        stageEl.addEventListener('click', function(){
            stoppedByClick = true;
            pause();
        });
    }

    applyActive();
    rafId = requestAnimationFrame(frame);
})();

/* ---------- Showcase: mobile peek-carousel dots ---------- */
(function(){
    var track = document.getElementById('showcaseMobileTrack');
    if(!track) return;

    var cards = track.querySelectorAll('.showcase_mobile_card');
    var dots = document.querySelectorAll('#showcaseMobileDots .showcase_dot');
    var scrollTimeout;

    function updateActiveDot(){
        var trackRect = track.getBoundingClientRect();
        var center = trackRect.left + trackRect.width / 2;
        var closest = 0;
        var closestDist = Infinity;

        cards.forEach(function(card, i){
            var r = card.getBoundingClientRect();
            var cardCenter = r.left + r.width / 2;
            var dist = Math.abs(cardCenter - center);
            if(dist < closestDist){ closestDist = dist; closest = i; }
        });

        dots.forEach(function(d, i){ d.classList.toggle('is-active', i === closest); });
    }

    track.addEventListener('scroll', function(){
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(updateActiveDot, 60);
    }, { passive: true });

    dots.forEach(function(dot, i){
        dot.addEventListener('click', function(){
            var card = cards[i];
            if(card){ card.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' }); }
        });
    });

    updateActiveDot();
})();

document.addEventListener("DOMContentLoaded", function() {
    // Helper: reveal inner visuals of a bento card after a delay
    function revealVisuals(card) {
        var visuals = card.querySelectorAll('[class^="bento_visual_"]');
        visuals.forEach(function(v, idx) {
            setTimeout(function() {
                v.classList.add('visual-revealed');
            }, 350 + idx * 120); // 350ms base delay after card appears
        });
    }

    // Reveal Observer for scroll-triggered elements including Bento Cards,
    // center badge, and the showcase stage/nav entrance.
    var items = document.querySelectorAll('.page_services .reveal, .page_services .bento_card, .page_services .bento_center_badge, .page_services .showcase_reveal_stage, .page_services .showcase_reveal_nav');
    if(!('IntersectionObserver' in window)){
        items.forEach(function(el){
            el.classList.add('is-visible');
            if (el.classList.contains('bento_card')) revealVisuals(el);
        });
    } else {
        var observer = new IntersectionObserver(function(entries, obs){
            entries.forEach(function(entry){
                if(entry.isIntersecting){
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                    // After bento card appears, trigger its visuals with a delay
                    if (entry.target.classList.contains('bento_card')) {
                        revealVisuals(entry.target);
                    }
                }
            });
        }, { threshold:0.12, rootMargin:'0px 0px -40px 0px' });

        items.forEach(function(el){ observer.observe(el); });
    }

    // Typing / Writing animation for Hero Title
    var titleElement = document.querySelector(".services_hero_title_reveal");
    if (titleElement) {
        var text = titleElement.textContent.trim();
        titleElement.textContent = "";
        for (var i = 0; i < text.length; i++) {
            var span = document.createElement("span");
            span.textContent = text[i];
            if (text[i] === " ") {
                span.style.marginRight = "8px";
            }
            span.style.transitionDelay = (i * 0.04) + "s";
            titleElement.appendChild(span);
        }
        setTimeout(function() {
            var spans = titleElement.querySelectorAll("span");
            spans.forEach(function(span) {
                span.classList.add("animated");
            });
        }, 150);
    }
});
</script>

</div>
