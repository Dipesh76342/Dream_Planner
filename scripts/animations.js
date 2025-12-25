document.addEventListener("scroll", function () {
    let header = document.querySelector("header");
    if (window.scrollY > 50) {
        header.style.backgroundColor = "#FFDAB9";
    } else {
        header.style.backgroundColor = "transparent";
    }
});
