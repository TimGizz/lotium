function initCountdown() {
    const countdowns = document.querySelectorAll(".auction-card__countdown");
    
    
    countdowns.forEach((element) => {
        const endDate = new Date(element.dataset.endsAt).getTime();

        function updateCountdown() {
            const now = Date.now();
            
            
            const difference = endDate - now;

            if (difference <= 0) {
                element.textContent = "Аукцион завершён";
                return;
            }

            const days = Math.floor(difference / (1000 * 60 * 60 * 24));
            const hours = Math.floor((difference / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((difference / (1000 * 60)) % 60);
            const seconds = Math.floor((difference / 1000) % 60);

            element.textContent =
                `${days}д ${hours}ч ${minutes}м ${seconds}с`;
        }

        updateCountdown();

        setInterval(updateCountdown, 1000);
    });
}

document.addEventListener("DOMContentLoaded", initCountdown);