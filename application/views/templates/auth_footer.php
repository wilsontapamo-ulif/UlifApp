<!-- Scripts required only by the standalone authentication screens. -->
<script src="<?= import_url('js/jquery-3.3.1.slim.min.js'); ?>"></script>
<script src="<?= import_url('js/popper.min.js'); ?>"></script>
<script src="<?= import_url('js/bootstrap.min.js'); ?>"></script>
<script>
(function () {
    var toasts = document.querySelectorAll('[data-auth-toast]');

    Array.prototype.forEach.call(toasts, function (toast) {
        var duration = parseInt(toast.getAttribute('data-duration'), 10) || 4000;
        var closeButton = toast.querySelector('[data-auth-toast-close]');
        var dismissed = false;
        toast.style.setProperty('--ulif-auth-toast-duration', duration + 'ms');

        function dismissToast() {
            if (dismissed) return;
            dismissed = true;
            toast.classList.remove('is-visible');
            toast.classList.add('is-leaving');
            window.setTimeout(function () {
                var region = toast.closest('.ulif-auth-toast-region');
                if (region && region.parentNode) region.parentNode.removeChild(region);
            }, 480);
        }

        if (closeButton) closeButton.addEventListener('click', dismissToast);

        window.requestAnimationFrame(function () {
            window.requestAnimationFrame(function () {
                toast.classList.add('is-visible');
                window.setTimeout(dismissToast, duration);
            });
        });
    });
})();
</script>
</body>
</html>
