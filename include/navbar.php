<?php
include 'connection/dbconnection.php';
?>

<nav>
    <input id="nav-toggle" type="checkbox">
    <div class="logo"><img src="assets/images/whevents and photography.png" alt="" width="220px"></div>
    <ul class="links">
        <?php
            $conn = OpenConn();
            $result = $conn->prepare("SELECT * FROM menu");
            $result->execute();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            ?>
        <li><a href="<?php echo $row['url']; ?>">
                <?php echo $row['title']; ?>
            </a></li>
        <?php } ?>
    </ul>
    <label for="nav-toggle" class="icon-burger">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </label>
</nav>