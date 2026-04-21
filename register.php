<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Complaint System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy: #0a1628; --blue: #1a3a6b; --accent: #e8a020;
            --gold: #f5c842; --white: #fff; --light: #f0f4ff; --gray: #8899aa;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            min-height: 100vh;
            padding: 30px 20px;
        }
        .header {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: white;
            padding: 20px 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 16px;
            max-width: 800px;
            margin: 0 auto 30px;
        }
        .header-icon { font-size: 32px; }
        .header h1 { font-family: 'Playfair Display', serif; font-size: 1.5rem; }
        .header p { color: rgba(255,255,255,0.7); font-size: 0.85rem; }
        .back-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 0.85rem;
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 0; }
        .form-group.full { grid-column: 1 / -1; }
        label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); color: var(--gray); font-size: 14px;
        }
        .form-control {
            width: 100%;
            padding: 13px 14px 13px 40px;
            border: 2px solid #e5e9f0;
            border-radius: 12px;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--navy);
            background: var(--light);
            transition: all 0.3s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(26,58,107,0.08);
        }
        select.form-control { cursor: pointer; }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--navy);
            margin: 24px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light);
            grid-column: 1/-1;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: var(--accent); }
        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--blue), #0d2244);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(26,58,107,0.4);
        }
        .login-link {
            text-align: center;
            margin-top: 16px;
            font-size: 0.88rem;
            color: var(--gray);
        }
        .login-link a { color: var(--blue); font-weight: 600; text-decoration: none; }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 16px;
            grid-column: 1/-1;
        }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            margin-top: 6px;
            background: #e5e9f0;
            overflow: hidden;
        }
        .strength-fill { height: 100%; border-radius: 2px; transition: all 0.3s; width: 0; }
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: 1; }
            .form-card { padding: 24px; }
        }
    </style>
</head>
<body>
<div class="header">
    <div class="header-icon">🎓</div>
    <div>
        <h1>Student Registration</h1>
        <p>Create your account to submit and track complaints</p>
    </div>
    <a href="../index.html" class="back-link"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>

<div class="form-card">
    <?php if(isset($_GET['error'])): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> Registration successful! <a href="../index.html">Login here</a></div>
    <?php endif; ?>

    <form method="POST" action="../php/student_register_process.php">
        <div class="form-grid">
            <div class="section-title"><i class="fas fa-user"></i> Personal Information</div>

            <div class="form-group">
                <label>Full Name *</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="full_name" placeholder="Enter full name" required>
                </div>
            </div>

            <div class="form-group">
                <label>Student ID *</label>
                <div class="input-wrapper">
                    <i class="fas fa-id-badge"></i>
                    <input type="text" class="form-control" name="student_id" placeholder="e.g. STU2024001" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="your@email.com" required>
                </div>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <div class="input-wrapper">
                    <i class="fas fa-phone"></i>
                    <input type="tel" class="form-control" name="phone" placeholder="10-digit number">
                </div>
            </div>

            <div class="section-title"><i class="fas fa-graduation-cap"></i> Academic Details</div>

            <div class="form-group">
                <label>Department *</label>
                <div class="input-wrapper">
                    <i class="fas fa-building"></i>
                    <select class="form-control" name="department" required>
                        <option value="">Select Department</option>
                        <option>Computer Science</option>
                        <option>Information Technology</option>
                        <option>Electronics & Communication</option>
                        <option>Mechanical Engineering</option>
                        <option>Civil Engineering</option>
                        <option>Electrical Engineering</option>
                        <option>Business Administration</option>
                        <option>Mathematics</option>
                        <option>Physics</option>
                        <option>Chemistry</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Year of Study *</label>
                <div class="input-wrapper">
                    <i class="fas fa-calendar"></i>
                    <select class="form-control" name="year_of_study" required>
                        <option value="">Select Year</option>
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                        <option>PG - 1st Year</option>
                        <option>PG - 2nd Year</option>
                    </select>
                </div>
            </div>

            <div class="section-title"><i class="fas fa-lock"></i> Security</div>

            <div class="form-group">
                <label>Password *</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Create strong password" required oninput="checkStrength(this.value)">
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" name="confirm_password" placeholder="Re-enter password" required>
                </div>
            </div>

            <div class="form-group full">
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> &nbsp; Create Account
                </button>
                <div class="login-link">Already have an account? <a href="../index.html">Sign In</a></div>
            </div>
        </div>
    </form>
</div>

<script>
function checkStrength(pw) {
    let score = 0;
    if (pw.length >= 8) score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^a-zA-Z0-9]/.test(pw)) score++;
    const fill = document.getElementById('strengthFill');
    const colors = ['#ef4444','#f97316','#eab308','#22c55e'];
    fill.style.width = (score * 25) + '%';
    fill.style.background = colors[score - 1] || '#e5e9f0';
}
</script>
</body>
</html>
