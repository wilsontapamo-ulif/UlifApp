<link rel="stylesheet" href="<?=base_url().'importations/assets/css/about.css'?>">

<!-- =========================================================
     HERO
     ========================================================= -->
<<<<<<< HEAD
<div class="hero-about" style="background-image:url('<?=base_url().'importations/assets/img/ulif/hero.jpg'?>');">
=======
<div class="hero-about" style="background-image:url('<?=base_url().'importations/assets/img/formations.jpg'?>');">
>>>>>>> 805e9f7e532397153115a97c7004f8c6cd3a82d7
    <div class="hero-about-overlay"></div>
    <div class="container hero-about-content">
        <div class="row">
            <div class="col-sm-12 col-md-9">
                <p class="hero-about-slogan"><?=t("slogan_about")?></p>
                <h1 class="hero-about-titre">ulif.app <span style="font-weight:300">— <?=t("sub_titre_about")?></span></h1>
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
     SLOGAN SECTION - Bloc Style 1
     ========================================================= -->
<div class="section-slogan">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-10 col-lg-8 text-center" data-aos="fade-up" data-aos-duration="800">
                <div class="slogan-badge"><?=t("slogan_badge")?></div>
                <h2 class="slogan-titre"><?=t("slogan_principal")?></h2>
                <p class="slogan-texte"><?=t("slogan_description")?></p>
                <div class="slogan-separator">
                    <span></span>
                    <i class="fa fa-star"></i>
                    <span></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     QUI SOMMES-NOUS - Bloc Style 2 (avec statistiques améliorées)
     ========================================================= -->
