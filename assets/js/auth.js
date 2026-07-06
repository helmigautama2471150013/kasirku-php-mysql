document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
        var input = document.getElementById(button.getAttribute('data-toggle-password'));
        if (!input) return;

        var showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';

        var eyeOpen = button.querySelector('.eye-open');
        var eyeClosed = button.querySelector('.eye-closed');

        if (eyeOpen) eyeOpen.hidden = showPassword;
        if (eyeClosed) eyeClosed.hidden = !showPassword;

        button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        button.setAttribute(
            'aria-label',
            showPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
});
