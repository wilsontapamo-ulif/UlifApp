<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="bg_principal">
    <div class="container">

        <?php if(isset($_SESSION["message"])):?>
            <div class="row">
                <div class="mt-3 p-3 text-center bg-info text-white col-sm-12 col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$_SESSION["message"]?>
                </div>
            </div>
        <?php endif;?>
        <?php
            if(isset($_SESSION["message"]))
                unset($_SESSION["message"]);
        ?>

        <div class="row">
            <div class="col-sm-10 offset-sm-1 col-md-8 offset-md-2">
                <div class="row ombre bg-white">
                    <div id="fsign" class="form_connexion col-sm-12">
                        <h5 class="text-center text-secondary">Veuillez patienter, le paiement est en cours !</h5>
                        <div class="form-group">
                            <p>Le paiement sera adressé à notre partenaire <strong>TAKWID GROUP</strong>.</p>
                            <p>Si vous avez suivi la procédure de validation du paiement sur votre Téléphone, veuillez consulter vos mails ou votre espace utilisateur pour vérifier l'état du paiement !</p>
                        </div>

                        <input id="rp" type="hidden" value="<?=$reference?>">
                        <input id="tk" type="hidden" value="<?=$token?>">

                        <div class="form-group">
                            <p>Si vous avez été débité, mais que vous n'avez pas reçu de mail, veuillez nous contacter via ce lien:
                                <a href="<?=base_url().$lg.'/contact/'?>">Nous contacter</a></p>
                        </div>
                        <a href="<?=base_url().$lg.'/myspace/'?>" class="btn btn_form bg-success"><i class="fa fa-check-circle"></i> Retourner à votre espace utilisateur</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .swal2-title {
        font-family: Candara;
        font-weight: bold;
        text-transform: uppercase;
        color: #E09620;
        font-size: medium;
    }

    .swal2-styled.swal2-confirm
    {
        background-color: #E09620;
        border-radius: 50px;
        color: white;
        font-weight: 500;
        width: 100px;
        text-transform: uppercase;
        font-size: medium;
    }

</style>

<script>
//    Fonction qui check l'état du paiement de l'utilisateur

var etat = "PENDING"
var timer = setInterval(myTimer, 10000);


function myTimer() {
    var myHeaders = new Headers();
    myHeaders.append("Authorization", "Token "+document.getElementById("tk").value);
    myHeaders.append("Content-Type", "application/json");

    var requestOptions = {
        method: 'GET',
        headers: myHeaders,
        redirect: 'follow'
    };

    console.log("Appel de la fonction: ");
    fetch("https://campay.net/api/transaction/"+document.getElementById("rp").value, requestOptions)
        .then(response => response.text())
        .then(function(result) {
            console.log("result "+result)
            const obj = JSON.parse(result)
            console.log(obj.status);
            etat = obj.status;

            if(obj.status == "SUCCESSFUL")
            {
                console.log("etat à l'extérieur success"+etat);
                clearInterval(timer);
                // alert("Votre paiement a bien été accepté !");
                Swal.fire('Votre paiement a bien été accepté !')

            }else if(obj.status == "FAILED")
            {
                console.log("etat à l'intérieur echec "+etat);
                clearInterval(timer);
                // alert("Votre paiement n'a pas été accepté. Veuillez vérifier votre solde et réessayer !");
                Swal.fire("Votre paiement n'a pas été accepté. Veuillez vérifier votre solde et réessayer !")
            }else
            {
                console.log("Continuez de patienter, le paiement est en cours "+etat);
                // alert("Paiement en cours");
            }

        }).catch(error => console.log('error', error));
}

</script>