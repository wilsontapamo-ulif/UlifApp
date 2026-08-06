<?php
$checkout_message = isset($_SESSION['message']) ? trim((string) $_SESSION['message']) : '';
unset($_SESSION['message']);

$checkout_module_title = isset($module->titre_module) ? trim((string) $module->titre_module) : '';
$checkout_version = isset($version) ? trim((string) $version) : '';
$checkout_original_price = isset($module->prix) ? (float) $module->prix : 0;
$checkout_price = isset($prix) ? (float) $prix : 0;
$checkout_saving = max(0, $checkout_original_price - $checkout_price);
$checkout_currency = isset($devise) && trim((string) $devise) !== '' ? trim((string) $devise) : 'XAF';
$checkout_email = isset($_SESSION['email']) ? trim((string) $_SESSION['email']) : '';
$checkout_phone = isset($_SESSION['telephone']) ? preg_replace('/\D+/', '', (string) $_SESSION['telephone']) : '';
if (strlen($checkout_phone) === 12 && strpos($checkout_phone, '237') === 0) {
    $checkout_phone = substr($checkout_phone, 3);
}
?>

<main class="ulif_checkout" data-ulif-checkout>
    <span class="ulif_checkout__halo ulif_checkout__halo--one" aria-hidden="true"></span>
    <span class="ulif_checkout__halo ulif_checkout__halo--two" aria-hidden="true"></span>

    <div class="ulif_checkout__container">
        <?php if ($checkout_message !== ''): ?>
            <div class="ulif_checkout_alert ulif_checkout_reveal" role="status">
                <span class="ulif_checkout_alert__icon" aria-hidden="true"><i class="fa fa-info"></i></span>
                <span><?=htmlspecialchars($checkout_message, ENT_QUOTES, 'UTF-8')?></span>
            </div>
        <?php endif; ?>

        <header class="ulif_checkout_hero ulif_checkout_reveal" style="--ulif-checkout-delay: 40ms;">
            <div>
                <span class="ulif_checkout_eyebrow"><i class="fa fa-lock" aria-hidden="true"></i> <?=htmlspecialchars(t('checkout_secure_kicker'), ENT_QUOTES, 'UTF-8')?></span>
                <h1><?=htmlspecialchars(t('checkout_title'), ENT_QUOTES, 'UTF-8')?></h1>
                <p><?=htmlspecialchars(t('checkout_intro'), ENT_QUOTES, 'UTF-8')?></p>
            </div>
            <div class="ulif_checkout_hero__mark" aria-hidden="true">
                <span>U</span>
                <small>PAY</small>
            </div>
        </header>

        <div class="ulif_checkout_grid">
            <aside class="ulif_checkout_summary ulif_checkout_reveal" style="--ulif-checkout-delay: 100ms;" aria-labelledby="checkout-summary-title">
                <div class="ulif_checkout_summary__top">
                    <span class="ulif_checkout_panel_label"><?=htmlspecialchars(t('checkout_order_summary'), ENT_QUOTES, 'UTF-8')?></span>
                    <span class="ulif_checkout_summary__status"><i class="fa fa-check" aria-hidden="true"></i> <?=htmlspecialchars(t('checkout_ready'), ENT_QUOTES, 'UTF-8')?></span>
                </div>

                <h2 id="checkout-summary-title"><?=htmlspecialchars($checkout_module_title, ENT_QUOTES, 'UTF-8')?></h2>
                <p class="ulif_checkout_summary__version"><?=htmlspecialchars(t('checkout_version'), ENT_QUOTES, 'UTF-8')?> <strong><?=htmlspecialchars($checkout_version, ENT_QUOTES, 'UTF-8')?></strong></p>

                <dl class="ulif_checkout_price_rows">
                    <div>
                        <dt><?=htmlspecialchars(t('checkout_original_price'), ENT_QUOTES, 'UTF-8')?></dt>
                        <dd><?=number_format($checkout_original_price, 0, ',', ' ')?> <?=htmlspecialchars($checkout_currency, ENT_QUOTES, 'UTF-8')?></dd>
                    </div>
                    <?php if ($checkout_saving > 0): ?>
                        <div class="ulif_checkout_price_rows__saving">
                            <dt><?=htmlspecialchars(t('checkout_member_saving'), ENT_QUOTES, 'UTF-8')?></dt>
                            <dd>− <?=number_format($checkout_saving, 0, ',', ' ')?> <?=htmlspecialchars($checkout_currency, ENT_QUOTES, 'UTF-8')?></dd>
                        </div>
                    <?php endif; ?>
                </dl>

                <div class="ulif_checkout_total">
                    <span><?=htmlspecialchars(t('checkout_total_due'), ENT_QUOTES, 'UTF-8')?></span>
                    <strong><?=number_format($checkout_price, 0, ',', ' ')?></strong>
                    <small><?=htmlspecialchars($checkout_currency, ENT_QUOTES, 'UTF-8')?></small>
                </div>

                <div class="ulif_checkout_handoff" aria-hidden="true">
                    <div class="ulif_checkout_handoff__copy">
                        <span><?=htmlspecialchars(t('checkout_phone_handoff_label'), ENT_QUOTES, 'UTF-8')?></span>
                        <strong><?=htmlspecialchars(t('checkout_phone_handoff_title'), ENT_QUOTES, 'UTF-8')?></strong>
                    </div>
                    <div class="ulif_checkout_signal">
                        <i></i><i></i><i></i>
                        <span><i class="fa fa-mobile"></i></span>
                    </div>
                </div>

                <div class="ulif_checkout_networks" aria-label="Orange Money et MTN Mobile Money">
                    <span class="ulif_checkout_network ulif_checkout_network--orange"><b>OM</b> Orange Money</span>
                    <span class="ulif_checkout_network ulif_checkout_network--mtn"><b>MoMo</b> MTN</span>
                </div>
            </aside>

            <section class="ulif_checkout_form_card ulif_checkout_reveal" style="--ulif-checkout-delay: 160ms;" aria-labelledby="checkout-form-title">
                <div class="ulif_checkout_form_head">
                    <div>
                        <span class="ulif_checkout_panel_label"><?=htmlspecialchars(t('checkout_mobile_payment'), ENT_QUOTES, 'UTF-8')?></span>
                        <h2 id="checkout-form-title"><?=htmlspecialchars(t('checkout_form_title'), ENT_QUOTES, 'UTF-8')?></h2>
                    </div>
                    <span class="ulif_checkout_form_head__step">01</span>
                </div>
                <p class="ulif_checkout_form_intro"><?=htmlspecialchars(t('checkout_form_intro'), ENT_QUOTES, 'UTF-8')?></p>

                <form id="fsign" action="pay_version" method="post" class="ulif_checkout_form" data-ulif-payment-form>
                    <div class="ulif_checkout_field">
                        <label for="checkout-email"><?=htmlspecialchars(t('checkout_receipt_email'), ENT_QUOTES, 'UTF-8')?></label>
                        <div class="ulif_checkout_input">
                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                            <input name="email" type="email" id="checkout-email" placeholder="<?=htmlspecialchars(t('email_enter'), ENT_QUOTES, 'UTF-8')?>" value="<?=htmlspecialchars($checkout_email, ENT_QUOTES, 'UTF-8')?>" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="ulif_checkout_field">
                        <label for="telephone"><?=htmlspecialchars(t('payment_mobile_number_label'), ENT_QUOTES, 'UTF-8')?></label>
                        <div class="ulif_checkout_input ulif_checkout_input--phone">
                            <span class="ulif_checkout_country">+237</span>
                            <input name="telephone" type="tel" id="telephone" placeholder="6XX XXX XXX" value="<?=htmlspecialchars($checkout_phone, ENT_QUOTES, 'UTF-8')?>" inputmode="numeric" autocomplete="tel-national" minlength="9" maxlength="9" pattern="[0-9]{9}" aria-describedby="checkout-phone-help" required>
                            <i class="fa fa-mobile" aria-hidden="true"></i>
                        </div>
                        <small id="checkout-phone-help"><?=htmlspecialchars(t('checkout_phone_help'), ENT_QUOTES, 'UTF-8')?></small>
                    </div>

                    <input name="web" type="hidden" value="1">
                    <input name="reduction" type="hidden" value="50">
                    <input name="type" type="hidden" value="livre">
                    <input name="id_module" type="hidden" value="<?=isset($module->id_module) ? (int) $module->id_module : 0?>">
                    <input name="version" type="hidden" value="<?=htmlspecialchars($checkout_version, ENT_QUOTES, 'UTF-8')?>">
                    <input name="prix" type="hidden" value="<?=htmlspecialchars((string) $checkout_price, ENT_QUOTES, 'UTF-8')?>">

                    <div class="ulif_checkout_flow" aria-label="<?=htmlspecialchars(t('checkout_flow_label'), ENT_QUOTES, 'UTF-8')?>">
                        <span><b>1</b><?=htmlspecialchars(t('checkout_flow_send'), ENT_QUOTES, 'UTF-8')?></span>
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                        <span><b>2</b><?=htmlspecialchars(t('checkout_flow_approve'), ENT_QUOTES, 'UTF-8')?></span>
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                        <span><b>3</b><?=htmlspecialchars(t('checkout_flow_access'), ENT_QUOTES, 'UTF-8')?></span>
                    </div>

                    <button type="submit" class="ulif_checkout_submit" data-processing-label="<?=htmlspecialchars(t('checkout_processing'), ENT_QUOTES, 'UTF-8')?>">
                        <span><i class="fa fa-mobile" aria-hidden="true"></i> <?=htmlspecialchars(t('checkout_submit'), ENT_QUOTES, 'UTF-8')?></span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </button>

                    <div class="ulif_checkout_trust">
                        <i class="fa fa-shield" aria-hidden="true"></i>
                        <p><strong><?=htmlspecialchars(t('checkout_trust_title'), ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars(t('checkout_trust_text'), ENT_QUOTES, 'UTF-8')?></small></p>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>

<script>
(function () {
    var page = document.querySelector('[data-ulif-checkout]');
    var form = document.querySelector('[data-ulif-payment-form]');
    var phone = document.getElementById('telephone');

    if (page) {
        window.requestAnimationFrame(function () {
            page.classList.add('is-ready');
        });
    }

    if (phone) {
        phone.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 9);
        });
    }

    if (form) {
        form.addEventListener('submit', function () {
            if (!form.checkValidity()) return;
            var button = form.querySelector('.ulif_checkout_submit');
            if (!button || button.disabled) return;
            button.disabled = true;
            button.classList.add('is-processing');
            button.querySelector('span').textContent = button.getAttribute('data-processing-label');
        });
    }
})();
</script>
