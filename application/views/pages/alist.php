<div class="offset-md-2 col-sm-12 col-md-10">

    <div class="content_userspace w-100 h-100">



        <?php if($flash_message !=""):?>

        <div class="row">

            <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2"
                style="font-size: medium;">

                <?=$flash_message?>

            </div>

        </div>

        <?php endif;?>

        <?php if(isset($_SESSION["resultat"]) && (!$_SESSION["resultat"])):?>

        <div class="row">

            <div class="mt-3 p-1 text-center bg-info text-white col-sm-12 rounded shadow-sm col-md-8 offset-md-2"
                style="font-size: medium;">

                <p>

                    <span class="text-center">

                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>

                    </span>

                    Aucun résultat trouvé en Base de données !

                </p>

            </div>

        </div>

        <?php unset($_SESSION["resultat"]); endif;?>



        <?php if(isset($_SESSION["resultat"]) && ($_SESSION["resultat"])):?>

        <div class="row mt-4">

            <h5 class="titre_form"><?=count($_SESSION["resultat"])?> résultat(s) obtenu(s)</h5>

            <!-- Tableau d'affichage des rubriques avec Actions-->

            <div class="col-sm-12 card rounded table-responsive mb-2">

                <table class="table-striped table table-hover">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Nom</th>

                            <th>Contact</th>

                            <th>Email</th>

                            <th>Etat</th>

                            <th>Opérations</th>

                        </tr>

                    </thead>



                    <tbody>

                        <?php $i = 1; foreach ($_SESSION["resultat"] as $rubrique):?>

                        <tr>

                            <td><?=$i++?></td>

                            <td><?=$rubrique->nom?></td>

                            <td><?=$rubrique->telephone?></td>

                            <td><?=$rubrique->email?></td>

                            <td><?=$rubrique->etat ?></td>



                            <td>

                                <a class="ico_edit" href="<?=base_url().'a/list_update/'.$rubrique->id_user?>"><i
                                        class="fa fa-edit"></i></a>

                                <!-- Button trigger modal -->

                                <a href="#" class="ico_edit" data-toggle="modal" data-target="<?= '#previews'.$i ?>">

                                    <i class="fa fa-window-close"></i>

                                </a>

                                <!-- Modal -->

                                <div class="modal fade" id="<?= 'previews'.$i ?>" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h5 class="modal-title" id="exampleModalLabel">Confirmer la
                                                    désactivation</h5>

                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                Êtes-vous certain de vouloir supprimer cet utilisateur ?

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Annuler</button>

                                                <?=anchor('del_user/'.$rubrique->id_user, 'Oui', ['class'=> "btn btn-primary"]);?>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

            </div>

        </div>

        <?php unset($_SESSION["resultat"]); endif;?>



        <div class="row d-none">

            <h5 class="col-sm-12 titre_form"><i class="fa fa-user"></i> Tous les utilisateurs de ULiF</h5>

            <p class="col-sm-12 text-right">

                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal"
                    data-target="#modal_add_categorie"><i class="fa fa-search"></i> Rechercher un utilisateur</button>

                <!--                <hr class="w-100"/>-->

            </p>

        </div>

        <div class="row">

            <h4 class="card-header">

                <a href="#" onclick="ExportToExcel('xlsx')"
                    class="text-right lien_form card-link btn bg-success text-white" data-toggle="modal"
                    data-target="#modal_import_user"><?= t('Export to Excel');?></a>

            </h4>

            <input type="text" id="myInput" onkeyup="search_user()" placeholder="Search for names, contact or email..">

        </div>



        <div class="row">

            <!-- Modal -->

            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered" role="document">

                    <div class="modal-content">

                        <form enctype="multipart/form-data" id="ftesti" action="<?='search'?>" method="post">

                            <div class="modal-header">

                                <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-search"></i>
                                    Rechercher un utilisateur</h5>

                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                    <span aria-hidden="true">&times;</span>

                                </button>

                            </div>

                            <div class="modal-body">

                                <div class="form-group">

                                    <label for="libelle">Nom ou e-mail :</label>

                                    <input name="cle" type="text" class="form-control" id="libelle"
                                        aria-describedby="libelle" placeholder="Entrez le nom ou l'e-mail" required>

                                </div>

                                <input type="hidden" name="web" value="1">

                            </div>

                            <div class="modal-footer">

                                <button type="button" class="btn btn_add_dark" data-dismiss="modal">Annuler</button>

                                <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i>
                                    Rechercher</button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>



        <div class="row">

            <!-- Tableau d'affichage des rubriques avec Actions-->

            <div class="col-sm-12 card rounded table-responsive">

                <table class="table-striped table table-hover" id="tbl_exporttable_to_xls">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Nom</th>

                            <th>Prenom</th>

                            <th>Contact</th>

                            <th>Email</th>

                            <th>Etat</th>

                            <th>Opérations</th>

                        </tr>

                    </thead>



                    <tbody>

                        <?php $i = 1; foreach ($users as $rubrique):?>

                        <tr>

                            <td><?=$i++?></td>

                            <td><?=$rubrique->nom?></td>

                            <td><?=$rubrique->prenom?></td>

                            <td><?=$rubrique->telephone?></td>

                            <td><?=$rubrique->email?></td>

                            <td><?=$rubrique->etat ?></td>



                            <td>

                                <a class="ico_edit" href="<?=base_url().'a/list_update/'.$rubrique->id_user?>"><i
                                        class="fa fa-edit"></i></a>

                                <!-- Button trigger modal -->

                                <a href="#" class="ico_edit" data-toggle="modal" data-target="<?= '#preview'.$i ?>">

                                    <i class="fa fa-window-close"></i>

                                </a>

                                <!-- Modal -->

                                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h5 class="modal-title" id="exampleModalLabel">Confirmer la
                                                    désactivation</h5>

                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                Êtes-vous certain de vouloir supprimer cet utilisateur ?

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Annuler</button>

                                                <?=anchor('del_user/'.$rubrique->id_user, 'Oui', ['class'=> "btn btn-primary"]);?>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="row d-none">

            <div align="center" class="col-sm-12">

                <?php if (isset($nbre_page)) : ?>

                <ul class="pagination mt-4 justify-content-center">

                    <?php for($i=0; $i<$nbre_page; $i++):?>

                    <li class="page-item <?=($i == $pos)?'active':''?>"><a class="page-link"
                            href="<?=base_url().'a/alist/'.$i?>"><?=$i+1?></a></li>

                    <?php endfor;?>

                </ul>

                <?php endif;?>



                <style>
                .pagination a {
                    background-color: #333333;
                    padding: 10px;
                    margin-left: 5px;
                    color: white;
                    text-decoration: none;
                    border-radius: 2px;
                }

                .pagination strong {
                    background-color: #2196F3;
                    padding: 10px;
                    margin-left: 5px;
                    color: white;
                    text-decoration: none;
                    border-radius: 2px;
                }
                </style>

            </div>

        </div>

    </div>

