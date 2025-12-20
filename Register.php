<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            font-size: 18px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Client Registration</h2>
        <form action="register_back.php" method="POST">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="business_name">Business Name:</label>
                <input type="text" id="business_name" name="business_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="current_date">Current Date:</label>
                <input type="date" id="current_date" name="current_date" readonly>
            </div>
            <div class="form-group">
                <label for="expiration_days">Select Expiration Days:</label>
                <select id="expiration_days" name="expiration_days">
                    <option value="">-- Select Days --</option>
                    <option value="10">10 Days</option>
                    <option value="15">15 Days</option>
                    <option value="30">30 Days</option>
                </select>
            </div>
            <div class="form-group">
                <label for="expiry_date">Expiry Date:</label>
                <input type="date" id="expiry_date" name="expiry_date" readonly>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
    </div>

    <script>
        // Set the current date automatically
        const currentDateInput = document.getElementById('current_date');
        const today = new Date().toISOString().split('T')[0];  // Get today's date in YYYY-MM-DD format
        currentDateInput.value = today;

        // Handle the expiration days dropdown and calculate expiry date
        document.getElementById('expiration_days').addEventListener('change', function() {
            const daysToAdd = parseInt(this.value); // Get selected days
            if (!isNaN(daysToAdd)) {
                const currentDate = new Date(today);  // Get the current date from the current date input
                currentDate.setDate(currentDate.getDate() + daysToAdd);  // Add selected days to current date
                const expiryDate = currentDate.toISOString().split('T')[0];  // Format date to YYYY-MM-DD
                document.getElementById('expiry_date').value = expiryDate;  // Set expiry date in input field
            } else {
                document.getElementById('expiry_date').value = '';  // Clear the expiry date if no valid selection
            }
        });
    </script>
</body>
</html>
