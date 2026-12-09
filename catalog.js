const countEl = document.getElementById('visible-count');
const toggleBtn = document.getElementById('toggle-descriptions');
const cards = document.querySelectorAll('.grid .card');
const summaries = document.querySelectorAll('.card-summary');

if (countEl) {
    countEl.textContent = 'На странице: ' + cards.length;
}

if (toggleBtn && summaries.length > 0) {
    let hidden = false;
    toggleBtn.addEventListener('click', () => {
        hidden = !hidden;
        summaries.forEach((summary) => {
            summary.hidden = hidden;
        });
        toggleBtn.textContent = hidden ? 'Показать описания' : 'Скрыть описания';
        toggleBtn.setAttribute('aria-expanded', String(!hidden));
    });
}
