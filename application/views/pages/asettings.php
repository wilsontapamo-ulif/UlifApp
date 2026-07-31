<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$email_pro = isset($settings->email_pro) ? (string) $settings->email_pro : '';
$phone_whatsapp = isset($settings->phone_whatsapp) ? (string) $settings->phone_whatsapp : '';
$lien_app = isset($settings->lien_app) ? (string) $settings->lien_app : '';
$lien_y = isset($settings->lien_y) ? (string) $settings->lien_y : '';
$lien_f = isset($settings->lien_f) ? (string) $settings->lien_f : '';
$lien_l = isset($settings->lien_l) ? (string) $settings->lien_l : '';
$lien_i = isset($settings->lien_i) ? (string) $settings->lien_i : '';
$terms = isset($settings->terms) ? (string) $settings->terms : '';

$social_filled = 0;
foreach ([$lien_y, $lien_f, $lien_l, $lien_i] as $social_link) {
    if (trim($social_link) !== '') {
        $social_filled++;
    }
}
$contact_ready = (trim($email_pro) !== '' || trim($phone_whatsapp) !== '');
$app_ready = trim($lien_app) !== '';
$terms_ready = trim(strip_tags($terms)) !== '';
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260731j">
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="platform-settings">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('asettings_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('asettings_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('asettings_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>U</span>
                    <small>Config</small>
                </div>
            </header>

            <form id="fsign_in" action="<?= 'update_setting' ?>" method="post" class="ulif_settings_form ulif_settings_form--platform">

                <div class="ulif_settings_layout ulif_settings_layout--split">

                    <article class="ulif_settings_card ulif_settings_reveal" style="--ulif-settings-delay: 80ms;">
                        <div class="ulif_settings_card__head">
                            <div class="ulif_settings_card__icon" aria-hidden="true">
                                <i class="fa fa-cogs"></i>
                            </div>
                            <div>
                                <span class="ulif_settings_kicker"><?= t('asettings_form_kicker') ?></span>
                                <h2><?= t('asettings_form_title') ?></h2>
                                <p><?= t('asettings_form_hint') ?></p>
                            </div>
                        </div>

                        <fieldset class="ulif_settings_form_section">
                            <legend>
                                <span class="ulif_settings_form_section__icon" aria-hidden="true"><i class="fa fa-envelope"></i></span>
                                <span>
                                    <strong><?= t('asettings_contact_title') ?></strong>
                                    <small><?= t('asettings_contact_hint') ?></small>
                                </span>
                            </legend>
                            <div class="ulif_settings_fields">
                                <div class="ulif_settings_field">
                                    <label for="asettings_email_pro"><?= t('asettings_email_label') ?></label>
                                    <input name="email_pro" type="email" class="ulif_settings_input" id="asettings_email_pro"
                                        placeholder="<?= t('asettings_email_placeholder') ?>"
                                        value="<?= htmlspecialchars($email_pro, ENT_QUOTES, 'UTF-8') ?>">
                                </div>

                                <div class="ulif_settings_field">
                                    <label for="phone_whatsapp"><?= t('asettings_whatsapp_label') ?></label>
                                    <input name="phone_whatsapp" type="tel" class="ulif_settings_input" id="phone_whatsapp"
                                        placeholder="<?= t('asettings_whatsapp_placeholder') ?>"
                                        value="<?= htmlspecialchars($phone_whatsapp, ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="ulif_settings_form_section">
                            <legend>
                                <span class="ulif_settings_form_section__icon" aria-hidden="true"><i class="fa fa-mobile"></i></span>
                                <span>
                                    <strong><?= t('asettings_app_title') ?></strong>
                                    <small><?= t('asettings_app_hint') ?></small>
                                </span>
                            </legend>
                            <div class="ulif_settings_fields">
                                <div class="ulif_settings_field ulif_settings_field--full">
                                    <label for="asettings_lien_app"><?= t('asettings_app_label') ?></label>
                                    <input name="lien_app" type="text" class="ulif_settings_input" id="asettings_lien_app"
                                        placeholder="<?= t('asettings_app_placeholder') ?>"
                                        value="<?= htmlspecialchars($lien_app, ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="ulif_settings_form_section">
                            <legend>
                                <span class="ulif_settings_form_section__icon" aria-hidden="true"><i class="fa fa-share-alt"></i></span>
                                <span>
                                    <strong><?= t('asettings_social_title') ?></strong>
                                    <small><?= t('asettings_social_hint') ?></small>
                                </span>
                            </legend>
                            <div class="ulif_settings_fields">
                                <div class="ulif_settings_field">
                                    <label for="asettings_lien_y"><?= t('asettings_youtube_label') ?></label>
                                    <input name="lien_y" type="url" class="ulif_settings_input" id="asettings_lien_y"
                                        placeholder="<?= t('asettings_youtube_placeholder') ?>"
                                        value="<?= htmlspecialchars($lien_y, ENT_QUOTES, 'UTF-8') ?>">
                                </div>

                                <div class="ulif_settings_field">
                                    <label for="asettings_lien_f"><?= t('asettings_facebook_label') ?></label>
                                    <input name="lien_f" type="url" class="ulif_settings_input" id="asettings_lien_f"
                                        placeholder="<?= t('asettings_facebook_placeholder') ?>"
                                        value="<?= htmlspecialchars($lien_f, ENT_QUOTES, 'UTF-8') ?>">
                                </div>

                                <div class="ulif_settings_field">
                                    <label for="asettings_lien_l"><?= t('asettings_twitter_label') ?></label>
                                    <input name="lien_l" type="url" class="ulif_settings_input" id="asettings_lien_l"
                                        placeholder="<?= t('asettings_twitter_placeholder') ?>"
                                        value="<?= htmlspecialchars($lien_l, ENT_QUOTES, 'UTF-8') ?>">
                                </div>

                                <div class="ulif_settings_field">
                                    <label for="asettings_lien_i"><?= t('asettings_instagram_label') ?></label>
                                    <input name="lien_i" type="url" class="ulif_settings_input" id="asettings_lien_i"
                                        placeholder="<?= t('asettings_instagram_placeholder') ?>"
                                        value="<?= htmlspecialchars($lien_i, ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </fieldset>
                    </article>

                    <aside class="ulif_settings_side ulif_settings_side--lang-only ulif_settings_reveal" style="--ulif-settings-delay: 140ms;">
                        <div class="ulif_settings_identity_card ulif_settings_identity_card--platform">
                            <span class="ulif_settings_identity_card__eyebrow"><?= t('asettings_side_eyebrow') ?></span>
                            <span class="ulif_settings_identity_card__orbit" aria-hidden="true"></span>
                            <span class="ulif_settings_identity_card__avatar" aria-hidden="true">
                                <i class="fa fa-cogs"></i>
                            </span>
                            <div class="ulif_settings_identity_card__copy">
                                <strong>ulif.app</strong>
                                <small><?= htmlspecialchars($email_pro !== '' ? $email_pro : t('asettings_side_email_fallback'), ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                            <div class="ulif_settings_identity_card__status">
                                <span aria-hidden="true"></span>
                                <?= t('asettings_side_status') ?>
                            </div>
                        </div>

                        <div class="ulif_settings_status_list" aria-label="<?= t('asettings_status_aria') ?>">
                            <div class="ulif_settings_status_item <?= $contact_ready ? 'is-ready' : '' ?>">
                                <span class="ulif_settings_status_item__icon" aria-hidden="true"><i class="fa fa-envelope"></i></span>
                                <div>
                                    <strong><?= t('asettings_contact_title') ?></strong>
                                    <small><?= $contact_ready ? t('asettings_status_ready') : t('asettings_status_empty') ?></small>
                                </div>
                            </div>
                            <div class="ulif_settings_status_item <?= $app_ready ? 'is-ready' : '' ?>">
                                <span class="ulif_settings_status_item__icon" aria-hidden="true"><i class="fa fa-mobile"></i></span>
                                <div>
                                    <strong><?= t('asettings_app_title') ?></strong>
                                    <small><?= $app_ready ? t('asettings_status_ready') : t('asettings_status_empty') ?></small>
                                </div>
                            </div>
                            <div class="ulif_settings_status_item <?= $social_filled > 0 ? 'is-ready' : '' ?>">
                                <span class="ulif_settings_status_item__icon" aria-hidden="true"><i class="fa fa-share-alt"></i></span>
                                <div>
                                    <strong><?= t('asettings_social_title') ?></strong>
                                    <small><?= $social_filled ?>/4 <?= t('asettings_status_links') ?></small>
                                </div>
                            </div>
                            <div class="ulif_settings_status_item <?= $terms_ready ? 'is-ready' : '' ?>">
                                <span class="ulif_settings_status_item__icon" aria-hidden="true"><i class="fa fa-file-text-o"></i></span>
                                <div>
                                    <strong><?= t('asettings_terms_title') ?></strong>
                                    <small><?= $terms_ready ? t('asettings_status_ready') : t('asettings_status_empty') ?></small>
                                </div>
                            </div>
                        </div>
                    </aside>

                </div>

                <article class="ulif_settings_card ulif_settings_card--terms ulif_settings_reveal" style="--ulif-settings-delay: 200ms;">
                    <div class="ulif_settings_card__head">
                        <div class="ulif_settings_card__icon" aria-hidden="true">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div>
                            <span class="ulif_settings_kicker"><?= t('asettings_terms_kicker') ?></span>
                            <h2><?= t('asettings_terms_title') ?></h2>
                            <p><?= t('asettings_terms_hint') ?></p>
                        </div>
                    </div>

                    <fieldset class="ulif_settings_form_section">
                        <legend class="sr-only"><?= t('asettings_terms_title') ?></legend>
                        <div class="ulif_settings_fields">
                            <div class="ulif_settings_field ulif_settings_field--full ulif_settings_ckeditor">
                                <label for="description_cat"><?= t('asettings_terms_label') ?></label>
                                <textarea class="ulif_settings_input" name="terms" id="description_cat" rows="12"
                                    placeholder="<?= t('asettings_terms_placeholder') ?>"><?= $terms ?></textarea>
                            </div>
                        </div>
                    </fieldset>

                    <input name="web" type="hidden" value="1">

                    <button class="ulif_settings_btn ulif_settings_btn--primary" type="submit">
                        <span><?= t('update') ?></span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </article>

            </form>
        </section>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-settings]');
    var textarea = document.getElementById('description_cat');

    function revealPage() {
        if (page) {
            page.classList.add('is-ready');
        }
    }

    function measureContentHeight(editor) {
        var space = editor.ui.space('contents');
        var body = editor.document.getBody().$;
        if (!space || !body) {
            return 160;
        }

        // Shrink temporarily so scrollHeight reflects real content, not the iframe box.
        var prevHeight = space.$.style.height;
        space.$.style.height = '0px';
        var height = Math.max(body.scrollHeight || 0, body.offsetHeight || 0);
        space.$.style.height = prevHeight;

        return height;
    }

    function fitEditorHeight(editor) {
        try {
            if (!editor || editor.mode !== 'wysiwyg' || !editor.document) {
                return;
            }

            var contentHeight = measureContentHeight(editor);
            var next = Math.max(140, Math.min(contentHeight + 28, 720));
            var space = editor.ui.space('contents');
            var current = space ? space.getClientSize().height : 0;

            if (Math.abs(current - next) > 4) {
                editor.resize(editor.container.getSize('width'), next, true, false);
                if (space && space.$) {
                    space.$.style.width = '';
                    space.$.style.maxWidth = '100%';
                }
            }
        } catch (err) {
            /* ignore resize race during editor init */
        }
    }

    function bindEditor(editor) {
        var fitTimer = null;
        function scheduleFit() {
            if (fitTimer) {
                clearTimeout(fitTimer);
            }
            fitTimer = setTimeout(function () {
                fitEditorHeight(editor);
            }, 30);
        }

        editor.on('instanceReady', function () {
            fitEditorHeight(editor);
            setTimeout(function () {
                fitEditorHeight(editor);
            }, 200);
            setTimeout(function () {
                fitEditorHeight(editor);
            }, 500);
        });

        editor.on('change', scheduleFit);
        editor.on('dataReady', scheduleFit);

        editor.on('mode', function () {
            if (editor.mode === 'wysiwyg') {
                setTimeout(function () {
                    fitEditorHeight(editor);
                }, 80);
            }
        });

        editor.on('contentDom', function () {
            var editable = editor.editable();
            if (!editable) {
                return;
            }
            editable.attachListener(editable, 'keyup', scheduleFit);
            editable.attachListener(editable, 'paste', function () {
                setTimeout(scheduleFit, 50);
            });
        });
    }

    function initEditor() {
        if (!window.CKEDITOR || !textarea) {
            return;
        }
        if (CKEDITOR.instances.description_cat) {
            return;
        }

        try {
            var editor = CKEDITOR.replace('description_cat', {
                height: 160,
                removePlugins: 'elementspath',
                resize_enabled: false,
                versionCheck: false,
                toolbarCanCollapse: false,
                // Compact single-row toolbar for a clean alignment.
                toolbar: [
                    {
                        name: 'basicstyles',
                        items: ['Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat']
                    },
                    {
                        name: 'paragraph',
                        items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent']
                    },
                    {
                        name: 'links',
                        items: ['Link', 'Unlink']
                    },
                    {
                        name: 'insert',
                        items: ['Image', 'Table']
                    },
                    {
                        name: 'styles',
                        items: ['Format']
                    },
                    {
                        name: 'document',
                        items: ['Source', 'Maximize']
                    }
                ],
                contentsCss: [
                    CKEDITOR.getUrl('contents.css'),
                    'body { margin: 12px 14px; font-family: Montserrat, Segoe UI, sans-serif; font-size: 14px; line-height: 1.55; }'
                ]
            });

            bindEditor(editor);
        } catch (err) {
            if (window.console && console.error) {
                console.error('CKEditor init failed', err);
            }
        }
    }

    function boot() {
        revealPage();
        setTimeout(initEditor, 80);
    }

    if (document.readyState === 'complete') {
        boot();
    } else {
        window.addEventListener('load', boot);
    }
})();
</script>
