
$(document).ready(function () {

    // Form validation
    $("#applicationForm").on("submit", function (event) {

        let valid = true;

        // Clear previous error highlights
        $("input, select, textarea").css(
            "border-color", "#ccd4df"
        );

        // Validate required fields
        $("#applicationForm")
            .find("[required]")
            .each(function () {

                if ($(this).attr("type") === "checkbox") {
                    if (!$(this).is(":checked")) {
                        valid = false;
                    }
                } else if (!$(this).val()) {
                    $(this).css("border-color", "red");
                    valid = false;
                }
            });

        // Validate email
        let email = $("input[name='email']").val();

        let emailPattern =
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email && !emailPattern.test(email)) {
            $("input[name='email']").css(
                "border-color", "red"
            );
            valid = false;
            alert("Please enter a valid email address.");
        }

        if (!valid) {
            event.preventDefault();

            if (!$("#declaration").is(":checked")) {
                alert("Please accept the declaration.");
            } else if (!emailPattern.test(email)) {
                // Email warning already displayed.
            } else {
                alert("Please fill in all required fields.");
            }

            return false;
        }

        // Confirmation before submission
        return confirm(
            "Are you sure you want to submit your application?"
        );
    });

    // Reset form styling
    $("button[type='reset']").on("click", function () {
        setTimeout(function () {
            $("input, select, textarea").css(
                "border-color", "#ccd4df"
            );
        }, 10);
    });

});