</div>



<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>



<script>
function ExportToExcel(type, fn, dl) {

    var elt = document.getElementById('tbl_exporttable_to_xls');

    var wb = XLSX.utils.table_to_book(elt, {
        sheet: "sheet1"
    });

    return dl ?

        XLSX.write(wb, {
            bookType: type,
            bookSST: true,
            type: 'base64'
        }) :

        XLSX.writeFile(wb, fn || ('Ulif_Contact.' + (type || 'xlsx')));

}
</script>



<style>
#myInput {

    background-image: url('https://www.w3schools.com/css/searchicon.png');
    /* Add a search icon to input */

    background-position: 10px 12px;
    /* Position the search icon */

    background-repeat: no-repeat;
    /* Do not repeat the icon image */

    width: 100%;
    /* Full-width */

    font-size: 16px;
    /* Increase font-size */

    padding: 12px 20px 12px 40px;
    /* Add some padding */

    border: 1px solid #ddd;
    /* Add a grey border */

    margin-bottom: 12px;
    /* Add some space below the input */

}



#myTable {

    border-collapse: collapse;
    /* Collapse borders */

    width: 100%;
    /* Full-width */

    border: 1px solid #ddd;
    /* Add a grey border */

    font-size: 18px;
    /* Increase font-size */

}



#myTable th,
#myTable td {

    text-align: left;
    /* Left-align text */

    padding: 12px;
    /* Add padding */

}



#myTable tr {

    /* Add a bottom border to all table rows */

    border-bottom: 1px solid #ddd;

}



#tbl_exporttable_to_xls tr.header,
#tbl_exporttable_to_xls tr:hover {

    /* Add a grey background color to the table header and on hover */

    background-color: #1b69c0;

    color: white;

}
</style>



<script>
function search_user() {

    // Declare variables

    var input, filter, table, tr, td, td_2, td_3, td_4, i, txtValue;

    input = document.getElementById("myInput");

    filter = input.value.toUpperCase();

    table = document.getElementById("tbl_exporttable_to_xls");

    tr = table.getElementsByTagName("tr");



    // Loop through all table rows, and hide those who don't match the search query

    for (i = 0; i < tr.length; i++) {

        td = tr[i].getElementsByTagName("td")[1];

        td_2 = tr[i].getElementsByTagName("td")[2];

        td_3 = tr[i].getElementsByTagName("td")[3];

        td_4 = tr[i].getElementsByTagName("td")[4];



        if (td) {

            txtValue = td.textContent || td.innerText;

            var txtValue_2 = td_2.textContent || td_2.innerText;

            var txtValue_3 = td_3.textContent || td_3.innerText;

            var txtValue_4 = td_4.textContent || td_4.innerText;



            if ((txtValue.toUpperCase().indexOf(filter) > -1) || (txtValue_2.toUpperCase().indexOf(filter) > -1) || (
                    txtValue_3.toUpperCase().indexOf(filter) > -1) || (txtValue_4.toUpperCase().indexOf(filter) > -1)) {

                tr[i].style.display = "";

            } else

            {

                tr[i].style.display = "none";

            }

        }

    }

}
</script>