
    document.addEventListener("DOMContentLoaded", function () {
        const projectList = document.getElementById("project-list");
        if (!projectList) return;

        projectList.addEventListener("change", function (e) {
            const checkbox = e.target;
            if (!checkbox.classList.contains("project-remove-checkbox")) return;

            const row = checkbox.closest(".project-row");
            const content = row.querySelector(".project-content");
            const placeholder = row.querySelector(".placeholder");

            if (checkbox.checked) {
                content.classList.add("opacity-0");
                setTimeout(() => {
                    content.classList.add("invisible");
                    placeholder.classList.remove("hidden");
                    placeholder.classList.add("flex");
                }, 300);
            } else {
                placeholder.classList.add("hidden");
                placeholder.classList.remove("flex");
                content.classList.remove("invisible");
                requestAnimationFrame(() => {
                    content.classList.remove("opacity-0");
                });
            }
        });
    });

    // card fading for employee end 