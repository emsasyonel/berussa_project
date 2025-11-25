<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include("../admin/includes/admin_header.php"); ?>


<body>

    <div id="wrapper">
        <!-- Navigation -->

        <?php include("../admin/includes/admin_navigation.php"); ?>


        <div id="page-wrapper">

            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Admin Paneline Hoş Geldiniz
                            
                            <small></small>
                        </h1>
                        <ol class="breadcrumb">

                        </ol>
                    </div>
                </div>
                <!-- /.row -->
       
                <!-- /.row -->
                
                <div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-file-text fa-5x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                        <?php 
                            $query = "SELECT * FROM kasalar";
                            $select_all_kasalar = mysqli_query($connection, $query);
                            $kasalar_count = mysqli_num_rows($select_all_kasalar);

                            $query2 = "SELECT * FROM kapaklar";
                            $select_all_kapaklar = mysqli_query($connection, $query2);
                            $kapaklar_count = mysqli_num_rows($select_all_kapaklar);

                            $query3 = "SELECT * FROM konteyner";
                            $select_all_konteyner = mysqli_query($connection, $query3);
                            $konteyner_count = mysqli_num_rows($select_all_konteyner);

                            $query4 = "SELECT * FROM palet";
                            $select_all_palet = mysqli_query($connection, $query4);
                            $palet_count = mysqli_num_rows($select_all_palet);

                            $query5 = "SELECT * FROM mobil_rack";
                            $select_all_mobilrack = mysqli_query($connection, $query5);
                            $mobilrack_count = mysqli_num_rows($select_all_mobilrack);

                            $query6 = "SELECT * FROM aksesuarlar";
                            $select_all_aksesuarlar = mysqli_query($connection, $query6);
                            $aksesuarlar_count = mysqli_num_rows($select_all_aksesuarlar);


                            $post_counts = $kasalar_count + $kapaklar_count + $konteyner_count + $palet_count + $mobilrack_count + $aksesuarlar_count;
                        

                            echo "<div class='huge'>{$post_counts}</div>";
                        
                        ?>
                  
                        <div>Toplam Ürün Sayısı</div>
                    </div>
                </div>
            </div>
            <a href="posts.php">
                <div class="panel-footer">
                    <span class="pull-left">Detayları Görüntüle</span>
                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-red">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-3">
                        <i class="fa fa-list fa-5x"></i>
                    </div>
                    <div class="col-xs-9 text-right">
                    <?php 
                            $query = "SELECT * FROM category";
                            $select_all_commets = mysqli_query($connection, $query);

                            $categories_count = mysqli_num_rows($select_all_commets);

                            echo "<div class='huge'>{$categories_count}</div>";
                        
                        ?>
                         <div>Toplam Kategori Sayısı</div>
                    </div>
                </div>
            </div>
            <a href="categories.php">
                <div class="panel-footer">
                    <span class="pull-left">Detayları Görüntüle</span>
                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                    <div class="clearfix"></div>
                </div>
            </a>
        </div>
    </div>
</div>
                <!-- /.row -->

            </div>
            <div class="row">
            <script type="text/javascript">

            // Load the Visualization API and the corechart package.
            google.charts.load('current', {'packages':['corechart']});

            // Set a callback to run when the Google Visualization API is loaded.
            google.charts.setOnLoadCallback(drawChart);

            // Callback that creates and populates a data table,
            // instantiates the pie chart, passes in the data and
            // draws it.
            function drawChart() {

            // Create the data table.
            var data = new google.visualization.DataTable();
            data.addColumn('string', 'Topping');
            data.addColumn('number', 'Slices');
            data.addRows([

                <?php 
                    $element_text = ['Active Posts', 'Draft Posts', 'Comments', 'Pending Comments', 'Users', 'Subscribers','Categories'];
                    $element_count = [$post_counts, $post_draft_count, $comments_count, $post_comment_count, $users_count, $post_subscriber_count, $categories_count];
                    for($i = 0; $i < 7; $i++){
                        echo "['{$element_text[$i]}'" . " ," . "{$element_count[$i]}],";
                    }
                ?>
            ]);

            // Set chart options
            var options = {'title':'',
                            'subtitle': ''};

            // Instantiate and draw our chart, passing in some options.
            var chart = new google.visualization.BarChart(document.getElementById('chart_div'));
            chart.draw(data, options);
            }
            </script>
            <div id="chart_div" style="width: 'auto'; height: 500px;"></div>
            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- /#page-wrapper -->

    </div>

    <?php include("../admin/includes/admin_footer.php"); ?>
</body>

</html>
