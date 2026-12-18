<html>
    <head>
        <title>Teamgen V.1</title>
        <link rel="stylesheet" href="style.php" media="screen">
        <?php 
            function size_of_team($val) {
                $ts = $_POST['teamsize'];
                if ($ts > 0 && $ts < 7) {
                    return $ts;
                }
                return 6;
            }

            $filePath = '../pokemon/1.png';

            if (file_exists($filePath)) {
                // Detect the correct MIME type (e.g., image/jpeg, image/png)
                $mimeType = mime_content_type($filePath);
                
                header("Content-Type: " . $mimeType);
                header("Content-Length: " . filesize($filePath));
                
                // Output the image directly to the browser
                readfile($filePath);
                exit;
            }
        ?>
    </head>

    <body>
        <div class="fontWrapper">
            <h1 class="nameplate"> Generate a Team! </h1>
            <form method="post" class="labelForm">
                <div>
                    <label for="teamsize" class="nameplate"> Size of team to generate: </label>
                    <input type="number" id="teamsize" class="stackedLabel" name="teamsize" min="1" max="6"/>
                </div>
                <input type="submit" name="randteam" value="Generate Random Team"/>
            </form>

            <div class="pokeholder">
            <?php
                if(isset($_POST['randteam'])) {
                    $teamsize = size_of_team($_POST['teamsize']);
                    $json = file_get_contents('http://app/teamgen/'.$teamsize);
                    $data = json_decode($json);

                    foreach ($data as $pokedict) {
                        $id = $pokedict?->id;
                        $moves = $pokedict?->competitive_data->moves;
                        $item = $pokedict?->competitive_data->item;
                        if (is_array($item)) {
                            $item = $item[0];
                        }
                        $name = ucfirst($pokedict?->name);
                        $type1 = $pokedict?->types[0]->type->name;
                        $img = '/src/pokemon/0.png';
                        $o = "<div class=pokemon style=\"background-color: var(--$type1)\">";
                        $o .= "<div class=left_wrapper>";
                        $o .= "<div class=nameplate>".$name."</div>";
                        foreach($moves as $move) {
                            if (is_array($move)) {
                                $move = $move[0];
                            }
                            $o .= "<div class=move>".$move."</div>";
                        }
                        $o .= "<div class=item>".$item."</div></div>";
                        $o .= "<div class=right_wrapper>";
                        $o .= "<img src=\"0.png\"/>";
                        $o .= "</div></div>";
                        echo($o);
                    }
                }
            ?>
            </div>
        </div>
    </body>
</html>
