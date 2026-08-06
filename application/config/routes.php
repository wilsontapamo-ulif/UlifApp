<?php

defined('BASEPATH') OR exit('No direct script access allowed');



/*

| -------------------------------------------------------------------------

| URI ROUTING

| -------------------------------------------------------------------------

| This file lets you re-map URI requests to specific controller functions.

|

| Typically there is a one-to-one relationship between a URL string

| and its corresponding controller class/method. The segments in a

| URL normally follow this pattern:

|

|	example.com/class/method/id/

|

| In some instances, however, you may want to remap this relationship

| so that a different class/function is called than the one

| corresponding to the URL.

|

| Please see the user guide for complete details:

|

|	https://codeigniter.com/user_guide/general/routing.html

|

| -------------------------------------------------------------------------

| RESERVED ROUTES

| -------------------------------------------------------------------------

|

| There are three reserved routes:

|

|	$route['default_controller'] = 'welcome';

|

| This route indicates which controller class should be loaded if the

| URI contains no data. In the above example, the "welcome" class

| would be loaded.

|

|	$route['404_override'] = 'errors/page_missing';

|

| This route will tell the Router which controller/method to use if those

| provided in the URL cannot be matched to a valid route.

|

|	$route['translate_uri_dashes'] = FALSE;

|

| This is not exactly a route, but allows you to automatically route

| controller and method names that contain dashes. '-' isn't a valid

| class or method name character, so it requires translation.

| When you set this option to TRUE, it will replace ALL dashes in the

| controller and method URI segments.

|

| Examples:	my-controller/index	-> my_controller/index

|		my-controller/my-method	-> my_controller/my_method

*/

$route['default_controller'] = 'Pages';

$route['404_override'] = 'Pages/not_found';

$route['translate_uri_dashes'] = FALSE;







$route['(\w{2})?/?index'] = 'Pages/index';

$route['(\w{2})?/?connexion'] = 'Pages/connexion';

$route['(\w{2})?/?(:any)/connexion'] = 'Pages/connexion';



$route['stripe_success/(:any)'] = 'StripePaymentController/success/$1';

$route['(\w{2})/stripe_success/(:any)'] = 'StripePaymentController/success/$2';

$route['(\w{2})?/?stripe_success'] = 'StripePaymentController/success';

$route['(\w{2})?/?(:any)/stripe_success'] = 'StripePaymentController/success';

// Compatibilité avec l'ancienne URL mal orthographiée.
$route['(\w{2})?/?stripe_succcess'] = 'StripePaymentController/success';

$route['(\w{2})?/?(:any)/stripe_succcess'] = 'StripePaymentController/success';

$route['stripe/webhook'] = 'StripePaymentController/webhook';

$route['(\w{2})?/?(:any)/stripe_cancel'] = 'Pages/stripe_cancel';

$route['(\w{2})?/?stripe_cancel'] = 'Pages/stripe_cancel';



$route['(\w{2})?/?abonnement'] = 'Pages/abonnement';

$route['(\w{2})?/?myspace'] = 'Pages/myspace';



$route['(\w{2})?/?inscription'] = 'Pages/inscription';

$route['(\w{2})?/?reset'] = 'Pages/reset_pass';

$route['(\w{2})?/?connexion/reset'] = 'Pages/reset_pass';

$route['(\w{2})?/?deconnexion'] = 'Pages/deconnexion';

$route['(\w{2})?/?about'] = 'Pages/about';

$route['(\w{2})?/?uploads/(:any)'] = 'Pages/not_found';

$route['(\w{2})?/?quiz/(:any)'] = 'Pages/quiz/$2';

$route['(\w{2})?/?faq'] = 'Pages/faq';

$route['(\w{2})?/?terms'] = 'Pages/terms';

$route['(\w{2})?/?events'] = 'Pages/events';

$route['(\w{2})?/?category'] = 'Pages/category';

/* Page témoignages publique retirée — redirection vers l'accueil. */
$route['(\w{2})?/?testimony'] = 'Pages/home';

$route['(\w{2})?/?shop'] = 'Pages/shop';

$route['(\w{2})?/?contact'] = 'Pages/contact';

$route['(\w{2})?/?contact/contact_us'] = 'Pages/contact_us';

$route['(\w{2})?/?contact_us'] = 'Pages/contact_us';

