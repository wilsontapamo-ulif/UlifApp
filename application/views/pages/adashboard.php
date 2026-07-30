<link rel="stylesheet" href="<?= import_url('css/admin-dashboard-home.css'); ?>?v=20260730e">

<?php
    $admin_name = isset($_SESSION["nom"]) ? $_SESSION["nom"] : "Administrateur";
    $admin_total_solde = (isset($solde) && isset($solde->total) && $solde->total !== null) ? (float) $solde->total : 0;
    $admin_modules = isset($nbre_modules) ? (int) $nbre_modules : 0;
    $admin_students = isset($nbre_etudiants) ? (int) $nbre_etudiants : 0;
    $admin_monthly = isset($nbre_adhesion_m) ? (int) $nbre_adhesion_m : 0;
    $admin_annual = isset($nbre_adhesion_a) ? (int) $nbre_adhesion_a : 0;
    $admin_total_adhesion = $admin_monthly + $admin_annual;
    $admin_annual_ratio = $admin_total_adhesion > 0 ? round(($admin_annual / $admin_total_adhesion) * 100) : 0;
    $admin_monthly_ratio = $admin_total_adhesion > 0 ? 100 - $admin_annual_ratio : 0;
    $admin_avg_students = $admin_modules > 0 ? round($admin_students / $admin_modules, 1) : 0;
    $admin_featured_modules = array_slice(isset($module_follow) ? $module_follow : array(), 0, 3);
    $admin_total_top_followers = 0;
    foreach ((isset($module_follow) ? $module_follow : array()) as $admin_module_item) {
        $admin_total_top_followers += isset($admin_module_item->total) ? (int) $admin_module_item->total : 0;
    }
    $admin_top_conversion = $admin_students > 0 ? min(100, round(($admin_total_top_followers / $admin_students) * 100)) : 0;

    if(isset($_SESSION["message"])) {
        unset($_SESSION["message"]);
    }
?>

