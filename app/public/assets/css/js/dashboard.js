document.addEventListener('DOMContentLoaded', () => {

    // ==========================
    // AUTO HIDE ALERT
    // ==========================
    const alerts = document.querySelectorAll('.alert');

    if (alerts.length > 0) {
        alerts.forEach(alert => {

            setTimeout(() => {

                alert.style.opacity = '0';
                alert.style.transition = 'all 0.5s ease';

                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);

            }, 3000);

        });
    }

    // ==========================
    // CONFIRM DELETE
    // ==========================
    const deleteButtons = document.querySelectorAll('.btn-delete');

    if (deleteButtons.length > 0) {

        deleteButtons.forEach(button => {

            button.addEventListener('click', function (e) {

                const result = confirm(
                    'Apakah Anda yakin ingin menghapus data ini?'
                );

                if (!result) {
                    e.preventDefault();
                }

            });

        });

    }

    // ==========================
    // COUNTER ANIMATION
    // ==========================
    const counters = document.querySelectorAll('.counter');

    if (counters.length > 0) {

        counters.forEach(counter => {

            const target = Number(
                counter.getAttribute('data-target')
            );

            let current = 0;

            const updateCounter = () => {

                const increment = Math.ceil(target / 50);

                current += increment;

                if (current > target) {
                    current = target;
                }

                counter.textContent = current;

                if (current < target) {
                    requestAnimationFrame(updateCounter);
                }

            };

            updateCounter();

        });

    }

    // ==========================
    // LIVE CLOCK
    // ==========================
    const liveClock = document.getElementById('liveClock');

    if (liveClock) {

        const updateClock = () => {

            const now = new Date();

            const hours = String(
                now.getHours()
            ).padStart(2, '0');

            const minutes = String(
                now.getMinutes()
            ).padStart(2, '0');

            const seconds = String(
                now.getSeconds()
            ).padStart(2, '0');

            liveClock.textContent =
                `${hours}:${minutes}:${seconds}`;
        };

        updateClock();
        setInterval(updateClock, 1000);

    }

    // ==========================
    // SIDEBAR TOGGLE
    // ==========================
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');

    if (sidebar && toggleBtn) {

        toggleBtn.addEventListener('click', () => {

            sidebar.classList.toggle('collapsed');

        });

    }

    // ==========================
    // ACTIVE MENU
    // ==========================
    const currentPage = window.location.pathname;

    const menuLinks = document.querySelectorAll('.sidebar a');

    if (menuLinks.length > 0) {

        menuLinks.forEach(link => {

            const href = link.getAttribute('href');

            if (
                href &&
                currentPage.includes(href)
            ) {
                link.classList.add('active');
            }

        });

    }

});