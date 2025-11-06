import "./bootstrap";
import "bootstrap/dist/js/bootstrap.min.js";
import AOS from 'aos';
import 'aos/dist/aos.css';
import counterUp from "counterup2";

// Handle counterup
document.addEventListener("DOMContentLoaded", () => {
    AOS.init();
    const counterSection = document.querySelector(".counter-section");
    const counters = document.querySelectorAll(".counter");

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    counters.forEach((counter) => {
                        counterUp(counter, {
                            duration: 2000,
                            delay: 10,
                        });
                    });
                    observer.unobserve(counterSection); // Unobserve biar nggak ke-trigger berulang
                }
            });
        },
        { threshold: 0.4 }
    ); // 40% masuk viewport baru animasi jalan

    if (counterSection) {
        observer.observe(counterSection);
    }
});
