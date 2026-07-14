<link rel="stylesheet" href="<?=base_url().'importations/assets/css/about.css'?>?v=20260713c">


<!-- =========================================================
     HERO
     ========================================================= -->
<div class="hero-about" style="background-image:url('<?=base_url().'importations/assets/img/ulif/hero.webp'?>')">
    <div class="hero-about-overlay"></div>
    <div class="container hero-about-content">
        <div class="row">
            <div class="col-sm-12 col-md-9">
                <p class="hero-about-slogan"><?=t("slogan_about")?></p>
                <h1 style="color: var(--ulif-primary);" class="hero-about-titre">ulif.app  <span style="color:#fff">— <?=t("sub_titre_about")?></span></h1>
                <p class="hero-about-texte"><?=t("hero_about_texte")?></p>
                <div class="hero-about-actions">
                    <a href="<?=base_url().$lg.'/courses/'?>" class="btn-ulif-primary"><?=t("btn_decouvrir")?></a>
                    <a href="<?=base_url().$lg.'/contact/'?>" class="btn-ulif-outline"><?=t("btn_contact")?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     SLOGAN SECTION - Version Modernisée
     ========================================================= -->
<div class="section-slogan">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-10 col-lg-8 text-center" data-aos="fade-up" data-aos-duration="800">
                <div class="slogan-glass-card">
                <!-- Badge avec icône -->
                <div class="slogan-badge">
                    <i class="fa fa-quote-left" style="margin-right: 8px;"></i>
                    <?=t("slogan_badge")?>
                    <i class="fa fa-quote-right" style="margin-left: 8px;"></i>
                </div>
                
                <!-- Titre avec effet de texte -->
                <h2 class="slogan-titre">
                    <?=t("slogan_principal_debut")?> <span class="slogan-highlight"><?=t("slogan_principal_fin")?></span>
                </h2>
                
                <!-- Description -->
                <p class="slogan-texte"><?=t("slogan_description")?></p>
                
                <!-- Séparateur avec animation -->
                <div class="slogan-separator">
                    <span class="slogan-line"></span>
                    <i class="fa fa-star slogan-star"></i>
                    <span class="slogan-line"></span>
                </div>
                
                <!-- Petit tag en bas -->
                <div class="slogan-tag">
                    <i class="fa fa-heart" style="color: #E09620;"></i>
                    <span><?=t("slogan_tag")?></span>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     QUI SOMMES-NOUS
     ========================================================= -->
