<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

$error = "";

/* =========================
   FORM SUBMIT
========================= */
if ($_POST) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    /* =========================
       VALIDATION
    ========================= */

    if (empty($name) || empty($email) || empty($phone)) {
        $error = "Please fill all required fields!";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    }

    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone number must be exactly 10 digits!";
    }

    else {

        /* =========================
           CHECK DUPLICATE EMAIL
        ========================= */
        $check = $conn->prepare("SELECT COUNT(*) FROM members WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetchColumn() > 0) {
            $error = "Email already exists!";
        } else {

            /* =========================
               INSERT MEMBER
            ========================= */
            $stmt = $conn->prepare("
                INSERT INTO members(name, email, phone, address, join_date) 
                VALUES(?,?,?,?,CURDATE())
            ");

            $stmt->execute([
                $name,
                $email,
                $phone,
                $address
            ]);

            /* =========================
               REDIRECT AFTER SUCCESS
            ========================= */
            header("Location: index.php");
            exit();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">

                <h4 class="mb-3">Add Member</h4>

                <!-- ERROR -->
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <!-- Disable browser validation -->
                <form method="POST" novalidate> 

                    <input class="form-control mb-3" 
                           name="name" 
                           placeholder="Full Name" 
                           value="<?= isset($name) ? htmlspecialchars($name) : '' ?>"
                           required>

                    <input class="form-control mb-3" 
                           name="email" 
                           type="email"
                           placeholder="Email Address"
                           value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"
                           required>

                    <input class="form-control mb-3"
                           name="phone"
                           type="tel"
                           pattern="[0-9]{10}"
                           placeholder="Phone Number (10 digits)"
                           value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>"
                           required>

                    <textarea class="form-control mb-3" 
                              name="address" 
                              placeholder="Address"><?= isset($address) ? htmlspecialchars($address) : '' ?></textarea>

                    <button class="btn btn-success w-100">
                        Add Member
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>


<?php include '../includes/footer.php'; ?>