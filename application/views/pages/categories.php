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
.page_services .hero_services_v2 {
    position: relative;
    min-height: 520px;
    display: flex;
    align-items: center;
    background: radial-gradient(circle at 80% 20%, rgba(224, 150, 32, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 10% 80%, rgba(138, 90, 16, 0.12) 0%, transparent 45%),
                #121316;
    overflow: hidden;
    padding: 90px 0;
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

/* ---------- CARD GRID (coaching / seminaires) ---------- */
.page_services .card_grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 26px;
    align-items: stretch;
    max-width: 1120px;
    margin: 0 auto;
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
.page_services .service_card {
    height: 100%;
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid rgba(20,20,30,.06);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.page_services .service_card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(224, 150, 32, .22);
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
.page_services .card_header {
    position: relative;
    height: 172px;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
    overflow: hidden;
}
.page_services .card_header::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(180deg, rgba(0,0,0,.62) 0%, rgba(0,0,0,.4) 45%, rgba(0,0,0,.30) 100%);
    transition: background .35s ease;
}
.page_services .card_header .card_header_bg {
    position: absolute;
    inset: 0;
    z-index: 0;
    background-size: cover;
    background-position: center;
    transition: transform .6s ease;
}
.page_services .service_card:hover .card_header .card_header_bg {
    transform: scale(1.06);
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
.page_services .card_header_content {
    position: relative;
    z-index: 2;
    padding: 18px 22px;
}
.page_services .card_number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #fff;
    color: var(--primary);
    font-size: 12.5px;
    font-weight: 800;
    letter-spacing: .02em;
    margin-bottom: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,.2);
}
.page_services .card_title {
    color: #fff;
    font-weight: 800;
    font-size: 19px;
    line-height: 1.3;
    margin: 0;
    text-shadow: 0 1px 3px rgba(0,0,0,.5);
}

.page_services .service_card .card_body {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    padding: 22px 24px 22px;
    text-align: left;
}
.page_services .service_card .card_body p {
    text-align: left;
    font-size: 14.5px;
    line-height: 1.6;
}
.page_services .service_card .card_body .card_text {
    flex: 1 1 auto;
    margin-bottom: 16px;
}
.page_services .service_card .card_body .card_text ol li,
.page_services .service_card .card_body .card_text ul li {
    border-bottom: none;
    padding: 5px 0 5px 24px;
    font-size: 14.5px;
    line-height: 1.5;
}
.page_services .service_card .card_body .card_text ol li::before,
.page_services .service_card .card_body .card_text ul li::before {
    top: 6px;
}
.page_services .service_card .card_body .card_cta {
    margin-top: auto;
    text-align: left;
}
.page_services .service_card .card_body .card_cta .btn_join_us {
    padding: 10px 26px;
    font-size: 14.5px;
}

.page_services .contact_block {
    margin-top: 4px;
    margin-bottom: 0;
    padding: 13px 15px;
    background: var(--primary-soft);
    border-left: 3px solid var(--primary);
    border-radius: 8px;
    text-align: left;
}
.page_services .contact_block h5 {
    font-weight: 800;
    color: var(--ink);
    margin-bottom: 6px;
    font-size: 14px;
}
.page_services .contact_block strong {
    color: var(--primary-dark);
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
.page_services .contact_block p {
    font-size: 13.5px;
    margin-bottom: 4px;
}
.page_services .contact_block ul {
    margin: 4px 0;
}
.page_services .contact_block ul li {
    border-bottom: none;
    padding: 2px 0 2px 22px;
    font-weight: 600;
    color: var(--ink);
    font-size: 13.5px;
}

.page_services .btn_more {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: none;
    border: none;
    padding: 0;
    color: var(--primary-dark);
    font-weight: 700;
    font-size: 13.5px;
    cursor: pointer;
    margin-top: 2px;
}
.page_services .btn_more:hover {
    color: var(--primary);
}
.page_services .btn_more_icon {
    flex-shrink: 0;
    transition: transform .3s ease;
}
.page_services .btn_more.is-open .btn_more_icon {
    transform: rotate(180deg);
}

.page_services .dropdown_panel {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height .45s ease, opacity .35s ease;
}
.page_services .dropdown_panel.is-open {
    opacity: 1;
}
.page_services .dropdown_panel .dropdown_inner {
    padding-top: 12px;
}
.page_services .dropdown_panel ul li {
    padding: 5px 0 5px 24px;
    font-size: 14.5px;
}
.page_services .dropdown_panel p {
    font-size: 14.5px;
    margin: 6px 0 0;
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
    .page_services .card_popover{
        transition:none;
    .page_services .dropdown_panel {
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
}
@media (max-width: 767px) {
    .page_services .card_grid {
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }
    .page_services .service_card {
        height: auto;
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
@media (max-width: 575px) {
    .page_services section {
        padding: 44px 0;
    }
    .page_services .card_grid {
        gap: 22px;
    }
    .page_services .card_header {
        height: 150px;
    }
    .page_services .bento_grid_container {
        grid-template-columns: 1fr;
        gap: 18px;
    }
    .page_services .bento_wide {
        grid-column: span 1;
    }
    .page_services .hero_services_v2 {
        min-height: auto;
        padding: 60px 0;
    }
    .page_services .hero_services_v2 .hero_right_images {
        display: none; /* Hide floating images on very small screens for cleanliness */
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
<div class="hero_services_v2">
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
document.addEventListener('transitionend', function(e){
    if(e.target.classList && e.target.classList.contains('dropdown_panel') && e.target.classList.contains('is-open')){
        e.target.style.maxHeight = 'none';
    }
});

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

    // Reveal Observer for scroll-triggered elements including Bento Cards & center badge
    var items = document.querySelectorAll('.page_services .reveal, .page_services .bento_card, .page_services .bento_center_badge');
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