(function () {
    "use strict";

    var menuButton = document.querySelector(".menu-toggle");
    var menu = document.querySelector(".main-nav");

    if (menuButton && menu) {
        menuButton.addEventListener("click", function () {
            var open = menu.classList.toggle("open");
            menuButton.setAttribute("aria-expanded", open ? "true" : "false");
        });
    }

    document.querySelectorAll("[data-copy]").forEach(function (button) {
        button.addEventListener("click", function () {
            var block = button.closest(".code-block");
            var code = block ? block.querySelector("pre") : null;
            if (!code) {
                return;
            }
            navigator.clipboard.writeText(code.innerText).then(function () {
                button.textContent = "Copied";
                window.setTimeout(function () {
                    button.textContent = "Copy";
                }, 1600);
            }).catch(function () {
                button.textContent = "Copy";
            });
        });
    });

    var links = document.querySelectorAll(".docs-sidebar a");
    if ("IntersectionObserver" in window && links.length) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }
                links.forEach(function (link) {
                    link.classList.toggle("active", link.getAttribute("href") === "#" + entry.target.id);
                });
            });
        }, { rootMargin: "-20% 0px -70% 0px" });

        document.querySelectorAll(".doc-section[id]").forEach(function (section) {
            observer.observe(section);
        });
    }
})();
