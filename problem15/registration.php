<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <script>
        function validateForm() {
            let name = document.forms["regForm"]["name"].value.trim();
            let username = document.forms["regForm"]["username"].value.trim();
            let email = document.forms["regForm"]["email"].value.trim();
            let password = document.forms["regForm"]["password"].value;
            let contact = document.forms["regForm"]["contact"].value.trim();

            // Validate Name (only letters and spaces)
            let namePattern = /^[A-Za-z ]+$/;
            if (!namePattern.test(name)) {
                alert("Name must contain only letters and spaces.");
                return false;
            }

            // Validate Username (alphanumeric, 4-20 characters)
            let usernamePattern = /^[A-Za-z0-9]{4,20}$/;
            if (!usernamePattern.test(username)) {
                alert("Username must be 4-20 alphanumeric characters.");
                return false;
            }

            // Validate Email
            let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            // Validate Password (minimum 6 characters)
            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }

            // Validate Contact Number (11 digits)
            let contactPattern = /^[0-9]{11}$/;
            if (!contactPattern.test(contact)) {
                alert("Contact number must be 11 digits.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>

    <h2>User Registration</h2>

    <form name="regForm" action="register_process.php" method="POST" onsubmit="return validateForm()">
        
        Name:<br>
        <input type="text" name="name" required><br><br>

        Username:<br>
        <input type="text" name="username" required><br><br>

        Email:<br>
        <input type="email" name="email" required><br><br>

        Password:<br>
        <input type="password" name="password" required><br><br>

        Contact Number:<br>
        <input type="text" name="contact" required><br><br>

        <input type="submit" value="Register">
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>

</body>
</html>
