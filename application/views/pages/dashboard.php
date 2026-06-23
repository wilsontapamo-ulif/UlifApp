<div class="col-sm-12 offset-md-2  col-md-9">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1 " style="font-size: medium;">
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
        <div class="row">
            <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0"><?=t("welcome_back")?>,  <?=$_SESSION["nom"]." ".$_SESSION["prenom"]?> !</h5>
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
                                <a href="<?=base_url().$lg.'/courses/'?>" class="ulif-category-chip flex-shrink-0" style="min-width: 240px;" title="<?=$cat->libelle?>">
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
                                <a href="<?=base_url().$lg.'/courses/'?>" class="ulif-category-chip flex-shrink-0" style="min-width: 240px;" title="<?=$cat['title']?>">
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
            
            <?php if (!empty($user_favoris)): ?>
                <div class="col-12 mb-3">
                    <p class="text-muted" style="font-size: 13px;">Cliquez sur <i class="fa fa-heart" style="color: #DC3545;"></i> pour ajouter ou retirer des favoris.</p>
                </div>
                <?php foreach ($user_favoris as $fav): ?>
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
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-4 mb-3" style="background-color: #FAF8F5; border-radius: 16px; border: 1px dashed rgba(0,0,0,0.1);">
                        <i class="fa fa-heart-o" style="font-size: 32px; color: #ccc; margin-bottom: 10px;"></i>
                        <p class="text-muted mb-0">Vous n'avez pas encore de livre favoris.</p>
                        <p class="text-muted" style="font-size: 12px;">Explorez les livres ci-dessous et ajoutez-les à vos favoris !</p>
                    </div>
                </div>
                <?php if (!empty($all_modules)): ?>
                    <?php foreach ($all_modules as $mod): ?>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <div class="ulif-book-card d-flex flex-column justify-content-between" onclick="window.location='<?=base_url().$lg.'/f/'.$mod->id_module?>';" style="cursor: pointer; min-height: 250px;">
                                <img src="<?=$mod->img_module?>" class="ulif-book-cover">
                                <div>
                                    <h5 class="ulif-book-title"><?=$mod->titre_module?></h5>
                                    <span class="ulif-book-author">T. G. SONFFO</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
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
                        <div class="row justify-content-center">
                            <?php
                                $monthly_plan = null;
                                $annual_plans = [];
                                foreach ($plans as $p):
                                    if ($p->id_plan == 1) $monthly_plan = $p;
                                    if (in_array($p->id_plan, [2,3,4])) $annual_plans[] = $p;
                                endforeach;
                                $show_annual = !empty($annual_plans);
                                $plan_count = ($monthly_plan ? 1 : 0) + ($show_annual ? 1 : 0);
                                $col_size = $plan_count == 1 ? 'col-md-8' : 'col-md-6';
                                if ($monthly_plan):
                            ?>
                            <div class="<?=$col_size?> mb-4 mb-md-0">
                                <div class="card h-100 p-4" style="border-radius: 20px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 15px rgba(0,0,0,0.02); background-color: #FFFFFF;">
                                    <span class="badge badge-pill mb-2 align-self-start" style="background-color: rgba(224, 150, 32, 0.1); color: var(--ulif-primary); font-weight: 700; padding: 6px 12px;"><?=strtoupper($monthly_plan->nom_plan)?></span>
                                    <h4 class="font-weight-bold mt-2" style="color: var(--ulif-text-dark);"><?=$monthly_plan->prix?> <?=$monthly_plan->devise?></h4>
                                    <p class="text-muted" style="font-size: 13px; min-height: 50px;">Accès à tous les modules ULiF pendant 1 mois</p>
                                    
                                    <div class="mt-auto pt-3 border-top">
                                        <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$monthly_plan->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-block mb-2 font-weight-bold" style="background-color: var(--ulif-primary); color: #FFFFFF; border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-mobile mr-2" style="font-size: 16px;"></i> <?=t("local_pay")?> (<?=$monthly_plan->prix?> <?=$monthly_plan->devise?>)
                                            </button>
                                        </form>
                                        
                                        <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;">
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
                            
                            <?php if ($show_annual): $primary_annual = $annual_plans[0]; ?>
                            <div class="<?=$col_size?>">
                                <div class="card h-100 p-4" style="border-radius: 20px; border: 2px solid var(--ulif-primary); box-shadow: 0 8px 25px rgba(224, 150, 32, 0.08); background-color: #FFFFFF;">
                                    <span class="badge badge-pill align-self-start" style="background-color: var(--ulif-primary); color: #FFFFFF; font-weight: 700; padding: 6px 12px;">ANNUEL</span>
                                    <h4 class="font-weight-bold mt-2" style="color: var(--ulif-text-dark);"><?=$primary_annual->prix?> <?=$primary_annual->devise?></h4>
                                    <p class="text-muted" style="font-size: 13px; min-height: 50px;">Accès illimité à tous les modules ULiF pendant 1 an</p>
                                    
                                    <div class="mt-auto pt-3 border-top">
                                        <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$primary_annual->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-block mb-2 font-weight-bold" style="background-color: var(--ulif-primary); color: #FFFFFF; border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-mobile mr-2" style="font-size: 16px;"></i> <?=t("local_pay")?> (<?=$primary_annual->prix?> <?=$primary_annual->devise?>)
                                            </button>
                                        </form>
                                        
                                        <form method="post" action="<?=base_url()?>pay" style="display:inline-block; width:100%;">
                                            <input type="hidden" name="data_id" value="0">
                                            <input type="hidden" name="id_plan" value="<?=$primary_annual->id_plan?>">
                                            <input type="hidden" name="version" value="adhesion">
                                            <input type="hidden" name="web" value="1">
                                            <button type="submit" class="btn btn-outline-secondary btn-block font-weight-bold" style="border-radius: 12px; padding: 10px;">
                                                <i class="fa fa-credit-card mr-2"></i> <?=t("card_pay")?> (<?=$primary_annual->prix?> <?=$primary_annual->devise?>)
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
        <div class="row">
            <div class="col-sm-12 bg-info rounded pl-0">
                <?php if($_SESSION["niveau_adhesion"] == 1):?>
                    <div class="plan_free_header">
                        <div class="plan_free_left">
                            <h5 class="titre_user"><?=t("your_free_plan")?></h5>
                            <p class="description_user mb-0"><?=t("your_free_modules")?></p>
                        </div>
                        <button type="button" class="btn btn-sm btn_join_us btn_subscribe_year" data-toggle="modal" data-target="#annuel">
                            <i class="fa fa-check-circle"></i> <?=t("je_mabonne_annuel")?>
                        </button>
                    </div>
                <?php elseif(strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))):?>
                    <div class="plan_free_header">
                        <div class="plan_free_left">
                            <h5 class="titre_user"> <?=t("expiration_plan")?> <?= date("d-m-Y", strtotime($_SESSION["date_fin_abonnement"])) ?> !</h5>
                            <p class="description_user mb-0"><?=t("Please_renew")?></p>
                        </div>
                        <button type="button" class="btn btn-sm btn_join_us btn_subscribe_year" data-toggle="modal" data-target="#annuel">
                            <i class="fa fa-check-circle"></i> <?=t("je_mabonne_annuel")?>
                        </button>
                    </div>
                    <div class="mb-3">
                        <div class="description_user mt-3 col-sm-12 ml-0 text-center text-md-left">
                            <button type="button" class="btn btn-lg btn_achat mt-1" data-toggle="modal" data-target="#annuel">
                                <i class="fa fa-check-circle"></i> <?=t("annual_renew")?>
                            </button>
                        </div>
                    </div>
                <?php elseif($_SESSION["niveau_adhesion"] == 2 || $_SESSION["niveau_adhesion"] == 3):?>
                    <h5 class="titre_user text-md-left text-center"><?=t("actual_plan")?> <?= ($_SESSION["niveau_adhesion"] == 2)? t("monthly_plan_label"):t("annual_plan_label") ?></h5>
                    <p class="description_user text-md-left text-center"><?=t("actual_offers")?>  <?= ($_SESSION["date_fin_abonnement"])? date("d-m-Y", strtotime($_SESSION["date_fin_abonnement"])):t("date_error") ?>   </p>
                <?php else:?>
                    <h5 class="titre_user text-md-left text-center"><?=t("error_system")?></h5>
                    <p class="description_user text-md-left text-center"><?=t("contact_admin_please")?></p>
                <?php endif;?>
            </div>
        </div>

        <div class="row">
            <div class="">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <h2 class="titre_user_space text-md-left text-center"><?=t("wish_to_change")?></h2>
                            <p class="text-md-left text-center">
                                <strong>N. B. :</strong>  <?=t("nota_bene")?>
                            </p>
                        </div>
                    </div>
                    <div class="row <?=($_SESSION['niveau_adhesion'] == '1')?'zone_select pb-3 mt-2 rounded':''?>">
                        <div class="col-sm-12 col-md-4">
                            <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="img_about">
                        </div>
                        <div class="col-sm-12 offset-md-1 col-md-7">
                            <h2 class="titre_user_space text-md-left text-center"><?=t("free_access")?></h2>
                            <p class="text-justify">
                                <?=t("detail_free")?>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '1')?'titre_select':'d-none'?>">
                                <?=t("automatical_renew")?>
                            </p>
                        </div>
                    </div>

                    <!-- Désactivation plan d'abonnement Mensuel en attendant la validation -->
                    <div class="d-none row <?=($_SESSION['niveau_adhesion'] == '2')?'zone_select pb-3 mt-2 rounded':''?>">
                        <div class="col-sm-12 col-md-4">
                            <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>" alt="img_about">
                        </div>
                        <div class="col-sm-12 offset-md-1 col-md-7">
                            <h2 class="titre_user_space text-md-left text-center"><?=t("plan_2$")?></h2>
                            <p class="text-justify">
                                <?=t("month_user_space1")?>
                                <br>
                                <?=t("month_user_space2")?>
                            </p>

                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '1')?'':'d-none'?>">
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-lg btn_join_us" data-toggle="modal" data-target="#mensuel">
                                    <i class="fa fa-check-circle"></i>
                                    <?=t("je_mabonne")?>
                                </button>
                            </p>

                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '2')?'titre_select':'d-none'?>">
                                <?=t("you_subscribe")?><br>
                                <?=t("improve_offer")?>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '3')?'titre_select':'d-none'?>">
                                <?=t("on_top")?>
                            </p>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="mensuel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-md-left text-center col-sm-12 titre_select" id="exampleModalLongTitle"><?=t("what_paiement")?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_by")?></h5>
                                        <p class="text-center text-md-left"><?=t("price_2dol")?></p>
                                        <form method="post" class="mt-3 mx-auto <?=($_SESSION['niveau_adhesion'] == '2')?'d-none':''?>" action="<?='pay'?>">
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="1">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button type="submit" class="btn btn-lg btn_join_us"> <i class="fa fa-check-circle"></i> <?=t("local_pay")?></button>
                                            </p>
                                        </form>
                                        <hr>
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_card")?></h5>
                                        <p class="text-center text-md-left"><?=t("price_dol2")?></p>
                                        <form action="handleStripePayment" method="post" class="pb-2">
                                            <input name="type" id="" type="hidden" value="adhesion">
                                            <input name="id_module" id="" type="hidden" value="<?=$_SESSION['id_user']?>">
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="1">
                                            <input type="hidden" name="type" value="<?="adhesion"?>">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button class="btn btn-lg btn_add" type="submit" id="checkout-button"><i class="fa fa-check-circle"></i> <?=t("card_pay")?></button>
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row <?=($_SESSION['niveau_adhesion'] == '3')?'zone_select pb-3 mt-2 rounded':''?>">
                        <div class="col-sm-12 col-md-4">
                            <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>" alt="img_about">
                        </div>
                        <div class="col-sm-12 offset-md-1 col-md-7">
                            <h2 class="titre_user_space text-md-left text-center "><?=t("plan_20$")?></h2>
                            <p class="text-justify">
                                <?=t("description_20_user1")?>
                                <?=t("description_20_user2")?>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '2')?'':(($_SESSION['niveau_adhesion'] == '1')?'':'d-none')?>">
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-lg btn_join_us" data-toggle="modal" data-target="#annuel">
                                    <i class="fa fa-check-circle"></i> <?=t("je_mabonne")?>
                                </button>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '3')?'titre_select':'d-none'?>">
                                <?=t("you_subscribe")?>
                            </p>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="annuel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-md-left text-center col-sm-12 titre_select" id="exampleModalLongTitle"><?=t("what_paiement")?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <hr>
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_by")?></h5>
                                        <p class="text-center text-md-left">Prix : <?php
                                            $plan_annual = null;
                                            if (!empty($plans)) {
                                                foreach ($plans as $p) {
                                                    if ($p->id_plan == 2) { $plan_annual = $p; break; }
                                                }
                                            }
                                            echo $plan_annual ? number_format($plan_annual->prix, 0, ',', ' ') . ' ' . $plan_annual->devise : t("price_20dol");
                                        ?></p>
                                        <?php if(strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))) :?>
                                        <form method="post" class="mt-3 mx-auto" action="<?='pay'?>">
                                        <?php else :?>
                                        <form method="post" class="mt-3 mx-auto <?=($_SESSION['niveau_adhesion'] == '3')?'d-none':''?>" action="<?='pay'?>">
                                        <?php endif;?>
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="2">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button type="submit" class="btn btn-lg btn_join_us"> <i class="fa fa-check-circle"></i> <?=t("local_pay")?></button>
                                            </p>
                                        </form>
                                        <hr>
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_card")?></h5>
                                        <p class="text-center text-md-left">Prix : <?php
                                            $plan_usd = null;
                                            if (!empty($plans)) {
                                                foreach ($plans as $p) {
                                                    if ($p->id_plan == 4) { $plan_usd = $p; break; }
                                                }
                                            }
                                            echo $plan_usd ? number_format($plan_usd->prix, 0, ',', ' ') . ' ' . $plan_usd->devise : t("price_dol20");
                                        ?></p>
                                        <form action="handleStripePayment2" method="post" class="pb-2">
                                            <input name="type" id="" type="hidden" value="adhesion">
                                            <input name="id_module" id="" type="hidden" value="<?=$_SESSION['id_user']?>">
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="2">
                                            <input type="hidden" name="type" value="<?="adhesion"?>">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button class="btn btn-lg btn_add" type="submit" id="checkout-button"><i class="fa fa-check-circle"></i> <?=t("card_pay")?></button>
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <br>
                <br>
                <br>

            </div>
        </div>


    </div>