//Aller ├á la page paiement d'une version de cours

$route['(\w{2})?/?product/pay'] = 'Pages/pay';

$route['(\w{2})?/?u/pay'] = 'Pages/pay';



//relance du paiement sur la page checkout

$route['(\w{2})?/?make-stripe-payment'] = 'StripePaymentController';

$route['(\w{2})?/?u/handleStripePayment'] = 'StripePaymentController/handlePayment';

$route['(\w{2})?/?u/handleStripePayment2'] = 'StripePaymentController/handlePayment2';



$route['(\w{2})?/?pay/pay_version'] = 'Pages/pay_version';

$route['(\w{2})?/?u/pay_version'] = 'Pages/pay_version';

$route['(\w{2})?/?product/pay_version'] = 'Pages/pay_version';

$route['(\w{2})?/?pay_adhesion/pay_version'] = 'Pages/pay_version';

$route['(\w{2})?/?pay_adhesion_s/pay_version'] = 'Pages/pay_stripe';

$route['(\w{2})?/?collect'] = 'Pages/collect_paiement';

$route['(\w{2})?/?pay_notification'] = 'Pages/pay_notification';
$route['(\w{2})?/?campay/status'] = 'Pages/campay_status';

// Cron CLI — rappels de renouvellement (HTTP bloque dans Cron::__construct)
$route['cron/renewal_reminders'] = 'Cron/renewal_reminders';
$route['(\w{2})/cron/renewal_reminders'] = 'Cron/renewal_reminders';

$route['(\w{2})?/?product/sign_in'] = 'Pages/connexion';

$route['(\w{2})?/?product/(:any)'] = 'Pages/product/$2';

$route['(\w{2})?/?product/(:any)/(:any)'] = 'Pages/product/$2/$3';



//suivre un cours

$route['(\w{2})?/?f/end'] = 'Pages/e';

$route['(\w{2})?/?u/evaluations/evaluate'] = 'Pages/evaluate';

$route['(\w{2})?/?f/(:any)/(:any)/(:any)/end'] = 'Pages/e';

$route['(\w{2})?/?f/(:any)/(:any)/end'] = 'Pages/e';

$route['(\w{2})?/?f/(:any)'] = 'Pages/f/$2';

$route['(\w{2})?/?f/(:any)/(:any)'] = 'Pages/f/$2/$3';

$route['(\w{2})?/?f/(:any)/(:any)/(:any)'] = 'Pages/f/$2/$3/$4';

$route['(\w{2})?/?l/(:any)/(:any)/(:any)'] = 'Pages/l/$2/$3/$4';
// Lecteur EPUB s├®curis├®
$route['(\w{2})?/?ebook/serve'] = 'ebook/serve';
$route['ebook/serve'] = 'ebook/serve';

//valider une le├ºon

//$route['(\w{2})?/?f/(:any)/end'] = 'Pages/e';





$route['(\w{2})?/?not_found'] = 'Pages/not_found';

$route['(\w{2})?/?reservation/add_rdv'] = 'Methods/rdv';

$route['(\w{2})?/?reservation/(:any)'] = 'Pages/reservation/$2';

$route['(\w{2})?/?detail/reservation/(:any)'] = 'Pages/reservation/$2';

$route['(\w{2})?/?activation/(:any)'] = 'Pages/activation/$2';

$route['(\w{2})?/?rl/(:any)'] = 'Pages/resend_link/$2';

$route['(\w{2})?/?unsuscribe/(:any)'] = 'Pages/del_news/$2';

$route['(\w{2})?/?p/add_locator/add_locator_user'] = 'Admin/add_locator_user';

$route['(\w{2})?/?p/add_locator/add_paiement'] = 'Methods/add_paiement';

$route['(\w{2})?/?c/reset_pass'] = 'Admin/reset';

$route['(\w{2})?/?user'] = 'Admin/user';





// Espace utilisateur et admin



$route['(\w{2})?/?user_space'] = 'Pages/user';

$route['(\w{2})?/?admin_space'] = 'Pages/admin';





//ajout des categories

$route['(\w{2})?/?add_categorie'] = 'Methods/add_categorie';

$route['(\w{2})?/?a/add_categorie'] = 'Methods/add_categorie';



//ajout des ├®v├¿nements

$route['(\w{2})?/?add_seminar'] = 'Methods/add_seminar';

