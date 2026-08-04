<?php
$ulif_google_auth_enabled = false;
$ulif_facebook_auth_enabled = false;
$this->load->view('templates/auth_toast');
?>
<main class="ulif-auth-shell">
    <section class="ulif-auth-panel">
        <div class="ulif-auth-panel-inner">
            <a class="ulif-auth-back" href="<?=base_url().$lg.'/'?>" aria-label="<?=t("con_back_home")?>"><i class="fa fa-chevron-left" aria-hidden="true"></i><span class="sr-only"><?=t("con_back_home")?></span></a>
            <div class="ulif-auth-card">
                <div class="ulif-auth-logo-row">
                    <img src="<?=base_url().'importations/assets/img/logo2.png'?>" alt="ulif.app" class="ulif-auth-logo">
                    <span class="ulif-auth-badge"><?=t("con_uni_freedom")?></span>
                </div>

                <div class="ulif-auth-card-head">
                    <span class="ulif-coverflow-header__badge"><?=t("con_member_access")?></span>
                    <h2><?=t("login")?></h2>
                    <p><?=t("con_description")?></p>
                </div>

                <form id="fsign" action="<?='sign_in'?>" method="post" class="ulif-auth-form" novalidate>
                    <div class="ulif-field">
                        <i class="fa fa-envelope-o" aria-hidden="true"></i>
                        <input name="email" type="email" id="exampleInputEmail1" placeholder=" " autocomplete="email" required>
                        <label for="exampleInputEmail1"><?=t("email")?></label>
                        <span class="ulif-field-error"></span>
                    </div>

                    <div class="ulif-field">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <input name="mdp" type="password" id="exampleInputPassword1" placeholder=" " autocomplete="current-password" required>
                        <label for="exampleInputPassword1"><?=t("password")?></label>
                        <a href="" class="ulif-password-toggle eye_mdp" aria-label="<?=t("con_show_password")?>"><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
                        <span class="ulif-field-error"></span>
                    </div>

                    <div class="ulif-auth-options">
                        <label class="ulif-check"><input type="checkbox" name="remember" id="exampleCheck1"><span><?=t("save_session")?></span></label>
                        <a href="#" data-toggle="modal" data-target="#modal_reset"><?=t("forget_pass")?></a>
                    </div>

                    <input name="web" type="hidden" value="1">
                    <button type="submit" class="btn btn-lg ulif_works_btn_more ulif-auth-submit"><?=t("connexion")?></button>

                    <div class="ulif-auth-divider"><span><?=t("con_or_continue_with")?></span></div>
                    <div class="ulif-social-row">
                        <?php if ($ulif_google_auth_enabled): ?>
                        <button type="button" class="ulif-social-btn"><i class="fa fa-google"></i><span><?=t("con_social_google")?></span></button>
                        <?php endif; ?>
                        <?php if ($ulif_facebook_auth_enabled): ?>
                        <button type="button" class="ulif-social-btn"><i class="fa fa-facebook"></i><span><?=t("con_social_facebook")?></span></button>
                        <?php endif; ?>
                        <button type="button" class="ulif-social-btn"><i class="fa fa-apple"></i><span><?=t("con_social_apple")?></span></button>
                    </div>

                    <p class="ulif-auth-switch"><?=t("no_account")?> <a href="<?=base_url().$lg.'/inscription/'?>"><?=t("subscribe")?></a></p>
                </form>
            </div>
        </div>
    </section>

    <aside class="ulif-auth-brand" aria-label="<?=t("con_financial_intelligence")?>">
        <div class="ulif-auth-visual">
            <img src="<?=base_url().'importations/assets/img/entrepreneur.jpg'?>" alt="<?=t("con_hero_alt")?>" class="ulif-auth-hero-image">
            <div class="ulif-auth-visual-grid" aria-hidden="true"></div>
            <div class="ulif-auth-mini-card ulif-auth-mini-card-a"><i class="fa fa-line-chart" aria-hidden="true"></i><span><?=t("con_learn_decide_progress")?></span></div>
            <div class="ulif-auth-mini-card ulif-auth-mini-card-b"><i class="fa fa-shield" aria-hidden="true"></i><span><?=t("con_your_pace")?></span></div>
            <div class="ulif-auth-visual-copy">
                <span><?=t("con_brand_tagline")?></span>
                <h1><?=t("con_hero_title")?></h1>
                <p><?=t("con_description_resources")?></p>
            </div>
        </div>
    </aside>
</main>

<div class="modal fade ulif-auth-modal" id="modal_reset" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form id="email_reset" action="<?='reset'?>" method="post">
            <div class="modal-header"><h5 class="modal-title" id="exampleModalLabel"><?=t("reset_pass")?></h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
            <div class="modal-body">
                <p><?=t("text_pass")?></p>
                <div class="ulif-field"><i class="fa fa-envelope-o" aria-hidden="true"></i><input name="email_reset" type="email" id="email_reset_input" placeholder=" " required><label for="email_reset_input"><?=t("email")?></label></div>
                <input name="web" type="hidden" value="1">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal"><?=t("cancel")?></button><button type="submit" class="btn btn-danger"><?=t("reset")?></button></div>
        </form>
    </div></div>
</div>

<script>
(function () {
    var form = document.getElementById('fsign');
    if (!form) return;

    Array.prototype.forEach.call(document.querySelectorAll('.ulif-password-toggle'), function (toggle) {
        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            var input = toggle.closest('.ulif-field').querySelector('input');
            var icon = toggle.querySelector('i');
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye-slash', !isPassword);
            icon.classList.toggle('fa-eye', isPassword);
        });
    });

    function validateField(field) {
        var wrapper = field.closest('.ulif-field');
        var error = wrapper ? wrapper.querySelector('.ulif-field-error') : null;
        var message = '';
        if (!field.value.trim()) message = 'Ce champ est requis.';
        else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(field.value)) message = 'Adresse email invalide.';
        if (wrapper) wrapper.classList.toggle('is-invalid', Boolean(message));
        if (error) error.textContent = message;
        return !message;
    }

    Array.prototype.forEach.call(form.querySelectorAll('input[required]'), function (field) {
        field.addEventListener('input', function () { validateField(field); });
        field.addEventListener('blur', function () { validateField(field); });
    });
    form.addEventListener('submit', function (event) {
        var valid = true;
        Array.prototype.forEach.call(form.querySelectorAll('input[required]'), function (field) { valid = validateField(field) && valid; });
        if (!valid) event.preventDefault();
    });
})();
</script>
