<section class="pages-banner" style="width: 100%;height: 60vh;display: flex;justify-content: center;align-items: center;background-image: linear-gradient(rgba(0, 0, 0, 0.527), rgba(0, 0, 0, 0.5)), url('assets/images/banner.jpg');background-repeat: no-repeat;background-size: cover;">
    <div class="row">
        <div class="col-12">
            <div class="banner-content">
                <!-- Head Title-->
                <?php
                $curPageName = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
                $conn = openConn();
                $title_sql = "SELECT title from menu where url = '$curPageName'";
                $stmt_title = $conn->prepare($title_sql);
                $stmt_title->execute();
                $row_title = $stmt_title->fetch(PDO::FETCH_ASSOC); ?>
                <h3><?php 
                echo $row_title['title']; ?></h3>
            </div>
        </div>
    </div>
</section>