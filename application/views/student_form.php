<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Form</title>
    
    <!-- 1. Load jQuery FIRST (Only Once) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- 2. Load Bootstrap CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 3. Load DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- 4. Load jQuery UI (For Autocomplete & Datepicker) -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- 5. Load Custom Validation -->
    <script src="<?php echo base_url('assets/js/student_validation.js'); ?>"></script>
</head>
<body>

<div class="container mt-5 col-lg-8" id="pageContent"> 
    <h2 class="mb-4">Student Form</h2>
    
    <!-- SECTION 1: MAIN FORM (Default Visible) -->
    <div id="formPage">
        <input type="hidden" id="sno">
        <input class="form-control mb-3" id="Name" placeholder="Student Name" autocomplete="off">
        <small class="text-danger" id="err_Name"></small>
        
        <input class="form-control mb-3" id="roll_no" placeholder="Roll No (max 3 digits)" maxlength="3" autocomplete="off">
        <small class="text-danger" id="err_roll_no"></small>
        
        <input class="form-control mb-3" id="address" placeholder="Address" maxlength="120" autocomplete="off">
        <small class="text-danger" id="err_add"></small>
        
        <input class="form-control mb-3" id="parents_name" placeholder="Parents Name" maxlength="120" autocomplete="off">
        <small class="text-danger" id="err_pn"></small>
        
        <input class="form-control mb-3" id="phone_no" placeholder="Phone No (10 digits)" maxlength="10" autocomplete="off">
        <small class="text-danger" id="err_phone_no"></small>
        
        <input class="form-control mb-3" id="email" placeholder="Email" autocomplete="off">
        <small class="text-danger" id="err_email"></small>
        
        <input type="text" class="form-control mb-3" id="dob" placeholder="DD/MM/YYYY" autocomplete="off">

        <div class="mb-3">
            <button class="btn btn-success" id="submit" data-mode="insert">Submit</button>
            <button class="btn btn-secondary" id="modifyBtn">Modify</button>
            <button class="btn btn-info" id="findBtn">Find</button>
            <button class="btn btn-success" id="excelBtn">Export-Excel</button>
            <button class="btn btn-success" id="pdfBtn">Export-PDF</button>
            <a href="<?php echo base_url('login/logout'); ?>" class="btn btn-danger">Logout</a>
        </div>
        <div id="message"></div>
    </div> 

    <!-- SECTION 2: MODIFY PAGE (Default Hidden) -->
    <div id="modifyPage" style="display: none;">
        <div class="card p-3">
            <h4>Modify Student</h4>
            <input class="form-control mb-2" id="modify_name" placeholder="Enter student name to modify" autocomplete="new-password">
            <div class="mb-2">
                <button class="btn btn-primary" id="showDetails">Show Details</button>
                <button class="btn btn-secondary" id="backToForm">Back to Form</button>
            </div>
            <div id="modifyResult"></div>
        </div>
    </div>

</div> 

<!-- Find Student Modal -->
<div class="modal fade" id="findModal" tabindex="-1" aria-labelledby="findModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="findModalLabel">Student List</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="findModalBody">
        <input type="text" id="studentSearch" class="form-control mb-2" placeholder="Type name...">
            <table id="studentsTable" class="table table-striped" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th><th>Roll</th><th>Address</th><th>Parent</th><th>Phone</th><th>Email</th><th>DOB</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Export Excel Date Modal -->