$route['(\w{2})?/?a/add_seminar'] = 'Methods/add_seminar';



//ajout des temoignages

$route['(\w{2})?/?add_testi'] = 'Methods/add_testi';

$route['(\w{2})?/?a/add_testi'] = 'Methods/add_testi';



//ajout des partenaires

$route['(\w{2})?/?a/add_partner'] = 'Methods/add_partner';



//ajout des citations

$route['(\w{2})?/?a/add_citation'] = 'Methods/add_citation';





//ajout d'un module

$route['(\w{2})?/?add_module'] = 'Methods/add_module';

$route['(\w{2})?/?a/add_module'] = 'Methods/add_module';



//ajout d'un produit

$route['(\w{2})?/?a/add_product'] = 'Methods/add_product';



//ajout d'un message

$route['(\w{2})?/?a/add_message'] = 'Methods/add_message';
$route['(\w{2})?/?search_users'] = 'Methods/search_users';



//ajout d'un question

$route['(\w{2})?/?a/add_question'] = 'Methods/add_question';

$route['(\w{2})?/?a/aeval/add_question'] = 'Methods/add_question';

//ajout d'un message

$route['(\w{2})?/?a/add_faq'] = 'Methods/add_faq';



//mettre ├á jour un partenaire

$route['(\w{2})?/?a/update_partner'] = 'Methods/update_partner';



//mettre ├á jour un message

$route['(\w{2})?/?a/update_message'] = 'Methods/update_message';

$route['(\w{2})?/?a/update_faq'] = 'Methods/update_faq';



//mettre ├á jour une question

$route['(\w{2})?/?a/update_question'] = 'Methods/update_question';





$route['(\w{2})?/?c/add_partner'] = 'Methods/add_partner2';

$route['(\w{2})?/?c/add_msg'] = 'Methods/msg';

$route['(\w{2})?/?add_article'] = 'Methods/add_article';

$route['(\w{2})?/?u/add_article'] = 'Methods/add_article';

$route['(\w{2})?/?p/add_article'] = 'Methods/add_article';

$route['(\w{2})?/?update_article'] = 'Methods/update_article';

$route['(\w{2})?/?u/update_article'] = 'Methods/update_article';

$route['(\w{2})?/?p/update_article'] = 'Methods/update_article';





$route['(\w{2})?/?u/bupdate/update_article'] = 'Methods/update_article';

$route['(\w{2})?/?p/bupdate/update_article'] = 'Methods/update_article';

$route['(\w{2})?/?p/hupdate/(:any)/update_paiement'] = 'Methods/update_paiement';

$route['(\w{2})?/?p/add_locator'] = 'Methods/update_article';



// Mise ├á jour des cat├®gories

$route['(\w{2})?/?update_categorie'] = 'Methods/update_categorie';

$route['(\w{2})?/?a/update_categorie'] = 'Methods/update_categorie';
$route['(\w{2})?/?a/cat_update/update_categorie'] = 'Methods/update_categorie';

$route['(\w{2})?/?a/ev_update/update_ev'] = 'Methods/update_event';

$route['(\w{2})?/?a/product_update/update_product'] = 'Methods/update_product';





// Mise ├á jour des modules

$route['(\w{2})?/?update_module'] = 'Methods/update_module';

$route['(\w{2})?/?a/module_update/update_module'] = 'Methods/update_module';



//creation des le├ºons

$route['(\w{2})?/?a/module_update/add_lesson'] = 'Methods/add_lesson';



//Mise ├á jour des le├ºons

$route['(\w{2})?/?a/lesson_update/update_lesson'] = 'Methods/update_lesson';



//Mise ├á jour des fichiers des PPTX, PDF et EBOOK des modules

$route['(\w{2})?/?a/module_update/update_lesson_file'] = 'Methods/update_file_lesson';



//Mise ├á jour des fichiers audios et videos des le├ºons

$route['(\w{2})?/?a/lesson_update/update_lesson_file'] = 'Methods/update_file_lesson';









// Mise ├á jour des t├®moignages

$route['(\w{2})?/?update_testi'] = 'Methods/update_testi';

$route['(\w{2})?/?a/testi_update/update_testi'] = 'Methods/update_testi';



// Mise ├á jour des partenaires

$route['(\w{2})?/?a/partner_update/update_partner'] = 'Methods/update_partner';

