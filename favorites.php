<?php
 include('includes/dbconnect.php');
  include('includes/functions.php');

  session_start();

  if(!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
  }
?>


<!DOCTYPE html>
<html lang="en">
  <body>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Portforlio Tracker</title>
        <link rel="stylesheet" href="css/style.css?<?php echo time() ?>" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href='https://fonts.googleapis.com/css?family=Noto+Sans:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
        <link rel="icon" type="image/png" sizes="32x32" href="investment.png">
        <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
        <script src="js/favorites.js?<?php echo time() ?>" defer></script>
        <script src="js/message.js?<?php echo time() ?>" defer></script>
        <!-- <script src="../js/worldclock.js?<?php echo time() ?>"></script> -->
    </head>

        <header>
          <a href="."><img src="portfolio-ticker-logo.svg" alt="Portfolio Ticker"></a><div class="clockWrapper"><button type ="button" class="secondary" name="worldclock"  id="worldclock">World Clock</button><div id="clock">--:--:--</div></div>
        </header>
        <div class="container">
            <!-- <div class="debug" style="display: flex; color:white"><?php echo $_SERVER['HTTP_HOST']; ?></div> -->
            <div class="sidebar">
                <nav>
                    <ul>
                        <?php
                            $base = (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] === 'localhost') ? 'http://localhost/portfoliotracker/' : 'https://portfoliotracker.tmisura.sk/';

                        ?>

                        <li><a href="<?= $base ?>index.php"><i class="fas fa-home"></i> Domov</a></li>
                        <li><a href="<?= $base ?>/portfolio/index.php"><i class="fas fa-chart-line"></i> Portfólio</a></li>
                        <li><a href="<?= $base ?>providers.php"><i class="fas fa-building"></i> Poskytovatelia</a></li>
                        <li><a href="<?= $base ?>tickers.php"><i class="fas fa-tags"></i> Tickers</a></li>
                        <li><a href="<?= $base ?>notes.php"><i class="fas fa-sticky-note"></i> Poznámky</a></li>
                        <li><a href="<?= $base ?>favorites.php"><i class="fas fa-star"></i> Obľúbené</a></li>
                        <!--  <li><a href="<?= $base ?>influencers.php"><i class="fas fa-users"></i> Influencers</a></li>
                        <li><a href="<?= $base ?>news.php"><i class="fas fa-newspaper"></i> Novinky</a></li>
                        <li><a href="<?= $base ?>settings.php"><i class="fas fa-cogs"></i> Nastavenia</a></li>-->
                        <li><a href="<?= $base ?>logout.php"><i class="fas fa-sign-out-alt"></i> Odhlásiť sa</a></li>

                    </ul>
                </nav>
            </div><!-- side bar -->
            <div class="content">
                <h1>Vitajte v Portfolio Tracker</h1>
                <p>Zoznam oblubeneho assetu.</p> 
            <div class="favorites_wrapper">
            <div class="search_favorite"><input type="text" name="search_asset" placeholder="Search the asset..." autocomplete="off"></div>
            <div class="favorite_asset">
                <?php
                    $favorite_asset = "SELECT a.fav_id, a.ticker_id, b.short_name from favorites a, tickers b WHERE a.ticker_id = b.ticker ORDER BY b.short_name ASC";
                     $result = mysqli_query($link, $favorite_asset) or die("MySQL ERROR: " . mysqli_error($link));
                     if(mysqli_num_rows($result)==0) {
                         echo "<p>There is no ticker in the list. Would you like to add one? </p>"; 
                     }  else {
                            while ($row = mysqli_fetch_array($result)) {
                                $ticker_name = $row['short_name'];
                                $ticker_id = $row['ticker_id'];
                                echo "<button class='button small_button' ticker_id=$ticker_id type='button'>$ticker_name</button>";
                            }                           
                     }
                        
                   echo "<button class='button small_button' name='add_ticker' type='button'>+ Add new ficker</button>";          
                ?>            
            </div><!--favorite asset-->
            </div><!-- content -->   
            </div><!--wrappper-->

        </div><!--container-->    