<?php (defined('BASEPATH')) OR exit('No direct script access allowed');
/**
 * Language Identifier
 *
 * Adds a language identifier prefix to all site_url links
 *
 * @copyright		Copyright (c) 2011 Wiredesignz
 * @version			0.30
 * Modified by 		Maxime CHAILLOU
 * @add				Language's browser detection
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */
class MY_Lang extends CI_Lang
{
    function __construct() {

        global $URI, $CFG, $IN;

        $config =& $CFG->config;

        $index_page    = $config['index_page'];
        $lang_ignore   = $config['lang_ignore'];
        $default_abbr  = $config['language_abbr'];
        $lang_uri_abbr = $config['lang_uri_abbr'];

        // CLI (cron renewal_reminders) : pas de redirection HTTP ni detection navigateur
        if (is_cli()) {
            $config['language'] = $lang_uri_abbr[$default_abbr];
            $config['language_abbr'] = $default_abbr;
            log_message('debug', 'Language_Identifier Class Initialized (CLI)');
            return;
        }

        // Les callbacks Stripe sont des endpoints techniques. Le webhook ne
        // suit pas les redirections et le retour Checkout doit conserver son
        // identifiant de session : ils atteignent directement le contrôleur.
        $request_uri = trim((string) $URI->uri_string, '/');
        $is_stripe_callback = $request_uri === 'stripe/webhook'
            || preg_match('#^stripe_success(?:/|$)#', $request_uri) === 1;
        if ($is_stripe_callback) {
            $config['language'] = $lang_uri_abbr[$default_abbr];
            $config['language_abbr'] = $default_abbr;
            log_message('debug', 'Language_Identifier Class Initialized (Stripe callback)');
            return;
        }

        // Conserver les paramètres lors de l'ajout/retrait automatique du
        // préfixe de langue (notamment session_id au retour de Stripe).
        $raw_query_string = isset($_SERVER['QUERY_STRING'])
            ? preg_replace('/[\r\n]/', '', (string) $_SERVER['QUERY_STRING'])
            : '';
        $query_suffix = $raw_query_string !== '' ? '?' . $raw_query_string : '';

        /* get the language abbreviation from uri */
        $uri_abbr = $URI->segment(1);

        /* adjust the uri string leading slash */
        $URI->uri_string = preg_replace("|^\/?|", '/', $URI->uri_string);

        if ($lang_ignore) {

            if (isset($lang_uri_abbr[$uri_abbr])) {

                /* set the language_abbreviation cookie */
                $IN->set_cookie('user_lang', $uri_abbr, $config['sess_expiration']);

            } else {

                /* get the language_abbreviation from cookie */
                $lang_abbr = $IN->cookie($config['cookie_prefix'].'user_lang');

            }

            if (strlen($uri_abbr) == 2) {

                /* reset the uri identifier */
                $index_page .= empty($index_page) ? '' : '/';

                /* remove the invalid abbreviation */
                $URI->uri_string = preg_replace("|^\/?$uri_abbr\/?|", '', $URI->uri_string);

                /* redirect — conserver la méthode HTTP (POST multipart, etc.) */
                $redirect_status = (isset($_SERVER['REQUEST_METHOD'])
                    && !in_array(strtoupper((string) $_SERVER['REQUEST_METHOD']), array('GET', 'HEAD'), true))
                    ? 307
                    : 302;
                header('Location: '.$config['base_url'].$index_page.$URI->uri_string.$query_suffix, true, $redirect_status);
                exit;
            }

        } else {

            /* set the language abbreviation */
            $lang_abbr = $uri_abbr;
        }

        /* check validity against config array */
        if (isset($lang_uri_abbr[$lang_abbr])) {

            /* reset uri segments and uri string */
            $URI->_reindex_segments(array_shift($URI->segments));
            $URI->uri_string = preg_replace("|^\/?$lang_abbr|", '', $URI->uri_string);

            /* set config language values to match the user language */
            $config['language'] = $lang_uri_abbr[$lang_abbr];
            $config['language_abbr'] = $lang_abbr;

            /* if abbreviation is not ignored */
            if ( ! $lang_ignore) {

                /* check and set the uri identifier */
                $index_page .= empty($index_page) ? $lang_abbr : "/$lang_abbr";

                /* reset the index_page value */
                $config['index_page'] = $index_page;
            }

            /* set the language_abbreviation cookie */
            $IN->set_cookie('user_lang', $lang_abbr, $config['sess_expiration']);

        } else {

            /* if abbreviation is not ignored */
            if ( ! $lang_ignore) {

                /* Check the browser's language */
                $accept_language = isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])
                    ? (string) $_SERVER['HTTP_ACCEPT_LANGUAGE']
                    : $default_abbr;
                $lang_browser = substr($accept_language, 0, 2);
                if (isset($lang_uri_abbr[$lang_browser])) {
                    $index_page .= empty($index_page) ? $lang_browser : "/$lang_browser";
                }
                else {
                    /* check and set the uri identifier to the default value */
                    $index_page .= empty($index_page) ? $default_abbr : "/$default_abbr";
                }

                if (strlen($lang_abbr) == 2) {

                    /* Ne pas retirer les racines d’app (a/u/p/…) prises pour des codes langue */
                    $app_uri_roots = array('a', 'u', 'p', 'f', 'c', 'l', 'r');
                    if (!in_array(strtolower($lang_abbr), $app_uri_roots, true)) {
                        /* remove invalid abbreviation */
                        $URI->uri_string = preg_replace("|^\/?$lang_abbr|", '', $URI->uri_string);
                    }
                }

                /* redirect — conserver la méthode HTTP (POST multipart, etc.) */
                $redirect_status = (isset($_SERVER['REQUEST_METHOD'])
                    && !in_array(strtoupper((string) $_SERVER['REQUEST_METHOD']), array('GET', 'HEAD'), true))
                    ? 307
                    : 302;
                header('Location: '.$config['base_url'].$index_page.$URI->uri_string.$query_suffix, true, $redirect_status);
                exit;
            }

            /* set the language_abbreviation cookie */
            $IN->set_cookie('user_lang', $default_abbr, $config['sess_expiration']);
        }

        log_message('debug', "Language_Identifier Class Initialized");
    }
}

/* translate helper */
function t($line) {
    global $LANG;
    return ($t = $LANG->line($line)) ? $t : $line;
}
