
<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("location:login.php");

}
elseif($_SESSION['usertype']=='admin')
{
    header("location:login.php");
}

$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db);

$name=$_SESSION['username'];

$sql="SELECT * FROM user WHERE username='$name' ";

$result=mysqli_query($data , $sql);

$info = mysqli_fetch_assoc($result);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboaed</title>
    <?php
    include 'student_css.php'

    ?>
    <style type="text/css">

        label
        {
            display: inline-block;
            text-align:right;
            width: 100px;
            padding-top:10px;
            padding-bottom:10px;

        }
        .div_deg
        {
            background-color:skyblue;
            width: 500px;
            padding-top:70px;
            padding-bottom:70px
        }

    </style>
   
</head>
<body>
   <?php
    include 'student_sidebar.php'

    ?>
    <div class="content">
      <center>
        <h1>Update Profile</h1>
        
        <form>
          <div class="div_deg">

            <div>
                <label>Name</label>
                
                <input type="text" name="name" value="<?php echo isset($info['username']) ? $info['username'] : ''; ?>">

            </div>

            <div>
                <label>Email</label>
                <input type="text" name="email">
            </div>

            <div>
                <label>Phone</label>
                <input type="number" name="phone">
            </div>

            <div>
                <label>Password</label>
                <input type="text" name="password">

                
            </div>
            <div>
                <input type="submit" class="btn btn-primary" name="update_profile">
            </div>
          </div>
        </form>
    </center> 

    </div>
    
</body>
</html>