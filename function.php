<?php 
include "connect_db.php";

if (isset($_POST['btn-submit'])) {
    global $con;
    
    $name  = $_POST['name'];
    $qty   = $_POST['qty'];
    $price = $_POST['price'];
    
    $total = round($qty * $price, 2); // បំបាត់ទសភាគ 2 ខ្ទង់
    $discount = 0;

    if ($total >= 10 && $total <= 20) {
        $discount = 5;
    } elseif ($total > 20 && $total <= 50) {
        $discount = 10;
    } elseif ($total > 50 && $total <= 100) {
        $discount = 15;
    } elseif ($total > 100 && $total <= 200) {
        $discount = 20;
    } elseif ($total > 200) {
        $discount = 30;
    }

    $payment = $total - ($total * $discount / 100);

    $query = "INSERT INTO `tb_product`(`name_product`, `qty`, `price`, `total`, `discount`, `payment`) 
              VALUES ('$name', '$qty', '$price','$total','$discount','$payment')";

    $result = mysqli_query($con, $query);
     header('Location: index.php');

}
function getData(){
    global $con;
    $query = "SELECT * FROM `tb_product`";
    $result = mysqli_query($con, $query); // ✅ កែបញ្ចប់ ;

    if ($result && mysqli_num_rows($result) > 0){
        while($row = $result->fetch_assoc()){ // or mysqli_fetch_assoc($result)
            echo '
            <tr style="text-align: center;">
                <td>'.$row['id'].'</td>
                <td>'.$row['name_product'].'</td>
                <td>'.$row['qty'].'</td>
                <td>'.$row['price'].'</td>
                <td>'.$row['total'].'</td>
                <td>'.$row['discount'].'</td>
                <td>'.$row['payment'].'</td>
                <td>'.$row['date'].'</td>
                <td class="d-flex">
                    <button type="submit" class="btn btn-danger btn-delete" data-bs-toggle="modal" data-bs-target="#exampleModal">Delete</button>
                                             <a class="btn btnedit ms-3 d-flex align-items-center justify-content-center gap-1 btn-warning" data-bs-toggle="modal" data-bs-target="#editModal" href="#"> 
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
                                        Edit</a>
                </td>
            </tr>
            ';
        }
    } else {
        echo '<tr><td colspan="9" class="text-center text-danger">No data found</td></tr>';
    }
}
 if (isset($_POST['btn-yes'])) {
function delete(){
    global $con;
        $id = $_POST['del_id'];

        $query = "DELETE FROM tb_product WHERE id = '$id'";
        $result = mysqli_query($con, $query);
         header('Location: index.php');
    }
   
    delete();
}
if(isset($_POST['btn_update'])){
    global $con;
    $id=$_POST['edit_id'];
    $name=$_POST['edit_nameproduct'];
    $qty=$_POST['edit_qty'];
    $price=$_POST['edit_price'];
    $total=$qty*$price;
    $discount=0;
      if ($total >= 10 && $total <= 20) {
        $discount = 5;
    } elseif ($total > 20 && $total <= 50) {
        $discount = 10;
    } elseif ($total > 50 && $total <= 100) {
        $discount = 15;
    } elseif ($total > 100 && $total <= 200) {
        $discount = 20;
    } elseif ($total > 200) {
        $discount = 30;
    }

    $payment = $total - ($total * $discount / 100);
    $query="UPDATE `tb_product` SET `name_product`='$name',`qty`='$qty',`price`='$price',`total`='$total',`discount`='$discount',`payment`='$payment' WHERE `id`='$id'";
    $result=mysqli_query($con,$query);
     header('Location: index.php');
    if($result){
        echo"success";
    }else{
        echo'error';
    }

}

?>
