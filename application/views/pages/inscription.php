<script src="https://www.google.com/recaptcha/api.js"></script>



<script>

    function seterrorinput(input, message){

        input.style.borderColor = "red";

        input.parentElement.querySelector("span").innerHTML = message;

    }

    

    function emptyvalidation(elmnt){

        if(elmnt.value.trim() == ""){

            seterrorinput(elmnt,"ce champ ne doit pas etre vide !!!");

        } 

        if(elmnt.getAttribute("id") == "exampleInputEmail1"){

            let email = elmnt.value;

            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

            const estValide = regex.test(email);



            if(!estValide){

                seterrorinput(elmnt,"Adresse email invaide!!!");

            }

        } 

        if(elmnt.getAttribute("id") == "exampleInputPassword1"){

            let mdp1 = document.getElementById("exampleInputPassword1").value;

            let mdp2 = document.getElementById("exampleInputPassword2").value;



            if(elmnt.value.trim() != ""){

                if(mdp1 != mdp2){

                    seterrorinput(elmnt,"Les mots de passe ne correspondent pas!!!");

                }else{

                    if(mdp1.length < 8){

                        seterrorinput(elmnt,"Le mot de passe doit contenir au moins 8 caractéres");

                    }

                }

            } 

        }

    }

    function onSubmit(token) {



        //alert("Well arrived !");

        var form = document.getElementById("fsign_in");

        var champs = document.querySelectorAll("#fsign_in input");

        champs.forEach(function(champ){

            champ.onfocus = function(){

                this.style.borderColor = "#ced4da";

                this.parentElement.querySelector("span").innerHTML = "";

            }

        })



        

        if(form.checkValidity())



        {

            // alert("Gone !");



            form.submit();



        }else{

            

            // alert("Not validated !");

            champs.forEach(function(champ){

                emptyvalidation(champ);

            })

            grecaptcha.reset();



            



        }



    }







</script>