<div class="section-qui-sommes-nous section-orange-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-lg-10" data-aos="zoom-in" data-aos-duration="800">
                <div class="qui-header">
                    <span class="slogan-badge"><?=t("badge_qui_sommes_nous")?></span>
                    <h2 class="slogan-titre"><?=t("qui_sommes_nous_titre")?></h2>
                    <p class="qui-description"><?=t("qui_sommes_nous_texte")?></p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-right" data-aos-duration="800" data-aos-easing="ease-out-back">
                <div class="qui-card">
                    <div class="qui-card-icon">
                        <i class="fa fa-rocket"></i>
                    </div>
                    <h3><?=t("qui_card1_titre")?></h3>
                    <p><?=t("qui_card1_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150" data-aos-easing="ease-out-back">
                <div class="qui-card">
                    <div class="qui-card-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h3><?=t("qui_card2_titre")?></h3>
                    <p><?=t("qui_card2_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-left" data-aos-duration="800" data-aos-delay="300" data-aos-easing="ease-out-back">
                <div class="qui-card">
                    <div class="qui-card-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <h3><?=t("qui_card3_titre")?></h3>
                    <p><?=t("qui_card3_texte")?></p>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row mt-5">
            <div class="col-sm-12" data-aos="fade-up" data-aos-duration="800">
                <div class="qui-stats-container">
                    <div class="qui-stats-wrapper">
                        <div class="qui-stats-card">
                            <div class="stat-icon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" data-count="2019">0</span>
                                <span class="stat-label"><?=t("stat_annee")?></span>
                            </div>
                            <div class="stat-progress">
                                <div class="stat-progress-bar" style="width: 100%;"></div>
                            </div>
                        </div>
                        <div class="qui-stats-card">
                            <div class="stat-icon">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" data-count="100000">0</span>
                                <span class="stat-label"><?=t("stat_utilisateurs")?></span>
                            </div>
                            <div class="stat-progress">
                                <div class="stat-progress-bar" style="width: 85%;"></div>
                            </div>
                        </div>
                        <div class="qui-stats-card">
                            <div class="stat-icon">
                                <i class="fa fa-book"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" data-count="50">0</span>
                                <span class="stat-label"><?=t("stat_formations")?></span>
                            </div>
                            <div class="stat-progress">
                                <div class="stat-progress-bar" style="width: 70%;"></div>
                            </div>
                        </div>
                        <div class="qui-stats-card">
                            <div class="stat-icon">
                                <i class="fa fa-globe"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" data-count="35">0</span>
                                <span class="stat-label"><?=t("stat_pays")?></span>
                            </div>
                            <div class="stat-progress">
                                <div class="stat-progress-bar" style="width: 60%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     NOTRE VISION - Design Moderne avec Effets Premium
     ========================================================= -->
<div class="section-vision">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-lg-10" data-aos="fade-up" data-aos-duration="800">
                <div class="vision-header">
                    <span class="vision-badge-modern">
                        <i class="fa fa-eye"></i>
                        <?=t("vision_badge")?>
                    </span>
                    <h2 class="vision-titre-modern"><?=t("vision_titre")?></h2>
                    <p class="vision-description-modern"><?=t("vision_texte")?></p>
                </div>
            </div>
        </div>

        <div class="swipe-hint-mobile"><i class="fa fa-arrows-h"></i> <?=t("swipe_hint")?></div>
        <div class="row mt-5 vision-cards-container">
            <!-- Carte 1 - 3D Flip -->
            

            <!-- Carte 2 - Glow Effect -->
            <div class="col-sm-12 col-md-4 mb-4" data-aos="zoom-in" data-aos-duration="900" data-aos-delay="150">
                <div class="vision-card-modern vision-card-2">
                    <div class="vision-card-glow"></div>
                    <div class="vision-card-number">02</div>
                    <div class="vision-card-icon-wrapper">
                        <div class="vision-card-icon">
                            <i class="fa fa-rocket"></i>
                        </div>
                    </div>
                    <h3 class="vision-card-title"><?=t("vision_step2_titre")?></h3>
                    <p class="vision-card-text"><?=t("vision_step2_texte")?></p>
                    <div class="vision-card-stats">
                        <div class="vision-stat">
                            <span class="vision-stat-number">100K+</span>
                            <span class="vision-stat-label">Utilisateurs</span>
                        </div>
                        <div class="vision-stat-divider"></div>
                        <div class="vision-stat">
                            <span class="vision-stat-number">98%</span>
                            <span class="vision-stat-label">Satisfaction</span>
                        </div>
                    </div>
                    <div class="vision-card-pulse">
                        <span class="pulse-dot"></span>
                        <span>En croissance</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-right" data-aos-duration="900" data-aos-delay="0">
                <div class="vision-card-modern vision-card-1">
                    <div class="vision-card-inner">
                        <div class="vision-card-front">
                            <div class="vision-card-number">01</div>
                            <div class="vision-card-icon-wrapper">
                                <div class="vision-card-icon">
                                    <i class="fa fa-hand-holding-heart"></i>
                                </div>
                            </div>
                            <h3 class="vision-card-title"><?=t("vision_step1_titre")?></h3>
                            <p class="vision-card-text"><?=t("vision_step1_texte")?></p>
                            <div class="vision-card-progress">
                                <span>Objectif 2025</span>
                                <div class="vision-progress-bar">
                                    <div class="vision-progress-fill" style="width: 85%;"></div>
                                </div>
                            </div>
                            <div class="vision-card-arrow">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </div>
                        <div class="vision-card-back">
                            <div class="vision-card-back-content">
                                <i class="fa fa-check-circle"></i>
                                <h4>Impact 2025</h4>
                                <ul>
                                    <li><i class="fa fa-check"></i> +50 000 bénéficiaires</li>
                                    <li><i class="fa fa-check"></i> 20 pays touchés</li>
                                    <li><i class="fa fa-check"></i> 100% accessible</li>
                                </ul>
                                <span class="vision-card-tag">En cours</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte 3 - Timeline -->
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-left" data-aos-duration="900" data-aos-delay="300">
                <div class="vision-card-modern vision-card-3">
                    <div class="vision-card-number">03</div>
                    <div class="vision-card-icon-wrapper">
                        <div class="vision-card-icon">
                            <i class="fa fa-globe"></i>
                        </div>
                    </div>
                    <h3 class="vision-card-title"><?=t("vision_step3_titre")?></h3>
                    <p class="vision-card-text"><?=t("vision_step3_texte")?></p>
                    <div class="vision-card-timeline">
                        <div class="vision-timeline-item">
                            <span class="vision-timeline-dot"></span>
                            <span>2024 - Lancement</span>
                        </div>
                        <div class="vision-timeline-item">
                            <span class="vision-timeline-dot"></span>
                            <span>2025 - Expansion</span>
                        </div>
                        <div class="vision-timeline-item">
                            <span class="vision-timeline-dot active"></span>
                            <span>2026 - Impact Global</span>
                        </div>
                    </div>
                    <div class="vision-card-badge">
                        <i class="fa fa-flag-checkered"></i>
                        Objectif atteint
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     NOS VALEURS
     ========================================================= -->
<div class="section-valeurs section-orange-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-8 text-center" data-aos="fade-up">
                <span class="slogan-badge"><?=t("valeurs_badge")?></span>
                <h2 class="slogan-titre"><?=t("valeurs_titre")?></h2>
                <p class="valeurs-sous-titre"><?=t("valeurs_sous_titre")?></p>
            </div>
        </div>
<div class="swipe-hint-mobile"><i class="fa fa-arrows-h"></i> <?=t("swipe_hint")?></div>
        <div class="row mt-3 valeurs-row">
            <div class="col-sm-12 col-md-4 mb-3" data-aos="flip-left" data-aos-duration="750">
                <div class="valeur-card">
                    <span class="valeur-number">01</span>
                    <div class="valeur-icone"><i class="fa fa-lightbulb-o"></i></div>
                    <h3 class="valeur-titre"><?=t("valeur_intelligence_titre")?></h3>
                    <p class="valeur-texte"><?=t("valeur_intelligence_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-3" data-aos="zoom-in-up" data-aos-duration="700" data-aos-delay="150">
                <div class="valeur-card">
                    <span class="valeur-number">02</span>
                    <div class="valeur-icone"><i class="fa fa-line-chart"></i></div>
                    <h3 class="valeur-titre"><?=t("valeur_performance_titre")?></h3>
                    <p class="valeur-texte"><?=t("valeur_performance_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-3" data-aos="flip-right" data-aos-duration="750" data-aos-delay="300">
                <div class="valeur-card">
                    <span class="valeur-number">03</span>
                    <div class="valeur-icone"><i class="fa fa-shield"></i></div>
                    <h3 class="valeur-titre"><?=t("valeur_resilience_titre")?></h3>
                    <p class="valeur-texte"><?=t("valeur_resilience_texte")?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     ÉQUIPE
     ========================================================= -->
<div class="section-equipe section-orange-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-8 text-center" data-aos="fade-up">
                <span class="slogan-badge"><?=t("equipe_badge")?></span>
                <h2 class="slogan-titre"><?=t("equipe_titre")?></h2>
                <p class="equipe-sous-titre"><?=t("equipe_sous_titre")?></p>
            </div>
        </div>
        <div class="swipe-hint-mobile"><i class="fa fa-arrows-h"></i> <?=t("swipe_hint")?></div>
        <div class="equipe-scroll-wrapper">
            <div class="col-sm-6 col-md-3 mb-4" data-aos="zoom-in-down" data-aos-duration="650">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/ulif/su.jpg'?>" alt="Membre 1">
                        <div class="membre-social">
                            <a href="https://fr.linkedin.com/"><i class="fa fa-linkedin"></i></a>
                            <a href="https://fr.linkedin.com/"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre1_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre1_fonction")?></p>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4" data-aos="fade-right" data-aos-duration="650" data-aos-delay="120">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/ulif/3.jpg'?>" alt="Membre 2">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre2_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre2_fonction")?></p>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4" data-aos="fade-left" data-aos-duration="650" data-aos-delay="240">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/ulif/5.jpg'?>" alt="Membre 3">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre3_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre3_fonction")?></p>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4" data-aos="zoom-in-up" data-aos-duration="650" data-aos-delay="360">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/ulif/9.jpg'?>" alt="Membre 4">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre4_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre4_fonction")?></p>
                </div>
            </div>
            <!-- Membre 5 - Nouveau avec image su1.jpg -->
            <div class="col-sm-6 col-md-3 mb-4" data-aos="flip-up" data-aos-duration="650" data-aos-delay="120">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/ulif/su1.jpg'?>" alt="Membre 5">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre5_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre5_fonction")?></p>
                </div>
            </div>
            <!-- Membre 6 - Nouveau avec image 8.jpg -->
            <div class="col-sm-6 col-md-3 mb-4" data-aos="flip-right" data-aos-duration="650" data-aos-delay="240">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/ulif/8.jpg'?>" alt="Membre 6">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre6_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre6_fonction")?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     MOSAÏQUE
     ========================================================= -->
<div class="section-galerie-mosaique section-orange-center">
<?php
$galerie_mosaique = [
    'ulif/1.jpg',  // ancre gauche
    'ulif/2.jpg',  // colonne A - haut
    'ulif/3.jpg',  // colonne B - haut
    'ulif/5.jpg',  // colonne A - bas
    'ulif/6.jpg',  // colonne B - bas
    'ulif/7.jpg',  // ancre droite
];
?>
    <div class="container">
        <h2 class="titre_section text-center mb-5" data-aos="fade-up"><?=t("galerie_titre")?></h2>
        <div class="galerie-mosaique-wrapper">

            <div class="mosaique-col mosaique-anchor">
                <div class="galerie-item" data-aos="zoom-in" data-aos-duration="600">
                    <img src="<?=base_url().'importations/assets/img/'.$galerie_mosaique[0]?>" alt="Photo équipe ulif.app 1">
                </div>
            </div>

            <div class="mosaique-col mosaique-pair mosaique-pair-a">
                <div class="galerie-item" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">
                    <img src="<?=base_url().'importations/assets/img/'.$galerie_mosaique[1]?>" alt="Photo équipe ulif.app 2">
                </div>
                <div class="galerie-item" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="250">
                    <img src="<?=base_url().'importations/assets/img/'.$galerie_mosaique[3]?>" alt="Photo équipe ulif.app 4">
                </div>
            </div>

            <div class="mosaique-col mosaique-pair mosaique-pair-b">
                <div class="galerie-item" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="150">
                    <img src="<?=base_url().'importations/assets/img/'.$galerie_mosaique[2]?>" alt="Photo équipe ulif.app 3">
                </div>
                <div class="galerie-item" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                    <img src="<?=base_url().'importations/assets/img/'.$galerie_mosaique[4]?>" alt="Photo équipe ulif.app 5">
                </div>
            </div>

            <div class="mosaique-col mosaique-anchor">
                <div class="galerie-item" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                    <img src="<?=base_url().'importations/assets/img/'.$galerie_mosaique[5]?>" alt="Photo équipe ulif.app 6">
                </div>
            </div>

        </div>
    </div>
</div>

<!-- =========================================================
     CTA FINAL
     ========================================================= -->
<div class="section-cta-about" data-aos="zoom-in" data-aos-duration="700">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-10 col-lg-8 text-center">
                <span class="cta-badge"><?=t("cta_badge")?></span>
                <h2><?=t("cta_about_titre")?></h2>
                <p class="cta-texte"><?=t("cta_about_texte")?></p>
                <div class="cta-actions">
                    <a href="<?=base_url().$lg.'/contact/'?>" class="btn-cta-primary"><?=t("btn_contact")?></a>
                    <a href="<?=base_url().$lg.'/courses/'?>" class="btn-cta-outline"><?=t("btn_decouvrir")?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript pour l'animation des chiffres -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const animateStats = (el) => {
        const target = parseInt(el.getAttribute('data-count'));
        const duration = 2000;
        const step = Math.max(1, Math.floor(target / 60));
        let current = 0;
        
        const updateNumber = () => {
            current += step;
            if (current >= target) {
                el.textContent = target >= 1000 ? target.toLocaleString() : target;
                return;
            }
            el.textContent = current >= 1000 ? current.toLocaleString() : current;
            requestAnimationFrame(updateNumber);
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateNumber();
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(el);
    };
    
    statNumbers.forEach(animateStats);
});
</script>