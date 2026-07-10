<main class="ulif-auth-shell">
    <section class="ulif-auth-brand">
        <div class="ulif-auth-brand-inner">
            <div class="ulif-auth-logo-row">
                <img src="<?=base_url().'importations/assets/img/logo2.png'?>" alt="ULIF" class="ulif-auth-logo">
                <span class="ulif-auth-badge">Université de la Liberté Financière</span>
            </div>

            <div class="ulif-auth-copy">
                <h1>Transformez vos connaissances en richesse durable</h1>
                <p>Rejoignez la communauté qui forme les leaders, entrepreneurs et investisseurs de demain.</p>
            </div>

            <div class="ulif-auth-stats" aria-label="Statistiques ULIF">
                <div class="ulif-auth-stat"><strong data-count="50000">+50 000</strong><span>Apprenants</span></div>
                <div class="ulif-auth-stat"><strong data-count="120">+120</strong><span>Formations</span></div>
                <div class="ulif-auth-stat"><strong data-count="95">95%</strong><span>Satisfaction</span></div>
            </div>

            <div class="ulif-auth-visual" aria-hidden="true">
                <div class="ulif-auth-orbit"></div>
                <div class="ulif-auth-device">
                    <img src="<?=base_url().'importations/assets/img/ulif/1.jpg'?>" alt="">
                    <div class="ulif-auth-device-panel">
                        <span>Liberté financière</span>
                        <strong>ULIF</strong>
                    </div>
                </div>
                <div class="ulif-auth-mini-card ulif-auth-mini-card-a">
                    <i class="fa fa-graduation-cap"></i>
                    <span>Excellence</span>
                </div>
                <div class="ulif-auth-mini-card ulif-auth-mini-card-b">
                    <i class="fa fa-diamond"></i>
                    <span>Prestige</span>
                </div>
            </div>
        </div>
    </section>

    <section class="ulif-auth-panel">
        <div class="ulif-auth-card">
            <?php if(isset($_SESSION["message"])):?>
                <div class="ulif-auth-alert"><?=$_SESSION["message"]?></div>
            <?php endif;?>

            <div class="ulif-auth-card-head">
                <span>Nouvelle trajectoire</span>
                <h2><?=t("sign_up")?></h2>
                <p>Créez votre accès en moins d'une minute. Le profil détaillé se complète ensuite dans vos paramètres.</p>
            </div>

            <form id="fsign_in" action="<?='sign_up'?>" method="post" class="ulif-auth-form" novalidate>
                <div class="ulif-auth-grid">
                    <div class="ulif-field">
                        <i class="fa fa-user-o" aria-hidden="true"></i>
                        <input name="nom" type="text" id="exampleInputNom" placeholder=" " autocomplete="family-name" required>
                        <label for="exampleInputNom"><?=t("your_name")?></label>
                        <span class="ulif-field-error"></span>
                    </div>
                    <div class="ulif-field">
                        <i class="fa fa-user-o" aria-hidden="true"></i>
                        <input name="prenom" type="text" id="exampleInputPreNom" placeholder=" " autocomplete="given-name" required>
                        <label for="exampleInputPreNom"><?=t("your_surname")?></label>
                        <span class="ulif-field-error"></span>
                    </div>
                </div>

                <div class="ulif-field">
                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                    <input name="email" type="email" id="exampleInputEmail1" placeholder=" " autocomplete="email" required>
                    <label for="exampleInputEmail1"><?=t("email")?></label>
                    <span class="ulif-field-error"></span>
                </div>

                <div class="ulif-field">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <input name="telephone" type="tel" id="exampleInputPhone" placeholder=" " autocomplete="tel" required>
                    <label for="exampleInputPhone"><?=t("phone_number")?></label>
                    <span class="ulif-field-error"></span>
                </div>

                <div class="ulif-auth-grid">
                    <div class="ulif-field">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <input name="mdp" type="password" id="exampleInputPassword1" placeholder=" " autocomplete="new-password" required>
                        <label for="exampleInputPassword1"><?=t("password")?></label>
                        <a href="" class="ulif-password-toggle eye_mdp" aria-label="Afficher le mot de passe">
                            <i class="fa fa-eye-slash" aria-hidden="true"></i>
                        </a>
                        <span class="ulif-field-error"></span>
                    </div>
                    <div class="ulif-field">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <input name="passcf" type="password" id="exampleInputPassword2" placeholder=" " autocomplete="new-password" required>
                        <label for="exampleInputPassword2"><?=t("pass_confirm")?></label>
                        <a href="" class="ulif-password-toggle eye_mdp" aria-label="Afficher le mot de passe">
                            <i class="fa fa-eye-slash" aria-hidden="true"></i>
                        </a>
                        <span class="ulif-field-error"></span>
                    </div>
                </div>

                <label class="ulif-check ulif-terms">
                    <input name="terms" type="checkbox" id="exampleCheck1" required>
                    <span><a href="<?=base_url().$lg.'/terms/'?>" target="_blank"><?=t("i_agree")?></a></span>
                </label>

                <div class="ulif-captcha">
                    <label for="captcha_answer"><i class="fa fa-shield" aria-hidden="true"></i> Vérification rapide</label>
                    <div>
                        <span><?= isset($captcha_num1) ? $captcha_num1 : rand(1,9) ?> + <?= isset($captcha_num2) ? $captcha_num2 : rand(1,9) ?> =</span>
                        <input type="number" name="captcha_answer" id="captcha_answer" placeholder="Réponse" required>
                    </div>
                </div>

                <div class="ulif-honeypot" aria-hidden="true">
                    <label for="honeypot_email">Veuillez laisser ce champ vide :</label>
                    <input type="text" name="honeypot_email" id="honeypot_email" value="" tabindex="-1" autocomplete="off">
                </div>

                <input name="web" type="hidden" value="1">

                <button type="submit" class="ulif-auth-submit"><?=t("register")?></button>

                <div class="ulif-auth-divider"><span>ou continuer avec</span></div>

                <div class="ulif-social-row">
                    <button type="button" class="ulif-social-btn"><i class="fa fa-google"></i><span>Google</span></button>
                    <button type="button" class="ulif-social-btn"><i class="fa fa-facebook"></i><span>Facebook</span></button>
                    <button type="button" class="ulif-social-btn"><i class="fa fa-apple"></i><span>Apple</span></button>
                </div>

                <p class="ulif-auth-switch">
                    <?=t("already_account")?>
                    <a href="<?=base_url().$lg.'/connexion/'?>"><?=t("login")?></a>
                </p>
            </form>
        </div>
    </section>