<div class="bg_principal">







    <div class="container">



        <?php if(isset($_SESSION["message"])):?>



            <div class="row">



                <div class="mt-3 text-center bg-danger text-white col-sm-12 col-md-8 offset-md-2 rounded shadow-sm p-1" style="font-size: medium;">



                    <?=$_SESSION["message"]?>



                </div>



            </div>



        <?php endif;?>



        <?php



        $pays = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");



        ?>







        <div class="row">



            <div class="col-sm-10 offset-sm-1 col-md-10 offset-md-1">



                <div class="row arriere_form ombre">



                    <div class="d-none d-md-block col-md-4 bg_form"></div>



                    <form id="fsign_in" action="<?='sign_up'?>" method="post" class="form_connexion col-sm-12 col-md-8">



                        <h5 class="titre_form"><?=t("sign_up")?></h5>



                        <div class="form-row">



                            <div class="col-sm-12 col-md-6 form-group">

                                <label for="exampleInputNom"><?=t("your_name")?></label>

                                

                                <input name="nom" type="text" class="form-control" id="exampleInputNom" aria-describedby="nomHelp" placeholder="<?=t("your_name_enter")?>" required>

                                <span style="color:red; font-size:.6em"></span>



                            </div>



                            <div class="col-sm-12 col-md-6 form-group">



                                <label for="exampleInputpreNom"><?=t("your_surname")?></label>



                                <input name="prenom" type="text" class="form-control" id="exampleInputPreNom" aria-describedby="prenomHelp" placeholder="<?=t("your_surname_enter")?>" required>

                                <span style="color:red; font-size:.6em"></span>



                            </div>



                        </div>



                        <div class="form-row">



                            <div class="form-group col-sm-12 col-md-6">



                                <label for="exampleInputEmail1"><?=t("email")?></label>



                                <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="<?=t("email_enter")?>" required>

                                <span style="color:red; font-size:.6em"></span>



                            </div>



                            <div class="form-group col-sm-12 col-md-6">



                                <label for="exampleInputPhone"><?=t("phone_number")?></label>



                                <input name="telephone" type="tel" class="form-control" id="exampleInputPhone" aria-describedby="phonelHelp" placeholder="<?=t("phone_number")?>" required>

                                <span style="color:red; font-size:.6em"></span>



                            </div>



                        </div>







                        <div class="form-row">



                            <div class="form-group col-sm-12 col-md-6" id="show_hide_password">



                                <label for="exampleInputPassword1"><?=t("password")?></label>



                                <input name="mdp" type="password" class="form-control" id="exampleInputPassword1" placeholder="<?=t("password_enter")?>" required>

                                <span style="color:red; font-size:.6em"></span>

                                <div class="input-group-addon eye_mdp">



                                    <a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>



                                </div>



                                <small id="passwordlHelp" class="form-text text-muted"><?=t("detail_pass")?></small>



                            </div>



                            <div class="form-group col-sm-12 col-md-6" id="show_hide_password">



                                <label for="exampleInputPassword2"><?=t("pass_confirm")?></label>



                                <input name="passcf" type="password" class="form-control" id="exampleInputPassword2" placeholder="<?=t("pass_confirm_enter")?>" required>

                                <span style="color:red; font-size:.6em"></span>



                                <div class="input-group-addon eye_mdp">



                                    <a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>



                                </div>



                                <small id="passwordlHelp2" class="form-text text-muted"><?=t("pass_detail_confirm")?></small>



                            </div>



                        </div>







                        <div class="form-row">



                            <div class="form-group col-sm-12 col-md-6">



                                <label for="date_naissance"><?=t("birth_date")?></label>



                                <br>



                                <!--<input class="date_perso" name="day" type="number" min="1" max="31" maxlength="2" placeholder="DD" style="width: 70px;" required>-->

                                <select class="date_perso" name="day" style="width: 70px;" required>

                                    <option value="" disabled selected>DD</option>

                                    <!-- Generate day options from 1 to 31 -->

                                    <?php for ($i = 1; $i <= 31; $i++): ?>

                                        <option value="<?= $i ?>"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></option>

                                    <?php endfor; ?>

                                </select>

                                <!--<input class="date_perso" name="month" type="number" min="1" max="12" maxlength="2" placeholder="MM" style="width: 70px;" required>-->

                                <select class="date_perso" name="month" style="width: 70px;" required>

                                    <option value="" disabled selected>MM</option>

                                    <option value="1"><?= t("january") ?></option>

                                    <option value="2"><?= t("february") ?></option>

                                    <option value="3"><?= t("march") ?></option>

                                    <option value="4"><?= t("april") ?></option>

                                    <option value="5"><?= t("may") ?></option>

                                    <option value="6"><?= t("june") ?></option>

                                    <option value="7"><?= t("july") ?></option>

                                    <option value="8"><?= t("august") ?></option>

                                    <option value="9"><?= t("september") ?></option>

                                    <option value="10"><?= t("october") ?></option>

                                    <option value="11"><?= t("november") ?></option>

                                    <option value="12"><?= t("december") ?></option>

                                </select>

                                <input class="date_perso" name="year" type="number" min="1930" max="<?= date('Y')?>" placeholder="YYYY" style="width: 100px;" required>

                                <span style="color:red; font-size:.6em"></span>



                            </div>



                            <div class="form-group col-sm-12 col-md-6">



                                <label for="paysControlSelect1"><?=t("country")?></label>



                                <select name="pays" class="form-control" id="paysControlSelect1" required>



                                    <?php foreach ($pays as $pay):?>



                                    <option value="<?=$pay?>"><?=$pay?></option>



                                    <?php endforeach;?>



                                </select>



                            </div>



                        </div>







                        <div class="form-row">



                            <div class="form-group col-sm-12 col-md-6">



                                <label for="sexeControlSelect1"><?=t("sex")?></label>



                                <select name="sexe" class="form-control" id="sexeControlSelect1" required>



                                    <option value="F"><?=t("female")?></option>



                                    <option value="H"><?=t("male")?></option>



                                </select>



                            </div>



                            <div class="form-group col-sm-12 col-md-6">



                                <label for="exampleInputProfession"><?=t("profession")?></label>



                                <input name="profession" type="text" class="form-control" id="exampleInputProfession" aria-describedby="professionlHelp" placeholder="<?=t("profession_enter")?>">

                                <span style="color:red; font-size:.6em"></span>



                            </div>



                        </div>







                        <div class="form-check">



                            <input name="terms" type="checkbox" class="form-check-input" id="exampleCheck1" required>



                            <label class="form-check-label" for="exampleCheck1">



                                <a href="<?=base_url().$lg.'/terms/'?>" target="_blank">



                                    <?=t("i_agree")?>



                                </a>



                            </label>



                        </div>



                        <div class="input-field col s12">



                            <input name="web" id="" type="hidden" value="1">



                        </div>



                        
                        <!-- Sécurité Anti-Robot (Math Captcha & Honeypot) -->
                        <div class="form-group p-3 rounded mt-3" style="background-color: #f8f9fa; border: 1px dashed #e09620;">
                            <label class="font-weight-bold mb-1" style="color: #495057;">
                                <i class="fa fa-shield text-success mr-2"></i> Question de sécurité (Anti-robot)
                            </label>
                            <p class="small text-muted mb-3">Veuillez résoudre ce calcul pour prouver que vous êtes humain :</p>
                            <div class="d-flex align-items-center">
                                <span class="h5 m-0 mr-3 px-3 py-2 bg-white border rounded font-weight-bold text-dark shadow-sm">
                                    <?= isset($captcha_num1) ? $captcha_num1 : rand(1,9) ?> + <?= isset($captcha_num2) ? $captcha_num2 : rand(1,9) ?> = ?
                                </span>
                                <input type="number" name="captcha_answer" class="form-control font-weight-bold" style="max-width: 130px; font-size: 1.1rem; text-align: center;" placeholder="Réponse" required>
                            </div>
                        </div>

                        <!-- Honeypot Field -->
                        <div style="opacity: 0; position: absolute; top: 0; left: -9999px; height: 0; width: 0; z-index: -1;">
                            <label for="honeypot_email">Veuillez laisser ce champ vide :</label>
                            <input type="text" name="honeypot_email" id="honeypot_email" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <button type="submit" class="btn btn_form w-100 mt-3" style="font-weight: bold; font-size: 1.1rem; padding: 12px; border-radius: 8px;">
                            <?=t("register")?>
                        </button>








                        <div class="form-group">



                            <p>



                                <br>



                                <small id="registerHelp" class="form-text text-muted"><?=t("already_account")?></small>



                                <a href="<?=base_url().$lg.'/connexion/'?>" class="text-right lien_form card-link"><?=t("login")?></a>



                            </p>



                            <!-- ULiF Phaz2 MEFOHO LAURA 09/10/2024 -->





                                <div class="message" style="opacity: 0.85;">

                                    <p>Chez utilisateurs, la sécurité de vos données personnelles est notre priorité absolue. Nous comprenons l'importance de la confidentialité et avons mis en place des mesures de sécurité avancées pour protéger toutes les informations que vous partagez avec nous.</p>

                                </div>



                        </div>



                    </form>



                </div>



            </div>



        </div>



    </div>



</div>







<style>



/*ULiF Phaz2 MEFOHO LAURA 09/10/2024 */





    /* Applique une couleur de fond rose au champ textarea */

    .message {

        background-color: white; /* Fond rose */

        border: 1px solid #E09620;

        border-radius: 45px;

        width: auto; /* Prend toute la largeur disponible */

        height: max-content; /* Ajuste la hauteur du champ */

        padding: 20px 15px 8px 15px; /* Espace à l'intérieur du champ */

            

        }



    .date_perso



    {



        display: inline-block;



        width: 100%;



        height: calc(2.25rem + 2px);



        padding: 0.375rem 0.75rem;



        font-size: 1rem;



        line-height: 1.5;



        color: #495057;



        background-color: #fff;



        background-clip: padding-box;



        border: 1px solid #ced4da;



        border-radius: 0.25rem;



        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;



    }



</style>