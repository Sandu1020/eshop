<?php

include "connection.php";

$cid = $_GET["cid"];

$brand_rs = Database::search("SELECT * FROM `category_has_brand`INNER JOIN `brand` 
ON category_has_brand.brand_brand_id=brand.brand_id WHERE `category_cat_id`='" . $cid . "'");

$brand_num = $brand_rs->num_rows;

for ($x = 0; $x < $brand_num; $x++) {
    $brand_data = $brand_rs->fetch_assoc();
?>
    <option value="<?php echo $brand_data["brand_id"]; ?>">
        <?php echo $brand_data["brand_name"]; ?>
    </option>

<?php

}

?>










