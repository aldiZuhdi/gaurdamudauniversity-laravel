// Handle responsive
document.addEventListener("DOMContentLoaded", () => {
    function checkScreenWidth() {
        document.querySelectorAll(".dda").forEach(dda => {
            if (window.innerWidth < 1024) {
                dda.classList.remove("shadow-md")
            }
        })
        document.querySelectorAll(".grid-program").forEach(program => {
            if (window.innerWidth < 1024) {
                program.classList.add("bg-grey")
            } else {
                program.classList.remove("bg-grey")
            }
        })
    }

    // Jalankan saat pertama kali halaman dimuat
    checkScreenWidth();

    // Jalankan saat ukuran layar berubah
    window.addEventListener("resize", checkScreenWidth);
});