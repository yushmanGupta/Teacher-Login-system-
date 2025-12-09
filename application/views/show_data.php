<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="container col-12">

    
    <table class="table table-bordered table-striped"  id="studentsTable">
        <thead>
    
            <tr>
                <th>S.No</th><th>Name</th><th>Roll No</th><th>Address</th><th>Parent</th><th>Phone</th><th>DOB</th><th>Action</th>
            </tr>
        </thead>
    
    <?php foreach($students as $s): ?>
    <tr>
        <td><?= $s->sno ?></td>
        <td><?= $s->Name ?></td>
        <td><?= $s->roll_no ?></td>
        <td><?= $s->address ?></td>
        <td><?= $s->parents_name ?></td>
        <td><?= $s->phone_no ?></td>
        <td><?= $s->dob ?></td>
    
        <td>
            <button class="btn btn-primary btn-sm"
            onclick="editData(<?= $s->sno ?>)">Edit</button>
    
            <button class="btn btn-danger btn-sm"
            onclick="deleteData(<?= $s->sno ?>)">Delete</button>
        </td>
    </tr>
    <?php endforeach; ?>
    
    </table>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
    $('#studentsTable').DataTable();
});
</script>