$route['(\w{2})?/?a/citation_update/update_citation'] = 'Methods/update_citation';



// Mise ├á jour des message

$route['(\w{2})?/?a/mess_update/update_message'] = 'Methods/update_message';



// Mise ├á jour des questions

$route['(\w{2})?/?a/ques_update/update_question'] = 'Methods/update_question';



$route['(\w{2})?/?a/list_update/update_user'] = 'Methods/update_user_by_admin';



// Mise ├á jour de la faq

$route['(\w{2})?/?a/faq_update/update_faq'] = 'Methods/update_faq';



$route['(\w{2})?/?update_user'] = 'Admin/update_user';

$route['(\w{2})?/?a/update_user'] = 'Admin/update_user';

$route['(\w{2})?/?u/update_user'] = 'Admin/update_user';
$route['(\w{2})?/?update_affiliation'] = 'Admin/update_affiliation';
$route['(\w{2})?/?u/update_affiliation'] = 'Admin/update_affiliation';

$route['(\w{2})?/?a/list_update/update_user'] = 'Admin/update_user2';

$route['(\w{2})?/?a/update_setting'] = 'Methods/update_setting';

$route['(\w{2})?/?add_rdv'] = 'Methods/rdv';



$route['(\w{2})?/?u/update_user'] = 'Admin/update_user';

$route['(\w{2})?/?p/update_user'] = 'Admin/update_user';

$route['(\w{2})?/?p/udate/update_user'] = 'Admin/update_user2';

$route['(\w{2})?/?p/get_categorie'] = 'Methods/get_categorie';

$route['(\w{2})?/?p/get_article'] = 'Methods/get_article';

$route['(\w{2})?/?p/get_user'] = 'Methods/get_user';

$route['(\w{2})?/?p/get_articles'] = 'Methods/get_articles';

$route['(\w{2})?/?p/delete_picture'] = 'Methods/delete_picture';

$route['(\w{2})?/?p/deloan/(:any)'] = 'Pages/deloan/$2';

$route['(\w{2})?/?p/detail_msg/del_msg/(:any)'] = 'Pages/del_msg/$2';





$route['(\w{2})?/?p/ustate'] = 'Methods/ustate';

$route['(\w{2})?/?p/(:any)/ustate'] = 'Methods/ustate';



$route['(\w{2})?/?p/bstate'] = 'Methods/bstate';

$route['(\w{2})?/?p/(:any)/bstate'] = 'Methods/bstate';







//routes pour les m├®thodes dans le init.js

$route['(\w{2})?/?search_result'] = 'Pages/search_result';

$route['(\w{2})?/?search'] = 'Methods/search';

$route['(\w{2})?/?a/search'] = 'Methods/search';

$route['(\w{2})?/?a/alist/search'] = 'Methods/search';

$route['(\w{2})?/?u/search'] = 'Methods/search_c';

$route['(\w{2})?/?u/search/suggestions'] = 'Methods/search_suggestions';

$route['(\w{2})?/?u/courses/search'] = 'Methods/search_c';

$route['(\w{2})?/?detail/add_favoris'] = 'Methods/add_favoris';

$route['(\w{2})?/?add_news'] = 'Methods/add_news';

$route['(\w{2})?/?add_msg'] = 'Methods/add_msg';



$route['(\w{2})?/?change_language/(:any)'] = 'Pages/change_language/$2';

$route['(\w{2})?/?detail/(:any)'] = 'Pages/detail/$2';



//suppression d'une cat├®gorie

$route['(\w{2})?/?del_r/(:any)'] = 'Pages/del_r/$2';

//supression d'un temoignage

$route['(\w{2})?/?del_t/(:any)'] = 'Pages/del_t/$2';



$route['(\w{2})?/?del_a/(:any)'] = 'Pages/del_a/$2';

$route['(\w{2})?/?state_u/(:any)/(:any)'] = 'Pages/state_u/$2/$3';

$route['(\w{2})?/?state_b/(:any)/(:any)'] = 'Pages/state_b/$2/$3';

$route['(\w{2})?/?del_o/(:any)'] = 'Pages/del_o/$2';



//suppression d'un partenaire

$route['(\w{2})?/?del_p/(:any)'] = 'Pages/del_p/$2';

$route['(\w{2})?/?del_less/(:any)'] = 'Pages/del_less/$2';

