<div class="offset-md-2 ">
    <?php if($flash_message !=""):?>

    <div class="row">

        <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2 rounded shadow-sm p-1"
            style="font-size: medium;">

            <?=$flash_message?>

        </div>

    </div>

    <?php endif;?>
    <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0"><i class="fa fa-bar-chart"></i> <?=t("affiliations_table")?></h5>
    <div class="col-sm-12 card arrondi table-responsive">
        <table class="table-striped table-hover table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Code d'Affiliation</th>
                    <th>Nombre de Prospect</th>
                    <th>Régularisé</th>
                    <th>Montant par Abonné</th>
                    <th>Montant Total</th>
                    <th>Date de Dernier Paiement</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = 1; foreach ($affiliations as $affiliation):?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= $affiliation["principal"]["userid"] ?></td>
                    <td><?= $affiliation["principal"]["username"] ?></td>
                    <td class="js-more" code="<?= $affiliation["principal"]["code"] ?>"><?= $affiliation["principal"]["code"] ?></td>
                    <td><?= $affiliation["principal"]["n_prospect"] ?></td>
                    <td><?= $affiliation["principal"]["n_reg"] ?></td>
                    <td>1000</td>
                    <td><?= $affiliation["principal"]["montant_total"] ?></td>
                    <td><?= $affiliation["principal"]["date"] ?></td>
                    <td><button class="action-btn" code="<?= $affiliation["principal"]["code"] ?>" montant="<?= $affiliation["principal"]["montant_total"] ?>"><?= t("pay")?></button></td>
                </tr>
                <tr class="sub hide head <?= $affiliation["principal"]["code"] ?>">
                    <td colspan="2">N°</td>
                    <td colspan="3">Nom</td>
                    <td colspan="3">Date</td>
                    <td colspan="2">Regularisé</td>
                </tr>
                <?php $u = 1; foreach ($affiliation as $aff):?>
                    <?php if(!isset($aff["code"])): ?>
                        <tr class="sub hide <?= $affiliation["principal"]["code"] ?>">
                            <td colspan="2"><?= $u ?></td>
                            <td colspan="3"><?= $aff["nom"] ?></td>
                            <td colspan="3"><?= $aff["date"] ?></td>
                            <td colspan="2"><?= $aff["regularized"] ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php $u++; ?>
                <?php endforeach;?>
                <?php $i++; ?>
            <?php endforeach;?>
            </tbody>
        </table>
    </div>
    <!-- Modal -->
    <?php 
        $month = date('m');
        $day = date('d');
        $year = date('Y');

        $today = $year . '-' . $month . '-' . $day;
    ?>
    <div id="myModal" class="modal">
        <div class="modal-content">
            <h2><?= t("Valider le paiement")?></h2>
            <p><?= t("Entrez la date de reglement et validez")?></p>
            <form id="fsign_in" action="<?='update_affiliation'?>" method="post">
                <div class="form-row" style="text-align: left;">

                    <div class="">

                        <label for="paydate"><?=t("date de paiement")?></label>
                        <input name="paid_out_date" type="date" value="<?php echo $today; ?>" class="form-control" id="paydate"
                            placeholder="<?=t("date de reglement")?>">

                    </div>
                </div>
                <div class="input-field col s12">
                    <input name="web" id="" type="hidden" value="1">
                    <input name="affiliated_code" id="aff_code" type="hidden" value="0">
                </div>
                <button class="btn btn_form" type="submit">
                    <?=t("save")?>
                </button>
            </form>
        </div>
    </div>
</div>
    <script>


        // Fonction pour fermer la modale
        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }

        const cbox = document.querySelectorAll(".action-btn");

        for (let i = 0; i < cbox.length; i++) {
            cbox[i].addEventListener("click", function() {
                if(this.getAttribute("montant") == 0){
                    alert("Vous avez deja regularisé cet utilisateur...");
                }else{
                    document.getElementById("myModal").style.display = "flex";
                }
                let code = this.getAttribute("code");
                document.getElementById("aff_code").value = code;
            });
        }

        // Fermer la modale si on clique en dehors de celle-ci
        window.onclick = function(event) {
            let modal = document.getElementById("myModal");
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        //toogle more element
        const morebuttons = document.querySelectorAll(".js-more");

        for (let j = 0; j < morebuttons.length; j++) {
            morebuttons[j].addEventListener("click", function() {
                let code2 = this.getAttribute("code");
                let more =  document.querySelectorAll("." + code2);
                for (let u = 0; u < more.length; u++) {
                    more[u].classList.toggle("hide")
                }

            });
        }
    </script>
<style>


    .hide
    {
        display: none;
    }
    .sub td 
    {
        background-color: #e0962033;;
    }
    .sub.head td
    {
        background-color: #e09620 !important;
    }
    .js-more
    {
        cursor: pointer;
    }
    .js-more:hover 
    {
        color: #e09620;
        transform: scale(1.02);
        transition: .4s;
    }

    .action-btn {
        background-color: #e09620;
        color: white;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
    }

    .action-btn:hover {
        background-color: #0056b3;
    }

    /* Style for the modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .close-btn {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
        margin-top: 10px;
    }

    .close-btn:hover {
        background-color: #c82333;
    }
</style>