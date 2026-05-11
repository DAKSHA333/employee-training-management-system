document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!form.classList.contains('needs-validation')) {
        return;
    }

    if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }

    form.classList.add('was-validated');
});
