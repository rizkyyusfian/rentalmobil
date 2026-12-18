document.querySelectorAll('[data-setbg]').forEach((card) => {
    card.style.backgroundImage = 'url(' + JSON.stringify(card.dataset.setbg) + ')';
});
