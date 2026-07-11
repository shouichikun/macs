<?php
session_start();
include('dbconn.php');

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Only include header if it's a normal request (not AJAX)
if (!(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
    include 'uheader.php';
}

// Only allow profile updates for logged-in users
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Fetch email and profile photo from session or database if not set
if (!isset($_SESSION['email']) && isset($_SESSION['username'])) {
    $stmt = $con->prepare("SELECT email, profile_photo FROM users WHERE username = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        $_SESSION['profile_photo'] = $row['profile_photo'] ?? 'default.png';
    }
}

$email = $_SESSION['email'] ?? ''; // fallback to empty string

// Handle profile update when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = $_POST['username'] ?? '';
    $newPassword = $_POST['password'] ?? '';
    $newPhoto = null;

    if (!empty($newPassword)) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    }

    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . '_' . basename($_FILES['profile_photo']['name']);
        $uploadFile = $uploadDir . $fileName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($_FILES['profile_photo']['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type']);
            exit();
        }

        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $uploadFile)) {
            $newPhoto = $uploadFile;
            $_SESSION['profile_photo'] = $newPhoto;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload photo']);
            exit();
        }
    }

    $query = "UPDATE users SET username = ?";
    $paramTypes = "s";
    $params = [$newUsername];

    if (!empty($newPassword)) {
        $query .= ", password = ?";
        $paramTypes .= "s";
        $params[] = $hashedPassword;
    }

    if ($newPhoto) {
        $query .= ", profile_photo = ?";
        $paramTypes .= "s";
        $params[] = $newPhoto;
    }

    $query .= " WHERE username = ?";
    $paramTypes .= "s";
    $params[] = $_SESSION['username'];

    $stmt = $con->prepare($query);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $con->error]);
        exit();
    }

    $stmt->bind_param($paramTypes, ...$params);

    if ($stmt->execute()) {
        $_SESSION['username'] = $newUsername;
        echo json_encode([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'newProfilePhoto' => $_SESSION['profile_photo'] . '?v=' . time(), // cache-busting
            'newUsername' => $newUsername
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $stmt->error]);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link href="macs.jpg" rel="icon">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f9f9fb;
            font-family: 'Segoe UI', sans-serif;
            color: #333;
        }
        .container {
            max-width: 500px;
            margin: 120px auto;
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 6px 30px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-weight: 600;
        }
        .field-container {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }
        label {
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="file"] {
            padding: 10px 14px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            transition: border 0.2s ease;
        }
        input:focus {
            border-color: #3498db;
        }
        input[readonly], input[disabled] {
            background: #f0f0f0;
            cursor: not-allowed;
        }
        button,
        input[type="submit"] {
            padding: 10px 16px;
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s ease;
            font-size: 14px;
            margin-top: 10px;
        }
        button:hover,
        input[type="submit"]:hover {
            background: #2980b9;
        }
        #photoPreview {
            margin-top: 8px;
            max-width: 200px;
            max-height: 200px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(50, 50, 50, 0.9);
            color: white;
            padding: 16px 24px;
            border-radius: 10px;
            display: none;
            z-index: 1000;
            font-size: 14px;
            backdrop-filter: blur(6px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .toast.success { background-color: rgba(40, 167, 69, 0.95); }
        .toast.error { background-color: rgba(220, 53, 69, 0.95); }

        .profile-picture-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            width: 220px;
            height: 220px;
            margin-left: auto;
            margin-right: auto;
        }

        .profile-picture-container img {
            border-radius: 50%;
            width: 200px;
            height: 200px;
            object-fit: cover;
            border: 3px solid #3498db;
            display: block;
        }

        .profile-picture-container .edit-button {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 30px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: none;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }

        .profile-picture-container:hover .edit-button {
            display: flex;
        }

        .profile-picture-container input[type="file"] {
            display: none;
        }

        /* ===== Mobile Responsive ===== */
        @media (max-width: 600px) {
            .container {
                max-width: 90%;
                margin: 80px auto 40px auto;
                padding: 20px;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            }
            h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
            .field-container {
                margin-bottom: 15px;
            }
            label {
                font-size: 13px;
            }
            input[type="text"],
            input[type="email"],
            input[type="password"],
            input[type="file"] {
                font-size: 13px;
                padding: 8px 12px;
            }
            button,
            input[type="submit"] {
                font-size: 13px;
                padding: 10px 14px;
                margin-top: 8px;
            }
            .profile-picture-container {
                width: 140px;
                height: 140px;
                margin-bottom: 15px;
            }
            .profile-picture-container img {
                width: 130px;
                height: 130px;
                border-width: 2px;
            }
            .profile-picture-container .edit-button {
                font-size: 22px;
                width: 30px;
                height: 30px;
                bottom: 3px;
                right: 3px;
            }
            #photoPreview {
                max-width: 130px;
                max-height: 130px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Profile</h2>
    <div class="field-container profile-picture-container">
        <label>Current Profile Photo:</label>
        <img id="photoPreview" src="<?php echo $_SESSION['profile_photo'] . '?v=' . time(); ?>" alt="Profile Photo" />
        <div class="edit-button" onclick="document.getElementById('profile_photo').click()">+</div>
        <input type="file" name="profile_photo" id="profile_photo" accept="image/*" onchange="previewPhoto(event)" />
    </div>

    <form id="profileForm" enctype="multipart/form-data" method="POST">
        <div class="field-container">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
            <button type="button" onclick="toggleEdit('username', this)">Change</button>
        </div>

        <div class="field-container">
            <label for="email">Email:</label>
            <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" disabled>
        </div>

        <div class="field-container">
            <label for="password">New Password:</label>
            <input type="password" name="password" id="password" readonly>
            <button type="button" onclick="toggleEdit('password', this)">Change</button>
        </div>

        <div style="text-align: center;">
            <input type="submit" value="Update Profile">
        </div>
    </form>
</div>

<div class="toast" id="toast"></div>


<script>
function toggleEdit(fieldId, btn) {
    const field = document.getElementById(fieldId);
    const isReadonly = field.readOnly;
    field.readOnly = !isReadonly;
    
    if (field.type === "password" && !isReadonly) {
        field.value = '';
    }
    
    btn.textContent = isReadonly ? "Cancel" : "Change";
}

function showToast(message, isSuccess = true, newPhotoPath = null, newUsername = null) {
    const toast = document.getElementById("toast");
    toast.textContent = message;
    toast.className = 'toast ' + (isSuccess ? 'success' : 'error');
    toast.style.display = 'block';

    setTimeout(() => {
        toast.style.display = 'none';

        if (isSuccess) {
            if (newPhotoPath) {
                document.getElementById('photoPreview').src = newPhotoPath;
            }
            if (newUsername) {
                document.getElementById('username').value = newUsername;
            }
            // Refresh the page after a small delay (for better UX)
            setTimeout(() => {
                location.reload();
            }, 300); // wait 0.3s after hiding toast
        }
    }, 2000); // Toast visible for 2 seconds
}

document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = document.getElementById('profileForm');
    const formData = new FormData(form);
    const photoInput = document.getElementById('profile_photo');
    const submitButton = form.querySelector('input[type="submit"]');

    if (photoInput.files.length > 0) {
        formData.append('profile_photo', photoInput.files[0]);
    }

    // Disable submit button and show saving state
    submitButton.disabled = true;
    submitButton.value = 'Saving...';

    try {
        const response = await fetch('settings.php', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showToast(data.message, true, data.newProfilePhoto, data.newUsername);
        } else {
            showToast(data.message, false);
        }
    } catch (error) {
        console.error(error);
        showToast('An error occurred', false);
    } finally {
        // Always re-enable button
        submitButton.disabled = false;
        submitButton.value = 'Update Profile';
    }
});

function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const preview = document.getElementById('photoPreview');
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(file);
    }
}
</script>



</body>
</html>