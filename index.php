<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Document</title>
</head>
<body>
    <div class="container-xxl" style="height:100vh;">
        <h2 style="text-align: center; padding-top: 80px; padding-bottom: 40px;">Product Crud</h2>
        <div class="row w-100">
            <div class="col-3">
                <div class="container w-100" style="background-color:#BE7B72; border-radius: 10px; box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;">
                    <h3 style="margin-left: 50px; padding-top: 20px;">From Product</h3>
                    <form action="" method="post" class="p-3">
                       <div class="group-form">
                        <label for="">Name_Product</label>
                        <input type="text" name="name" class="form-control" id="">
                       </div>
                         <div class="group-form mt-3">
                        <label for="">Qty</label>
                        <input type="text" name="qty"  class="form-control" id="">
                       </div>
                         <div class="group-form mt-3">
                        <label for="">Price</label>
                        <input type="text" name="price"  class="form-control" id="">
                        
                       </div>
                         <div class="group-form mt-3">
                            <button type="submit" name="btn-submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-danger ms-3">Cancel</button>
                       </div>
                    </form>
                </div>
            </div>
            <div class="col-9">
               <div class="container-fluid">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr style="text-align: center;">
                            <th>Id_product</th>
                            <th>Name_product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Discount</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                         include "function.php";
                         getData();
                        ?>
                        <!-- <tr>
                            <td>1001</td>
                            <td>coca</td>
                            <td>10</td>
                            <td>0.5</td>
                            <td>5</td>
                            <td>2</td>
                            <td>20</td>
                            <td>27/07/20025</td>
                            <td>
                                <button type="submit" class="btn btn-danger">Delete</button>
                                <button type="submit" class="btn btn-warning">Edit</button>
                            </td>
                        </tr> -->
                    </tbody>
                </table>
               </div>
            </div>
        </div>
        
    </div>
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Do you want to delete it?</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
            <input type="hidden" name="del_id" id="delete">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="btn-yes">YES</button>
        </form>
      </div>
      
    </div>
  </div>
</div>
   <!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_id" id="edit_id">
          <div class="mb-2">
              <label>Name_product</label>
              <input type="text" name="edit_nameproduct" class="form-control" id="edit_nameproduct">
          </div>
          <div class="mb-2">
              <label>Qty</label>
              <input type="text" name="edit_qty" class="form-control" id="edit_qty">
          </div>
          <div class="mb-2">
              <label>Price</label>
              <input type="text" name="edit_price" class="form-control" id="edit_price">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="btn_update" class="btn btn-primary">Edit</button>
        </div>
      </div>
    </form>
  </div>
</div>

</body>
</html>
<script>
$(document).ready(function(){
    $(document).on('click', '.btn-delete', function(){
        const $delete_id = $(this).closest('tr').find('td:first-child').text();
        console.log($delete_id);
        $('#delete').val($delete_id);
    });
    $(document).on('click','.btnedit',function(){
        const $edit_id=$(this).parents('tr').find('td:nth-child(1)').text();
        const $edit_name=$(this).parents('tr').find('td:nth-child(2)').text();
        const $edit_qty=$(this).parents('tr').find('td:nth-child(3)').text();
        const $edit_price=$(this).parents('tr').find('td:nth-child(4)').text();
        $('#edit_id').val($edit_id);
        $('#edit_nameproduct').val($edit_name);
        $('#edit_qty').val($edit_qty);
        $('#edit_price').val($edit_price);
        
    })
});

</script>

