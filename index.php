<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>หน้าแรก</title>
</head>

<body>
    <?php
    session_start();
    ?>
    <div class="Main">
        <!-- Seciton Header -->
        <div class="header">
            <div class="logo">
                <div class="logo-hero"><a href="index.php"><img src="img/logo.png" alt="LOGO"></a></div>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="index.php">หน้าแรก</a></li>
                    <li><a href="Contact.php">สถานที่/ติดต่อ</a></li>
                    <li><a href="Menu.php">สั่งเครื่องดื่ม</a></li>
                    <li>
                        <?php if (isset($_SESSION['username'])): ?>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <a class="btnpopup" href="#" style="display:flex;align-items:center;gap:6px;">
                                    <img src="img/หน้าแรก/USER.png" alt="โปรไฟล์" style="width:26px;height:26px;object-fit:cover;display:inline-block;vertical-align:middle;">
                                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                                </a>
                            </div>
                        <?php else: ?>
                            <a class="btnpopup" href="#" style="display:flex;align-items:center;gap:6px;">
                                <img src="img/หน้าแรก/USER.png" alt="โปรไฟล์" style="width:26px;height:26px;object-fit:cover;display:inline-block;vertical-align:middle;">
                                โปรไฟล์
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
            <div class="header-hero">
                <div class="slider" aria-label="hero slider">
                    <div class="slides">
                        <div class="slide is-active"><img src="img/หน้าแรก/page1_PhotoGrid.png" alt="Slide 1"></div>
                        <div class="slide"><img src="img/หน้าแรก/page2_PhotoGrid.png" alt="Slide 2"></div>
                        <div class="slide"><img src="img/หน้าแรก/page3_PhotoGrid.png" alt="Slide 3"></div>
                    </div>
                    <button class="control prev" aria-label="Previous">‹</button>
                    <button class="control next" aria-label="Next">›</button>
                    <div class="dots" role="tablist" aria-label="Slide dots"></div>
                </div>
            </div>
        </div>
        <!-- End Seciton Header -->

        <div class="wrapper">
            <span class="icon-close">
                <ion-icon name="close-outline"></ion-icon></span>

            <div class="form-box login">
                <h2>เข้าสู่ระบบ</h2>
                <form action="login.php" method="POST">
                    <div class="input-box">
                        <span class="icon"></span>
                        <input type="text" name="username" required>
                        <label>Username</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"></span>
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <div class="remember-forgot">
                        <label><input type="checkbox">Remember me</label>
                        <a href="#">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn">เข้าสู่ระบบ</button>
                    <div class="login-register">
                        <p>หากยังไม่สมัครบัญชีโปรด <a href="#" class="register-link">สมัครสมาชิก</a></p>
                    </div>
                </form>
            </div>

            <div class="form-box register">
                <h2>สมัครสมาชิก</h2>
                <form action="register.php" method="POST">
                    <div class="input-box">
                        <span class="icon"></span>
                        <input type="text" name="username" required>
                        <label>Username</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"></span>
                        <input type="text" name="email" required>
                        <label>Email</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"></span>
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <div class="remember-forgot">
                        <label><input type="checkbox">agree to the terms & condition</label>
                    </div>
                    <button type="submit" class="btn">ส่งข้อมูล</button>
                    <div class="login-register">
                        <p>โปรดตรวจสอบความเรียบร้อยก่อนกดส่งข้อมูล <a href="#" class="login-link">เข้าสู่ระบบ</a></p>
                    </div>
                </form>
            </div>

            <!-- Profile popup (inside wrapper to reuse styles/close behavior) -->
            <div class="form-box profile" style="display:none;">
                <h2 style="text-align:center;">โปรไฟล์ของฉัน</h2>
                <div style="text-align:center;padding:8px 0 18px 0;border-bottom:1px solid #eee;">
                    <img src="img/หน้าแรก/USER.png" alt="USER" style="width:84px;height:84px;object-fit:cover;border-radius:50%;display:block;margin:6px auto;">
                    <div style="margin-top:10px;color:#7a5f57;font-weight:600;letter-spacing:1px;">
                        <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'USER'; ?>
                    </div>
                </div>
                <ul style="list-style:none;padding:0;margin:0;">
                                        <li><a href="edit_profile.php" style="padding:14px; text-decoration: none; color: #333; ">แก้ไขโปรไฟล์</a></li>
                    <li><a href="order_history.php" style="padding:14px;text-decoration: none; color: #333; ">ประวัติการสั่งซื้อ</a></li> 
                </ul>
                <div style="text-align:center;padding:12px 0;">
                    <a href="logout.php" style="color:#c66;text-decoration:none;font-weight:600;">ออกจากระบบ</a>
                </div>
            </div>
        </div>




        <!-- Section Content -->
        <div class="content">
            <div class="content-hero">
                <div class="img-higit">
                    <img src="img/หน้าแรก/ไฮไลท์.png" alt="">
                    <!-- <h3>HIGLIGHT of the MONTH</h3> -->
                </div>
            </div>
            <div class="img-coffee">
                <img src="img/หน้าแรก/p1.png" alt="">
                <img src="img/หน้าแรก/p2.png" alt="">
            </div>
            <!-- New popup trigger -->
            <!-- <div style="margin:18px 0;">
                <p><a href="#" id="popupNewLink">popup New</a></p>
            </div> -->
        </div>
        <!--End Section Content -->
        <footer>
            <div class="footer-content">
                <!-- โลโก้ -->
                <div class="footer-logo">
                    <img src="img/ตกแต่ง.png" alt="Coffee Beans">
                </div>

                <!-- ข้อความ -->
                <p class="policy-link"><a href="#">Personal Data Protection Policy.</a></p>

                <!-- Social -->
                <div class="social">
                    <p>Follow us:</p>
                    <div class="social-icons">
                        <a href="#"><img src="img/หน้าแรก/logo social/fb.png" alt="LINE"></a>
                        <a href="#"><img src="img/หน้าแรก/logo social/ig.png" alt="Instagram"></a>
                        <a href="#"><img src="img/หน้าแรก/logo social/ln.png" alt="Facebook"></a>
                    </div>
                </div>
            </div>

            <!-- Footer Bar -->
            <div class="bottom-bar">
                Copyright©2024 by Cobbow ltd., (FaKae) all right reserved.
                <!-- <p><a href="logout.php">ออกจากระบบ</a></p> -->
            </div>
        </footer>
    </div>

    <script>
        // expose login state to client-side script
        window.isLoggedIn = <?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>;
    </script>
    <script src="app.js"></script>
    <script>
        // If redirected with ?show=profile, open the profile popup automatically
        (function() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('show') === 'profile') {
                const wrap = document.querySelector('.wrapper');
                if (wrap) {
                    wrap.classList.add('active-popup');
                    wrap.querySelectorAll('.form-box').forEach(f => f.style.display = 'none');
                    // Do not automatically display the profile box even if ?show=profile is present
                    // const prof = wrap.querySelector('.form-box.profile');
                    // if (prof) prof.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                    // Remove query param from URL so refresh doesn't reopen it
                    if (window.history && window.history.replaceState) {
                        const url = new URL(window.location.href);
                        url.searchParams.delete('show');
                        window.history.replaceState({}, document.title, url.toString());
                    }
                }
            }
        })();
    </script>
    <?php
    // Show simple messages after redirects
    if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    }
    if (isset($_GET['error'])) {
        $err = $_GET['error'];
        // if ($err === 'empty') echo '<div class="msg error">กรุณากรอกข้อมูลให้ครบถ้วน</div>';
        // if ($err === 'wrong_password') echo '<div class="msg error">รหัสผ่านไม่ถูกต้อง</div>';
        // if ($err === 'not_found') echo '<div class="msg error">ไม่พบบัญชีผู้ใช้</div>';
    }
    ?>
</body>

</html>