<div class="modal fade" id="excelModal" tabindex="-1" aria-labelledby="excelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="excelModalLabel">Select Date Range</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="excelModalBody">
                <div class="mb-3">
                    <label class="form-label">From Date:</label>
                    <input type="text" id="fromDate" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">To Date:</label>
                    <input type="text" id="toDate" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn btn-info" id="printDateRangeBtn">Print</button> -->
                <button type="button" class="btn btn-success" id="confirmExcelDownload">Download Excel</button>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function(){
    // ---------------------------------------------------------
    // 1. NAVIGATION
    // ---------------------------------------------------------
    $("#modifyBtn").click(function () {
        $("#formPage").hide();
        $("#modifyPage").show();
        $("#modifyResult").html('');
        $("#modify_name").val(''); 
        loadStudentNames(); 
    });

    $("#backToForm").click(function(){
        $("#modifyPage").hide();
        $("#formPage").show();
    });
    // ---------------------------------------------------------
    // 2. MODIFY PAGE LOGIC
    // ---------------------------------------------------------
    function loadStudentNames() {
       $.ajax({
        url: "<?php echo base_url('student/get_all_names_json'); ?>",
        type: "POST",
        success: function(res){
            var names=JSON.parse(res);
            $("#modify_name").autocomplete({
                source: names,
                minLength: 1,
                autoFocus:true,
                select:function(event,ui){
                    $(this).val(ui.items.value);
                    $("#showDetails").click();
                }
            });
        },
        error: function(){
            alert("Error loading student names.");
        }
       });
    }

    $("#showDetails").click(function(){
        var name = $("#modify_name").val();
        if(!name){ alert('Enter name'); return; }
        
        $.ajax({
            url: "<?php echo base_url('student/get_by_name'); ?>", 
            type: "POST",
            data: { name:name},
            success: function(res){
                var data = JSON.parse(res);
                if(data.status == 'error'){
                    $("#modifyResult").html('<div class="alert alert-warning">'+data.message+'</div>');
                return;
            }
            // Build Form
            var s = data.data;
            var html = '';
            html += '<input type="hidden" id="edit_sno" value="'+s.sno+'">';
            html += '<label>Name</label><input class="form-control mb-1" id="edit_Name" value="'+s.Name+'">';
            html += '<small class="text-danger d-block mb-2" id="err_edit_Name"></small>';
            html += '<label>Roll No</label><input class="form-control mb-1" id="edit_roll_no" value="'+s.roll_no+'" readonly style="background-color: #e9ecef;">';
            html += '<label>Address</label><input class="form-control mb-2" id="edit_address" value="'+s.address+'">';
            html += '<label>Parent Name</label><input class="form-control mb-2" id="edit_parents_name" value="'+s.parents_name+'">';
            html += '<label>Phone</label><input class="form-control mb-1" id="edit_phone_no" value="'+s.phone_no+'">';
            html += '<small class="text-danger d-block mb-2" id="err_edit_phone_no"></small>';
            html += '<label>Email</label><input class="form-control mb-1" id="edit_email" value="'+s.email+'">';
            html += '<small class="text-danger d-block mb-2" id="err_edit_email"></small>';
            html += '<label>DOB</label><input type="text" class="form-control mb-2" id="edit_dob" value="'+s.dob+'">';
            html += '<div class="mt-3">';
            html += '<button class="btn btn-success" id="saveEdit">Save Changes</button>';
            html += '<button class="btn btn-danger ms-2" id="deleteStudent">Delete</button>';
            html += '<button class="btn btn-secondary ms-2" id="cancelEdit">Cancel</button>';
            html += '</div>';
            $("#modifyResult").html(html);
        },
        error: function(){
            $("modifyResult").html('<div class="alert alert-danger">Error retrieveing details.</div>');
        }
    });
    });

    $(document).on('click', '#saveEdit', function(){
        $("#err_edit_Name, #err_edit_phone_no, #err_edit_email").text(""); 
        var id = $("#edit_sno").val();
        $.ajax({
            url: "<?php echo base_url('student/update'); ?>",
            type: "POST",
            data: {
                sno: id,
                Name: $("#edit_Name").val(),
                roll_no: $("#edit_roll_no").val(),
                address: $("#edit_address").val(),
                parents_name: $("#edit_parents_name").val(),
                phone_no: $("#edit_phone_no").val(),
                email: $("#edit_email").val(),
                dob: $("#edit_dob").val()
            },
            success: function(res) {
                var data = JSON.parse(res);
                if(data.status == 'error'){
                    if (data.errors) {
                        if(data.errors.Name) $("#err_edit_Name").html(data.errors.Name);
                        if(data.errors.phone_no) $("#err_edit_phone_no").html(data.errors.phone_no);
                        if(data.errors.email) $("#err_edit_email").html(data.errors.email);
                    } else { 
                        $("#modifyResult").prepend('<div class="alert alert-danger">Unknown error</div>'); 
                    }
                    return;
                }
                $("#modifyResult").html('<div class="alert alert-success">Updated Successfully!</div>');
            },
            error: function() {
                alert("Error updating student.");
            }
        });
    });

    $(document).on('click', '#deleteStudent', function () {
        var id = $("#edit_sno").val();
        if (!id) { alert('No student id'); return; }
        if (!confirm('Delete this record?')) return;
       $.ajax({
            url: "<?php echo base_url('student/delete'); ?>/" + id,
            type: "POST",
            success: function(res) {
                try {
                    var data = JSON.parse(res);
                    if (data.status === 'success') {
                        $("#modifyResult").html('<div class="alert alert-success">Record deleted</div>');
                    } else {
                        $("#modifyResult").prepend('<div class="alert alert-danger">Could not delete</div>');
                    }
                } catch (e) { 
                    alert('Delete failed (Invalid JSON response)'); 
                }
            },
            error: function() {
                alert("Error deleting record.");
            }
        });
    });

    $(document).on('click', '#cancelEdit', function(){ $("#modifyResult").html(''); });

    // ---------------------------------------------------------
    // 3. MAIN FORM LOGIC
    // ---------------------------------------------------------
    function clearForm(){
        $("#sno, #Name, #roll_no, #address, #parents_name, #phone_no, #email, #dob").val('');
        $("#submit").text("Submit").data("mode","insert");
    }
    function clearErrors() { $("#err_Name, #err_roll_no, #err_phone_no, #err_email").html(''); }

    $("#submit").click(function(){
        var url = "<?php echo base_url('student/insert'); ?>";
        clearErrors();
         $.ajax({
            url: url,
            type: "POST",
            data: {
                sno: $("#sno").val(),
                Name: $("#Name").val(),
                roll_no: $("#roll_no").val(),
                address: $("#address").val(),
                parents_name: $("#parents_name").val(),
                phone_no: $("#phone_no").val(),
                email: $("#email").val(),
                dob: $("#dob").val()
            },
            success: function(res) {
                var data = JSON.parse(res);
                if (data.status == 'error') {
                    if (data.errors.Name) $("#err_Name").html(data.errors.Name);
                    if (data.errors.roll_no) $("#err_roll_no").html(data.errors.roll_no);
                    if (data.errors.phone_no) $("#err_phone_no").html(data.errors.phone_no);
                    if (data.errors.email) $("#err_email").html(data.errors.email);
                    return;
                }
                $("#message").html('<div class="alert alert-success">' + data.message + '</div>');
                clearForm();
            },
            error: function() {
                $("#message").html('<div class="alert alert-danger">Server Error. Please try again.</div>');
            }
        });
    });
    
    $('#formPage input').on('keydown', function(e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            var inputs = $('#formPage input:visible');
            var index = inputs.index(this);
            if (index + 1 < inputs.length) inputs.eq(index + 1).focus();
        }
    });
    
    $("#findBtn").click(function () {
        $("#studentsTable tbody").load("<?= base_url('student/find_data'); ?>", function() {
            $('#findModal').modal('show');
            $('#findModal').one('shown.bs.modal', function () {
                if ($.fn.DataTable.isDataTable('#studentsTable')) $('#studentsTable').DataTable().destroy();
                var table = $('#studentsTable').DataTable({
                    paging: false, searching: true, scrollY: "350px", scrollCollapse: true, info: false, dom: 'rt', autoWidth: false
                });
                table.columns.adjust().draw();
                $("#studentSearch").off('keyup').on('keyup', function() { table.search(this.value).draw(); });
            });
        });
    });

    $("#pdfBtn").click(function(){ window.location.href="<?php echo base_url('student/export_pdf'); ?>"; });

    // ---------------------------------------------------------
    // 4. EXCEL EXPORT LOGIC
    // ---------------------------------------------------------
    $("#excelBtn").click(function() {
        $("#fromDate").val(''); 
        $("#toDate").val(''); 
        $('#excelModal').modal('show');
        setTimeout(function(){ $('#fromDate').focus(); }, 500);
    });

    // --- FIX: Manual Auto-Formatting for Modal Inputs ---
    $('#fromDate, #toDate').on('input', function() {
        var value = $(this).val().replace(/[^0-9]/g, ""); // Remove non-numbers
        if (value.length >= 2) {
            value = value.substring(0, 2) + '-' + value.substring(2);
        }
        if (value.length >= 5) {
            value = value.substring(0, 5) + '-' + value.substring(5, 9); // Max 10 chars (DD-MM-YYYY)
        }
        $(this).val(value);
    });

    function convertDateToDB(dateStr) {
        if (!dateStr || dateStr.length !== 10) return "";
        var parts = dateStr.split("-");
        return parts[2] + "-" + parts[1] + "-" + parts[0]; 
    }

    $("#confirmExcelDownload").click(function() {
        var rawFrom = $("#fromDate").val(); 
        var rawTo = $("#toDate").val(); 

        if (rawFrom === "" || rawTo === "") { alert("Please select both dates."); return; }
        
        var dbFrom = convertDateToDB(rawFrom);
        var dbTo = convertDateToDB(rawTo);

        if (dbFrom > dbTo) { alert("From Date cannot be greater than To Date."); return; }

        $('#excelModal').modal('hide');

        var form = $('<form>', {
            action: "<?php echo base_url('student/export_excel_range'); ?>",
            method: 'POST'
        });
        form.append($('<input>', { type: 'hidden', name: 'from_date', value: dbFrom }));
        form.append($('<input>', { type: 'hidden', name: 'to_date', value: dbTo }));
        form.appendTo('body').submit().remove();
    });
    
    // Enter key support for modal
    $('#excelModalBody input').on('keydown', function(e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            var inputs = $('#excelModalBody input:visible');
            var index = inputs.index(this);
            if (index + 1 < inputs.length) inputs.eq(index + 1).focus();
            else $("#confirmExcelDownload").click();
        }
    });

}); // End Document Ready
</script>
</body>
</html>
