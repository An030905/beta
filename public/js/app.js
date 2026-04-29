(function () {
    function closeModals() {
        document.querySelectorAll('.beta-modal').forEach(function (modal) {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        });

        var frame = document.getElementById('trailerFrame');
        if (frame) {
            frame.src = '';
        }
    }

    document.addEventListener('click', function (event) {
        var tab = event.target.closest('[data-filter]');
        if (tab) {
            var filter = tab.getAttribute('data-filter');
            document.querySelectorAll('[data-filter]').forEach(function (item) {
                item.classList.toggle('active', item === tab);
            });
            document.querySelectorAll('[data-movie-card]').forEach(function (card) {
                card.hidden = card.getAttribute('data-category') !== filter;
            });
        }

        var trailerButton = event.target.closest('[data-trailer]');
        if (trailerButton) {
            var modal = document.getElementById('trailerModal');
            document.getElementById('trailerTitle').textContent = trailerButton.getAttribute('data-title');
            document.getElementById('trailerFrame').src = trailerButton.getAttribute('data-trailer') + '?autoplay=1&rel=0';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        }

        var showtimesButton = event.target.closest('[data-showtimes]');
        if (showtimesButton) {
            var showtimesModal = document.getElementById('showtimesModal');
            document.getElementById('showtimesTitle').textContent = showtimesButton.getAttribute('data-title');
            showtimesModal.classList.add('open');
            showtimesModal.setAttribute('aria-hidden', 'false');
        }

        if (event.target.closest('[data-close-modal]') || event.target.classList.contains('beta-modal')) {
            closeModals();
        }

        if (event.target.closest('[data-confirm-ticket]')) {
            closeModals();
            var toast = document.getElementById('ticketToast');
            toast.classList.add('open');
            window.setTimeout(function () {
                toast.classList.remove('open');
            }, 1800);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModals();
        }
    });
})();
