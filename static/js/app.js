const form = document.getElementById('signup-form');
if (form) {

    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const errorMsg = document.getElementById('error-msg');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const pwd = password.value;
        const confirmPwd = confirmPassword.value;

        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

        if (!regex.test(pwd)) {
            errorMsg.textContent = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
            return;
        }

        if (pwd !== confirmPwd) {
            errorMsg.textContent = "Les mots de passe ne correspondent pas.";
            return;
        }

        errorMsg.textContent = "";
        form.submit();
    });

}
