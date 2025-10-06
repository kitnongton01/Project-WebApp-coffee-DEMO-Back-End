<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js">
    </script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>สั่งเครื่องดื่ม</title>
</head>

<body>
    <?php session_start(); ?>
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
            <!-- Profile popup (copied from index.php) -->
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

        <!-- Section Shop -->
        <div class="shop">
            <h3 style="display:inline-block; vertical-align:middle;">เมนูแนะนำ</h3>
            <button id="cartBtn"
                style="background:none; border:none; outline:none; cursor:pointer; margin-left:10px; margin-right: 10px; vertical-align:middle;">
                <img src="img/สั่งเมนู/ตะกร้า.png" alt="Cart" style="width:50px; height:50px; vertical-align:middle;">
                <span id="cartBadge">0</span>
            </button>
            <!-- Popup ตะกร้าสินค้า -->
            <div class="popup-cart modal" id="popupCart" style="display:none;">
                <div class="popup-cart-content modal-content">
                    <span class="popup-cart-close modal-close" id="popupCartClose">&times;</span>
                    <h2 class="popup-title">ตะกร้าของฉัน</h2>
                    <div class="popup-cart-list" id="cartList">
                        <!-- รายการสินค้าในตะกร้าจะแสดงที่นี่ -->
                    </div>
                    <template id="cartItemTemplate">
                        <div class="cart-item" data-id="">
                            <div class="cart-item-img">
                                <img src="" alt="">
                            </div>
                            <div class="cart-item-info">
                                <div class="cart-item-name"></div>
                                <div class="cart-item-type"></div>
                                <div class="cart-item-detail"></div>
                            </div>
                            <div class="cart-item-price"></div>
                            <button class="cart-item-remove">&times;</button>
                        </div>
                    </template>
                    <div class="popup-cart-total-row">
                        <span>ยอดชำระรวมทั้งหมด </span><span id="cartTotal" style="color:#c44; font-weight:bold;">0
                            บาท</span>
                    </div>
                    <div class="popup-cart-pay-label">ชำระแบบ</div>
                    <div class="popup-cart-pay-row">
                        <button class="popup-cart-pay-btn active" type="button" data-method="cash">
                            <img src="img/สั่งเมนู/ชำระ/Bribery.png" alt="เงินสด"
                                style="width:40px; height:40px; display:block; margin:0 auto 4px;">
                            เงินสด
                        </button>
                        <button class="popup-cart-pay-btn" type="button" data-method="promptpay">
                            <img src="img/สั่งเมนู/ชำระ/Prepaid Recharge.png" alt="พร้อมเพย์"
                                style="width:32px; height:32px; display:block; margin:0 auto 4px;">
                            พร้อมเพย์
                        </button>
                    </div>
                    <button class="popup-cart-confirm-btn" id="cartConfirmBtn" disabled>ยืนยัน</button>
                </div>
            </div>
        </div>

        <!-- Popup รายละเอียดสินค้า -->
        <div class="popup-product modal" id="popupProduct" style="display:none;">
            <div class="popup-product-content modal-content">
                <span class="popup-product-close modal-close" id="popupProductClose">&times;</span>
                <h2 class="popup-title">รายละเอียด</h2>
                <div class="popup-img-box">
                    <img src="img/สั่งเมนู/เมนู/Americano.png" alt="Americano" class="popup-product-img">
                </div>
                <div class="popup-product-name">Americano</div>
                <div class="popup-product-price-row">
                    <button class="popup-product-price-btn active" type="button">ร้อน 50 บาท</button>
                    <button class="popup-product-price-btn" type="button">เย็น 55 บาท</button>
                </div>
                <div class="popup-product-detail-label">รายละเอียดเพิ่มเติม <span
                        style="font-size:12px;color:#aaa;">เช่น ระดับความหวาน, ไม่เอาเจลลี่ เป็นต้น</span></div>
                <input class="popup-product-detail-input" type="text" placeholder="">
                <button class="popup-product-add-btn">เพิ่ม</button>
            </div>
        </div>

        <!-- Confirmation modal -->
        <div id="confirmModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="modal-close" id="confirmClose">&times;</span>
                <h3 id="confirmTitle">ยืนยันการลบ</h3>
                <p id="confirmMessage">คุณต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?</p>
                <div style="text-align:right;margin-top:12px;">
                    <button id="confirmCancel" style="margin-right:8px;">ยกเลิก</button>
                    <button id="confirmOk" style="background:#c44;color:#fff;border:none;padding:8px 12px;">ลบ</button>
                </div>
            </div>
        </div>
        <div class="slider-container">

            <div class="slider no-slider" id="cardSlider">
                <div class="card">
                    <img src="img/สั่งเมนู/เมนู/Mint Mocha.png" alt="Mint Mocha">
                    <div class="textcard">
                        <h3>&nbsp; Mint &nbsp; Mocha</h3>
                        <p>เย็น 60 บาท</p>
                        <a href="#">เพิ่ม</a>
                    </div>
                </div>
                <div class="card"><img src="img/สั่งเมนู/เมนู/Orange Americano.png" alt="">
                    <div class="textcard">
                        <h3>Orange Americano</h3>
                        <p>เย็น 60 บาท</p>
                        <a href="#">เพิ่ม</a>
                    </div>
                </div>
                <div class="card"><img src="img/สั่งเมนู/เมนู/aren latte coffee.png" alt="">
                    <div class="textcard">
                        <h3>aren latte coffee</h3>
                        <p>เย็น 70 บาท</p>
                        <a href="#">เพิ่ม</a>
                    </div>
                </div>
                <div class="card"><img src="img/สั่งเมนู/เมนู/brown sugar coffe.png" alt="">
                    <div class="textcard">
                        <h3>brown sugar coffe</h3>
                        <p>เย็น 65 บาท</p>
                        <a href="#">เพิ่ม</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="shop">
            <h3>เมนูกาแฟ</h3>
        </div>
        <div class="list-menu">
            <div class="slider-container">

                <div class="slider no-slider" id="cardSlider">
                    <div class="card"><img src="img/สั่งเมนู/เมนู/Americano.png" alt="">
                        <div class="textcard">
                            <h3>Americano</h3>
                            <p>ร้อน 40 บาท</p>
                            <p>เย็น 55 บาท</p>
                            <a href="#">เพิ่ม</a>
                        </div>
                    </div>
                    <div class="card"><img src="img/สั่งเมนู/เมนู/Macchiato.png" alt="">
                        <div class="textcard">
                            <h3>Macchiato</h3>
                            <p>ร้อน 60 บาท</p>
                            <p>เย็น 70 บาท</p>
                            <a href="#">เพิ่ม</a>
                        </div>
                    </div>
                    <div class="card"><img src="img/สั่งเมนู/เมนู/Latte.png" alt="">
                        <div class="textcard">
                            <h3>Latte</h3>
                            <p>ร้อน 50 บาท</p>
                            <p>เย็น 60 บาท</p>
                            <a href="#">เพิ่ม</a>
                        </div>
                    </div>
                    <div class="card"><img src="img/สั่งเมนู/เมนู/Espresso.png" alt="">
                        <div class="textcard">
                            <h3>Espresso</h3>
                            <p>ร้อน 40 บาท</p>
                            <p>เย็น 50 บาท</p>
                            <a href="#">เพิ่ม</a>
                        </div>
                    </div>
                    <div class="card"><img src="img/สั่งเมนู/เมนู/Cappuccino.png" alt="">
                        <div class="textcard">
                            <h3>Cappuccino</h3>
                            <p>ร้อน 40 บาท</p>
                            <p>เย็น 55 บาท</p>
                            <a href="#">เพิ่ม</a>
                        </div>
                    </div>
                    <div class="card"><img src="img/สั่งเมนู/เมนู/Mocha.png" alt="">
                        <div class="textcard">
                            <h3>Mocha</h3>
                            <p>ร้อน 50 บาท</p>
                            <p>เย็น 60 บาท</p>
                            <a href="#">เพิ่ม</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <hr style="margin: 3rem 0 10rem;">
        <!-- End Section Shop -->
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
            </div>
        </footer>
    </div>


    </div>
    <script>
        // expose login state to client-side script
        window.isLoggedIn = <?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>;
    </script>
    <script src="app.js"></script>
    <style>
        /* Modal centering */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .modal-content {
            background: #fff;
            padding: 18px;
            border-radius: 8px;
            max-width: 520px;
            width: 90%;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .modal-close {
            cursor: pointer;
            position: absolute;
            right: 12px;
            top: 8px;
            font-size: 20px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
            position: relative;
        }

        .cart-item-img {
            width: 60px;
            height: 60px;
            margin-right: 10px;
        }

        .cart-item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: bold;
            margin-bottom: 4px;
        }

        .cart-item-type {
            font-size: 0.9em;
            color: #666;
        }

        .cart-item-detail {
            font-size: 0.8em;
            color: #999;
        }

        .cart-item-price {
            font-weight: bold;
            color: #c44;
            margin: 0 10px;
        }

        .cart-item-remove {
            background: none;
            border: none;
            color: #666;
            font-size: 20px;
            cursor: pointer;
            padding: 0 6px;
        }

        .cart-item-remove:hover {
            color: #c44;
        }

        #cartBadge {
            background: #c44;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            position: absolute;
            top: 9px;
            right: 2px;
        }

        #cartBtn {
            position: relative;
        }
    </style>
    <script>
        // If redirected with ?show=profile, open the profile popup automatically (same behavior as index.php)
        (function() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('show') === 'profile') {
                const wrap = document.querySelector('.wrapper');
                if (wrap) {
                    wrap.classList.add('active-popup');
                    wrap.querySelectorAll('.form-box').forEach(f => f.style.display = 'none');
                    // const prof = wrap.querySelector('.form-box.profile');
                    // if (prof) prof.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                    if (window.history && window.history.replaceState) {
                        const url = new URL(window.location.href);
                        url.searchParams.delete('show');
                        window.history.replaceState({}, document.title, url.toString());
                    }
                }
            }
        })();
    </script>
    <script>
        // Cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            const cartBtn = document.getElementById('cartBtn');
            const cartPopup = document.getElementById('popupCart');
            const cartClose = document.getElementById('popupCartClose');
            const cartList = document.getElementById('cartList');
            const cartTotal = document.getElementById('cartTotal');
            const cartBadge = document.getElementById('cartBadge');
            const itemTemplate = document.getElementById('cartItemTemplate');

            // Load cart on page load
            loadCart();

            // Toggle cart popup
            cartBtn.addEventListener('click', () => {
                cartPopup.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });

            cartClose.addEventListener('click', () => {
                cartPopup.style.display = 'none';
                document.body.style.overflow = '';
            });

            // Handle add to cart clicks
            document.querySelectorAll('.card a').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const card = btn.closest('.card');
                    const img = card.querySelector('img').src;
                    const name = card.querySelector('h3').textContent;
                    const prices = card.querySelectorAll('p');
                    let type, price;

                    if (prices.length > 1) {
                        // Show popup for hot/cold selection
                        const popup = document.getElementById('popupProduct');
                        const popupImg = popup.querySelector('.popup-product-img');
                        const popupName = popup.querySelector('.popup-product-name');
                        const priceButtons = popup.querySelectorAll('.popup-product-price-btn');
                        const detailInput = popup.querySelector('.popup-product-detail-input');
                        const addButton = popup.querySelector('.popup-product-add-btn');

                        popupImg.src = img;
                        popupName.textContent = name;

                        // Update price buttons with proper price extraction
                        prices.forEach((p, i) => {
                            if (priceButtons[i]) {
                                // Keep original text for display
                                priceButtons[i].textContent = p.textContent;
                                // Store numeric price as data attribute
                                const priceMatch = p.textContent.match(/(\d+)\s*บาท/);
                                if (priceMatch) {
                                    priceButtons[i].dataset.price = priceMatch[1];
                                }
                            }
                        });

                        popup.style.display = 'flex';
                        document.body.style.overflow = 'hidden';

                        // Handle add from popup
                        const handleAdd = () => {
                            const activePrice = popup.querySelector('.popup-product-price-btn.active');
                            const type = activePrice.textContent.includes('ร้อน') ? 'ร้อน' : 'เย็น';
                            const price = parseInt(activePrice.dataset.price);
                            const detail = detailInput.value;

                            if (!price || price <= 0) {
                                alert('ราคาไม่ถูกต้อง');
                                return;
                            }

                            addToCart(name, type, price, detail, img);
                            popup.style.display = 'none';
                            document.body.style.overflow = '';
                            addButton.removeEventListener('click', handleAdd);
                        };

                        addButton.addEventListener('click', handleAdd);

                        // Toggle price button active state
                        priceButtons.forEach(btn => {
                            btn.addEventListener('click', () => {
                                priceButtons.forEach(b => b.classList.remove('active'));
                                btn.classList.add('active');
                            });
                        });

                    } else {
                        // Single price item - add directly
                        const priceMatch = prices[0].textContent.match(/(\d+)\s*บาท/);
                        if (!priceMatch) {
                            alert('ราคาไม่ถูกต้อง');
                            return;
                        }
                        type = prices[0].textContent.includes('ร้อน') ? 'ร้อน' : 'เย็น';
                        price = parseInt(priceMatch[1]);

                        if (!price || price <= 0) {
                            alert('ราคาไม่ถูกต้อง');
                            return;
                        }

                        addToCart(name, type, price, '', img);
                    }
                });
            });

            // Close product popup
            document.getElementById('popupProductClose').addEventListener('click', () => {
                document.getElementById('popupProduct').style.display = 'none';
                document.body.style.overflow = '';
            });

            // Handle payment method selection
            document.querySelectorAll('.popup-cart-pay-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.popup-cart-pay-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    document.getElementById('cartConfirmBtn').disabled = false;
                });
            });

            // Functions
            function addToCart(name, type, price, detail, img) {
                const data = new FormData();
                data.append('product_name', name);
                data.append('product_type', type);
                data.append('product_detail', detail);
                data.append('product_img', img);
                data.append('price', price);

                fetch('add_to_cart.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            loadCart(); // Refresh cart display
                        } else {
                            alert('Failed to add item: ' + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }

            function loadCart() {
                fetch('get_cart.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            cartList.innerHTML = '';
                            data.items.forEach(item => {
                                const template = itemTemplate.content.cloneNode(true);
                                const cartItem = template.querySelector('.cart-item');
                                cartItem.dataset.id = item.id;

                                const img = cartItem.querySelector('img');
                                img.src = item.product_img;
                                img.alt = item.product_name;

                                cartItem.querySelector('.cart-item-name').textContent = item.product_name;
                                cartItem.querySelector('.cart-item-type').textContent = item.product_type;
                                cartItem.querySelector('.cart-item-detail').textContent = item.product_detail || '';
                                cartItem.querySelector('.cart-item-price').textContent = item.price + ' บาท';

                                // Add remove button handler
                                cartItem.querySelector('.cart-item-remove').addEventListener('click', () => removeFromCart(item.id));

                                cartList.appendChild(template);
                            });

                            cartTotal.textContent = data.total + ' บาท';
                            cartBadge.textContent = data.items.length;
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Confirmation modal handlers
            let pendingRemoveId = null;
            const confirmModal = document.getElementById('confirmModal');
            const confirmOk = document.getElementById('confirmOk');
            const confirmCancel = document.getElementById('confirmCancel');
            const confirmClose = document.getElementById('confirmClose');

            function showConfirm(id, title, message) {
                pendingRemoveId = id;
                document.getElementById('confirmTitle').textContent = title || 'ยืนยัน';
                document.getElementById('confirmMessage').textContent = message || 'คุณต้องการทำรายการนี้หรือไม่?';
                confirmModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function hideConfirm() {
                pendingRemoveId = null;
                confirmModal.style.display = 'none';
                document.body.style.overflow = '';
            }

            confirmCancel.addEventListener('click', hideConfirm);
            confirmClose.addEventListener('click', hideConfirm);

            confirmOk.addEventListener('click', function() {
                if (!pendingRemoveId) return hideConfirm();
                const data = new FormData();
                data.append('id', pendingRemoveId);

                fetch('remove_cart_item.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideConfirm();
                        if (data.success) {
                            loadCart(); // Refresh cart display
                        } else {
                            alert('Failed to remove item: ' + data.message);
                        }
                    })
                    .catch(error => {
                        hideConfirm();
                        console.error('Error:', error);
                    });
            });

            // Called by remove buttons
            function removeFromCart(id) {
                showConfirm(id, 'ยืนยันการลบ', 'คุณแน่ใจว่าจะลบสินค้านี้ออกจากตะกร้า?');
            }

            // Wire checkout button
            document.getElementById('cartConfirmBtn').addEventListener('click', function() {
                // Disable to prevent double-submit
                this.disabled = true;
                // determine selected payment method
                const sel = document.querySelector('.popup-cart-pay-btn.active');
                const paymentMethod = sel ? sel.getAttribute('data-method') : 'unknown';
                const data = new FormData();
                data.append('payment_method', paymentMethod);

                fetch('checkout.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.disabled = false;
                        if (data.success) {
                            alert('ชำระเรียบร้อย รายการของคุณถูกบันทึก');
                            loadCart();
                            document.getElementById('popupCart').style.display = 'none';
                        } else {
                            alert('Checkout failed: ' + data.message);
                        }
                    })
                    .catch(err => {
                        this.disabled = false;
                        console.error(err);
                        alert('เกิดข้อผิดพลาดในการชำระ');
                    });
            });
        });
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