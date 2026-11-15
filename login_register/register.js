const input = document.getElementById('password');

input.addEventListener('input', () => {
    const val = input.value;
    const verifier = (id, condition) => {
        const el = document.getElementById(id);
        el.className = condition ? 'valide' : 'invalide';
    };

    verifier('length', val.length >= 7);
    verifier('uppercase', /[A-Z]/.test(val));
    verifier('number', /\d/.test(val));
    verifier('special', /[\W_]/.test(val));
});