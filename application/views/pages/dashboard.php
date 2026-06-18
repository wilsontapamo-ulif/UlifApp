<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        
        <?php if($flash_message !=""):?>
            <div class="row mb-3">
                <div class="text-center bg-success text-white col-sm-12 rounded shadow-sm p-3" style="font-size: medium; font-weight: 700;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        
        <?php
            if(isset($_SESSION["message"]))
                unset($_SESSION["message"]);
                
            $CI =& get_instance();
            
            // French Date Helper
            $french_days = ['Sunday'=>'Dimanche', 'Monday'=>'Lundi', 'Tuesday'=>'Mardi', 'Wednesday'=>'Mercredi', 'Thursday'=>'Jeudi', 'Friday'=>'Vendredi', 'Saturday'=>'Samedi'];
            $french_months = ['January'=>'Janvier', 'February'=>'Février', 'March'=>'Mars', 'April'=>'Avril', 'May'=>'Mai', 'June'=>'Juin', 'July'=>'Juillet', 'August'=>'Août', 'September'=>'Septembre', 'October'=>'Octobre', 'November'=>'Novembre', 'December'=>'Décembre'];
            $day_en = date('l');
            $month_en = date('F');
            $day_fr = isset($french_days[$day_en]) ? $french_days[$day_en] : $day_en;
            $month_fr = isset($french_months[$month_en]) ? $french_months[$month_en] : $month_en;
            $formatted_date = $day_fr . ' ' . date('j') . ' ' . $month_fr;
        ?>

        <!-- 1. Top Header Bar (Desktop & Mobile) -->
        <div class="row">
            <div class="ulif-topbar w-100 d-flex justify-content-between align-items-center">
                <div class="ulif-search-wrapper">
                    <i class="fa fa-search"></i>
                    <form action="<?=site_url('u/courses')?>" method="get">
                        <input type="text" name="search_query" class="ulif-search-input" placeholder="Rechercher un livre, un auteur, un module...">
                    </form>
                </div>
                <div class="ulif-header-actions d-flex align-items-center">
                    <a class="ulif-action-btn" href="<?=site_url('u/messages')?>">
                        <i class="fa fa-bell-o"></i>
                    </a>
                    <div class="ulif-profile-badge d-flex align-items-center">
                        <div class="ulif-profile-avatar">
                            <?=strtoupper(substr($_SESSION["prenom"], 0, 1))?>
                        </div>
                        <span class="ulif-profile-name ml-2"><?=$_SESSION["prenom"]." ".$_SESSION["nom"]?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Welcome Banner -->
        <div class="row mt-4">
            <div class="col-sm-12">
                <div class="ulif-welcome-date"><?= $formatted_date ?> - Bon retour parmi nous</div>
                <h1 class="ulif-welcome-title">Bonjour, <span><?=$_SESSION["prenom"]?></span>.</h1>
                <p class="ulif-welcome-subtitle"><?php if ($reading_streak > 0): ?>Vous avez lu <?=$reading_streak?> jour<?=$reading_streak > 1 ? 's' : ''?> d'affilée.<?php else: ?>Commencez votre formation dès aujourd'hui.<?php endif; ?> Continuez de vous former et vous atteindrez la liberté financière.</p>
            </div>
        </div>

        <!-- 3. Plan Card (Orange) & Streak Card -->
        <div class="row mt-4">
            <!-- Active Plan Card -->
            <div class="col-sm-12 col-md-7 mb-4">
                <div class="ulif-card-gold h-100 d-flex flex-column justify-content-between">
                    <div>
                        <?php if ($_SESSION["niveau_adhesion"] > 1 && strtotime($_SESSION["date_fin_abonnement"]) >= strtotime(date("Y-m-d"))): ?>
                            <span class="badge badge-pill mb-3">PLAN ANNUEL — ACTIF</span>
                            <h2 class="font-weight-bold mb-4" style="font-size: 28px; line-height: 1.2; color: #FFFFFF;">Accès complet à tous les modules</h2>
                        <?php else: ?>
                            <span class="badge badge-pill mb-3" style="background-color: #dc3545 !important;">PLAN GRATUIT — INACTIF</span>
                            <h2 class="font-weight-bold mb-4" style="font-size: 28px; line-height: 1.2; color: #FFFFFF;">Abonnez-vous pour accéder à tous les modules</h2>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4">
                        <div class="row align-items-end">
                            <div class="col-sm-7">
                                <div class="d-flex text-white-50" style="font-size: 11px; gap: 20px;">
                                    <div>
                                        <div class="text-uppercase font-weight-bold">Expire le</div>
                                        <div class="text-white font-weight-bold" style="font-size: 14px;">
                                            <?= ($_SESSION["date_fin_abonnement"]) ? date("d M Y", strtotime($_SESSION["date_fin_abonnement"])) : 'N/A' ?>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-uppercase font-weight-bold">Jours restants</div>
                                        <div class="text-white font-weight-bold" style="font-size: 14px;">
                                            <?php
                                                $date_fin = strtotime($_SESSION["date_fin_abonnement"]);
                                                $today = strtotime(date("Y-m-d"));
                                                $diff = $date_fin - $today;
                                                $days = max(0, ceil($diff / (3600 * 24)));
                                                echo $days . " jours";
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-5 text-md-right mt-2 mt-sm-0">
                                <?php if ($_SESSION["niveau_adhesion"] > 1 && strtotime($_SESSION["date_fin_abonnement"]) >= strtotime(date("Y-m-d"))): ?>
                                    <?php if (!empty($user->affiliated_code)): ?>
                                        <a href="<?=site_url('u/affiliation')?>" class="btn btn-gold-action btn-sm">Mon affiliation</a>
                                    <?php else: ?>
                                        <a href="<?=site_url('u/settings')?>" class="btn btn-gold-action btn-sm">Rejoindre l'affiliation</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-gold-action btn-sm" data-toggle="modal" data-target="#managePlanModal">S'abonner</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Reading Streak Card -->
            <div class="col-sm-12 col-md-5 mb-4">
                <div class="ulif-card h-100 d-flex flex-column justify-content-between" style="min-height: 200px;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-uppercase font-weight-bold text-muted" style="font-size: 11px; letter-spacing: 0.5px;">Série de lecture</span>
                            <h3 class="font-weight-black mt-1 mb-0" style="font-size: 32px; font-weight: 900; color: var(--ulif-text-dark);"><?=$reading_streak?><span style="font-size: 16px; font-weight: 700; color: var(--ulif-text-muted);">j</span></h3>
                        </div>
                        <div style="background: rgba(224, 150, 32, 0.1); width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--ulif-primary);">
                            <i class="fa fa-fire" style="font-size: 16px;"></i>
                        </div>
                    </div>
                    
                    <!-- Weekly Chart -->
                    <div class="streak-chart">
                        <?php
                            $days_week = ['L', 'M', 'M', 'J', 'V', 'S', 'D'];
                            $current_day_index = (date('N') - 1);
                            foreach ($days_week as $idx => $day):
                                $isActive = ($idx == $current_day_index) ? 'active' : '';
                                $hasActivity = isset($weekly_chart[$idx]) && $weekly_chart[$idx] ? 'has-activity' : '';
                                $height = $hasActivity ? '60px' : '20px';
                        ?>
                            <div class="streak-day-bar <?=$isActive?> <?=$hasActivity?>">
                                <div class="streak-bar" style="height: <?=$height?>; <?=$hasActivity ? 'background-color: var(--ulif-primary);' : ''?>"></div>
                                <span class="streak-label"><?=$day?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Stats Counters -->
        <div class="row">
            <div class="col-sm-6 col-md-3 mb-4">
                <div class="ulif-card d-flex align-items-center justify-content-between h-100" style="padding: 20px; margin-bottom: 0;">
                    <div>
                        <span class="text-uppercase font-weight-bold text-muted" style="font-size: 10px;">Livres lus</span>
                        <h4 class="font-weight-bold mt-1 mb-0" style="font-size: 22px; color: var(--ulif-text-dark);"><?=$total_modules?></h4>
                        <span class="text-success font-weight-bold" style="font-size: 11px;">+<?=$modules_this_month?> ce mois</span>
                    </div>
                    <div style="font-size: 20px;"><i class="fa fa-book" style="color: var(--ulif-primary);"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4">
                <div class="ulif-card d-flex align-items-center justify-content-between h-100" style="padding: 20px; margin-bottom: 0;">
                    <div>
                        <span class="text-uppercase font-weight-bold text-muted" style="font-size: 10px;">Heures d'écoute</span>
                        <h4 class="font-weight-bold mt-1 mb-0" style="font-size: 22px; color: var(--ulif-text-dark);"><?=round($audio_minutes / 60)?></h4>
                        <span class="text-muted" style="font-size: 11px;">audio</span>
                    </div>
                    <div style="font-size: 20px;"><i class="fa fa-headphones" style="color: var(--ulif-primary);"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4">
                <div class="ulif-card d-flex align-items-center justify-content-between h-100" style="padding: 20px; margin-bottom: 0;">
                    <div>
                        <span class="text-uppercase font-weight-bold text-muted" style="font-size: 10px;">Pages cette semaine</span>
                        <h4 class="font-weight-bold mt-1 mb-0" style="font-size: 22px; color: var(--ulif-text-dark);"><?=$pages_this_week?></h4>
                        <span class="text-muted" style="font-size: 11px;">objectif <?=$pages_goal?></span>
                    </div>
                    <div style="font-size: 20px;"><i class="fa fa-file-text-o" style="color: var(--ulif-primary);"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-4">
                <div class="ulif-card d-flex align-items-center justify-content-between h-100" style="padding: 20px; margin-bottom: 0;">
                    <div>
                        <span class="text-uppercase font-weight-bold text-muted" style="font-size: 10px;">Vidéos terminées</span>
                        <h4 class="font-weight-bold mt-1 mb-0" style="font-size: 22px; color: var(--ulif-text-dark);"><?=$videos_completed?></h4>
                        <span class="text-muted" style="font-size: 11px;">ce trimestre</span>
                    </div>
                    <div style="font-size: 20px;"><i class="fa fa-video-camera" style="color: var(--ulif-primary);"></i></div>
                </div>
            </div>
        </div>

        <!-- 5. Lectures en Cours -->
        <div class="row mt-4">
            <div class="col-sm-12 d-flex justify-content-between align-items-center">
                <h3 class="ulif-card-title mb-3">Lectures en cours</h3>
                <a href="<?=site_url('u/courses')?>" class="text-muted font-weight-bold" style="font-size: 12px; text-decoration: none;">Voir tout <i class="fa fa-chevron-right ml-1" style="font-size: 10px;"></i></a>
            </div>
            
            <?php
                $user_modules = $CI->admin_model->get_user_modules($_SESSION["id_user"]);
                
                if (!empty($user_modules)):
                    foreach (array_slice($user_modules, 0, 3) as $mod):
                        $prog = isset($mod->niveau_progression) ? $mod->niveau_progression : 0;
            ?>
                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between" onclick="window.location='<?=base_url().$lg.'/f/'.$mod->id_module?>';" style="cursor: pointer;">
                                <div class="d-flex align-items-center" style="gap: 16px;">
                                    <img src="<?=$mod->img_module?>" class="img-fluid rounded" style="width: 70px; height: 90px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                                    <div>
                                        <span class="text-uppercase font-weight-bold text-muted" style="font-size: 10px;">MODULE EN COURS</span>
                                        <h5 class="ulif-book-title mt-1 mb-1"><?=$mod->titre_module?></h5>
                                        <span class="ulif-book-author">T. G. SONFFO</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between font-weight-bold text-muted mb-1" style="font-size: 11px;">
                                        <span style="color: var(--ulif-primary);"><?=$prog?>%</span>
                                        <span>~15 min</span>
                                    </div>
                                    <div class="progress" style="height: 6px; border-radius: 3px; background-color: rgba(224, 150, 32, 0.08);">
                                        <div class="progress-bar" role="progressbar" style="width: <?=$prog?>%; background-color: var(--ulif-primary); border-radius: 3px;" aria-valuenow="<?=$prog?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
            <?php 
                    endforeach;
                else:
                    // Fallback mockup
                    $mock_books = [
                        ['title' => 'Père riche, père pauvre', 'author' => 'Robert Kiyosaki', 'prog' => 66, 'time' => '18 min', 'img' => 'importations/assets/img/formations.jpg'],
                        ['title' => 'L\'homme le plus riche de Babylone', 'author' => 'George S. Clason', 'prog' => 34, 'time' => '40 min', 'img' => 'importations/assets/img/coaching_personnel.jpg'],
                        ['title' => 'Réfléchissez et devenez riche', 'author' => 'Napoleon Hill', 'prog' => 12, 'time' => '53 min', 'img' => 'importations/assets/img/coaching_entreprises.jpg']
                    ];
                    foreach ($mock_books as $book):
            ?>
                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between" onclick="window.location='<?=base_url().$lg.'/courses/'?>';" style="cursor: pointer;">
                                <div class="d-flex align-items-center" style="gap: 16px;">
                                    <img src="<?=base_url().$book['img']?>" class="img-fluid rounded" style="width: 70px; height: 90px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                                    <div>
                                        <span class="text-uppercase font-weight-bold text-muted" style="font-size: 10px;">LIVRE MOCKUP</span>
                                        <h5 class="ulif-book-title mt-1 mb-1"><?=$book['title']?></h5>
                                        <span class="ulif-book-author"><?=$book['author']?></span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between font-weight-bold text-muted mb-1" style="font-size: 11px;">
                                        <span style="color: var(--ulif-primary);"><?=$book['prog']?>%</span>
                                        <span>~<?=$book['time']?></span>
                                    </div>
                                    <div class="progress" style="height: 6px; border-radius: 3px; background-color: rgba(224, 150, 32, 0.08);">
                                        <div class="progress-bar" role="progressbar" style="width: <?=$book['prog']?>%; background-color: var(--ulif-primary); border-radius: 3px;" aria-valuenow="<?=$book['prog']?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
            <?php 
                    endforeach;
                endif; 
            ?>
        </div>

        <!-- 6. Catégories Populaires -->
        <div class="row mt-4">
            <div class="col-sm-12 d-flex justify-content-between align-items-center">
                <h3 class="ulif-card-title mb-3">Catégories populaires</h3>
                <a href="<?=site_url('category')?>" class="text-muted font-weight-bold" style="font-size: 12px; text-decoration: none;">Toutes les catégories <i class="fa fa-chevron-right ml-1" style="font-size: 10px;"></i></a>
            </div>
            
            <div class="col-sm-12">
                <div class="ulif-horizontal-scroller">
                    <?php
                        if (!empty($categories_with_count)):
                            $icons = ['fa-line-chart', 'fa-briefcase', 'fa-piggy-bank', 'fa-comments-o', 'fa-university', 'fa-percent'];
                            foreach ($categories_with_count as $idx => $cat):
                                $icon = isset($icons[$idx % count($icons)]) ? $icons[$idx % count($icons)] : 'fa-tag';
                    ?>
                                <a href="<?=base_url().$lg.'/courses/'?>" class="ulif-category-chip flex-shrink-0" style="min-width: 240px;">
                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                        <div class="ulif-category-icon">
                                            <i class="fa <?=$icon?>"></i>
                                        </div>
                                        <div class="ulif-category-info">
                                            <h6><?=$cat->libelle?></h6>
                                            <span><?=$cat->nb_modules?> module<?=$cat->nb_modules > 1 ? 's' : ''?></span>
                                        </div>
                                    </div>
                                    <i class="fa fa-chevron-right text-muted" style="font-size: 10px;"></i>
                                </a>
                    <?php 
                            endforeach;
                        else:
                            $mock_cats = [
                                ['title' => 'Investissement', 'icon' => 'fa-line-chart'],
                                ['title' => 'Entrepreneuriat', 'icon' => 'fa-briefcase'],
                                ['title' => 'Épargne', 'icon' => 'fa-money'],
                                ['title' => 'Communication', 'icon' => 'fa-comments-o']
                            ];
                            foreach ($mock_cats as $cat):
                    ?>
                                <a href="<?=base_url().$lg.'/courses/'?>" class="ulif-category-chip flex-shrink-0" style="min-width: 240px;">
                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                        <div class="ulif-category-icon">
                                            <i class="fa <?=$cat['icon']?>"></i>
                                        </div>
                                        <div class="ulif-category-info">
                                            <h6><?=$cat['title']?></h6>
                                            <span>0 module</span>
                                        </div>
                                    </div>
                                    <i class="fa fa-chevron-right text-muted" style="font-size: 10px;"></i>
                                </a>
                    <?php 
                            endforeach;
                        endif; 
                    ?>
                </div>
            </div>
        </div>

        <!-- 7. Livres Favoris -->
        <div class="row mt-4">
            <div class="col-sm-12 d-flex justify-content-between align-items-center">
                <h3 class="ulif-card-title mb-3">Livres favoris</h3>
                <a href="<?=site_url('u/courses')?>" class="text-muted font-weight-bold" style="font-size: 12px; text-decoration: none;">Gérer <i class="fa fa-chevron-right ml-1" style="font-size: 10px;"></i></a>
            </div>
            
            <?php
                if (!empty($user_favoris)):
                    foreach ($user_favoris as $fav):
            ?>
                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between" style="position: relative;">
                                <button style="position: absolute; top: 24px; right: 24px; border: none; background: #FFFFFF; width: 32px; height: 32px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; color: #DC3545; outline: none; cursor: pointer;">
                                    <i class="fa fa-heart"></i>
                                </button>
                                <img src="<?=$fav->img_module?>" class="ulif-book-cover" onclick="window.location='<?=base_url().$lg.'/f/'.$fav->id_module?>';" style="cursor: pointer;">
                                <div>
                                    <h5 class="ulif-book-title"><?=$fav->titre_module?></h5>
                                    <span class="ulif-book-author">T. G. SONFFO</span>
                                </div>
                            </div>
                        </div>
            <?php 
                    endforeach;
                else:
                    $mock_favs = [
                        ['title' => 'Les secrets d\'un esprit millionnaire', 'author' => 'T. Harv Eker', 'img' => 'importations/assets/img/formations.jpg'],
                        ['title' => 'L\'art de la frugalité', 'author' => 'Émilie Mottais', 'img' => 'importations/assets/img/coaching_personnel.jpg'],
                        ['title' => 'Influence et manipulation', 'author' => 'Robert Cialdini', 'img' => 'importations/assets/img/coaching_entreprises.jpg']
                    ];
                    foreach ($mock_favs as $fav):
            ?>
                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between" style="position: relative;">
                                <button style="position: absolute; top: 24px; right: 24px; border: none; background: #FFFFFF; width: 32px; height: 32px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; color: #DC3545; outline: none; cursor: pointer;">
                                    <i class="fa fa-heart"></i>
                                </button>
                                <img src="<?=base_url().$fav['img']?>" class="ulif-book-cover" onclick="window.location='<?=base_url().$lg.'/courses/'?>';" style="cursor: pointer;">
                                <div>
                                    <h5 class="ulif-book-title"><?=$fav['title']?></h5>
                                    <span class="ulif-book-author"><?=$fav['author']?></span>
                                </div>
                            </div>
                        </div>
            <?php
                    endforeach;
                endif;
            ?>
        </div>

        <!-- 8. Recommendations Section -->
        <div class="row mt-4">
            <div class="col-sm-12 d-flex justify-content-between align-items-center">
                <h3 class="ulif-card-title mb-3">Recommandé selon vos lectures</h3>
                <a href="<?=site_url('u/courses')?>" class="text-muted font-weight-bold" style="font-size: 12px; text-decoration: none;">Actualiser <i class="fa fa-chevron-right ml-1" style="font-size: 10px;"></i></a>
            </div>
            
            <?php
                $rec_modules = $CI->admin_model->get_modules(3, 4);
                if (count($rec_modules) >= 4):
                    foreach ($rec_modules as $rec):
            ?>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between">
                                <img src="<?=$rec->img_module?>" class="ulif-book-cover" onclick="window.location='<?=base_url().$lg.'/f/'.$rec->id_module?>';" style="cursor: pointer;">
                                <div>
                                    <h5 class="ulif-book-title"><?=$rec->titre_module?></h5>
                                    <span class="ulif-book-author">T. G. SONFFO</span>
                                </div>
                            </div>
                        </div>
            <?php 
                    endforeach;
                else:
                    // Mock recommendations fallback
                    $mock_recs = [
                        ['title' => 'La semaine de 4 heures', 'author' => 'Timothy Ferriss', 'img' => 'importations/assets/img/formations.jpg'],
                        ['title' => 'Atomic Habits', 'author' => 'James Clear', 'img' => 'importations/assets/img/coaching_personnel.jpg'],
                        ['title' => 'Money: Master the Game', 'author' => 'Tony Robbins', 'img' => 'importations/assets/img/coaching_entreprises.jpg'],
                        ['title' => 'Le pouvoir du moment présent', 'author' => 'Eckhart Tolle', 'img' => 'importations/assets/img/formations.jpg']
                    ];
                    foreach ($mock_recs as $rec):
            ?>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between">
                                <img src="<?=base_url().$rec['img']?>" class="ulif-book-cover" onclick="window.location='<?=base_url().$lg.'/courses/'?>';" style="cursor: pointer;">
                                <div>
                                    <h5 class="ulif-book-title"><?=$rec['title']?></h5>
                                    <span class="ulif-book-author"><?=$rec['author']?></span>
                                </div>
                            </div>
                        </div>
            <?php 
                    endforeach;
                endif;
            ?>
        </div>

        <!-- 9. Annual Goal -->
        <div class="row mt-4 mb-5">
            <div class="col-sm-12">
                <div class="ulif-card" style="padding: 30px;">
                    <div class="row align-items-center">
                        <div class="col-sm-8">
                            <span class="text-uppercase font-weight-bold text-muted" style="font-size: 11px; letter-spacing: 0.5px;">Objectif Annuel</span>
                            <h4 class="font-weight-black mt-1" style="font-size: 26px; font-weight: 800; color: var(--ulif-text-dark);"><?=$year_done?> / <?=$year_goal?> <span style="font-size: 16px; font-weight: 700; color: var(--ulif-text-muted);">livres lus en <?=date('Y')?></span></h4>
                            <p class="text-muted mb-0" style="font-size: 13px;">Vous êtes à <?=$annual_progress?>% de votre objectif. Continuez sur cette lancée !</p>
                            <div class="progress mt-3" style="height: 10px; border-radius: 5px; background-color: rgba(224, 150, 32, 0.08);">
                                <div class="progress-bar" role="progressbar" style="width: <?=$annual_progress?>%; background-color: var(--ulif-primary); border-radius: 5px;" aria-valuenow="<?=$annual_progress?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-sm-4 text-md-right mt-3 mt-md-0">
                            <a href="<?=site_url('u/courses')?>" class="btn btn-primary" style="background-color: var(--ulif-primary); border-color: var(--ulif-primary); border-radius: 30px; font-weight: 700; padding: 12px 28px; box-shadow: 0 4px 15px rgba(224, 150, 32, 0.25);">Choisir un nouveau livre</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 10. Unified Manage Plan Modal -->
        <div class="modal fade" id="managePlanModal" tabindex="-1" role="dialog" aria-labelledby="managePlanModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content" style="border-radius: 24px; border: none; box-shadow: 0 15px 50px rgba(0,0,0,0.15);">
                    <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding: 24px;">
                        <h5 class="modal-title font-weight-bold" id="managePlanModalTitle" style="color: var(--ulif-text-dark); font-size: 20px;">
                            <i class="fa fa-sliders mr-2" style="color: var(--ulif-primary);"></i> Gérer mon abonnement ULiF
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                            <span aria-hidden="true" style="font-size: 24px;">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding: 24px; background-color: #FAF8F5;">
                        <div class="row">
                            <?php
                                $monthly_plan = null;
                                $annual_plans = [];
                                foreach ($plans as $p):
                                    if ($p->id_plan == 1) $monthly_plan = $p;
                                    if (in_array($p->id_plan, [2,3,4])) $annual_plans[] = $p;
                                endforeach;
                                if (!$monthly_plan):
                            ?>
                            <div class="col-12 text-center py-4 text-muted">Aucun plan disponible.</div>
                            <?php else: ?>
                            <!-- Monthly Subscription Column -->
                            <div class="col-md-6 mb-4 mb-md-0">
                                <div class="card h-100 p-4" style="border-radius: 20px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 15px rgba(0,0,0,0.02); background-color: #FFFFFF;">
                                    <span class="badge badge-pill mb-2 align-self-start" style="background-color: rgba(224, 150, 32, 0.1); color: var(--ulif-primary); font-weight: 700; padding: 6px 12px;"><?=strtoupper($monthly_plan->nom_plan)?></span>
                                    <h4 class="font-weight-bold mt-2" style="color: var(--ulif-text-dark);"><?=$monthly_plan->prix?> <?=$monthly_plan->devise?></h4>
                                    <p class="text-muted" style="font-size: 13px; min-height: 50px;">Accès à tous les modules ULiF pendant 1 mois</p>
                                    
                                    <div class="mt-auto pt-3 border-top">
                                        <!-- MoMo/OrangeMoney local pay -->
                                        <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$monthly_plan->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-block mb-2 font-weight-bold" style="background-color: var(--ulif-primary); color: #FFFFFF; border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-mobile mr-2" style="font-size: 16px;"></i> <?=t("local_pay")?> (<?=$monthly_plan->prix?> <?=$monthly_plan->devise?>)
                                            </button>
                                        </form>
                                        
                                        <!-- Card Stripe pay -->
                                        <form action="<?=base_url()?>handleStripePayment" method="post" style="display:inline-block; width:100%;">
                                            <input name="type" type="hidden" value="adhesion">
                                            <input name="id_module" type="hidden" value="<?=$_SESSION['id_user']?>">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$monthly_plan->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-outline-secondary btn-block font-weight-bold" style="border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-credit-card mr-2"></i> <?=t("card_pay")?> (<?=$monthly_plan->prix?> <?=$monthly_plan->devise?>)
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Annual Subscription Column -->
                            <div class="col-md-6">
                                <div class="card h-100 p-4" style="border-radius: 20px; border: 2px solid var(--ulif-primary); box-shadow: 0 8px 25px rgba(224, 150, 32, 0.08); background-color: #FFFFFF;">
                                    <?php $primary_annual = !empty($annual_plans) ? $annual_plans[0] : null; ?>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge badge-pill" style="background-color: var(--ulif-primary); color: #FFFFFF; font-weight: 700; padding: 6px 12px;">ANNUEL</span>
                                        <span class="font-weight-bold text-success" style="font-size: 11px; text-transform: uppercase;">Économisez 20%</span>
                                    </div>
                                    <?php if ($primary_annual): ?>
                                    <h4 class="font-weight-bold mt-2" style="color: var(--ulif-text-dark);"><?=$primary_annual->prix?> <?=$primary_annual->devise?></h4>
                                    <p class="text-muted" style="font-size: 13px; min-height: 50px;">Accès illimité à tous les modules ULiF pendant 1 an</p>
                                    
                                    <div class="mt-auto pt-3 border-top">
                                        <!-- MoMo/OrangeMoney local pay -->
                                        <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$primary_annual->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-block mb-2 font-weight-bold" style="background-color: var(--ulif-primary); color: #FFFFFF; border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-mobile mr-2" style="font-size: 16px;"></i> <?=t("local_pay")?> (<?=$primary_annual->prix?> <?=$primary_annual->devise?>)
                                            </button>
                                        </form>
                                        
                                        <!-- Card Stripe pay -->
                                        <form action="<?=base_url()?>handleStripePayment2" method="post" style="display:inline-block; width:100%;">
                                            <input name="type" type="hidden" value="adhesion">
                                            <input name="id_module" type="hidden" value="<?=$_SESSION['id_user']?>">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$primary_annual->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-outline-secondary btn-block font-weight-bold" style="border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-credit-card mr-2"></i> <?=t("card_pay")?> (<?=$primary_annual->prix?> <?=$primary_annual->devise?>)
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <?php if (count($annual_plans) > 1): ?>
                                    <div class="mt-3 pt-2 border-top">
                                        <small class="text-muted">Également disponible :</small>
                                        <?php for ($i = 1; $i < count($annual_plans); $i++): $ap = $annual_plans[$i]; ?>
                                            <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;" class="mt-1">
                                                <input type="hidden" name="data_id" value="0">
                                                <input type="hidden" name="id_plan" value="<?=$ap->id_plan?>">
                                                <input type="hidden" name="version" value="adhesion">
                                                <input type="hidden" name="web" value="1">
                                                <button type="submit" class="btn btn-sm btn-block font-weight-bold" style="background-color: #F0EDE8; color: var(--ulif-text-dark); border-radius: 10px; padding: 8px;">
                                                    <?=$ap->nom_plan?> - <span class="font-weight-bold"><?=$ap->prix?> <?=$ap->devise?></span>
                                                </button>
                                            </form>
                                        <?php endfor; ?>
                                        <p class="mt-2 mb-0"><small class="text-muted">Pour les paiements par carte Stripe, sélectionnez l'abonnement annuel ci-dessus.</small></p>
                                    </div>
                                    <?php endif; ?>
                                    <?php else: ?>
                                    <p class="text-muted">Aucun plan annuel disponible.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
