<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main class="bg_principal py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-8 col-lg-6">
                <section class="ombre bg-white rounded p-4 p-md-5 text-center" aria-live="polite">
                    <div class="spinner-border text-warning mb-3" role="status">
                        <span class="sr-only">Paiement en cours</span>
                    </div>
                    <h1 class="h4 text-secondary">Validation du paiement mobile</h1>
                    <p class="mt-3">Confirmez la demande reçue sur votre téléphone. Cette page activera automatiquement votre achat dès la confirmation CamPay.</p>
                    <p class="small text-muted">Le paiement est traité par notre partenaire <strong>TAKWID GROUP</strong>.</p>

                    <input id="campay-reference" type="hidden" value="<?=htmlspecialchars($reference, ENT_QUOTES, 'UTF-8')?>">

                    <p class="mt-4 mb-3">Débité sans confirmation ? <a href="<?=base_url().$lg.'/contact/'?>">Contactez-nous</a>.</p>
                    <a href="<?=base_url().$lg.'/myspace/'?>" class="btn btn_form bg-success text-white">
                        <i class="fa fa-arrow-left"></i> Retour à mon espace
                    </a>
                </section>
            </div>
        </div>
    </div>
</main>

<script>
(function () {
    var reference = document.getElementById('campay-reference').value;
    var statusUrl = <?=json_encode(site_url($lg . '/campay/status'))?>
        + '?reference=' + encodeURIComponent(reference);
    var timer = null;

    function checkPayment() {
        fetch(statusUrl, {credentials: 'same-origin', headers: {'Accept': 'application/json'}})
            .then(function (response) {
                if (!response.ok) throw new Error('CamPay status unavailable');
                return response.json();
            })
            .then(function (result) {
                if (result.status === 'SUCCESSFUL' && result.finalized) {
                    clearInterval(timer);
                    document.querySelector('.spinner-border').style.display = 'none';
                    Swal.fire({
                        icon: 'success',
                        title: 'Paiement accepté !',
                        text: 'Redirection vers votre espace...',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        allowOutsideClick: false
                    }).then(function () {
                        window.location.href = result.redirect_url;
                    });
                } else if (result.status === 'FAILED') {
                    clearInterval(timer);
                    document.querySelector('.spinner-border').style.display = 'none';
                    Swal.fire({icon: 'error', title: 'Paiement refusé', text: "Votre paiement n'a pas été accepté. Vérifiez votre solde puis réessayez."});
                }
            })
            .catch(function (error) { console.error(error); });
    }

    timer = setInterval(checkPayment, 5000);
    checkPayment();
}());
</script>
