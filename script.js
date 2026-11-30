$(function () {
    const $motivation = $("#motivation");
    const $count = $("#character-count");
    const $form = $("#application-form");

    function updateCharacterCount() {
        $count.text($motivation.val().length);
    }

    updateCharacterCount();
    $motivation.on("input", updateCharacterCount);

    $form.on("submit", function (event) {
        if (!this.checkValidity()) {
            return;
        }

        const $button = $(this).find(".submit-button");
        $button.prop("disabled", true).attr("aria-busy", "true");
        $button.find("span:first").text("Submitting…");
    });
});
