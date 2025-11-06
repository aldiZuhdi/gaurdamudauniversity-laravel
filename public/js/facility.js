// Handle popup

document.querySelectorAll('.cf').forEach(container => {
    const popup = container.querySelector('.popup');

    container.addEventListener('mousemove', (e) => {
        popup.style.display = 'block';

        let containerRect = container.getBoundingClientRect(); // Posisi gambar dalam viewport
        let posX = e.clientX - containerRect.left; // Posisi X relatif ke gambar
        let posY = e.clientY - containerRect.top; // Posisi Y relatif ke gambar

        // // Pastikan popup tetap dalam batas gambar
        // if (posX + popup.offsetWidth > containerRect.width) {
        //     posX = containerRect.width - popup.offsetWidth;
        // }
        if (posX < 5) {
            posX = 5;
        }

        popup.style.left = `${posX}px`;
        popup.style.top = `${posY}px`; // Naikin sedikit biar nggak nutupin mouse
    });

    container.addEventListener('mouseleave', () => {
        popup.style.display = 'none';
    });
});