$route['(\w{2})?/?del_e/(:any)'] = 'Pages/del_e/$2';

$route['(\w{2})?/?del_me/(:any)'] = 'Pages/del_me/$2';

$route['(\w{2})?/?del_m/(:any)'] = 'Pages/del_m/$2';

$route['(\w{2})?/?del_faq/(:any)'] = 'Pages/del_faq/$2';

$route['(\w{2})?/?del_que/(:any)'] = 'Pages/del_que/$2';

$route['(\w{2})?/?del_pa/(:any)'] = 'Pages/del_pa/$2';

$route['(\w{2})?/?del_paiement/(:any)/(:any)'] = 'Pages/del_paiement/$2/$3';

$route['(\w{2})?/?del_f/(:any)'] = 'Pages/del_f/$2';

$route['(\w{2})?/?del_user/(:any)'] = 'Pages/del_u/$2';

$route['(\w{2})?/?del_pro/(:any)'] = 'Pages/del_pro/$2';

$route['(\w{2})?/?del_ci/(:any)'] = 'Pages/del_ci/$2';

$route['(\w{2})?/?p/(:any)'] = 'Pages/p/$2';

$route['(\w{2})?/?p/(:any)/(:any)'] = 'Pages/p/$2/$3';

$route['(\w{2})?/?p/(:any)/(:any)/(:any)'] = 'Pages/p/$2/$3/$4';

$route['(\w{2})?/?u/(:any)'] = 'Pages/u/$2';

$route['(\w{2})?/?u/(:any)/(:any)'] = 'Pages/u/$2/$3';

$route['(\w{2})?/?u/histo/(:any)/(:any)'] = 'Pages/u/historique/$2/$3';



$route['(\w{2})?/?tm'] = 'Pages/test_mail';





$route['(\w{2})?/?r/(:any)'] = 'Pages/r/$2';

$route['(\w{2})?/?c/(:any)'] = 'Pages/c/$2';

$route['(\w{2})?/?c/(:any)/(:any)'] = 'Pages/c/$2/$3';

$route['(\w{2})?/?c/(:any)/(:any)/(:any)'] = 'Pages/c/$2/$3/$4';



//Inscription

$route['(\w{2})?/?(:any)/sign_up'] = 'Admin/sign_up';

$route['(\w{2})?/?(:any)/sign_in'] = 'Admin/sign_in';



//Redirection pages espace admin

$route['(\w{2})?/?a/(:any)'] = 'Pages/a/$2';

$route['(\w{2})?/?a/(:any)/(:any)'] = 'Pages/a/$2/$3';

$route['(\w{2})?/?a/(:any)/(:any)/(:any)'] = 'Pages/a/$2/$3/$4';



//Redirection pages espace user

$route['(\w{2})?/?u/(:any)'] = 'Pages/u/$2';

$route['(\w{2})?/?u/(:any)/(:any)'] = 'Pages/u/$2/$3';

$route['(\w{2})?/?u/(:any)/(:any)/(:any)'] = 'Pages/u/$2/$3/$4';



//Pour l'API

//$route['(\w{2})?/?get_categories/(:any)/(:any)'] = 'Methods/get_categories/$2/$3';

//$route['(\w{2})?/?get_articles/(:any)/(:any)/(:any)'] = 'Methods/get_articles/$2/$3/$4';







$route['add_message'] = 'Methods/add_message';
$route['update_message'] = 'Methods/update_message';
$route['update_faq'] = 'Methods/update_faq';
$route['update_question'] = 'Methods/update_question';
$route['update_partner'] = 'Methods/update_partner';
$route['update_setting'] = 'Methods/update_setting';

$route['(\w{2})?/?export_messages'] = 'Pages/export_messages';

// Routes AJAX pour les messages (espace utilisateur) - PLACÉES AVANT la route générique !
$route['(\w{2})?/?mark_message_read/(:any)'] = 'Pages/mark_message_read/$2';
$route['(\w{2})?/?mark_all_messages_read'] = 'Pages/mark_all_messages_read';
$route['(\w{2})?/?toggle_archive/(:any)'] = 'Pages/toggle_archive/$2';
$route['(\w{2})?/?delete_user_message/(:any)'] = 'Pages/delete_user_message/$2';

$route['(\w{2})/(.*)'] = '$2';

$route['(\w{2})'] = $route['default_controller'];

