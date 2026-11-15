const input = document.getElementById('password');
const val = input.value;
const verify = (id, condition) => {
        const el = document.getElementById(id);
        el.className = condition ? 'valid' : 'invalid';
    };

    verify('length', val.length >= 7);
    verify('uppercase', /[A-Z]/.test(val));
    verify('number', /\d/.test(val));
    verify('special', /[\W_]/.test(val));

//la partie en haut sert à verifier les conditions de mot de passe au rechargement de la page, même s'il manque des informations par exemple.

input.addEventListener('input', () => {
    const val = input.value;
    const verify = (id, condition) => {
        const el = document.getElementById(id);
        el.className = condition ? 'valid' : 'invalid';
    };

    verify('length', val.length >= 7);
    verify('uppercase', /[A-Z]/.test(val));
    verify('number', /\d/.test(val));
    verify('special', /[\W_]/.test(val));
});