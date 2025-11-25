
<table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Haber Başlığı</th>
                                    <th>Özet</th>
                                    <th>Haber İçeriği</th>
                                    <th>Resim</th>
                                    <th>Eklenen Zaman</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 

                                    $query = "SELECT * FROM haberler";
                                    $select_users = mysqli_query($connection, $query);

                                    while($row = mysqli_fetch_assoc($select_users)){
                                        $id = $row['id'];
                                        $haber_basligi = $row['haber_basligi'];
                                        $summary = $row['summary'];
                                        $content = $row['content'];
                                        $resim = $row['resim'];
                                        $created_time = $row['created_time'];
                                        
                                        
                                        echo "<tr>";
                                        echo "<td>$id</td>";
                                        echo "<td>$haber_basligi</td>";
                                        echo "<td>$summary</td>";
                                        echo "<td>$content</td>";
                                        echo "<td>$resim</td>";
                                        echo "<td>$created_time</td>";


                                        // $query = "SELECT * FROM posts WHERE post_id = $comment_post_id";
                                        // $select_comment_id_query = mysqli_query($connection, $query);
                                        // while($row = mysqli_fetch_assoc($select_comment_id_query)){
                                        //     $post_id = $row['post_id'];
                                        //     $post_title = $row['post_title'];
                                        //     echo "<td><a href='../post.php?p_id=$post_id'>$post_title</a></td>";
                                        // }

                                        
                                        echo "<td><a href='users.php?source=edit_user&edit_user=$id'>Edit</a></td>";
                                        echo "<td><a href='users.php?delete=$id'>Delete</a></td>";
                                        echo "</tr>";
                                    }

                                    // if(isset($_GET['change_to_admin'])){
                                    //     $the_users_id = $_GET['change_to_admin'];
                                    //     $query = "UPDATE users SET user_role = 'admin' WHERE id = {$the_users_id}";
                                    //     $change_query = mysqli_query($connection, $query);
                                    //     header("Location: users.php");
                                    // }
                                


                                    // if(isset($_GET['change_to_sub'])){
                                    //     $the_user_id = $_GET['change_to_sub'];
                                    //     $query = "UPDATE users SET user_role = 'subscriber' WHERE user_id = {$the_user_id}";
                                    //     $change_query = mysqli_query($connection, $query);
                                    //     header("Location: users.php");
                                    // }
                                
                                ?>


                                <?php 
                                    if(isset($_GET['delete'])){
                                        $the_users_id = $_GET['delete'];
                                        $query = "DELETE FROM haberler WHERE id = {$the_users_id}";
                                        $delete_query = mysqli_query($connection, $query);
                                        echo '<meta http-equiv="refresh" content="0;url=users.php">';
                                        exit;
                                        }
                                
                                
                                ?>
                        </tbody>

                    </table>
