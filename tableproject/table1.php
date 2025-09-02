<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style3.css">

    <title>Document</title>
   
   
</head>
<body> 

<table class="table" border = "2px" cellpadding= "5" cellspacing ="0">
  <caption>Students Information</caption>
  <?php 
         $students =array(
                     array ("Student_No"=>"20221","stdName"=>"noursousi","stdEmail"=>"nour@gmail.com","stdGAP"=>80.2),
                     array ("Student_No" => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', '"stdGAP"' => 88.7 ), 
                     array("Student_No" => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.cam', 'stdGAP' => 78.5),
                     array("Student_No" => '10002', 'stdName' => 'Bilal Man', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7),
                     array("Student_No" => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'Isaid@gmail.coml','stdGAP' => 98.7),
                    );
    ?>

  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Student_No</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">GAP</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>20003</td>
      <td>Ahmed Ali</td>
      <td>ahmed@gmail.com</td>
      <td>88.7</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>30304</td>
      <td>Mona Khalid</td>
      <td>mona@gmail.cam</td>
      <td>78.5</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>10002</td>
      <td>Bilal Man</td>
      <td>bilal@gmail.com</td>
      <td>98.7</td>

      
    </tr>
    <tr>
      <th scope="row">4</th>
      <td>10005</td>
      <td>Said Ali</td>
      <td>Isaid@gmail.coml</td>
      <td>98.7</td>

    </tr><tr>
      <th scope="row">5</th>
      <td>20221</td>
      <td>noursousi</td>
      <td>nour@gmail.com</td>
      <td>80.2</td>
</tr>
</tbody>
  <tfoot>
      <tr>
        <td colspan= "5" >
            Student number  :    5

        </td>
    </tr>
</tfoot>

</table>



</body>
</html>
 

