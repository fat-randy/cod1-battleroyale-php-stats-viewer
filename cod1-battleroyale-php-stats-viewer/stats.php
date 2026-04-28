<?php
// Setup:
// Add the location of your stats.de here:
  $db_path = 'E:\DebianServer6\cod1\cod_stats\stats.db';
// Max Winners to show:
  $maxwinners = '10';
// Max Round Fraggers to show:
  $maxfraggers = '10';
// Max Player Counter to show:
  $maxplayercounter = '1'; 
 
?>


<!DOCTYPE html>
<html lang="de">
<head>
	<link rel="icon" href="images/favicon.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoD Battle Royale Stats</title>
    <style>
        body {
            background-color: #1a1a1a;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        #inhalt {
            width: 100%;
            max-width: 1280px;
            background: #262626;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        .header-image {
            text-align: center;
            margin-bottom: 30px;
        }
        .header-image img {
            max-width: 300px;
            border-radius: 4px;
            transition: transform 0.3s;
        }
        .header-image img:hover {
            transform: scale(1.05);
        }
        .stats-container {
            display: flex;
            gap: 20px;
            justify-content: space-between;
        }
        .column {
            flex: 1;
            background: #333;
            padding: 15px;
            border-radius: 6px;
        }
        h2 {
            color: #ff9900;
            font-size: 1.2rem;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            text-align: left;
            background: #444;
            color: #fff;
            padding: 8px;
            font-size: 0.9rem;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #444;
            font-size: 0.85rem;
        }
        tr:hover {
            background: #3d3d3d;
        }
        .highlight {
            color: #ffcc00;
            font-weight: bold;
        }
		a:link { color:#e0e0e0; }
		a:visited { color: #e0e0e0; }
		a:hover { color: #e0e0e0; }
		a:active { color: #e0e0e0; }
    </style>
</head>
<body>

<div id="inhalt">  
    <div class="header-image">
        <a href="#">
            <img src="images/cod.gif" alt="CoD Logo">
        </a>
		<br>Battle Royale Stats Viewer
    </div>

    <div class="stats-container">
        <div class="column">
            <h2>Winners - Top <?php echo"$maxwinners"; ?></h2>
            <?php
						function colored($color)
			{
			  global $settings;

				if($farbe = "yes")
				{
					$color = str_replace('^1', "<font color=\"#f00005\">", $color);
					$color = str_replace("^2", "<font color=\"#25ff47\">", $color);
					$color = str_replace("^3", "<font color=\"#d2cc3c\">", $color);
					$color = str_replace("^4", "<font color=\"#3f54ff\">", $color);
					$color = str_replace("^5", "<font color=\"#3cb2d2\">", $color);
					$color = str_replace("^6", "<font color=\"#d23c9b\">", $color);
					$color = str_replace("^7", "<font color=\"#ffffff\">", $color);
					$color = str_replace("^8", "<font color=\"#64a13f\">", $color);
					$color = str_replace("^9", "<font color=\"#a1a1a1\">", $color);
					$color = str_replace("^0", "<font color=\"#000000\">", $color);

					return $color . "</font>";
				}
				else
				{
					$color = str_replace(array("^1", "^2", "^3", "^4", "^5", "^6", "^7", "^8", "^9", "^0"), "", $color);

					return $color;
				}
			}
            if (file_exists($db_path)) {
                $db = new SQLite3($db_path);
                $results = $db->query("SELECT * FROM match_winners ORDER BY wins DESC LIMIT $maxwinners");
                
                echo "<table>";
                echo "<tr><th>Name</th><th>Wins</th><th>Kills</th><th>Lastseen</th></tr>";
                
                while ($row = $results->fetchArray()) {
                    $update_date = date("d.m.Y", $row['lastseen']);
                    echo "<tr>";
					echo '<td>'.colored(str_replace("\"", "", $row['name'])).'</td>';
                    echo "<td valign='top'>" . $row['wins'] . "</td>";
                    echo "<td class='highlight'>" . $row['total_kills'] . "</td>";
                    echo "<td>" . $update_date . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                $db->close(); 
            } else {
                echo "<p style='color:red;'>Datenbank nicht gefunden.</p>";
            }
            ?>
        </div>
        <div class="column">
            <h2>Round Fraggers - Top <?php echo "$maxfraggers";?></h2>
            <?php
            if (file_exists($db_path)) {
                $db = new SQLite3($db_path);
                $results = $db->query("SELECT * FROM player_best_kills ORDER BY best_kills DESC LIMIT $maxfraggers");
                
                echo "<table>";
                echo "<tr><th>Name</th><th>Kills</th><th>Date</th></tr>";
                
                while ($row = $results->fetchArray()) {
                    $update_date = date("d.m.Y", $row['last_update']);
                    echo "<tr>";
					echo '<td>'.colored(str_replace("\"", "", $row['name'])).'</td>';
                    echo "<td class='highlight'>" . $row['best_kills'] . "</td>";
                    echo "<td>" . $update_date . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                $db->close(); 
            } else {
                echo "<p style='color:red;'>Datenbank nicht gefunden.</p>";
            }
            ?>
        </div>

        <div class="column">
            <h2>Server Player Counter - Top <?php echo "$maxplayercounter";?></h2>
            <?php
            if (file_exists($db_path)) {
                $db = new SQLite3($db_path);
                $results = $db->query("SELECT * FROM player_counts ORDER BY count DESC LIMIT $maxplayercounter");
                
                echo "<table>";
                echo "<tr><th>Player</th><th>Date</th></tr>";
                
                while ($row = $results->fetchArray()) {
                    $datum = date("d.m.y - H:i", $row['timestamp']);
                    echo "<tr>";
                    echo "<td class='highlight'>" . $row['count'] . "</td>"; 
                    echo "<td>" . $datum . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                $db->close(); 
            }
            ?>
        </div>
    </div>
	<br>by fat-randy
	<br>Originals CoD 1.1 MOD from <a href="https://warzone2003.com" target="wz2003">Warzone2003.com</a>
	<br>fat-randys Update from <a href="https://github.com/fat-randy/cod1-battleroyale" target="frwz2003">https://github.com/fat-randy/cod1-battleroyale</a>
</div>

</body>
</html>
