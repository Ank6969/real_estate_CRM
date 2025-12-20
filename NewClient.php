<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Client Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 600px;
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
            box-sizing: border-box;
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

        @media (max-width: 600px) {
            .container {
                width: 100%;
                padding: 15px;
            }
            h2 {
                font-size: 22px;
            }
            .form-group input, .form-group select, .btn {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Client Visit Details</h2>
        <form action="clientregister_back.php" method="POST" enctype='multipart/form-data'>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="business_name">Business Name: *</label>
                <input type="text" id="business_name" name="business_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="phone">Phone: *</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="visitimage">Shop/Visiting Card Images</label>
                <input type="file" id="visitimage" name="visitimage[]" multiple>
            </div>
            
            <!-- Hidden inputs to store latitude and longitude -->
            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">
            <button type="submit" class="btn">Submit</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // Check if geolocation is supported
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            // Set the latitude and longitude in the hidden inputs
            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;
        }, function(error) {
            console.error('Error occurred while getting location: ', error);
        });
    } else {
        console.error('Geolocation is not supported by this browser.');
    }
</script>

    <?php if (isset($_GET['status'])): ?>
    <script>
        window.onload = function() {
            <?php if ($_GET['status'] == 'success'): ?>
                Swal.fire({
                    title: 'Success!',
                    text: 'Data and images saved successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            <?php elseif ($_GET['status'] == 'error'): ?>
                Swal.fire({
                    title: 'Error!',
                    text: 'There was a problem saving the data.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            <?php endif; ?>
        }
    </script>
<?php endif; ?>
</body>
</html>