</main>

<script>
(function () {
    var form = document.getElementById('fsign_in');
    if (!form) return;

    Array.prototype.forEach.call(document.querySelectorAll('.ulif-auth-stat strong'), function (stat) {
        var target = parseInt(stat.getAttribute('data-count'), 10);
        var isPercent = stat.textContent.indexOf('%') !== -1;
        var start = performance.now();
        function tick(now) {
            var progress = Math.min((now - start) / 950, 1);
            var value = Math.floor(target * (1 - Math.pow(1 - progress, 3)));
            stat.textContent = (isPercent ? value : '+' + value.toLocaleString('fr-FR')) + (isPercent ? '%' : '');
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });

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
        var password = document.getElementById('exampleInputPassword1');
        var passwordConfirm = document.getElementById('exampleInputPassword2');

        if (!field.value.trim()) {
            message = 'Ce champ est requis.';
        } else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(field.value)) {
            message = 'Adresse email invalide.';
        } else if (field.id === 'exampleInputPassword1' && field.value.length < 8) {
            message = 'Le mot de passe doit contenir au moins 8 caractères.';
        } else if (field.id === 'exampleInputPassword2' && password && field.value !== password.value) {
            message = 'Les mots de passe ne correspondent pas.';
        }

        if (passwordConfirm && field.id === 'exampleInputPassword1' && passwordConfirm.value) {
            validateField(passwordConfirm);
        }

        if (wrapper) wrapper.classList.toggle('is-invalid', Boolean(message));
        if (error) error.textContent = message;
        return !message;
    }

    Array.prototype.forEach.call(form.querySelectorAll('input[required]'), function (field) {
        if (field.type === 'checkbox') return;
        field.addEventListener('input', function () { validateField(field); });
        field.addEventListener('blur', function () { validateField(field); });
    });

    form.addEventListener('submit', function (event) {
        var valid = true;
        Array.prototype.forEach.call(form.querySelectorAll('.ulif-field input[required]'), function (field) {
            valid = validateField(field) && valid;
        });
        if (!form.querySelector('#exampleCheck1').checked) valid = false;
        if (!form.querySelector('#captcha_answer').value.trim()) valid = false;
        if (!valid) event.preventDefault();
    });
})();
</script>
