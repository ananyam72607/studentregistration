<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Online Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <main class="container">
        <h1>Student Online Registration</h1>
        <p class="intro">Please fill in the details below.</p>

        <form action="process.php" method="POST" id="registrationForm">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" required maxlength="100">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="100">

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" required maxlength="15">

            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" required>

            <label>Gender</label>
            <div class="radio-row">
                <label class="radio-label"><input type="radio" name="gender" value="Male" required> Male</label>
                <label class="radio-label"><input type="radio" name="gender" value="Female"> Female</label>
                <label class="radio-label"><input type="radio" name="gender" value="Other"> Other</label>
            </div>

            <label for="address">Address</label>
            <textarea id="address" name="address" rows="4" required></textarea>

            <label for="course">Course</label>
            <select id="course" name="course" required>
                <option value="">Select Course</option>
                <option value="CSE">Computer Science (CSE)</option>
                <option value="ECE">Electronics (ECE)</option>
                <option value="ISE">Information Science (ISE)</option>
                <option value="ME">Mechanical (ME)</option>
            </select>

            <button type="submit">Submit Registration</button>
            <p id="formMessage" class="form-message" aria-live="polite"></p>
        </form>
    </main>
</body>
</html>
