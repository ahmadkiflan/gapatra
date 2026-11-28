// Animasi muncul saat elemen masuk layar
const items = document.querySelectorAll("[data-reveal]");

if ("IntersectionObserver" in window) {
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add("is-in");
                    io.unobserve(e.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: "0px 0px -5% 0px" },
    );
    items.forEach((el) => io.observe(el));
} else {
    items.forEach((el) => el.classList.add("is-in"));
}
