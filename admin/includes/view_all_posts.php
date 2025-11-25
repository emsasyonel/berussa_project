
<table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>İsim</th>
                                    <th>Kod</th>
                                    <th>Resim</th>
                                    <th>Malzeme</th>
                                    <th>Dış Boyutlar</th>
                                    <th>İç Boyutlar</th>
                                    <th>Renk</th>
                                    <th>Kullanım Alanı</th>
                                    <th>Broşür</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 

                                    $query = "SELECT 'kasalar' AS tablo_adi, id, isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur FROM kasalar
                                                UNION
                                                SELECT 'kapaklar', id, isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur FROM kapaklar
                                                UNION
                                                SELECT 'konteyner', id, isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur FROM konteyner
                                                UNION
                                                SELECT 'palet', id, isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur FROM palet
                                                UNION
                                                SELECT 'mobil_rack', id, isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur FROM mobil_rack
                                                UNION
                                                SELECT 'aksesuarlar', id, isim, kod, resim, malzeme, dis_boyutlar, ic_boyutlar, renk, kullanim_alani, brosur FROM aksesuarlar;";
                                    $select_posts = mysqli_query($connection, $query);

                                    while($row = mysqli_fetch_assoc($select_posts)){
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
                                        
                                        echo "<tr>";
                                        echo "<td>$isim</td>";
                                        echo "<td>$kod</td>";
                                        
                                        // $query = "SELECT * FROM categories WHERE cat_id = {$post_category_id}";
                                        // $select_category_id = mysqli_query($connection, $query);
                                        // while($row = mysqli_fetch_assoc($select_category_id)){
                                        //     $cat_id = $row['cat_id'];
                                        //     $cat_title = $row['cat_title'];
                                        
                                        //     echo "<td>{$cat_title}</td>";
                                        // }

                                        echo "<td><img width='70' img src = '../images/$resim'></td>";
                                        echo "<td>$malzeme</td>";
                                        echo "<td>$dis_boyutlar</td>";
                                        echo "<td>$ic_boyutlar</td>";
                                        echo "<td>$renk</td>";
                                        echo "<td>$kullanim_alani</td>";
                                        echo "<td>$brosur</td>";

                                        echo "<td><a href='posts.php?source=edit_post&p_id={$id}&table={$row['tablo_adi']}'>Düzenle</a></td>";
                                        echo "<td><a href='posts.php?delete=$id&table={$row['tablo_adi']}'>Sil</a></td>";
                                        echo "</tr>";
                                    }
                                ?>


                                <?php 
if(isset($_GET['delete']) && isset($_GET['table'])){
    $delete_id = (int)$_GET['delete'];
    $table = $_GET['table'];

    $allowed_tables = ['kasalar', 'kapaklar', 'konteyner', 'palet', 'mobil_rack', 'aksesuarlar'];

    if(in_array($table, $allowed_tables)){
        $query = "DELETE FROM `$table` WHERE id = $delete_id";
        $delete_query = mysqli_query($connection, $query);

        if($delete_query){
            echo '<meta http-equiv="refresh" content="0;url=posts.php">';
            exit;
        } else {
            echo "Silme işlemi başarısız: " . mysqli_error($connection);
        }
    } else {
        echo "Geçersiz tablo adı!";
    }
}

                                ?>
                        </tbody>
</table>
