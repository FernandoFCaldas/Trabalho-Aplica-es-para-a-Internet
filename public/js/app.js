document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('.alert').forEach(function (alert) {
    var close = function () {
        alert.classList.add('hide');
        setTimeout(function () { alert.remove(); }, 400);
    };

    alert.querySelector('.alert-close').addEventListener('click', close);
    setTimeout(close, 5000);
});

var pokemonSelect = document.getElementById('pokedex_number');

if (pokemonSelect) {
    pokemonSelect.addEventListener('change', function () {
        if (pokemonSelect.value) {
            document.getElementById('sprite-preview').src =
                'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/' + pokemonSelect.value + '.png';
        }
    });
}