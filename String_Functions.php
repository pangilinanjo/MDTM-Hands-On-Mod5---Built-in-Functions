<?php
    $changecharCase = "Holy Angel University";
    $countchar = "Jorlyn Pangilinan";
    $remRep = "!Love,Joy,Hope!";
    $text = "I love DWEB";
    $flowers = ['Roses', 'Tulips', 'Lilies', 'Orchids',
                'Sunflowers', 'Peonies'];
?>

<!DOCTYPE html>
<html lang="en">
  <style>
    * {box-sizing: border-box;
        margin: 0;
        padding: 0;}

    body {background-color: #FFEDF7;
          font-family: 'Libre Baskerville', serif;
          text-align: center;
          color: #903e67;}

    h1 {background-color: #f8c1d9;
              padding: 25px;
              margin-top: auto;
              color: #903e67;
              font-size: 2em;
              margin-bottom: 25px;}

    h2 {color: #903e67;}

    table {margin: 15px auto;
            border-collapse: collapse;
            width: 50%;
            background-color: #f8c1d9;
            border: 1px solid #ffb6c1;
            margin-bottom: 25px;}

    th, td {border: 1px solid #ffb6c1;
            padding: 10px;
            text-align: center;}

    tr:nth-child(even) {background-color: #ffe6f0;}

    footer {background-color: #f8c1d9;
            padding: 25px;
            text-align: center;
            margin-top: auto;
            font-family: 'Libre Baskerville', serif;
            min-height: 25px;}
  </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Built-in Functions</title>
</head>
<body>
    <h1>MDTM Hands-On Mod5 - Built-in Functions</h1>
    <h2>Changing the Case of Characters</h2>
    <table>
      <tr>
        <td>Lowercase</td>
        <td><?= strtolower($changecharCase)?></td>
      </tr>
      <tr>
        <td>Uppercase</td>
        <td><?= strtoupper($changecharCase)?></td>
      </tr>
      <tr>
        <td>Capitalize</td>
        <td><?= ucwords($changecharCase)?></td>
      </tr>
    </table>

    <h2>Counting Characters and Words</h2>
    <table>
      <tr>
        <td>Number of Characters</td>
        <td><?= strlen($countchar)?></td>
      </tr>
      <tr>
        <td>Number of Words</td>
        <td><?= str_word_count($countchar)?></td>
    </table>

    <h2>Removing and Replacing Characters</h2>
    <table>
      <tr>
        <td>Remove whitespaces from left</td>
        <td><?= ltrim($remRep, '!')?></td>
      </tr>
      <tr>
        <td>Remove whitespaces from right</td>
        <td><?= rtrim($remRep, '!')?></td>
      </tr>
      <tr>
        <td>Remove whitespace from left and right</td>
        <td><?= trim($remRep, '!')?></td>
      </tr>
      <tr>
        <td>String replace</td>
        <td><?= str_replace('Love', 'Luv', $remRep)?></td>
      </tr>
      <tr>
        <td>String ireplace</td>
        <td><?= str_ireplace('LOVE', 'Luv', $remRep)?></td>
      </tr>
      <tr>
        <td>String repeat</td>
        <td><?= str_repeat($remRep, 3)?></td>
      </tr>
    </table>

    <h2>Other Built-in Functions</h2>
    <table>
      <tr>
        <td>Round Down "5.59" using floor:</td>
        <td><?= floor(5.59)?></td>
      </tr>
      <tr>
        <td>Position of "love" in $text = "I love DWEB":</td>
        <td><?= strpos($text, 'love')?></td>
      </tr>
      <tr>
        <td>Text/word between position 2 and 5 in $text = "I love DWEB":</td>
        <td><?= substr($text, 2, 5)?></td>
      </tr>
      <tr>
        <td>Square root "64" using sqrt:</td>
        <td><?= sqrt(64)?></td>
      </tr>
      <tr>
        <td>Use preg_match to check if "love" exists in $text = "I love DWEB". (returns 1 if match is found, 0 if no match is found):</td>
        <td><?= preg_match('/love/', $text) ?></td>
      </tr>
      <tr>
        <td>Use preg_replace to change "love" into "like" in $text = "I love DWEB":</td>
        <td><?= preg_replace('/love/', 'like', $text) ?></td>
      </tr>
      <tr>
        <td>Names of the Flowers using implode:</td>
        <td><?= implode(", ", $flowers) ?></td>
      </tr>
      <tr>
        <td>Count the flowers using count:</td>
        <td><?= count($flowers) ?></td>
      </tr>
      <tr>
        <td>Random flower key using array_rand:</td>
        <td><?= array_rand($flowers) ?></td>
      </tr>
    </table>
  <footer>
    &copy; 2026 - Pangilinan, Jorlyn M.
  </footer>
</body>
</html>