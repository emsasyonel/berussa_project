<?php
function comfirm($result){
    global $connection;
    if(!$result){
        die("QUERY FAILED" . mysqli_error($connection));
    }
}



function insert_categories(){
    global $connection;

    if(isset($_POST['submit'])){
        // Güvenli kontrol: isset ile var mı kontrol ediyoruz
        $cat_title = isset($_POST['isim']) ? trim($_POST['isim']) : '';

        if($cat_title === ''){
            echo "<div style='color:red;'>Bu alan boş bırakılamaz.</div>";
        } else {
            // Doğru SQL söz dizimi
            $query = "INSERT INTO category (isim) VALUES ('$cat_title')";
            $create_category_query = mysqli_query($connection, $query);

            if(!$create_category_query){
                die("Sorgu Hatası: " . mysqli_error($connection));
            }
        }
    }
}

function findAllCategories(){
    global $connection;
    $query = "SELECT * FROM category";
    $select_categories = mysqli_query($connection, $query);
    
    while($row = mysqli_fetch_assoc($select_categories)){
        $cat_id = $row['id'];
        $cat_title = $row['isim'];
        
        echo "<tr>";
        echo "<td>{$cat_id}</td>";
        echo "<td>{$cat_title}</td>";
        echo "<td><a href='categories.php?delete={$cat_id}'>Sil</a></td>";
        echo "<td><a href='categories.php?edit={$cat_id}'>Düzenle</a></td>";
        echo "</tr>";
    }

}

function deleteCategories(){
    global $connection;
    if(isset($_GET['delete'])){
        $the_cat_id = $_GET['delete'];
        $query = "DELETE FROM category WHERE id = {$the_cat_id}";
        $delete_query = mysqli_query($connection, $query);
        // header("Location: categories.php");
    }


}








?>