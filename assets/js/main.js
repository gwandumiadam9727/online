// Real-time form validation
document.addEventListener("DOMContentLoaded", function () {
    const inputs = document.querySelectorAll("input[required], select[required], textarea[required]");
    inputs.forEach(input => {
        input.addEventListener("blur", function () {
            if (!this.value.trim()) {
                this.style.borderColor = "red";
            } else {
                this.style.borderColor = "#27ae60";
            }
        });
    });
});

// Confirm before delete or action
function confirmAction(msg) {
    return confirm(msg || "Are you sure?");
}