<?php
$curPageName = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
$conn = openConn();
$title_sql = "SELECT * from menu where url = '$curPageName'";
$stmt_title = $conn->prepare($title_sql);
$stmt_title->execute();
$row_title = $stmt_title->fetch(PDO::FETCH_ASSOC); ?>

<section class="pages-banner"
    style="width: 100%;height: 50vh;display: flex;justify-content: center;align-items: center;background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('upload/menu/<?php echo $row_title['image'];?>');background-repeat: no-repeat;  background-size: cover;">
 
    <div class="row">
        <div class="col-12">
            <div class="banner-content">

                <h3>
                    <?php
                echo $row_title['title']; ?>
                </h3>
            </div>
        </div>
    </div>
</section>