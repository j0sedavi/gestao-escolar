document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('submit', function (event) {
            var message = element.getAttribute('data-confirm') || 'Confirma esta operacao?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
