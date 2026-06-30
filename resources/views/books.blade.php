<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.8/css/dataTables.dataTables.min.css">
    <title>เข้าสู่ระบบ</title>
    <style>
        /* ============================
           1. รีเซ็ตค่าเริ่มต้นของเบราว์เซอร์
           ============================ */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ============================
           2. จัดฉากหลังและดันให้อยู่กึ่งกลางหน้าจอ
           ============================ */
        body {
            background-color: #f4f7f6; /* สีพื้นหลังเทาอ่อนสบายตา */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* ความสูงเต็มหน้าจอ */
        }

        /* ============================
           3. กล่องการ์ดล็อกอิน
           ============================ */
        .login-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); /* เงาฟุ้งๆ ให้ดูมีมิติ */
            width: 100%;
            max-width: 400px; /* จำกัดความกว้างไม่ให้ยืดเกินไปในจอคอม */
        }

        .login-title {
            text-align: center;
            color: #333333;
            margin-bottom: 30px;
            font-size: 24px;
        }

        /* ============================
           4. การจัดการช่อง Input
           ============================ */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #555555;
            font-size: 14px;
            font-weight: bold;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s; /* แอนิเมชันตอนเอาเมาส์คลิก */
        }

        /* เวลาที่ผู้ใช้คลิกพิมพ์ในช่อง ให้ขอบเปลี่ยนสี */
        .form-input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        /* ============================
           5. ปุ่มเข้าสู่ระบบ
           ============================ */
        .btn-login {
            width: 100%;
            background-color: #3498db; /* สีน้ำเงินสไตล์แอปสมัยใหม่ */
            color: #ffffff;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        /* เวลาเอาเมาส์ชี้ปุ่มให้สีเข้มขึ้น */
        .btn-login:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <!-- <div class="login-card">
        <h2 class="login-title">เข้าสู่ระบบ  </h2>
        
        <form id="loginForm">   
            <div class="form-group">
                <label for="email" class="form-label">อีเมล</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="book.gmail.com" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="กรอกรหัสผ่านของคุณ" required>
            </div>

            <button type="submit" class="btn-login">เข้าสู่ระบบ</button>
        </form>
    </div> -->
<script>
        const form = document.getElementById('loginForm')
        form.addEventListener('submit',function(event){
            event.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            console.log('Email : ',email, ' Password : ',password);
            // const fetch = await axios.get('')
        })
    </script>
    <script src="//cdn.datatables.net/2.3.8/js/dataTables.min.js"></script>
</body>
</html>