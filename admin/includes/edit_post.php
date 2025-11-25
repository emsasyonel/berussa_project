<?php 

    if(isset($_GET['p_id']) && isset($_GET['table']))
    $the_post_id = (int)$_GET['p_id'];
    $table = $_GET['table'];

    $allowed_tables = ['kasalar', 'kapaklar', 'konteyner', 'palet', 'mobil_rack', 'aksesuarlar'];

    if(!in_array($table, $allowed_tables)){
        die("Geçersiz Tablo!!");
    }

    $query = "SELECT * FROM $table WHERE id = $the_post_id";
    $edit_urunler = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($edit_urunler);

    $id = $row['id'];
    $isim = $row['isim'];
    $kod = $row['kod'];
    $resim = $row['resim'];
    $malzeme = $row['malzeme'];
    $dis_boyutlar = $row['dis_boyutlar'];
    $ic_boyutlar = $row['ic_boyutlar'];
    $renk = $row['renk'];
    $kullanim_alani = $row['kullanim_alani'];
    $brosur = $row['brosur'];
    $resim2 = $row['resim2'];
    $resim3 = $row['resim3'];
    $resim4 = $row['resim4'];

    if(isset($_POST['edit_post']) && isset($table)){
    
        $isim = mysqli_real_escape_string( $connection, $_POST['isim']);
        $kod = mysqli_real_escape_string( $connection, $_POST['kod']);

        $upload_dir = "uploads_image/";
        $pdf_dir = "pdf/";

        if (!empty($_FILES['resim']['name'])) {
            $resim = basename($_FILES['resim']['name']);
            $resim_path = $upload_dir . $resim;
            move_uploaded_file($_FILES['resim']['tmp_name'], $resim_path);
        } else {
            $resim = $row['resim'];
            $resim_path = $upload_dir . $resim;
        }

        if (!empty($_FILES['resim2']['name'])) {
            $resim2 = basename($_FILES['resim2']['name']);
            $resim_path2 = $upload_dir . $resim2;
            move_uploaded_file($_FILES['resim2']['tmp_name'], $resim_path2);
        } else {
            $resim2 = $row['resim2'];
            $resim_path2 = $upload_dir . $resim2;
        }

        if (!empty($_FILES['resim3']['name'])) {
            $resim3 = basename($_FILES['resim3']['name']);
            $resim_path3 = $upload_dir . $resim3;
            move_uploaded_file($_FILES['resim3']['tmp_name'], $resim_path3);
        } else {
            $resim3 = $row['resim3'];
            $resim_path3 = $upload_dir . $resim3;
        }

        if (!empty($_FILES['resim4']['name'])) {
            $resim4 = basename($_FILES['resim4']['name']);
            $resim_path4 = $upload_dir . $resim4;
            move_uploaded_file($_FILES['resim4']['tmp_name'], $resim_path4);
        } else {
            $resim4 = $row['resim4'];
            $resim_path4 = $upload_dir . $resim4;
        }

        if (!empty($_FILES['brosur']['name'])) {
            $brosur = basename($_FILES['brosur']['name']);
            $brosur_path = $pdf_dir . $brosur;
            move_uploaded_file($_FILES['brosur']['tmp_name'], $brosur_path);
        } else {
            $brosur = $row['brosur'];
            $brosur_path = $pdf_dir . $brosur;
        }

        $malzeme = mysqli_real_escape_string( $connection, $_POST['malzeme']);
        $dis_boyutlar = mysqli_real_escape_string( $connection, $_POST['dis_boyutlar']);
        $ic_boyutlar = mysqli_real_escape_string( $connection, $_POST['ic_boyutlar']);
        $renk = mysqli_real_escape_string( $connection, $_POST['renk']);
        $kullanim_alani = mysqli_real_escape_string( $connection, $_POST['kullanim_alani']);



        $query = "UPDATE $table SET ";
        $query .= "isim = '{$isim}', ";
        $query .= "kod = '{$kod}', ";
        $query .= "resim = '{$resim_path}', ";
        $query .= "malzeme = '{$malzeme}', ";
        $query .= "dis_boyutlar = '{$dis_boyutlar}', ";
        $query .= "ic_boyutlar = '{$ic_boyutlar}', ";
        $query .= "renk = '{$renk}', ";
        $query .= "kullanim_alani = '{$kullanim_alani}', ";
        $query .= "brosur = '{$brosur_path}', ";
        $query .= "resim2 = '{$resim_path2}', ";
        $query .= "resim3 = '{$resim_path3}', ";
        $query .= "resim4 = '{$resim_path4}' ";

        $query .= "WHERE id = '{$the_post_id}' ";

        $update_post = mysqli_query($connection, $query);
        comfirm($update_post); 
        header("Location: posts.php");


    }

