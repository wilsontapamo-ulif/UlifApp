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
    min-height: 480px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: radial-gradient(circle at 80% 20%, rgba(224, 150, 32, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 10% 80%, rgba(138, 90, 16, 0.12) 0%, transparent 45%),
                #121316;
    overflow: hidden;
    padding: 100px 0;
}
.page_services .hero_services_v2 .services_hero_grid_bg {
    position: absolute;
    inset: 0;
    opacity: 0.06;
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
.page_services .hero_services_v2 .hero_inner {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
}
.page_services .hero_services_v2 .glass_card_hero {
    background: rgba(255, 255, 255, 0.04);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    padding: 50px 40px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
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
    font-size: clamp(32px, 5vw, 52px);
    line-height: 1.15;
    margin-bottom: 20px;
    letter-spacing: -0.02em;
}
.page_services .hero_services_v2 .hero_subtitle {
    color: #fff;
    font-size: clamp(16px, 2.2vw, 21px);
    font-weight: 600;
    line-height: 1.4;
    margin-bottom: 16px;
    background: linear-gradient(90deg, #ffffff, rgba(255, 255, 255, 0.7));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.page_services .hero_services_v2 .hero_description {
    color: rgba(255, 255, 255, 0.65);
    font-size: 16px;
    line-height: 1.7;
    margin-bottom: 30px;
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

/* ---------- SHARED ---------- */
.page_services section {
    padding: 70px 0;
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

/* ---------- BENTO GRID ---------- */
.bento_grid_container {
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    max-width: 1140px;
    margin: 40px auto 0;
}
.bento_card {
    position: relative;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    z-index: 1;
    overflow: hidden;
}
.bento_card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(224, 150, 32, 0.06) 0%, transparent 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}
.bento_card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(224, 150, 32, 0.35);
}
.bento_card:hover::before {
    opacity: 1;
}
.bento_card > * {
    position: relative;
    z-index: 1;
}
.bento_wide {
    grid-column: span 2;
}
.bento_narrow {
    grid-column: span 1;
}

.bento_card_header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 16px;
}
.bento_icon_wrapper {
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
.bento_card:hover .bento_icon_wrapper {
    transform: scale(1.1) rotate(5deg);
    background: var(--primary);
    color: #fff;
}
.bento_card_title {
    font-size: clamp(16px, 2vw, 18px);
    font-weight: 800;
    color: var(--ink);
    margin: 0;
}
.bento_card_desc {
    font-size: 14px;
    line-height: 1.6;
    color: var(--ink-soft);
    margin-bottom: 24px;
}

/* Bento Visuals */
.bento_visual_clock {
    display: flex;
    align-items: center;
    justify-content: space-around;
    padding: 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.7);
}
.clock_face {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 2px solid var(--ink-soft);
    opacity: 0.8;
}
.clock_center {
    position: absolute;
    width: 6px;
    height: 6px;
    background: var(--primary);
    border-radius: 50%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
.clock_hand {
    position: absolute;
    background: var(--ink);
    border-radius: 2px;
    transform-origin: bottom center;
    bottom: 50%;
    left: calc(50% - 1px);
}
.hour_hand {
    width: 2px;
    height: 16px;
    transform: rotate(30deg);
}
.minute_hand {
    width: 2px;
    height: 22px;
    transform: rotate(120deg);
}
.clock_stats {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
.badge_active {
    font-size: 11px;
    font-weight: 700;
    color: #53893d;
    background: rgba(83, 137, 61, 0.1);
    padding: 2px 8px;
    border-radius: 20px;
    margin-bottom: 4px;
    text-transform: uppercase;
}
.clock_time {
    font-size: 18px;
    font-weight: 800;
    color: var(--ink);
}

.bento_visual_teams {
    padding: 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.7);
}
.team_avatars {
    display: flex;
    margin-bottom: 12px;
}
.team_avatar {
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
.team_progress_container {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.progress_label {
    font-size: 11px;
    color: var(--ink-soft);
    font-weight: 600;
}
.team_progress {
    height: 6px;
    background: rgba(0,0,0,0.06);
    border-radius: 4px;
    overflow: hidden;
}

.bento_visual_growth {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.7);
}
.growth_graph {
    display: flex;
    align-items: flex-end;
    gap: 6px;
    height: 50px;
    flex: 1;
}
.growth_bar {
    width: 14px;
    background: rgba(0,0,0,0.06);
    border-radius: 3px;
}
.growth_bar_animate {
    background: var(--primary);
}
.growth_metrics {
    text-align: right;
}
.growth_pct {
    display: block;
    font-size: 18px;
    font-weight: 800;
    color: var(--primary-dark);
}
.growth_lbl {
    font-size: 11px;
    color: var(--ink-soft);
    font-weight: 600;
}

.bento_visual_child {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.7);
    gap: 8px;
}
.child_stars {
    display: flex;
    gap: 6px;
}
.star_gold {
    color: #E09620;
    font-size: 18px;
}
.child_talent_label {
    font-size: 12px;
    font-weight: 700;
    color: var(--ink);
}

.bento_visual_stress {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.7);
}
.wave_container {
    display: flex;
    align-items: center;
    gap: 3px;
    height: 30px;
}
.stress_wave {
    width: 4px;
    background: var(--primary);
    border-radius: 10px;
    animation: wave-bounce 1.5s infinite ease-in-out;
}
.stress_wave_1 { height: 15px; animation-delay: 0.2s; }
.stress_wave_2 { height: 25px; animation-delay: 0.4s; }
@keyframes wave-bounce {
    0%, 100% { transform: scaleY(1); }
    50% { transform: scaleY(0.4); }
}
.calm_indicator {
    font-size: 12px;
    font-weight: 700;
    color: var(--primary-dark);
}

.bento_visual_slides {
    display: flex;
    gap: 20px;
    align-items: center;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.7);
    padding: 16px;
}
.slide_card_list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1.3;
}
.slide_card_item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    background: rgba(255,255,255,0.8);
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,0.05);
}
.slide_card_item.active {
    border-color: var(--primary);
    background: var(--primary-soft);
}
.slide_num {
    font-size: 10px;
    font-weight: 800;
    color: var(--primary-dark);
}
.slide_title {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--ink);
    white-space: nowrap;
}
.speaker_kpis {
    display: flex;
    gap: 12px;
    flex: 1;
}
.kpi_item {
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
.kpi_val {
    font-size: 14px;
    font-weight: 800;
    color: var(--primary-dark);
}
.kpi_lbl {
    font-size: 9px;
    color: var(--ink-soft);
    font-weight: 600;
}

/* Central Logo Badge styling */
.bento_center_badge {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90px;
    height: 90px;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
}
.bento_logo_wrapper {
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
.bento_logo_img {
    width: 72%;
    height: auto;
    object-fit: contain;
}
.logo_pulse_ring {
    position: absolute;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--primary);
    opacity: 0.15;
    animation: ring-pulse-1 4s infinite linear;
    z-index: 0;
}
.logo_pulse_ring_2 {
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

.bento_footer_text {
    font-size: 16px;
    color: var(--ink-soft);
    margin-bottom: 20px;
    font-weight: 500;
}
.text_orange {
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
    .page_services .dropdown_panel {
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
    .bento_grid_container {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .bento_center_badge {
        display: none;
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
    .bento_grid_container {
        grid-template-columns: 1fr;
        gap: 18px;
    }
    .bento_wide {
        grid-column: span 1;
    }
    .page_services .hero_services_v2 {
        min-height: 380px;
        padding: 60px 0;
    }
    .page_services .hero_services_v2 .glass_card_hero {
        padding: 30px 20px;
    }
}
</style>

<!-- ============ HERO ============ -->
<div class="hero_services_v2">
    <div class="glowing_blob glowing_blob_1"></div>
    <div class="glowing_blob glowing_blob_2"></div>
    <div class="services_hero_grid_bg"></div>
    
    <div class="container text-center">
        <div class="hero_inner">
            <div class="glass_card_hero" data-aos="zoom-in" data-aos-duration="1000">
                <span class="hero_eyebrow_badge"><?=t("services_hero_badge")?></span>
                <h1><?=t("services_hero_title")?></h1>
                <p class="hero_subtitle"><?=t("services_hero_subtitle")?></p>
                <p class="hero_description"><?=t("services_hero_desc")?></p>
                <div class="hero_cta_actions">
                    <a href="#formations_bento" class="btn btn-lg btn_join_us btn_hero_cta"><?=t("discover")?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ FORMATIONS ============ -->
<section class="section_formations" id="formations_bento">
    <div class="container">
        <!-- Section Header styled like /about -->
        <div class="row mb-5">
            <div class="col-sm-12 text-center text-md-left" data-aos="fade-up" data-aos-duration="800">
                <h3 class="sous_titre_about" style="text-transform: none; display: inline-block; position: relative;">
                    <?=t("discover_cats")?>
                </h3>
                <h2 class="titre_section"><span style="text-transform: none">ulif.app,</span> <?=t("more_than_8")?></h2>
            </div>
        </div>

        <!-- Bento Grid Layout -->
        <div class="bento_grid_container">
            <!-- Central ULiF Logo Badge -->
            <div class="bento_center_badge" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="800">
                <div class="logo_pulse_ring"></div>
                <div class="logo_pulse_ring_2"></div>
                <div class="bento_logo_wrapper">
                    <img src="<?=base_url().'importations/assets/img/logo2.png'?>" alt="ULiF Logo" class="bento_logo_img">
                </div>
            </div>

            <!-- Card 1: Time Management (Wide) -->
            <div class="bento_card bento_wide bento_card_time" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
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
            <div class="bento_card bento_narrow bento_card_team" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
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
            <div class="bento_card bento_narrow bento_card_entrepreneur" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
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
            <div class="bento_card bento_narrow bento_card_child" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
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
            <div class="bento_card bento_narrow bento_card_stress" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                <div class="bento_card_header">
                    <div class="bento_icon_wrapper"><i class="fa fa-leaf" aria-hidden="true"></i></div>
                    <h4 class="bento_card_title"><?=t("t5")?></h4>
                </div>
                <div class="bento_card_body">
                    <p class="bento_card_desc">Harmonisez vos émotions, libérez les tensions et apprenez à gérer le stress au quotidien.</p>
                    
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
            <div class="bento_card bento_wide bento_card_leadership" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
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
                <div class="card_header" style="background-image:url('<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>')">
                    <div class="card_header_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>')"></div>
                    <div class="card_header_content">
                        <span class="card_number">01</span>
                        <h2 class="card_title"><?=t("c1")?></h2>
                    </div>
                </div>
                <div class="card_body">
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
                <div class="card_header" style="background-image:url('<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>')">
                    <div class="card_header_bg" style="background-image:url('<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>')"></div>
                    <div class="card_header_content">
                        <span class="card_number">02</span>
                        <h2 class="card_title"><?=t("c2")?></h2>
                    </div>
                </div>
                <div class="card_body">
                    <div class="card_text">
                        <p><?=t("cd2")?></p>

                        <button type="button" class="btn_more" aria-expanded="false"
                                data-label-closed="Lire plus" data-label-open="Lire moins"
                                onclick="toggleCardDetails(this)">
                            <span class="btn_more_label">Lire plus</span>
                            <svg class="btn_more_icon" width="13" height="13" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div class="dropdown_panel">
                            <div class="dropdown_inner">
                                <ul>
                                    <li><?=t("cd21")?></li>
                                    <li><?=t("cd22")?></li>
                                    <li><?=t("cd23")?></li>
                                    <li><?=t("cd24")?></li>
                                </ul>
                                <p><?=t("cd25")?></p>
                            </div>
                        </div>
                    </div>
                    <div class="card_cta">
                        <a href="<?=base_url().$lg.'/contact/'?>" class="btn btn-lg btn_join_us"><?=t("contact_us_2")?></a>
                    </div>
                </div>
            </div>

            <!-- Seminaires -->
            <div class="service_card reveal">
                <div class="card_header" style="background-image:url('<?=base_url().'importations/assets/img/seminaires.jpg'?>')">
                    <div class="card_header_bg" style="background-image:url('<?=base_url().'importations/assets/img/seminaires.jpg'?>')"></div>
                    <div class="card_header_content">
                        <span class="card_number">03</span>
                        <h2 class="card_title"><?=t("seminars_part")?></h2>
                    </div>
                </div>
                <div class="card_body">
                    <div class="card_text">
                        <p><?=t("sp_1")?></p>

                        <button type="button" class="btn_more" aria-expanded="false"
                                data-label-closed="Lire plus" data-label-open="Lire moins"
                                onclick="toggleCardDetails(this)">
                            <span class="btn_more_label">Lire plus</span>
                            <svg class="btn_more_icon" width="13" height="13" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div class="dropdown_panel">
                            <div class="dropdown_inner">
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
function toggleCardDetails(btn){
    var panel = btn.nextElementSibling;
    var label = btn.querySelector('.btn_more_label');
    var isOpen = btn.classList.toggle('is-open');
    var labelClosed = btn.getAttribute('data-label-closed');
    var labelOpen = btn.getAttribute('data-label-open');

    if(isOpen){
        panel.classList.add('is-open');
        panel.style.maxHeight = panel.scrollHeight + 'px';
        label.textContent = labelOpen;
    } else {
        panel.style.maxHeight = panel.scrollHeight + 'px';
        requestAnimationFrame(function(){
            panel.style.maxHeight = '0px';
        });
        panel.classList.remove('is-open');
        label.textContent = labelClosed;
    }
    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
}

document.addEventListener('transitionend', function(e){
    if(e.target.classList && e.target.classList.contains('dropdown_panel') && e.target.classList.contains('is-open')){
        e.target.style.maxHeight = 'none';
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