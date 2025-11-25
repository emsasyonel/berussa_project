<?php 
    if(isset($_POST['create_post'])){

        $post_category_id = $_POST['post_category'];
        $query = "SELECT isim FROM category WHERE id = $post_category_id";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
        $target_table = $row['isim'];

        $isim = mysqli_real_escape_string($connection, $_POST['isim']);
        $kod = mysqli_real_escape_string($connection, $_POST['kod']);

        $upload_dir = "uploads_image/";
        $pdf_dir = "pdf/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        if (!is_dir($pdf_dir)) {
            mkdir($pdf_dir, 0755, true);
        }

        $resim = basename($_FILES['resim']['name']);
        $resim_path = $upload_dir . $resim;
        move_uploaded_file($_FILES['resim']['tmp_name'], $resim_path);

        $resim2 = basename($_FILES['resim2']['name']);
        $resim_path2 = $upload_dir . $resim2;
        move_uploaded_file($_FILES['resim2']['tmp_name'], $resim_path2);

        $resim3 = basename($_FILES['resim3']['name']);
        $resim_path3 = $upload_dir . $resim3;
        move_uploaded_file($_FILES['resim3']['tmp_name'], $resim_path3);

        $resim4 = basename($_FILES['resim4']['name']);
        $resim_path4 = $upload_dir . $resim4;
        move_uploaded_file($_FILES['resim4']['tmp_name'], $resim_path4);

        $brosur = basename($_FILES['brosur']['name']);
        $brosur_path = $pdf_dir . $brosur;
        move_uploaded_file($_FILES['brosur']['tmp_name'], $brosur_path);

        $malzeme = mysqli_real_escape_string( $connection, $_POST['malzeme']);
        $dis_boyutlar = mysqli_real_escape_string( $connection, $_POST['dis_boyutlar']);
        $ic_boyutlar = mysqli_real_escape_string( $connection, $_POST['ic_boyutlar']);
        $renk = mysqli_real_escape_string( $connection, $_POST['renk']);
        $kullanim_alani = mysqli_real_escape_string( $connection, $_POST['kullanim_alani']);
        

        $query = "INSERT INTO $target_table(isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur, resim2, resim3, resim4)";
        $query .= "VALUES('{$isim}', '{$kod}','{$resim_path}','{$malzeme}','{$dis_boyutlar}','{$ic_boyutlar}','{$renk}','{$kullanim_alani}','{$brosur_path}', '{$resim_path2}', '{$resim_path3}', '{$resim_path4}')";
        $create_post_query = mysqli_query($connection, $query); 
 
        comfirm($create_post_query);
        header("Location: posts.php");

    }




?>


<form action="" method="post" enctype="multipart/form-data">
    <!-- <div class="form-group">
        <label for="title">Post Title</label>
        <input type="text" class="form-control" name="title">
    </div> -->
    <div class="form-group">
        <select name="post_category" id="">
            <?php
            
                $query = "SELECT * FROM category";
                $select_query = mysqli_query($connection, $query);

                comfirm($select_query);

                while($row = mysqli_fetch_assoc($select_query)) {
                    $cat_id = $row["id"];
                    $cat_title = $row["isim"];

                    echo "<option value='{$cat_id}'>{$cat_title}</option>";
                }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label for="title">İsim</label>    
        <input required type="text" class="form-control" placeholder="Örnek: Plastik Kasa" name="isim">
    </div>
    <div class="form-group">
        <label for="post_status">Kod</label>
        <input required type="text" class="form-control" placeholder="Örnek: (KLT - 6429)" name="kod">
    </div>
    <div class="form-group">
        <label style="width:90px;" for="resim">Resim </label>
        <input required type="file" name="resim">
    </div>
    <div class="form-group">
        <label style="width:90px;" for="resim">Resim2 </label>
        <input required type="file" name="resim2">
    </div>
    <div class="form-group">
        <label style="width:90px;" for="resim">Resim3</label>
        <input required type="file" name="resim3">
    </div>
    <div class="form-group">
        <label style="width:90px;" for="resim">Resim4 </label>
        <input required type="file" name="resim4">
    </div>

    <div class="form-group">
        <label style="width:90px;" for="brosur">PDF (1 adet teknik broşür)</label>
        <input required type="file" name="brosur">
    </div>
    <div class="form-group">
        <label for="post_tags">Malzeme</label>
        <input required type="text" class="form-control" placeholder="Örnek: Yüksek Kaliteli Plastik" name="malzeme">
    </div>
    <div class="form-group">
        <label for="post_tags">Dış Boyutlar</label>
        <input required type="text" class="form-control" placeholder="Örnek: 594 x 396 x 280 mm" name="dis_boyutlar">
    </div>
    <div class="form-group">
        <label for="post_tags">İç Boyutlar</label>
        <input required type="text" class="form-control" placeholder="Örnek: 594 x 396 x 280 mm" name="ic_boyutlar">
    </div>
    <div class="form-group">
        <label for="post_tags">Renk</label>
        <input required type="text" class="form-control" placeholder="Örnek: Mavi" name="renk">
    </div>
    <div class="form-group">
        <label for="post_tags">Kullanım Alanı</label>
        <input required type="text" class="form-control" placeholder="Örnek: Endüstriyel, tarım ve gıda sektörü" name="kullanim_alani">
    </div>
    <div class="form-group">
        <input required type="submit" class="btn btn-primary" name="create_post" value="Publisher Post">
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
