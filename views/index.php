<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Login</title>
</head>

<body>
    <div class="container">
        <h1 class="text-center text-primary text-uppercase">Login</h1>
        <form action="../actions/login.php" method="post">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" required autofocus>

            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>

            <button type="submit" class="btn btn-primary w-100 mt-4">Login</button>
        </form>

        <!-- Button trigger modal -->
        <button type="button" class="btn btn-danger mt-2" data-bs-toggle="modal" data-bs-target="#createUserModal">
            Create an Account
        </button>

        <!-- Modal -->
        <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-danger" id="createUserModalLabel">Registration</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../actions/register.php" method="post">
                            <div class="row">
                                <div class="col-6">
                                    <label for="first-name" class="form-label">First Name</label>
                                    <input type="text" name="first_name" id="first-name" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label for="last-name" class="form-label">Last Name</label>
                                    <input type="text" name="last_name" id="last-name" class="form-control">
                                </div>
                            </div>

                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control">

                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control">

                            <button type="submit" class="btn btn-danger mt-4 w-100">Register</button>
                        </form>
                    </div>
                    <!-- <div class="modal-footer">
                        
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3.8 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        const myModal = document.getElementById('myModal')
        const myInput = document.getElementById('myInput')

        myModal.addEventListener('shown.bs.modal', () => {
            myInput.focus()
        })
    </script>
</body>

</html>