<div class="section-qui-sommes-nous">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-lg-10" data-aos="fade-up" data-aos-duration="800">
                <div class="qui-header">
                    <span class="qui-sommes-nous-badge"><?=t("badge_qui_sommes_nous")?></span>
                    <h2 class="titre_section"><?=t("qui_sommes_nous_titre")?></h2>
                    <p class="qui-description"><?=t("qui_sommes_nous_texte")?></p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700">
                <div class="qui-card">
                    <div class="qui-card-icon">
                        <i class="fa fa-rocket"></i>
                    </div>
                    <h3><?=t("qui_card1_titre")?></h3>
                    <p><?=t("qui_card1_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                <div class="qui-card">
                    <div class="qui-card-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h3><?=t("qui_card2_titre")?></h3>
                    <p><?=t("qui_card2_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="300">
                <div class="qui-card">
                    <div class="qui-card-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <h3><?=t("qui_card3_titre")?></h3>
                    <p><?=t("qui_card3_texte")?></p>
                </div>
            </div>
        </div>

        <!-- Statistiques professionnelles -->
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
     NOTRE VISION - Bloc Style 3
     ========================================================= -->
<div class="section-vision">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-lg-10" data-aos="fade-up" data-aos-duration="800">
                <div class="vision-header">
                    <span class="vision-badge"><?=t("vision_badge")?></span>
                    <h2 class="titre_section"><?=t("vision_titre")?></h2>
                    <p class="vision-description"><?=t("vision_texte")?></p>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700">
                <div class="vision-step">
                    <div class="vision-step-number">01</div>
                    <div class="vision-step-line"></div>
                    <div class="vision-step-content">
                        <h3><?=t("vision_step1_titre")?></h3>
                        <p><?=t("vision_step1_texte")?></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                <div class="vision-step">
                    <div class="vision-step-number">02</div>
                    <div class="vision-step-line"></div>
                    <div class="vision-step-content">
                        <h3><?=t("vision_step2_titre")?></h3>
                        <p><?=t("vision_step2_texte")?></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="300">
                <div class="vision-step">
                    <div class="vision-step-number">03</div>
                    <div class="vision-step-line"></div>
                    <div class="vision-step-content">
                        <h3><?=t("vision_step3_titre")?></h3>
                        <p><?=t("vision_step3_texte")?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     NOS VALEURS - Bloc Style 4
     ========================================================= -->
<div class="section-valeurs">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-8 text-center" data-aos="fade-up">
                <span class="valeurs-badge"><?=t("valeurs_badge")?></span>
                <h2 class="titre_section"><?=t("valeurs_titre")?></h2>
                <p class="valeurs-sous-titre"><?=t("valeurs_sous_titre")?></p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700">
                <div class="valeur-card">
                    <div class="valeur-icone"><i class="fa fa-lightbulb-o"></i></div>
                    <h3 class="valeur-titre"><?=t("valeur_intelligence_titre")?></h3>
                    <p class="valeur-texte"><?=t("valeur_intelligence_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                <div class="valeur-card">
                    <div class="valeur-icone"><i class="fa fa-line-chart"></i></div>
                    <h3 class="valeur-titre"><?=t("valeur_performance_titre")?></h3>
                    <p class="valeur-texte"><?=t("valeur_performance_texte")?></p>
                </div>
            </div>
            <div class="col-sm-12 col-md-4 mb-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="300">
                <div class="valeur-card">
                    <div class="valeur-icone"><i class="fa fa-shield"></i></div>
                    <h3 class="valeur-titre"><?=t("valeur_resilience_titre")?></h3>
                    <p class="valeur-texte"><?=t("valeur_resilience_texte")?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     ÉQUIPE - Bloc Style 5
     ========================================================= -->
<div class="section-equipe">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-8 text-center" data-aos="fade-up">
                <span class="equipe-badge"><?=t("equipe_badge")?></span>
                <h2 class="titre_section"><?=t("equipe_titre")?></h2>
                <p class="equipe-sous-titre"><?=t("equipe_sous_titre")?></p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-sm-6 col-md-3 mb-4" data-aos="fade-up" data-aos-duration="600">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/finances.jpg'?>" alt="Membre 1">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre1_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre1_fonction")?></p>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/team/team2.jpg'?>" alt="Membre 2">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre2_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre2_fonction")?></p>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/team/team3.jpg'?>" alt="Membre 3">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre3_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre3_fonction")?></p>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="450">
                <div class="membre-card">
                    <div class="membre-image">
                        <img src="<?=base_url().'importations/assets/img/team/team4.jpg'?>" alt="Membre 4">
                        <div class="membre-social">
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                    <h4 class="membre-nom"><?=t("membre4_nom")?></h4>
                    <p class="membre-fonction"><?=t("membre4_fonction")?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     CARROUSEL - Bloc Style 6
     ========================================================= -->
<div class="section-carousel-about">
    <div class="container">
        <h2 class="titre_section text-center mb-5" data-aos="fade-up"><?=t("carousel_titre")?></h2>
        <div id="carouselUlifAbout" class="carousel slide carousel-about" data-ride="carousel" data-aos="fade-up" data-aos-duration="800">
            <ol class="carousel-indicators">
                <li data-target="#carouselUlifAbout" data-slide-to="0" class="active"></li>
                <li data-target="#carouselUlifAbout" data-slide-to="1"></li>
                <li data-target="#carouselUlifAbout" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="Formation ulif.app 1">
                    <div class="carousel-about-caption"><span><?=t("carousel_legende_1")?></span></div>
                </div>
                <div class="carousel-item">
                    <img src="<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>" alt="Formation ulif.app 2">
                    <div class="carousel-about-caption"><span><?=t("carousel_legende_2")?></span></div>
                </div>
                <div class="carousel-item">
                    <img src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="Formation ulif.app 3">
                    <div class="carousel-about-caption"><span><?=t("carousel_legende_3")?></span></div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselUlifAbout" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Précédent</span>
            </a>
            <a class="carousel-control-next" href="#carouselUlifAbout" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Suivant</span>
            </a>
        </div>
    </div>
</div>

<!-- =========================================================
     MOSAÏQUE - Bloc Style 7
     ========================================================= -->
<?php
$galerie_mosaique = [
    'galerie/photo1.jpg', 'galerie/photo2.jpg', 'galerie/photo3.jpg',
    'galerie/photo4.jpg', 'galerie/photo5.jpg', 'galerie/photo6.jpg',
];
?>
<div class="section-galerie-mosaique">
    <div class="container">
        <h2 class="titre_section text-center mb-5" data-aos="fade-up"><?=t("galerie_titre")?></h2>
        <div class="galerie-mosaique-wrapper">
            <?php $g = 0; foreach ($galerie_mosaique as $photo): $g++; ?>
            <div class="galerie-item galerie-offset-<?=$g?>" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="<?=$g * 100?>">
                <img src="<?=base_url().'importations/assets/img/'.$photo?>" alt="Photo équipe ulif.app <?=$g?>">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- =========================================================
     CTA FINAL - Bloc Style 8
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
    // Animation des statistiques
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