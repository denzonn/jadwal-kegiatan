window.showModal = function (modalSelector) {
    const $modal = $(modalSelector);
    if (!$modal.length) return;

    const $content = $modal.children().first();
    if (!$content.length) return;

    $modal.removeClass("hidden");
    document.body.classList.add("modal-open");

    // Trigger reflow
    void $modal[0].offsetWidth;

    // Fade in overlay
    $modal.removeClass("opacity-0").addClass("opacity-100");

    // Animate content
    $content
        .removeClass("scale-95 translate-y-4")
        .addClass("scale-100 translate-y-0");

    setTimeout(() => {
        adjustModalPosition(modalSelector);
    }, 50);
};

window.closeModal = function (modalSelector) {
    const $modal = $(modalSelector);
    const $content = $modal.children().first();
    if (!$modal.length) return;

    document.body.classList.remove("modal-open");

    // Fade out
    $modal.removeClass("opacity-100").addClass("opacity-0");

    // Animate content out
    $content
        .removeClass("scale-100 translate-y-0")
        .addClass("scale-95 translate-y-4");

    setTimeout(() => {
        $modal.addClass("hidden");
    }, 200);
};

window.adjustModalPosition = function (modalSelector) {
    const $modal = $(modalSelector + ":visible");
    const $content = $modal.children().first();

    if (!$modal.length) return;

    const windowHeight = $(window).height();
    const modalHeight = $content.outerHeight(true);

    if (modalHeight > windowHeight) {
        $modal.css({
            "align-items": "flex-start",
            "overflow-y": "auto",
            padding: "2rem 0",
        });
        $content.css({
            "margin-top": "0",
            "margin-bottom": "2rem",
        });
    } else {
        $modal.css({
            "align-items": "center",
            "overflow-y": "hidden",
            padding: "0",
        });
        $content.css({
            "margin-top": "0",
            "margin-bottom": "0",
        });
    }
};

// Auto adjust on resize
$(window).on("resize", function () {
    $(".flex[id^='modal']").each(function () {
        if ($(this).is(":visible")) {
            adjustModalPosition("#" + $(this).attr("id"));
        }
    });
});

$(document).on("click", ".modal-backdrop", function (e) {
    if ($(e.target).is(".modal-backdrop")) {
        closeModal("#" + $(this).attr("id"));
    }
});
