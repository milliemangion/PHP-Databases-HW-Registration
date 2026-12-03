
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Form</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>


    <!-- Main Content -->
    <main class="container">

        <div class="registration-box">

            <h1>Registration Form</h1>

            <form method="POST">

                <!-- Username -->
                <div class="row mb-2">
                    <label for="username" class="col-md-3 col-form-label">
                        Username:
                    </label>
                    <div class="col-md-9">
                        <input type="text" class="form-control"
                            id="username" name="username"
                            placeholder="joeborg" required>
                    </div>
                </div>

                <!-- First Name -->
                <div class="row mb-2">
                    <label for="firstName" class="col-md-3 col-form-label">
                        Name:
                    </label>
                    <div class="col-md-9">
                        <input type="text" class="form-control"
                            id="firstName" name="firstName"
                            placeholder="Joe" required>
                    </div>
                </div>

                <!-- Surname -->
                <div class="row mb-2">
                    <label for="lastName" class="col-md-3 col-form-label">
                        Surname:
                    </label>
                    <div class="col-md-9">
                        <input type="text" class="form-control"
                            id="lastName" name="lastName"
                            placeholder="Borg" required>
                    </div>
                </div>

                <!-- Date of Birth -->
                <div class="row mb-2">
                    <label for="dob" class="col-md-3 col-form-label">
                        Date of Birth:
                    </label>
                    <div class="col-md-9">
                        <input type="date" class="form-control"
                            id="dob" name="dob">
                    </div>
                </div>

                <!-- Email -->
                <div class="row mb-2">
                    <label for="email" class="col-md-3 col-form-label">
                        Email:
                    </label>
                    <div class="col-md-9">
                        <input type="email" class="form-control"
                            id="email" name="email"
                            placeholder="joeborg@gmail.com" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="row mb-2">
                    <label for="password" class="col-md-3 col-form-label">
                        Password:
                    </label>
                    <div class="col-md-9">
                        <input type="password" class="form-control"
                            id="password" name="password" required>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="row mb-2">
                    <label for="confirmPassword" class="col-md-3 col-form-label">
                        Confirm Password:
                    </label>
                    <div class="col-md-9">
                        <input type="password" class="form-control"
                            id="confirmPassword" name="confirmPassword" required>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-3">
                    <button type="submit" class="btn submit-btn">
                        Submit
                    </button>
                </div>

            </form>

        </div>

    </main>


</body>
</html>
