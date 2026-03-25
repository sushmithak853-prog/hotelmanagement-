<?php  
session_start();  
if(!isset($_SESSION["user"]))
{
 header("location:index.php");
}
?> 

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SUNRISE HOTEL</title>
	<!-- Bootstrap Styles-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FontAwesome Styles-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    
	<link rel="stylesheet" href="assets/css/morris.css">
	<script src="assets/js/jquery.min.js"></script>
	<script src="assets/js/raphael-min.js"></script>
	<script src="assets/js/morris.min.js"></script>

        <!-- Custom Styles-->
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
     <!-- Google Fonts-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
     <!-- TABLE STYLES-->
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <style>
        .chart-container {
            display: flex;
            justify-content: space-between;
        }
        .chart-box {
            width: 48%;
            padding: 10px;
            border: 1px solid #ccc;
            background: #fff;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div id="wrapper">
        
        <nav class="navbar navbar-default top-navbar" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="home.php"><?php echo $_SESSION["user"]; ?> </a>
            </div>

            <ul class="nav navbar-top-links navbar-right">
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="usersetting.php"><i class="fa fa-user fa-fw"></i> User Profile</a></li>
                        <li><a href="settings.php"><i class="fa fa-gear fa-fw"></i> Settings</a></li>
                        <li class="divider"></li>
                        <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li><a href="home.php"><i class="fa fa-dashboard"></i> Status</a></li>
                    <li><a href="messages.php"><i class="fa fa-desktop"></i> News Letters</a></li>
					<li><a href="roombook.php"><i class="fa fa-bar-chart-o"></i>Room Booking</a></li>
                    <li><a href="payment.php"><i class="fa fa-qrcode"></i> Payment</a></li>
					<li><a class="active-menu" href="profit.php"><i class="fa fa-qrcode"></i> Profit</a></li>
                    <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-header">Profit Details</h1>
                    </div>
                </div>
                
                <div class="row chart-container">
                    <?php 
                    include('db.php');
                    $query = "SELECT * FROM payment";
                    $result = mysqli_query($con, $query);
                    $chart_data = '';
                    $tot = 0;
                    while($row = mysqli_fetch_array($result)) {
                        $chart_data .= "{ date:'".$row["cout"]."', profit:".$row["fintot"] *10/100 ."}, ";
                        $tot = $tot + $row["fintot"] *10/100;
                    }
                    $chart_data = substr($chart_data, 0, -2);
                    ?>
                    <div class="chart-box">
                        <h3>Bar Chart</h3>
                        <div id="chart"></div>
                    </div>
                    <div class="chart-box">
                        <h3>Line Chart</h3>
                        <div id="chart2"></div>
                    </div>
                </div>
                
                <script>
                Morris.Bar({
                    element: 'chart',
                    data: [<?php echo $chart_data; ?>],
                    xkey: 'date',
                    ykeys: ['profit'],
                    labels: ['Profit'],
                    hideHover: 'auto',
                    stacked: true
                });
                
                Morris.Line({
                    element: 'chart2',
                    data: [<?php echo $chart_data; ?>],
                    xkey: 'date',
                    ykeys: ['profit'],
                    labels: ['Profit'],
                    hideHover: 'auto',
                    parseTime: false
                });
                </script>
            </div>
        </div>
    </div>
    
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.metisMenu.js"></script>
    <script src="assets/js/dataTables/jquery.dataTables.js"></script>
    <script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
    <script>
        $(document).ready(function () {
            $('#dataTables-example').dataTable();
        });
    </script>
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
