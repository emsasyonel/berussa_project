<?php 
    if(isset($_POST['create_user'])){
        // $user_id = mysqli_real_escape_string($connection, $_POST['user_id']);
        $haber_basligi = mysqli_real_escape_string($connection, $_POST['haber_basligi']);
        $summary = mysqli_real_escape_string($connection, $_POST['summary']);
        $content = mysqli_real_escape_string($connection, $_POST['content']);

        $upload_dir = "uploads_image/";
        $pdf_dir = "pdf/";

        $resim = basename($_FILES['resim']['name']);
        $resim_path = $upload_dir . $resim;
        move_uploaded_file($_FILES['resim']['tmp_name'], $resim_path);

        // $post_date = date('d-m-y');
      


        $query = "INSERT INTO haberler(haber_basligi, summary, content, resim)";
        $query .= "VALUES( '{$haber_basligi}','{$summary}','{$content}','{$resim_path}')";

        $create_user_query = mysqli_query($connection, $query); 

        comfirm($create_user_query);

        echo "User Created: " . " " . "<a href='users.php'>View Users</a>";

    }




?>


<form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="title">Haber Başlığı</label>    
        <input type="text" class="form-control" name="haber_basligi">
    </div>
    <div class="form-group">
        <label for="user_message">Özet</label>
        <textarea class="form-control" name="summary" rows="5" placeholder="Özet içeriği buraya yazınız.."></textarea>
    </div>
        <div class="form-group">
        <label for="user_message">İçerik</label>
        <textarea class="form-control" name="content" rows="5" placeholder="Geniş içeriği buraya yazınız.."></textarea>
    </div>
    <div class="form-group">
        <label style="width:90px;" for="post_image">Resim</label>
        <input type="file" name="resim">
    </div>
    <div class="form-group">
        <input type="submit" class="btn btn-primary" name="create_user" value="Haber Ekle">

    </div>
</form>