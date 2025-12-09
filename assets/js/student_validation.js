// Restrict Roll No & Phone to only numbers
$(document).on("input", "#roll_no, #edit_roll_no, #phone_no, #edit_phone_no", function() {
    this.value = this.value.replace(/[^0-9]/g, "");
});

// Max length checks
$(document).on("input", "#roll_no, #edit_roll_no", function() {
    if (this.value.length > 3) this.value = this.value.slice(0, 3);
});

$(document).on("input", "#phone_no, #edit_phone_no", function() {
    if (this.value.length > 10) this.value = this.value.slice(0, 10);
});

// Address & Parent Name — no special characters allowed
$(document).on("input", "#address, #edit_address, #parents_name, #edit_parents_name", function() {
    this.value = this.value.replace(/[^A-Za-z0-9\s.,-]/g, "");
});
$(document).on("click", "button,a", function () {
    $(".modal-backdrop, .ui-widget-overlay").remove();
    $("body").removeClass("modal-open").css("overflow", "auto");
});


// Auto-format DOB
$(document).on("input", "#dob, #edit_dob, #fromDate, #toDate", function() {
    let value = $(this).val().replace(/[^0-9]/g, "");
    
    if (value.length >= 2 && value.length <= 3) {
        value = value.slice(0, 2) + "-" + value.slice(2);
    }
    else if (value.length > 3) {
        value = value.slice(0, 2) + "-" + value.slice(2, 4) + "-" + value.slice(4, 8);
    }
    $(this).val(value);

    if (value.length === 10) {
        const [d, m, y] = value.split("-").map(Number);
        const date = new Date(y, m - 1, d);

        if (date.getFullYear() !== y || date.getMonth() !== m - 1 || date.getDate() !== d) {
            alert("❌ Invalid Date → Format: DD-MM-YYYY");
            $(this).val("").focus();
        }

        if (date > new Date()) {
            alert("❌ Date of Birth cannot be in the future!");
            $(this).val("").focus();
        }
    }
    
});
