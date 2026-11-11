import 'bootstrap/dist/css/bootstrap.min.css';
import 'tom-select/dist/css/tom-select.bootstrap5.min.css';
import './styles/app.css';
import 'bootstrap';
import TomSelect from 'tom-select';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('select[data-autocomplete-url]').forEach((el) => {
        new TomSelect(el, {
            valueField: 'value',
            labelField: 'text',
            searchField: 'text',
            loadThrottle: 250,
            load(query, callback) {
                fetch(el.dataset.autocompleteUrl + '?q=' + encodeURIComponent(query))
                    .then((r) => r.json()).then(callback).catch(() => callback());
            },
            render: { no_results: () => '<div class="no-results">Nikdo nenalezen</div>' },
        });
    });

    const typeInputs = document.querySelectorAll('input[name="tournament_form[type]"]');
    const teamOnly = document.querySelectorAll('[data-team-only]');
    const toggleTeam = () => {
        const checked = document.querySelector('input[name="tournament_form[type]"]:checked');
        const isTeam = checked ? checked.value === 'team' : true;
        teamOnly.forEach((input) => input.closest('.mb-3, .col').classList.toggle('d-none', !isTeam));
    };
    if (typeInputs.length && teamOnly.length) {
        typeInputs.forEach((i) => i.addEventListener('change', toggleTeam));
        toggleTeam();
    }

    document.querySelectorAll('input[name="mode"]').forEach((radio) => radio.addEventListener('change', () => {
        document.getElementById('manual-seeds')?.classList.toggle('d-none', radio.value !== 'manual' || !radio.checked);
    }));

    document.querySelectorAll('form[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    }));
});