<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100 ulif-admin-home">

        <?php if($flash_message != ""):?>
            <aside class="ulif-admin-toast" id="adminWelcomeToast" aria-live="polite" aria-atomic="true">
                <div class="ulif-admin-toast__icon">
                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>
                <div class="ulif-admin-toast__content">
                    <p class="ulif-admin-toast__eyebrow">Connexion réussie</p>
                    <p class="ulif-admin-toast__message"><?=$flash_message?></p>
                </div>
                <button type="button" class="ulif-admin-toast__close" aria-label="Fermer la notification">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </aside>
        <?php endif;?>

        <section class="ulif-admin-home__hero">
            <div class="ulif-admin-home__hero-main">
                <div class="ulif-admin-home__hero-badge">
                    <i class="fa fa-bolt" aria-hidden="true"></i>
                    Tableau de bord administrateur
                </div>
                <h1 class="ulif-admin-home__hero-title">Pilotez la croissance de ULiF depuis un centre de commande moderne.</h1>
                <p class="ulif-admin-home__hero-text">
                    Suivez vos cours, vos adhésions, votre base d'apprenants et les revenus de la plateforme
                    depuis une page d'accueil repensée pour une lecture rapide et une prise de décision fluide.
                </p>

                <div class="ulif-admin-home__hero-actions">
                    <a href="<?=base_url().'a/acourses'?>" class="btn btn_add">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i> Gérer les cours
                    </a>
                    <a href="<?=base_url().'a/alist'?>" class="btn btn_add_dark">
                        <i class="fa fa-users" aria-hidden="true"></i> Voir les utilisateurs
                    </a>
                    <a href="<?=base_url().'u/comptable'?>" class="btn btn-outline-dark ulif-admin-home__ghost-btn">
                        <i class="fa fa-university" aria-hidden="true"></i> Comptabilité
                    </a>
                </div>

                <div class="ulif-admin-home__hero-metrics">
                    <article class="ulif-admin-home__metric">
                        <span class="ulif-admin-home__metric-label">Solde encaissé</span>
                        <strong><?= number_format($admin_total_solde, 0, ',', ' ') ?> <small>FCFA</small></strong>
                    </article>
                    <article class="ulif-admin-home__metric">
                        <span class="ulif-admin-home__metric-label">Moyenne apprenants / cours</span>
                        <strong><?= number_format($admin_avg_students, 1, ',', ' ') ?></strong>
                    </article>
                    <article class="ulif-admin-home__metric">
                        <span class="ulif-admin-home__metric-label">Poids du top catalogue</span>
                        <strong><?= $admin_top_conversion ?>%</strong>
                    </article>
                </div>
            </div>

            <aside class="ulif-admin-home__hero-panel">
                <div class="ulif-admin-home__profile">
                    <div class="ulif-admin-home__avatar">
                        <?= strtoupper(substr($admin_name, 0, 1)) ?>
                    </div>
                    <div>
                        <p class="ulif-admin-home__profile-kicker">Bonjour</p>
                        <h2><?= htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="mb-0">Bienvenue dans votre espace de supervision.</p>
                    </div>
                </div>

                <div class="ulif-admin-home__donut-card">
                    <div class="ulif-admin-home__donut"
                        style="--annual-ratio: <?= $admin_annual_ratio ?>%; --monthly-ratio: <?= $admin_monthly_ratio ?>%;">
                        <div class="ulif-admin-home__donut-center">
                            <strong><?= $admin_total_adhesion ?></strong>
                            <span>adhésions</span>
                        </div>
                    </div>

                    <div class="ulif-admin-home__donut-legend">
                        <div>
                            <span class="ulif-admin-home__legend-dot is-annual"></span>
                            <strong><?= $admin_annual ?></strong>
                            <small>Annuelles</small>
                        </div>
                        <div>
                            <span class="ulif-admin-home__legend-dot is-monthly"></span>
                            <strong><?= $admin_monthly ?></strong>
                            <small>Mensuelles</small>
                        </div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="ulif-admin-home__kpis">
            <article class="ulif-admin-home__kpi-card">
                <div class="ulif-admin-home__kpi-icon is-indigo"><i class="fa fa-book" aria-hidden="true"></i></div>
                <div>
                    <span class="ulif-admin-home__kpi-label">Catalogue</span>
                    <strong class="ulif-admin-home__kpi-value"><?= number_format($admin_modules, 0, ',', ' ') ?></strong>
                    <p class="mb-0">Cours actifs proposés sur la plateforme.</p>
                </div>
            </article>

            <article class="ulif-admin-home__kpi-card">
                <div class="ulif-admin-home__kpi-icon is-cyan"><i class="fa fa-user-circle" aria-hidden="true"></i></div>
                <div>
                    <span class="ulif-admin-home__kpi-label">Apprenants</span>
                    <strong class="ulif-admin-home__kpi-value"><?= number_format($admin_students, 0, ',', ' ') ?></strong>
                    <p class="mb-0">Comptes inscrits et suivis dans votre écosystème.</p>
                </div>
            </article>

            <article class="ulif-admin-home__kpi-card">
                <div class="ulif-admin-home__kpi-icon is-emerald"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></div>
                <div>
                    <span class="ulif-admin-home__kpi-label">Adhésions annuelles</span>
                    <strong class="ulif-admin-home__kpi-value"><?= number_format($admin_annual, 0, ',', ' ') ?></strong>
                    <p class="mb-0">Formule premium longue durée avec engagement élevé.</p>
                </div>
            </article>

            <article class="ulif-admin-home__kpi-card">
                <div class="ulif-admin-home__kpi-icon is-amber"><i class="fa fa-refresh" aria-hidden="true"></i></div>
                <div>
                    <span class="ulif-admin-home__kpi-label">Adhésions mensuelles</span>
                    <strong class="ulif-admin-home__kpi-value"><?= number_format($admin_monthly, 0, ',', ' ') ?></strong>
                    <p class="mb-0">Volume récurrent à convertir vers des offres annuelles.</p>
                </div>
            </article>
        </section>

        <section class="ulif-admin-home__content-grid">
            <div class="ulif-admin-home__left-column">
                <div class="ulif-admin-home__section-card">
                    <div class="ulif-admin-home__section-head">
                        <div>
                            <span class="ulif-admin-home__section-kicker">Modules populaires</span>
                            <h3>Les cours qui tirent la traction</h3>
                        </div>
                        <a href="<?=base_url().'a/acourses'?>" class="ulif-admin-home__section-link">Voir tout</a>
                    </div>

                    <div class="ulif-admin-home__featured-grid">
                        <?php if (empty($admin_featured_modules)): ?>
                            <article class="ulif-admin-home__featured-card is-empty">
                                <p class="mb-0">Aucune donnée de popularité n'est encore disponible.</p>
                            </article>
                        <?php else: ?>
                            <?php $featured_rank = 1; foreach ($admin_featured_modules as $featured_module): ?>
                                <article class="ulif-admin-home__featured-card">
                                    <div class="ulif-admin-home__featured-rank">Top <?= $featured_rank ?></div>
                                    <h4><?= htmlspecialchars($featured_module->titre_module, ENT_QUOTES, 'UTF-8') ?></h4>
                                    <p>Module à fort engagement, utile pour les campagnes de mise en avant et d'upsell.</p>
                                    <div class="ulif-admin-home__featured-footer">
                                        <strong><?= (int) $featured_module->total ?></strong>
                                        <span>inscrits</span>
                                    </div>
                                </article>
                            <?php $featured_rank++; endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="ulif-admin-home__section-card">
                    <div class="ulif-admin-home__section-head">
                        <div>
                            <span class="ulif-admin-home__section-kicker">Performance catalogue</span>
                            <h3>Classement des cours par ordre de popularité</h3>
                        </div>
                    </div>

                    <div class="card arrondi table-responsive ulif-admin-table-card">
                        <table class="table table-striped table-hover ulif-admin-table" id="adminRankingTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Titre module</th>
                                    <th>Nombre d'inscrits</th>
                                    <th>Poids relatif</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($module_follow as $rubrique): ?>
                                    <?php
                                        $module_total = (int) $rubrique->total;
                                        $module_share = $admin_total_top_followers > 0 ? round(($module_total / $admin_total_top_followers) * 100) : 0;
                                    ?>
                                    <tr>
                                        <td><span class="ulif-admin-rank-badge"><?= $i++ ?></span></td>
                                        <td>
                                            <span class="ulif-admin-cell-title">
                                                <i class="fa fa-book" aria-hidden="true"></i>
                                                <span><?= htmlspecialchars($rubrique->titre_module, ENT_QUOTES, 'UTF-8') ?></span>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="ulif-admin-cell-meta">
                                                <i class="fa fa-users" aria-hidden="true"></i>
                                                <?= $module_total ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="ulif-admin-home__table-progress">
                                                <div class="ulif-admin-home__table-progress-bar" style="width: <?= $module_share ?>%;"></div>
                                            </div>
                                            <small><?= $module_share ?>% du top suivi</small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <nav class="ulif-admin-home__table-mobile-pager" id="adminRankingMobilePager" aria-label="Pagination mobile du classement" hidden>
                            <button type="button" class="ulif-admin-home__table-mobile-page is-active" data-page="0" aria-label="Page 1">1</button>
                            <span class="ulif-admin-home__table-mobile-dots" aria-hidden="true"></span>
                            <button type="button" class="ulif-admin-home__table-mobile-page" data-page="1" aria-label="Page 2">2</button>
                            <span class="ulif-admin-home__table-mobile-dots" aria-hidden="true"></span>
                            <button type="button" class="ulif-admin-home__table-mobile-page" data-page="2" aria-label="Page 3">3</button>
                            <span class="ulif-admin-home__table-mobile-dots" aria-hidden="true"></span>
                            <button type="button" class="ulif-admin-home__table-mobile-page" data-page="3" aria-label="Page 4">4</button>
                        </nav>

                        <div class="ulif-admin-home__table-server-pager" align="center">
                            <ul class="pagination" style="padding: 5px;">
                                <?php if (isset($links)) { echo $links; } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="ulif-admin-home__right-column">
                <div class="ulif-admin-home__section-card">
                    <div class="ulif-admin-home__section-head">
                        <div>
                            <span class="ulif-admin-home__section-kicker">Pilotage rapide</span>
                            <h3>Actions prioritaires</h3>
                        </div>
                    </div>

                    <div class="ulif-admin-home__task-list">
                        <article class="ulif-admin-home__task-item">
                            <div class="ulif-admin-home__task-icon"><i class="fa fa-line-chart" aria-hidden="true"></i></div>
                            <div>
                                <strong>Accélérer les ventes annuelles</strong>
                                <p><?= $admin_annual_ratio ?>% des adhésions sont annuelles. Une campagne ciblée peut encore augmenter ce mix.</p>
                            </div>
                        </article>
                        <article class="ulif-admin-home__task-item">
                            <div class="ulif-admin-home__task-icon"><i class="fa fa-comments-o" aria-hidden="true"></i></div>
                            <div>
                                <strong>Relancer les utilisateurs actifs</strong>
                                <p>Consultez la messagerie admin pour transformer les prospects chauds en apprenants récurrents.</p>
                            </div>
                        </article>
                        <article class="ulif-admin-home__task-item">
                            <div class="ulif-admin-home__task-icon"><i class="fa fa-credit-card" aria-hidden="true"></i></div>
                            <div>
                                <strong>Vérifier les transactions</strong>
                                <p>Le solde confirmé atteint <?= number_format($admin_total_solde, 0, ',', ' ') ?> FCFA.</p>
                            </div>
                        </article>
                    </div>
                </div>

                <div class="ulif-admin-home__section-card">
                    <div class="ulif-admin-home__section-head">
                        <div>
                            <span class="ulif-admin-home__section-kicker">Raccourcis métier</span>
                            <h3>Navigation express</h3>
                        </div>
                    </div>

                    <div class="ulif-admin-home__quick-links">
                        <a href="<?=base_url().'a/apaiements'?>">
                            <i class="fa fa-money" aria-hidden="true"></i>
                            <span>Transactions</span>
                        </a>
                        <a href="<?=base_url().'a/amessages'?>">
                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                            <span>Messagerie</span>
                        </a>
                        <a href="<?=base_url().'a/asettings'?>">
                            <i class="fa fa-cogs" aria-hidden="true"></i>
                            <span>Paramètres</span>
                        </a>
                        <a href="<?=base_url().'a/aeval'?>">
                            <i class="fa fa-bar-chart" aria-hidden="true"></i>
                            <span>Évaluations</span>
                        </a>
                    </div>
                </div>

                <div class="ulif-admin-home__section-card">
                    <div class="ulif-admin-home__section-head">
                        <div>
                            <span class="ulif-admin-home__section-kicker">Synthèse business</span>
                            <h3>Lecture instantanée</h3>
                        </div>
                    </div>

                    <div class="ulif-admin-home__insight-list">
                        <div>
                            <span>Base utilisateurs</span>
                            <strong><?= number_format($admin_students, 0, ',', ' ') ?> comptes</strong>
                        </div>
                        <div>
                            <span>Catalogue actif</span>
                            <strong><?= number_format($admin_modules, 0, ',', ' ') ?> cours</strong>
                        </div>
                        <div>
                            <span>Recette cumulée</span>
                            <strong><?= number_format($admin_total_solde, 0, ',', ' ') ?> FCFA</strong>
                        </div>
                        <div>
                            <span>Ratio annuel</span>
                            <strong><?= $admin_annual_ratio ?>%</strong>
                        </div>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</div>

