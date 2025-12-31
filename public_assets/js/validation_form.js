document.addEventListener('DOMContentLoaded', () => {

    const formRegister = document.querySelector('.form-register');
    const formLogin = document.querySelector('.form-login');

    const validationRules = {
        fullname: {
            regex: /^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]{3,}$/,
            message: 'Le nom complet doit contenir au moins 3 lettres'
        },
        username: {
            regex: /^[A-Za-zÀ-ÖØ-öø-ÿ0-9_-]{3,}$/,
            message: 'Le nom d’utilisateur doit contenir au moins 3 caractères'
        },
        password: {
            regex: /^(?=.*[A-Z])(?=.*\d).{6,}$/,
            message: 'Mot de passe : 6 caractères min, 1 majuscule et 1 chiffre'
        },
        'confirm-password': {
            regex: /^(?=.*[A-Z])(?=.*\d).{6,}$/,
            message: 'La confirmation du mot de passe est invalide'
        }
    };

    function showError(input, message) {
        const box = input.closest('.input-box');
        const span = box.querySelector('label span');
        input.style.border = '2px solid red';
        span.textContent = message;
        span.style.color = 'red';
    }

    function clearError(input) {
        const box = input.closest('.input-box');
        const span = box.querySelector('label span');
        input.style.border = '';
        span.textContent = '';
    }

    function validateInput(input, form) {
        const value = input.value.trim();
        const rule = validationRules[input.name];
        if (!rule) return true;
        if (!rule.regex.test(value)) {
            showError(input, rule.message);
            return false;
        }
        if (input.name === 'confirm-password') {
            const password = form.querySelector('#password').value.trim();
            if (value !== password) {
                showError(input, 'Les mots de passe ne correspondent pas');
                return false;
            }
        }
        clearError(input);
        return true;
    }

    function handleForm(form) {
        const inputs = form.querySelectorAll('input');

        form.addEventListener('submit', e => {
            e.preventDefault();
            let isValid = true;
            inputs.forEach(input => {
                if (!validateInput(input, form)) {
                    isValid = false;
                }
            });
            if (isValid) form.submit();
        });

        inputs.forEach(input => {
            input.addEventListener('input', () => {
                validateInput(input, form);
            });
        });
    }

    if (formRegister) handleForm(formRegister);
    if (formLogin) handleForm(formLogin);

});
