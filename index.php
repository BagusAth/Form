<!-- Anggota Kelompok 4:
- Bagus Athallah              (24060123120002)
- Aulia Raffa Satria          (24060123140050)
- Agathan Khairy Bowo Laksono (24060123140129)
- Aura Cantika Nabila Amelia  (24060123140161) -->

<?php
$errors = [];
$formSubmitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formSubmitted = true;
    $username = trim($_POST["username"]);
    if (empty($username)) {
        $errors["username"] = "Username tidak boleh kosong";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $username)) {
        $errors["username"] = "Username hanya boleh berisi huruf";
    }

    $email = trim($_POST["email"]);
    if (empty($email)) {
        $errors["email"] = "Email tidak boleh kosong";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email harus berisi @ dan domain yang valid";
    }

    $perguruanTinggi = trim($_POST["perguruan_tinggi"]);

    if (empty($_POST["program_studi"])) {
        $errors["program_studi"] = "Program Studi harus dipilih";
    } else {
        $programStudi = $_POST["program_studi"];
    }

    $hobi = isset($_POST["hobi"]) ? $_POST["hobi"] : [];

    $password = $_POST["password"];
    if (empty($password)) {
        $errors["password"] = "Password tidak boleh kosong";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password harus minimal 8 karakter";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $errors["password"] = "Password harus memiliki minimal 1 huruf besar";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $errors["password"] = "Password harus memiliki minimal 1 huruf kecil";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password harus memiliki minimal 1 angka";
    }

    if (empty($errors)) {
        session_start();
        $_SESSION['form_data'] = [
            'username' => $username,
            'email' => $email,
            'perguruan_tinggi' => $perguruanTinggi,
            'program_studi' => $programStudi,
            'hobi' => $hobi
        ];

        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                showSuccessMessage();
                setTimeout(function() {
                    window.location.href = 'detail.php';
                }, 2000);
            });
        </script>";
    } else {
        $errorMsg = array_values($errors)[0];
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                showErrorMessage('" . addslashes($errorMsg) . "');
            });
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1>Student Sign On Form</h1>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="signupForm">
                
                <div class="form-group">
                    <label for="username">Username:</label>
                    <div class="input-container">
                        <input type="text" id="username" name="username" class="<?php echo isset($errors['username']) ? 'error-input' : ''; ?>" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
                        <div class="input-note">Username hanya boleh berisi huruf (tanpa angka)</div>
                        <?php if (isset($errors['username'])): ?>
                            <div class="error-message"><?php echo $errors['username']; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <div class="input-container">
                        <input type="text" id="email" name="email" class="<?php echo isset($errors['email']) ? 'error-input' : ''; ?>" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        <div class="input-note">Email harus berisi @ dan domain yang valid</div>
                        <?php if (isset($errors['email'])): ?>
                            <div class="error-message"><?php echo $errors['email']; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="perguruan_tinggi">Perguruan Tinggi:</label>
                    <div class="input-container">
                        <input type="text" id="perguruan_tinggi" name="perguruan_tinggi" value="<?php echo isset($perguruanTinggi) ? htmlspecialchars($perguruanTinggi) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Program Studi:</label>
                    <div class="input-container options-container">
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="program_studi" value="Informatika" <?php echo (isset($programStudi) && $programStudi == "Informatika") ? "checked" : ""; ?>>
                                <span class="custom-radio"></span>
                                <span>Informatika</span>
                            </label>
                            
                            <label class="radio-label">
                                <input type="radio" name="program_studi" value="Matematika" <?php echo (isset($programStudi) && $programStudi == "Matematika") ? "checked" : ""; ?>>
                                <span class="custom-radio"></span>
                                <span>Matematika</span>
                            </label>
                            
                            <label class="radio-label">
                                <input type="radio" name="program_studi" value="Fisika" <?php echo (isset($programStudi) && $programStudi == "Fisika") ? "checked" : ""; ?>>
                                <span class="custom-radio"></span>
                                <span>Fisika</span>
                            </label>
                            
                            <label class="radio-label">
                                <input type="radio" name="program_studi" value="Kimia" <?php echo (isset($programStudi) && $programStudi == "Kimia") ? "checked" : ""; ?>>
                                <span class="custom-radio"></span>
                                <span>Kimia</span>
                            </label>
                            
                            <label class="radio-label">
                                <input type="radio" name="program_studi" value="Statistika" <?php echo (isset($programStudi) && $programStudi == "Statistika") ? "checked" : ""; ?>>
                                <span class="custom-radio"></span>
                                <span>Statistika</span>
                            </label>
                            
                            <label class="radio-label">
                                <input type="radio" name="program_studi" value="Biologi" <?php echo (isset($programStudi) && $programStudi == "Biologi") ? "checked" : ""; ?>>
                                <span class="custom-radio"></span>
                                <span>Biologi</span>
                            </label>
                        </div>
                        <?php if (isset($errors['program_studi'])): ?>
                            <div class="error-message"><?php echo $errors['program_studi']; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Hobi:</label>
                    <div class="input-container options-container">
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="hobi[]" value="Futsal" <?php echo (isset($hobi) && in_array("Futsal", $hobi)) ? "checked" : ""; ?>>
                                <span class="custom-checkbox"></span>
                                <span>Futsal</span>
                            </label>
                            
                            <label class="checkbox-label">
                                <input type="checkbox" name="hobi[]" value="Badminton" <?php echo (isset($hobi) && in_array("Badminton", $hobi)) ? "checked" : ""; ?>>
                                <span class="custom-checkbox"></span>
                                <span>Badminton</span>
                            </label>
                            
                            <label class="checkbox-label">
                                <input type="checkbox" name="hobi[]" value="Membaca" <?php echo (isset($hobi) && in_array("Membaca", $hobi)) ? "checked" : ""; ?>>
                                <span class="custom-checkbox"></span>
                                <span>Membaca</span>
                            </label>
                            
                            <label class="checkbox-label">
                                <input type="checkbox" name="hobi[]" value="Menulis" <?php echo (isset($hobi) && in_array("Menulis", $hobi)) ? "checked" : ""; ?>>
                                <span class="custom-checkbox"></span>
                                <span>Menulis</span>
                            </label>
                            
                            <label class="checkbox-label">
                                <input type="checkbox" name="hobi[]" value="Travelling" <?php echo (isset($hobi) && in_array("Travelling", $hobi)) ? "checked" : ""; ?>>
                                <span class="custom-checkbox"></span>
                                <span>Travelling</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" class="<?php echo isset($errors['password']) ? 'error-input' : ''; ?>">
                        <div class="input-note">Password minimal 8 karakter, harus berisi minimal 1 huruf besar, 1 huruf kecil, dan 1 angka</div>
                        <?php if (isset($errors['password'])): ?>
                            <div class="error-message"><?php echo $errors['password']; ?></div>
                        <?php endif; ?>
                        <div class="password-strength-meter">
                            <div class="strength-bar" id="strengthBar"></div>
                            <div class="strength-text" id="strengthText">Password strength</div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group submit-group">
                    <button type="submit" class="submit-btn">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div id="errorModal" class="modal">
        <div class="modal-content error">
            <div class="modal-header">
                <h2>Error processing form:</h2>
            </div>
            <div class="modal-body">
                <p id="errorMessage"></p>
            </div>
            <div class="modal-footer">
                <button id="errorOkBtn" class="ok-btn">OK</button>
            </div>
        </div>
    </div>

    <div id="successModal" class="modal">
        <div class="modal-content success">
            <div class="modal-header">
                <div class="success-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="64" height="64">
                        <circle cx="12" cy="12" r="11" fill="#4CAF50" stroke="#4CAF50" stroke-width="2"/>
                        <path d="M7 13l3 3 7-7" stroke="white" stroke-width="2" fill="none"/>
                    </svg>
                </div>
            </div>
            <div class="modal-body">
                <h2>Congrats!</h2>
                <p>Your account is created!</p>
            </div>
            <div class="modal-footer">
                <button id="successOkBtn" class="ok-btn success">OK</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>