<?php include 'connect.php'; 
if (isset($_POST['Register'])) {
    $name = mysqli_real_escape_string($connector, $_POST['name']);
    $email = mysqli_real_escape_string($connector, $_POST['Email']);
    $role = mysqli_real_escape_string($connector, $_POST['Role']);
    $password = $_POST['password'];
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO user(name,email, role, password) VALUES ('$name','$email', '$role', '$hashed')";

    if (mysqli_query($connector, $query)) {
        header('Location: index.php'); 
       
    }
 }


include 'connect.php';

if (isset($_POST['Login'])) {
    $email = mysqli_real_escape_string($connector, $_POST['Email']);
    $password = $_POST['password'];

    
    $query = "SELECT * FROM user WHERE Email = '$email'";
    $result = mysqli_query($connector, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['Email'] = $row['Email'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'Admin') {
                header('Location: admin.php');
                exit();
            } else {
                header('Location: user.php');
                exit();
            }
        } else {
            $_SESSION['msg'] = "❌ Incorrect password.";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['msg'] = "❌ No user found. Please register.";
        header("Location: register.php");
        exit();
    }

}




if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($connector, $_POST['name']);
    $description = mysqli_real_escape_string($connector, $_POST['description']);
    $price = mysqli_real_escape_string($connector, $_POST['price']);
    $image_url = mysqli_real_escape_string($connector, $_POST['image']);

    $query = "INSERT INTO food_items (name, description, price, image) VALUES ('$name', '$description', '$price', '$image_url')";
    

    if (mysqli_query($connector, $query)) {
        header('Location: admin.php'); 
       
    }
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $link = $_POST['image'];
    $price = $_POST['price'];

   
    $query = "UPDATE food_items SET name='$name', description='$description', image='$link', price=$price WHERE id=$id";

    if (mysqli_query($connector, $query)) {
        header('Location: admin.php'); }
    }
?>