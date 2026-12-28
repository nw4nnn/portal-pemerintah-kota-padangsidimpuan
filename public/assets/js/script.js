console.log("Portal Pemerintah Kota Padangsidimpuan");

/* =====================================================
    NAVBAR SCROLL
===================================================== */

window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");

    if (!navbar) return;

    if (window.scrollY > 40) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

/* =====================================================
    GALLERY LIGHTBOX
===================================================== */

document.addEventListener("DOMContentLoaded", function () {
    const lightbox = document.getElementById("galleryLightbox");
    const image = document.getElementById("lightboxImage");
    const title = document.getElementById("lightboxTitle");
    const date = document.getElementById("lightboxDate");
    const counter = document.getElementById("lightboxCounter");

    const closeButton = document.getElementById("lightboxClose");
    const prevButton = document.getElementById("lightboxPrev");
    const nextButton = document.getElementById("lightboxNext");

    const triggers = Array.from(document.querySelectorAll(".lightbox-trigger"));

    // Hentikan jika halaman tidak memiliki Lightbox atau foto.
    if (
        !lightbox ||
        !image ||
        !closeButton ||
        !prevButton ||
        !nextButton ||
        triggers.length === 0
    ) {
        return;
    }

    let currentIndex = 0;
    let previousOverflow = "";

    // Menampilkan foto.
    function showImage(index) {
        currentIndex = (index + triggers.length) % triggers.length;

        const item = triggers[currentIndex];
        const thumbnail = item.querySelector("img");

        image.src = item.href;
        image.alt = thumbnail ? thumbnail.alt : "";

        if (title) {
            title.textContent = item.dataset.title || "";
        }

        if (date) {
            date.textContent = item.dataset.date || "";
        }

        if (counter) {
            counter.textContent = currentIndex + 1 + " / " + triggers.length;
        }

        prevButton.hidden = triggers.length <= 1;
        nextButton.hidden = triggers.length <= 1;
    }

    // Membuka Lightbox.
    function openLightbox(index) {
        previousOverflow = document.body.style.overflow;

        showImage(index);

        lightbox.classList.add("active");
        lightbox.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";

        closeButton.focus();
    }

    // Menutup Lightbox.
    function closeLightbox() {
        lightbox.classList.remove("active");
        lightbox.setAttribute("aria-hidden", "true");

        document.body.style.overflow = previousOverflow;

        image.src = "";
    }

    // Klik foto untuk membuka Lightbox.
    triggers.forEach(function (trigger, index) {
        trigger.addEventListener("click", function (event) {
            event.preventDefault();
            openLightbox(index);
        });
    });

    // Tombol navigasi.
    closeButton.addEventListener("click", closeLightbox);

    prevButton.addEventListener("click", function () {
        showImage(currentIndex - 1);
    });

    nextButton.addEventListener("click", function () {
        showImage(currentIndex + 1);
    });

    // Klik area gelap untuk menutup.
    lightbox.addEventListener("click", function (event) {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    // Navigasi menggunakan keyboard.
    document.addEventListener("keydown", function (event) {
        if (!lightbox.classList.contains("active")) return;

        if (event.key === "Escape") {
            closeLightbox();
        }

        if (event.key === "ArrowRight") {
            showImage(currentIndex + 1);
        }

        if (event.key === "ArrowLeft") {
            showImage(currentIndex - 1);
        }
    });
});