?>

<form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="title">İsim</label>
        <input value="<?php echo $isim; ?>" type="text" class="form-control" name="isim">
    </div>
    <div class="form-group">
        <select name="post_category" id="">
            <?php
            
                $query = "SELECT * FROM category";
                $select_query = mysqli_query($connection, $query);

                comfirm($select_query);

                while($row = mysqli_fetch_assoc($select_query)) {
                    $cat_id = $row["id"];
                    $cat_title = $row["isim"];

                    $selected = ($cat_title == $table) ? 'selected' : '';

                    echo "<option value='{$cat_id}' {$selected}>{$cat_title}</option>";
                }
            
            ?>
        </select>
    </div>
    <div class="form-group">
        <label for="post_category">Kod</label>
        <input required value="<?php echo $kod; ?>" type="text" class="form-control" name="kod">
    </div>
    <div class="form-group">
        <label for="title">Resim</label>
        <img width="90" src="./admin/<?php echo $resim; ?>" alt="">
        <input required type="file" name="resim">
    </div>
    <div class="form-group">
        <label for="title">Resim2</label>
        <img width="90" src="./admin/<?php echo $resim2; ?>" alt="">
        <input required type="file" name="resim2">
    </div>
    <div class="form-group">
        <label for="title">Resim3</label>
        <img width="90" src="./admin/<?php echo $resim3; ?>" alt="">
        <input required  type="file" name="resim3">
    </div>
    <div class="form-group">
        <label for="title">Resim4</label>
        <img width="90" src="./admin/<?php echo $resim4; ?>" alt="">
        <input required  type="file" name="resim4">
    </div>
    <div class="form-group">
        <label for="title">PDF (1 adet teknik broşür)</label>
        <img width="90" src="./admin/<?php echo $brosur; ?>" alt="">
        <input required type="file" name="brosur">
    </div>
    <div class="form-group">
        <label for="post_tags">Malzeme</label>
        <input required value="<?php echo $malzeme; ?>" type="text" class="form-control" name="malzeme">
    </div>
    <div class="form-group">
        <label for="title">Dış Boyutlar</label>    
        <input required value="<?php echo $dis_boyutlar; ?>" type="text" class="form-control" name="dis_boyutlar">
    </div>
    <div class="form-group">
        <label for="title">İç Boyutlar</label>    
        <input required value="<?php echo $ic_boyutlar; ?>" type="text" class="form-control" name="ic_boyutlar">
    </div>
    <div class="form-group">
        <label for="title">Renk</label>    
        <input required value="<?php echo $renk; ?>" type="text" class="form-control" name="renk">
    </div>
    <div class="form-group">
        <label for="title">Kullanım Alanı</label>    
        <input required value="<?php echo $kullanim_alani; ?>" type="text" class="form-control" name="kullanim_alani">
    </div>
    <div class="form-group">
        <input type="submit" class="btn btn-primary" name="edit_post" value="Publisher Post">
    </div>
</form>
<script>
    document.querySelector("form").addEventListener("submit", function(e) {
        const requiredFields = ["isim", "kod", "malzeme", "dis_boyutlar", "ic_boyutlar", "renk", "kullanim_alani"];
        let hasError = false;

        requiredFields.forEach(name => {
            const input = document.querySelector(`[name="${name}"]`);
            if (!input.value.trim()) {
                input.focus();
                alert(name + " alanı boş bırakılamaz.");
                hasError = true;
                e.preventDefault();
                return false;
            }
        });

        // Dosya alanları kontrolü (isteğe bağlı)
        const fileInputs = ["resim", "resim2", "resim3", "resim4", "brosur"];
        fileInputs.forEach(name => {
            const input = document.querySelector(`[name="${name}"]`);
            const currentImg = document.querySelector(`img[src*="<?php echo $resim; ?>"]`);
            if (!input.files.length && !currentImg) {
                alert(name + " dosyası yüklenmemiş!");
                hasError = true;
                e.preventDefault();
                return false;
            }
        });

        return !hasError;
    });
</script>
