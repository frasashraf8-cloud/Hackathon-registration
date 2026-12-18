
document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    if (!form) return;

    const inputs = form.querySelectorAll("input[required], select[required]");

    // Validate fields when the user leaves them
    inputs.forEach(function (input) {

        input.addEventListener("blur", function () {
            validateField(input);
        });

        input.addEventListener("input", function () {
            if (input.classList.contains("is-invalid")) {
                validateField(input);
            }
        });

        input.addEventListener("change", function () {
            if (input.classList.contains("is-invalid")) {
                validateField(input);
            }
        });

    });

    // Validate the entire form before submission
    form.addEventListener("submit", function (event) {

        let formIsValid = true;

        inputs.forEach(function (input) {
            if (!validateField(input)) {
                formIsValid = false;
            }
        });

        if (!formIsValid) {
            event.preventDefault();
        }

    });

    // Individual field validation
    function validateField(input) {

        let isValid = input.checkValidity();

        input.classList.remove("is-valid", "is-invalid");

        if (isValid) {
            input.classList.add("is-valid");
        } else {
            input.classList.add("is-invalid");
        }

        return isValid;
    }

});
