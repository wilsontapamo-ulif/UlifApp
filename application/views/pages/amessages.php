<div class="offset-md-2 col-sm-12 col-md-10">



    <div class="content_userspace w-100 h-100">







        <?php if($flash_message !=""):?>



            <div class="row">



                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">



                    <?=$flash_message?>



                </div>



            </div>



        <?php endif;?>







        <div class="row">



<h5 class="col-sm-12 titre_form"><i class="fa fa-envelope-o"></i> <?=t("all_messages")?></h5>



            <p class="col-sm-12 text-right">



<button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal" data-target="#modal_add_categorie"><i class="fa fa-plus-circle"></i> <?=t("send_message")?></button>



                <!--                <hr class="w-100"/>-->



            </p>



        </div>







        <div class="row">



            <!-- Modal -->



            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">



                <div class="modal-dialog modal-dialog-centered" role="document">



                    <div class="modal-content">



                        <form enctype="multipart/form-data" id="ftesti" action="<?='add_message'?>" method="post">



                        <div class="modal-header">



<h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-list"></i> <?=t("broadcast_message")?></h5>



                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                                <span aria-hidden="true">&times;</span>



                            </button>



                        </div>



                        <div class="modal-body">



                            <div class="form-group">



<label for="libelle"><?=t("message_title")?></label>



<input name="libelle" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="<?=t("message_title_placeholder")?>" required>



                            </div>



                            <div class="form-group">



<label for="description_cat" class="col-form-label"><?=t("message_content")?></label>



<textarea rows="5" class="form-control" name="description" id="description_cat" class="w-100" placeholder="<?=t("message_content_placeholder")?>"></textarea>



                            </div>



                            <input type="hidden" name="web" value="1">



                        </div>



                        <div class="modal-footer">



<button type="button" class="btn btn_add_dark" data-dismiss="modal"><?=t("cancel")?></button>



<button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> <?=t("send")?></button>



                        </div>



                        </form>







                    </div>



                </div>



            </div>



        </div>







        <div class="row">



            <!-- Tableau d'affichage des rubriques avec Actions-->



            <div class="col-sm-12 card rounded table-responsive">



                <table class="table-striped table table-hover">



                    <thead>



                    <tr>



                        <th>#</th>



<th><?=t("title")?></th>



<th><?=t("description")?></th>



<th><?=t("send_date")?></th>



<th><?=t("operations")?></th>



                    </tr>



                    </thead>







                    <tbody>



                    <?php $i = 1; foreach ($messages as $rubrique):?>



                        <tr>



                            <td><?=$i++?></td>



                            <td><?=$rubrique->libelle?></td>



                            <td>
                                <?php
                                    $desc_plain = strip_tags($rubrique->description);
                                    $desc_preview = (strlen($desc_plain) > 150)
                                        ? substr($desc_plain, 0, 150) . '...'
                                        : $desc_plain;
                                    echo htmlspecialchars($desc_preview, ENT_QUOTES, 'UTF-8');
                                ?>
                            </td>



                            <td><?=date("d-m-Y H:i:s", strtotime($rubrique->date_envoi)) ?></td>







                            <td>



                                <a class="ico_edit" href="<?=base_url().'a/mess_update/'.$rubrique->id_message?>" ><i class="fa fa-edit"></i></a>



                                <!-- Button trigger modal -->



                                <a href="#" class="ico_edit" data-toggle="modal" data-target="<?= '#preview'.$i ?>">



                                    <i class="fa fa-window-close"></i>



                                </a>



                                <!-- Modal -->



                                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">



                                    <div class="modal-dialog">



                                        <div class="modal-content">



                                            <div class="modal-header">



<h5 class="modal-title" id="exampleModalLabel"><?=t("confirm_delete")?></h5>



                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                                                    <span aria-hidden="true">&times;</span>



                                                </button>



                                            </div>



<div class="modal-body">
                                                <?=t("delete_message_confirm")?>



                                            </div>



                                            <div class="modal-footer">



<button type="button" class="btn btn-secondary" data-dismiss="modal"><?=t("cancel")?></button>



<?=anchor('del_me/'.$rubrique->id_message, t("yes"), ['class'=> "btn btn-primary"]);?>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                            </td>



                        </tr>



                    <?php endforeach;?>



                    </tbody>



                </table>



                <div align="center">



                    <ul class="pagination" style="padding: 5px;">



                        <?php if (isset($links)) { ?>



                            <?php echo $links ?>



                        <?php } ?>



                    </ul>



                    <style>



                        .pagination a{background-color: #8b1014; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}



                        .pagination strong{background-color: #2196F3; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}



                    </style>



                </div>







            </div>



        </div>



    </div>



</div>