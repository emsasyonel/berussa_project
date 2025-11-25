<form action="" method="post">
                                <div class="form-group">
                                    <label for="cat_title">Kategoriyi Düzenle</label>
                                    <?php 
                                    if(isset($_GET['edit'])){
                                        $cat_id = $_GET['edit'];
                                        $query = "SELECT * FROM category WHERE id = $cat_id";
                                        $select_query_id = mysqli_query($connection, $query);

                                        if($row = mysqli_fetch_assoc($select_query_id)){
                                            $cat_id = $row['id'];
                                            $cat_title = $row['isim'];
                                        
                                        }
                                    ?>
                                    <input required value="<?php if(isset($cat_title)){echo $cat_title;} ?>" type="text" name="cat_title" class="form-control">
                                    
                                    <?php }  ?>
                                    <?php 
                                        if(isset($_POST['update_category'])){
                                            $the_cat_title = $_POST['cat_title'];
                                            $query = "UPDATE category SET isim = '{$the_cat_title}' WHERE id = {$cat_id}";
                                            $update_query = mysqli_query( $connection, $query);
                                            echo '<meta http-equiv="refresh" content="0;url=categories.php">';
                                            exit;                                        }
                                    
                                    ?>
                                </div>
                                <div class="form-group">
                                    <input type="submit" name="update_category" value="Kategoriyi Güncelle" class="btn btn-primary">
                                </div>
                            </form>
                            
                            
