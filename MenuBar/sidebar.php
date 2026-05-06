<style>
    .show1 {
        display: block;
    }

    ul {
        list-style-type: none;
    }

    ul ul {
        display: none;
        padding-left: 20px;
    }

    li {
        margin: 10px 0;
    }

    a {
        text-decoration: none;
        color: black;
        cursor: pointer;
    }

    .userSubmenu {
        padding-left: 50px;
    }
</style>
<div class="left">
    <div class="bgg1">
        <h1 id="ims1">IMS</h1>
        <div id="mona">
            <img id="img1" src="IMG/me1.jpg" width="75px" height="75px">
            <p id="mona1">
                <?php
                echo $username = $_SESSION["username"];
                ?>
            </p>
        </div>
        <hr style="width: 348px; margin-top: 16px;">
    </div>
    <div id="bgg2">
        <ul class="asd">
            <li>
                <a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i>DASHBOARD</a>
            </li>
            <li>
                <a href="report.php"><i class="fa-solid fa-file"></i>REPORT</a>
            </li>
            <li>
                <a href=""><i class="fa-solid fa-cart-shopping"></i>MY ORDER</a>
            </li>


            <li>
                <a href="" class="userToggle"><i class="fa-solid fa-tag"></i> PRODUCT
                    <i class="fa-solid fa-angle-left" id="arrowIcon"></i></a>
                <ul class="userSubmenu">
                    <li><a href="product-add.php"><i class="fa fa-circle-o"></i> Add Product</a></li>
                    <li><a href="list-of-product.php"><i class="fa fa-circle-o"></i> View Product</a></li>
                </ul>

            </li>

            <li>
                <a href="" class="userToggle">
                    <i class="fa-solid fa-truck-field"></i>SUPPLIER<i class="fa-solid fa-angle-left"
                        class="arrowIcon"></i>
                </a>
                <ul class="userSubmenu">
                    <li><a href="supplier-add.php"><i class="fa fa-circle-o"></i> Add Supplier</a></li>
                    <li><a href="list-of-suppliers.php"><i class="fa fa-circle-o"></i> View Supplier</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="userToggle" class="arrowIcon">
                    <i class="fa-solid fa-cart-shopping"></i>PURCHASE ORDER
                    <i class="fa-solid fa-angle-left"></i>
                </a>
                <ul class="userSubmenu">
                    <li><a href="#"><i class="fa fa-circle-o"></i> Add Us</a></li>
                    <li><a href="#"><i class="fa fa-circle-o"></i> View Us</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="userToggle">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>USER<i class="fa-solid fa-angle-left" class="arrowIcon"></i></span>
                </a>
                <ul class="userSubmenu">
                    <li><a href="user-add.php"><i class="fa fa-circle-o"></i> Add User</a></li>
                    <li><a href="view-user.php"><i class="fa fa-circle-o"></i> View User</a></li>
                </ul>
            </li>
        </ul>
    </div>
</div>
<script>
    const toggles = document.querySelectorAll('.userToggle');

    toggles.forEach(function (toggle) {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();

            // Find the submenu next to the clicked toggle
            const submenu = this.nextElementSibling;

            // Find the icon inside the clicked toggle
            const icon = this.querySelector('.fa-angle-left') || this.querySelector('.fa-angle-down');

            if (submenu) {
                submenu.classList.toggle('show1');
            }
            if (icon) {
                icon.classList.toggle('fa-angle-left');
                icon.classList.toggle('fa-angle-down');
            }
        });
    });
</script>