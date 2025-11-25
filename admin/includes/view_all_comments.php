
<table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>İsim</th>
                                    <th>Kod</th>
                                    <th>Ürün Açıklaması</th>
                                    <th>Resim</th>
                                    <th>Malzeme</th>
                                    <th>Diş Boyutlar</th>
                                    <th>İç Boyutlar</th>
                                    <th>Renk</th>
                                    <th>Kullanım Alanı</th>
                                    <th>Broşür</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 

                                    $query = "SELECT * FROM kasalar";
                                    $select_comments = mysqli_query($connection, $query);

                                    while($row = mysqli_fetch_assoc($select_comments)){
                                        $id = $row['id'];
                                        $isim = $row['isim'];
                                        $kod = $row['kod'];
                                        $urun_aciklamasi = $row['urun_aciklamasi'];
                                        $resim = $row['resim'];
                                        $malzeme = $row['malzeme'];
                                        $dis_boyutlar = $row['dis_boyutlar'];
                                        $ic_boyutlar = $row['ic_boyutlar'];
                                        $renk = $row['renk'];
                                        $kullanim_alani = $row['kullanim_alani'];
                                        $brosur = $row['brosur'];

                                        $kullanim_alani_kisa = explode('.', $urun_aciklamasi)[0] . '.';
                                        
                                        echo "<tr>";
                                        echo "<td>$id</td>";
                                        echo "<td>$isim</td>";
                                        echo "<td>$kod</td>";
                                        echo "<td>$urun_aciklamasi</td>";
                                        echo "<td>$resim</td>";
                                        echo "<td>$malzeme</td>";
                                        echo "<td>$dis_boyutlar</td>";
                                        echo "<td>$ic_boyutlar</td>";
                                        echo "<td>$renk</td>";
                                        echo "<td>$kullanim_alani</td>";
                                        echo "<td>$brosur</td>";

                                        // $query = "SELECT * FROM category ";
                                        // $select_comment_id_query = mysqli_query($connection, $query);
                                        // while($row = mysqli_fetch_assoc($select_comment_id_query)){
                                        //     $post_id = $row['id'];
                                        //     $post_title = $row['isim'];
                                        //     echo "<td><a href='../post.php?p_id=$post_id'>$post_title</a></td>";
                                        // }

                                        
                                        // echo "<td>$id</td>";
                                        // echo "<td><a href='comments.php?approve=$id'>Approve</a></td>";
                                        // echo "<td><a href='comments.php?unapprove=$id'>Unapprove</a></td>";
                                        echo "<td><a href='comments.php?source=edit_post&p_id=$id'>Edit</a></td>";
                                        echo "<td><a href='comments.php?delete=$id'>Delete</a></td>";
                                        echo "</tr>";
                                    }
                                
                                ?>


                                <?php 
                                    if(isset($_GET['delete'])){
                                        $the_comment_id = $_GET['delete'];
                                        $query = "DELETE FROM comments WHERE comment_id = {$the_comment_id}";
                                        $delete_query = mysqli_query($connection, $query);
                                        header("Location: comments.php");
                                    }
                                
                                
                                ?>
                        </tbody>

                    </table>
