<?php
require('C:\xampp\htdocs\Hotel B\admin\INCLUDE\db_conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>ADMIN LOGIN PANEL</title>
     <?php require('C:\xampp\htdocs\Hotel B\admin\INCLUDE\links.php');?>
     <style>
          div.login-form{
               position:absolute;
               top:50%;
               left:50%;
               transform:translate(-50%,-50%);
               width:400px;


          }
     </style>
</head>
<body class="bg-light">
     <div class="login-form text-center rounded bg-white shadow overflow-hide">
     <form method="POST">
          <h4 class="bg-dark text-white py-3">ADMIN LOGIN PANEL</h4>
          <div class="p-4">
          <div class="mb-3">
            
            <input name="admin_name" required type="email" class="form-control shadow-none text-center" placeholder="Admin Name" />
          </div>
          <div class="mb-4">
        
            <input name="admin_pass" required type="Password" class="form-control shadow-none text-center"placeholder="Password"  />
          </div>
          <button  name="login" type="submit" class="btn text-white custom-bg shadow-none">LOGIN</button>
          </div>
     </form>
     </div>
     
     <?php
          if(isset($_POST['login']))
          {
               $frm_data=filteration($_POST);
               echo"<h1>$frm_data[admin_name]</h1>";
               echo"<h1>$frm_data[admin_pass]</h1>";
               print_r($frm_data);
          }
          function filteration($data){
               foreach($data as $key=>$value)
               {
                    $data[$key]=trim($value); // trim uses remove extra spaces
                    $data[$key]=stripcslashes($value); //stripcslashes uses remove backward slashes
                    $data[$key]=htmlspecialchars($value);// convert html specialcharacters to html entities.
                    $data[$key]=strip_tags($value); // strip_tags uses remove html tags


               }
               return $data;
          }

     ?>

<?php require('C:\xampp\htdocs\Hotel B\admin\INCLUDE\script.php');?>
</body>
</html>