</div>

<style>
    .zone_select
    {
        background-color: #cfd4d8;
    }

    .titre_select
    {
        color: #00a884;
        text-transform: uppercase;
        font-weight: bold;
        font-size: medium;
    }

    .plan_free_header
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 15px;
        width: 100%;
        flex-wrap: wrap;
        gap: 10px;
    }

    .plan_free_left
    {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }

    .plan_free_left .titre_user
    {
        margin: 0;
        font-size: 1.1rem;
    }

    .plan_free_left .description_user
    {
        margin: 2px 0 0 0;
        padding: 0;
        font-size: 0.12rem;
        color: #030303;
    }

    .plan_free_header .btn_subscribe_year
    {
        margin-left: auto;
        white-space: normal;
        padding: 8px 20px;
        font-size: 0.8rem;
        min-width: auto;
        max-width: 100%;
        flex-shrink: 0;
        background-color: #0F1310;
        border-color: #090F0A;
        color: white;
        border-radius: 5px;
        font-weight: bold;
    }

    .plan_free_header .btn_subscribe_year:hover
    {
        background-color: #218838;
        border-color: #1e7e34;
        color: white;
    }

    @media (max-width: 700.98px)
    {
        .plan_free_header
        {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        
        .plan_free_header .btn_subscribe_year
        {
            margin-left: 0;
            width: 100%;
            text-align: center;
        }
        
        .plan_free_left .titre_user
        {
            text-align: center;
        }
        
        .plan_free_left .description_user
        {
            text-align: center;
        }
    }
</style>