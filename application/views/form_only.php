<!-- application/views/student_form.php -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">



    <div id="pageContent"> <!-- where page changes will be loaded -->
        <!-- main form (default) -->
        <div id="formPage">
            <input type="hidden" id="sno">
            <input class="form-control mb-3" id="Name" placeholder="Student Name">
            <input class="form-control mb-3" id="roll_no" placeholder="Roll No (max 3 digits)">
            <input class="form-control mb-3" id="address" placeholder="Address">
            <input class="form-control mb-3" id="parents_name" placeholder="Parents Name">
            <input class="form-control mb-3" id="phone_no" placeholder="Phone No (10 digits)">
            <input class="form-control mb-3" id="email" placeholder="Email">
        <input type="text" class="form-control mb-3" id="dob" placeholder="DD/MM/YYYY">

            <div class="mb-3">
                <button class="btn btn-success" id="submit" data-mode="insert">Submit</button>
                <button class="btn btn-secondary" id="modifyBtn">Modify</button>
                <button class="btn btn-info" id="findBtn">Find</button>
                <a href="<?php echo base_url('login/logout'); ?>" class="btn btn-danger">Logout</a>
            </div>

            <div id="message"></div>
        </div> <!-- /formPage -->
    </div> <!-- /pageContent -->


<script>
      $(document).on('input', '#dob', function () {
    let value = $(this).val()
        .replace(/[^0-9]/g, '')    // remove anything not numbers
        .slice(0, 8);              // max 8 numbers (DDMMYYYY)

    if (value.length >= 5)
        value = value.replace(/(\d{2})(\d{2})(\d{1,4})/, "$1-$2-$3");
    else if (value.length >= 3)
        value = value.replace(/(\d{2})(\d{1,2})/, "$1-$2");

    $(this).val(value);
});

// Load Modify page into #pageContent when user clicks Modify
$("#modifyBtn").click(function(){
    $("#pageContent").load("<?php echo base_url('student/modify'); ?>");
});

// Load Find page
$("#findBtn").click(function(){
    $("#pageContent").load("<?php echo base_url('student/find'); ?>");
});

// Submit (insert/update) — same as before but expect JSON responses
$("#submit").click(function(){
    var mode = $(this).data('mode');
    var url = "<?php echo base_url('student/insert'); ?>";
    if(mode == "edit") url = "<?php echo base_url('student/update'); ?>";

    $.post(url, {
        sno: $("#sno").val(),
        Name: $("#Name").val(),
        roll_no: $("#roll_no").val(),
        address: $("#address").val(),
        parents_name: $("#parents_name").val(),
        phone_no: $("#phone_no").val(),
        email: $("#email").val(),
        dob: $("#dob").val()
    }, function(res){
        var data = JSON.parse(res);
        if(data.status == 'error'){
            // show first error (improve as you like)
            $("#message").html('<div class="alert alert-danger">'+ JSON.stringify(data.errors) +'</div>');
            return;
        }
        $("#message").html('<div class="alert alert-success">' + data.message + '</div>');
        clearForm();
    });
});

function clearForm(){
    $("#sno, #Name, #roll_no, #address, #parents_name, #phone_no, #email, #dob").val('');
    $("#submit").text("Submit").data("mode","insert");
}
</script>
