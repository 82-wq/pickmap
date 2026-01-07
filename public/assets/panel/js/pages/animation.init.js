(() => {
    function n(n) {
        $("#animationSandbox").removeClass().addClass(n + " animated").one("webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend", (function () {
            $(this).removeClass()
        }))
    }

    $(document).ready((function () {
        $(".js--triggerAnimation").click((function (i) {
            i.preventDefault(), n($(".js--animations").val())
        })), $(".js--animations").change((function () {
            n($(this).val())
        }))
    }))
})();