<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<div class="container p-4 col-md-6 my-3 ">
    <h2>Teacher Login</h2>
    <!-- //post method likh rahaha hu  -->
      <form id="fp" method="post" action="<?php echo base_url('login/auth');  ?>"> 
        <input type="email" name="username" class="form-control mb-3" placeholder="Enter email" autocomplete="off">
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" autocomplete="off">
        <button  type="submit" class="btn btn-primary">Login</button>
    </form>
</div>
<script>
    $('#fp input').on('keydown', function(e) {
    // Check if the key pressed is 'Enter' (Key code 13)
    if (e.key === 'Enter' || e.keyCode === 13) {
        e.preventDefault(); // Stop the default form submit behavior
        // Get all visible inputs in the form
        var inputs = $('#fp input:visible');
        // Find the current input's index
        var index = inputs.index(this);
        // If there is a next input, focus it
        if (index + 1 < inputs.length) {
            inputs.eq(index + 1).focus();
        } else {
            // If it's the last input (DOB), maybe trigger the submit button?
            $('#fp button[type="submit"]').click();
            // $("#submit").click(); // Uncomment this if you want the last Enter to submit
        }
    }
});
</script>