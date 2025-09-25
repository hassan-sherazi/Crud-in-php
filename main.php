<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <br><br>
    <table border="1px" align="center" width="70%">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Delete</th>
          
        </tr>

        <?php
        include "config.php";

        $query = "SELECT * FROM `signup`";
        $run = mysqli_query($connect, $query);

        while($fetch = mysqli_fetch_assoc($run)){
            $id = $fetch['id'];
            $name = $fetch['name'];
            $email = $fetch['email'];
            $gen = $fetch['gen'];
            echo "
            <tr>
                <td>$name</td>
                <td>$email</td>
                <td>$gen</td>
                <td>
                    <form method='post'>

                        <button name='del' value='$id'>Delete</button>
                       <button><a style = 'text-decoration:none; color:black;' href='update.php?id=$id'>Update</a></button> 

                    </form>
                    
                </td>
            
            </tr>
            ";
        }

        if (isset($_POST['del'])) {
            $getid = $_POST['del']; 
            $squery = "DELETE FROM `signup` WHERE id = $getid";
            $runn = mysqli_query($connect, $squery);

        }
        ?>

    </table>
    <br>
    <br>
    <center>
        <a href="index.HTML"><button>signup</button></a>
    </center>
</body>
</html>