<script>
    (function () {
        const toast = document.getElementById("adminWelcomeToast");
        if (toast) {
            const closeButton = toast.querySelector(".ulif-admin-toast__close");
            const dismissToast = function () {
                toast.classList.add("is-closing");
                window.setTimeout(function () {
                    if (toast && toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 450);
            };

            window.setTimeout(function () {
                toast.classList.add("is-visible");
            }, 100);

            window.setTimeout(dismissToast, 5200);

            if (closeButton) {
                closeButton.addEventListener("click", dismissToast);
            }
        }
    })();

    (function () {
        const table = document.getElementById("adminRankingTable");
        const pager = document.getElementById("adminRankingMobilePager");
        if (!table || !pager) {
            return;
        }

        const rows = Array.prototype.slice.call(table.querySelectorAll("tbody tr"));
        if (!rows.length) {
            return;
        }

        const buttons = Array.prototype.slice.call(pager.querySelectorAll("[data-page]"));
        const dots = Array.prototype.slice.call(pager.querySelectorAll(".ulif-admin-home__table-mobile-dots"));
        const mediaQuery = window.matchMedia("(max-width: 767.98px)");
        let currentPage = 0;
        const maxPages = 4;
        const pageCount = Math.min(maxPages, Math.max(1, rows.length));
        const pageSize = Math.ceil(rows.length / pageCount);

        buttons.forEach(function (button, index) {
            const visible = index < pageCount;
            button.hidden = !visible;
            if (dots[index]) {
                dots[index].hidden = !(visible && index < pageCount - 1);
            }
        });

        const showPage = function (page) {
            currentPage = Math.max(0, Math.min(page, pageCount - 1));
            const start = currentPage * pageSize;
            const end = currentPage === pageCount - 1 ? rows.length : start + pageSize;

            rows.forEach(function (row, index) {
                row.hidden = mediaQuery.matches ? (index < start || index >= end) : false;
            });

            buttons.forEach(function (button) {
                const pageIndex = Number(button.getAttribute("data-page"));
                const isActive = pageIndex === currentPage;
                button.classList.toggle("is-active", isActive);
                button.setAttribute("aria-current", isActive ? "page" : "false");
            });

            pager.hidden = !(mediaQuery.matches && pageCount > 1);
        };

        buttons.forEach(function (button) {
            button.addEventListener("click", function () {
                showPage(Number(button.getAttribute("data-page")));
            });
        });

        const onViewportChange = function () {
            showPage(mediaQuery.matches ? currentPage : 0);
        };

        if (typeof mediaQuery.addEventListener === "function") {
            mediaQuery.addEventListener("change", onViewportChange);
        } else if (typeof mediaQuery.addListener === "function") {
            mediaQuery.addListener(onViewportChange);
        }

        onViewportChange();
    })();
</script>