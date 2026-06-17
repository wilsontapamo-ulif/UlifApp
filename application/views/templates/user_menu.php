<!-- Desktop Aside Sidebar (d-none d-md-flex) -->
<aside class="ulif-sidebar d-none d-md-flex flex-column">
    <a href="<?=base_url()?>" class="sidebar-logo">
        <img src="<?=base_url().'importations/assets/img/logo.png'?>" />
        <span>ULiF</span>
    </a>
    <ul class="sidebar-nav">
        <li class="nav-item <?=($page == 'dashboard')?'active':''?>">
            <?=anchor('u/dashboard', '<i class="fa fa-dashboard"></i> '.t('my_space'), ['class'=> "nav-link"]);?>
        </li>
        <li class="nav-item <?=($page == 'courses')?'active':''?>">
            <?=anchor('u/courses', '<i class="fa fa-graduation-cap"></i> '.t('cours'), ['class'=> "nav-link"]);?>
        </li>
        <li class="nav-item <?=($page == 'stats')?'active':''?>">
            <?=anchor('u/stats', '<i class="fa fa-bar-chart"></i> '.t('my_stats'), ['class'=> "nav-link"]);?>
        </li>
        <li class="nav-item <?=($page == 'messages')?'active':''?>">
            <?=anchor('u/messages', '<i class="fa fa-envelope-o"></i> '.t('Messages'), ['class'=> "nav-link"]);?>
        </li>
        <li class="nav-item <?=($page == 'paiements')?'active':''?>">
            <?=anchor('u/paiements', '<i class="fa fa-money"></i> '.t('Transactions'), ['class'=> "nav-link"]);?>
        </li>
        <li class="nav-item <?=($page == 'settings')?'active':''?>">
            <?=anchor('u/settings', '<i class="fa fa-cogs"></i> '.t('Paramètres'), ['class'=> "nav-link"]);?>
        </li>
        <?php if(!empty($user->affiliated_code)): ?>
        <li class="nav-item <?=($page == 'affiliation')?'active':''?>">
            <?=anchor('u/affiliation', '<i class="fa fa-users"></i> '.t('Mon Affiliation'), ['class'=> "nav-link"]);?>
        </li>
        <?php endif; ?>
    </ul>
    
    <div class="sidebar-footer">
        <!-- WhatsApp Support Link -->
        <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg'))?>" class="nav-link" target="_blank" style="border: none; padding: 10px 18px; color: #25D366; background: rgba(37, 211, 102, 0.05); border-radius: 12px; font-weight: 700; text-decoration: none;">
            <img class="img-fluid mr-2" src="<?=base_url().'importations/assets/img/whatsapp.png'?>" alt="Logo WhatsApp" style="width: 24px; height: 24px; display: inline-block; vertical-align: middle;">
            WhatsApp Support
        </a>
        <!-- Logout Link -->
        <?=anchor('deconnexion', '<i class="fa fa-sign-out"></i> '.t('Déconnexion'), ['class'=> "nav-link", 'style'=>'color: #DC3545;']);?>
    </div>
</aside>

<!-- Mobile Glassmorphic Bottom Navigation Bar (d-flex d-md-none) -->
<nav class="ulif-mobile-nav d-flex d-md-none justify-content-around align-items-center">
    <a href="<?=site_url('u/dashboard')?>" class="mobile-nav-link <?=($page == 'dashboard')?'active':''?>">
        <i class="fa fa-dashboard"></i>
        <span>Tableau</span>
    </a>
    <a href="<?=site_url('u/courses')?>" class="mobile-nav-link <?=($page == 'courses')?'active':''?>">
        <i class="fa fa-graduation-cap"></i>
        <span><?=t('cours')?></span>
    </a>
    <a href="<?=site_url('u/stats')?>" class="mobile-nav-link <?=($page == 'stats')?'active':''?>">
        <i class="fa fa-bar-chart"></i>
        <span>Stats</span>
    </a>
    <a href="<?=site_url('u/messages')?>" class="mobile-nav-link <?=($page == 'messages')?'active':''?>">
        <i class="fa fa-envelope-o"></i>
        <span>Messages</span>
    </a>
    
    <!-- Dropup Menu for other options -->
    <div class="dropup">
        <a class="mobile-nav-link dropdown-toggle <?=in_array($page, ['paiements', 'settings', 'affiliation']) ? 'active' : ''?>" href="#" id="mobileMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor: pointer;">
            <i class="fa fa-ellipsis-h"></i>
            <span>Plus</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="mobileMenuLink" style="border-radius: 16px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 -10px 30px rgba(0,0,0,0.1); padding: 8px; margin-bottom: 15px;">
            <?=anchor('u/settings', '<i class="fa fa-cogs mr-2"></i> '.t('Paramètres'), ['class'=> "dropdown-item", 'style' => 'border-radius: 10px; font-weight: 600; padding: 10px 15px; color: #5A5650;']);?>
            <?=anchor('u/paiements', '<i class="fa fa-money mr-2"></i> '.t('Transactions'), ['class'=> "dropdown-item", 'style' => 'border-radius: 10px; font-weight: 600; padding: 10px 15px; color: #5A5650;']);?>
            <?php if(!empty($user->affiliated_code)): ?>
            <?=anchor('u/affiliation', '<i class="fa fa-users mr-2"></i> '.t('Mon Affiliation'), ['class'=> "dropdown-item", 'style' => 'border-radius: 10px; font-weight: 600; padding: 10px 15px; color: #5A5650;']);?>
            <?php endif; ?>
            <div class="dropdown-divider"></div>
            <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg'))?>" class="dropdown-item" target="_blank" style="border-radius: 10px; font-weight: 600; padding: 10px 15px; color: #25D366;">
                <i class="fa fa-whatsapp mr-2"></i> WhatsApp Support
            </a>
            <?=anchor('deconnexion', '<i class="fa fa-sign-out mr-2"></i> '.t('Déconnexion'), ['class'=> "dropdown-item", 'style' => 'border-radius: 10px; font-weight: 600; padding: 10px 15px; color: #DC3545;']);?>
        </div>
    </div>
</nav>

<!-- Main content wrapper helper to offset for the left sidebar on desktop -->