<?php include 'inc/header.php';?>



<div class="container my-5">
<?php include 'inc\messages.php'; ?>
    <div class="row">

    

        <div class="col-lg-6 offset-lg-3">


            <form method="post" action="handlers/login.php"  >
                <div class="mb-3">
                <label for="email" class="form-label">email:</label>
                <input type="email" class="form-control" id="email" name = "email">
                </div>
                <div class="mb-3">
                <label for="password" class="form-label">password:</label>
                <input type="password" class="form-control" id="password" name = "password">
                </div>

              

                <center><button on type="submit" class="btn btn-primary" name="submit">Login</button></center>
            </form>
        </div>
    </div>
</div>


<?php include 'inc/footer.php'; ?>