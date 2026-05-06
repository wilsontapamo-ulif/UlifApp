<div class="bg_principal">
    <div class="container">

        <?php if(isset($_SESSION["message"])):?>
            <div class="row">
                <div class="mt-3 text-center bg-danger text-white col-sm-12 col-md-8 offset-md-2 rounded shadow-sm p-1" style="font-size: medium;">
                    <?=$_SESSION["message"]?>
                    <?php if(isset($_SESSION["user_tmp"])):?>
                    <div class="w-100"></div>
                    <a href="<?=base_url().$lg.'/rl/1'?>" class="text-left btn btn-sm btn_follow"><?=t("resend_link")?></a>
                    <?php endif;?>
                </div>
            </div>
        <?php endif;?>
        <?php
            if(isset($_SESSION["message"]))
                unset($_SESSION["message"]);
        ?>

        <div class="row">
            <div class="col-sm-10 offset-sm-1 col-md-8 offset-md-2">
                <div class="row arriere_form ombre">
                    <div class="d-none d-md-block col-md-4 bg_form"></div>
                    <form id="fsign" action="<?='sign_in'?>" method="post" class="form_connexion col-sm-12 col-md-8">
                        <h5 class="titre_form"><?=t("login")?></h5>
                        <div class="form-group">
                            <label for="exampleInputEmail1"><?=t("email")?></label>
                            <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="<?=t("email_enter")?>" required>
                        </div>
                        <div class="form-group" id="show_hide_password">
                            <label for="exampleInputPassword1"><?=t("password")?></label>
                            <input name="mdp" type="password" class="form-control" id="exampleInputPassword1" placeholder="<?=t("password_enter")?>" required>
                            <div class="input-group-addon eye_mdp">
                                <a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
                            </div>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="exampleCheck1">
                            <label class="form-check-label" for="exampleCheck1"><?=t("save_session")?></label>
                        </div>
                        <div class="input-field col s12">
                            <input name="web" id="" type="hidden" value="1">
                        </div>
                        <button type="submit" class="btn btn_form"><?=t("connexion")?></button>
                        <div class="form-group">
                            <p>
                                <br>
                                <small id="registerHelp" class="form-text text-muted"><?=t("no_account")?></small>
                                <a href="<?=base_url().$lg.'/inscription/'?>" class="text-right lien_form card-link"><?=t("subscribe")?></a>
                                <a href="#" class="modal-trigger text-right lien_form card-link" data-toggle="modal" data-target="#modal_reset"><?=t("forget_pass")?></a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="modal fade" id="modal_reset" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="email_reset" action="<?='reset'?>" method="post" class="col-sm-12">
                            <div class="modal-header">
                                <h5 class="modal-title titre_form" id="exampleModalLabel"><?=t("reset_pass")?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="text-justify">
                                    <?=t("text_pass")?>
                                </p>
                                <div class="form-group">
                                    <input name="email_reset" type="email" class="form-control" id="email_reset" aria-describedby="email reset" placeholder="<?=t("email_enter")?>" required>
                                    <input name="web" type="hidden" value="1">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button  type="button" class="rounded btn btn-secondary" data-dismiss="modal"><?=t("cancel")?></button>
                                <button type="submit" class="btn-danger btn"><?=t("reset")?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>