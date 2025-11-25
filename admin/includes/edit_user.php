<?php 

    if(isset($_GET['edit_user'])){
        $the_users_id = $_GET['edit_user'];

        $query = "SELECT * FROM haberler WHERE id = $the_users_id";
        $select_users = mysqli_query($connection, $query);
        while($row = mysqli_fetch_assoc($select_users)){
            $id = $row["id"];
            $haber_basligi = $row["haber_basligi"];
            $summary = $row["summary"];
            $content = $row["content"];
            $resim = $row["resim"];
            
        }
    }

    if(isset($_POST['edit_user'])){
        $haber_basligi = mysqli_real_escape_string($connection, $_POST['haber_basligi']);
        $summary = mysqli_real_escape_string($connection, $_POST['summary']);
        $content = mysqli_real_escape_string($connection, $_POST['content']);

        $upload_dir = "uploads_image/";
        $pdf_dir = "pdf/";

        $resim = basename($_FILES['resim']['name']);
        $resim_path = $upload_dir . $resim;
        move_uploaded_file($_FILES['resim']['tmp_name'], $resim_path);      

        $query = "UPDATE haberler SET ";
        $query .= "haber_basligi = '{$haber_basligi}', ";
        $query .= "summary = '{$summary}', ";
        $query .= "content = '{$content}', ";
        $query .= "resim = '{$resim_path}' ";
        $query .= "WHERE id = '{$the_users_id}' ";

        $edit_user_query = mysqli_query($connection, $query);

        comfirm($edit_user_query);
        // header("Location: users.php");
        echo '<meta http-equiv="refresh" content="0;url=users.php">';
        exit;




    }



?>


<form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="title">Haber Başlığı</label>    
        <input required type="text" class="form-control" value="<?php echo $haber_basligi; ?>" name="haber_basligi">
    </div>
    <div class="form-group">
        <label for="user_message">Özet</label>
        <textarea required class="form-control" name="summary"  rows="5" ><?php echo $summary ?></textarea>
    </div>
        <div class="form-group">
        <label for="user_message">İçerik</label>
        <textarea required class="form-control" name="content"  rows="5" ><?php echo $content ?></textarea>
    </div>
    <div class="form-group">
        <label style="width:90px;" for="post_image">Resim</label>
        <input required type="file" name="resim">
    </div>
    <div class="form-group">
        <input type="submit" class="btn btn-primary" name="edit_user" value="Haberi Düzenle">

    </div>
</form>



