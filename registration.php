<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center mt-5">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 500px;">
        <h3 class="text-center">User Registration</h3>
        <form id="regForm" action="submit_student.php" method="POST" onsubmit="return validateForm()">
            
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Enter full name">
                <div class="text-danger" id="nameError"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.com">
                <div class="text-danger" id="emailError"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="form-control">
                <div class="text-danger" id="dobError"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Minimum 6 characters">
                <div class="text-danger" id="passwordError"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>
</div>

<script src="script.js"></script>

</body>
</html>
