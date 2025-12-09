<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Student List</h2>
    <table>
        <thead>
            <tr>
                <th>S.No</th>
                <th>Roll No</th>
                <th>Name</th>
                <th>Parents Name</th>
                <th>Phone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $count = 1;
            if(!empty($students)) {
                foreach($students as $s) { ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><?php echo $s['roll_no']; ?></td>
                    <td><?php echo $s['Name']; ?></td>
                    <td><?php echo $s['parents_name']; ?></td>
                    <td><?php echo $s['phone_no']; ?></td>
                    <td><?php echo $s['email']; ?></td>
                </tr>
            <?php } 
            } ?>
        </tbody>
    </table>
</body>
</html>
