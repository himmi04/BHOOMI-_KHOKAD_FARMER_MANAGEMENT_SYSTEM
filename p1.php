<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Farmers Management System</title>
    <style>
      body {
        background-color: #f8f9fa;
        font-family: 'Arial', sans-serif;
      }
      .section {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        margin-bottom: 30px;
      }
      .form-section h2 {
        color: #28a745;
      }
      .data-section h2 {
        color: #28a745;
      }
      .table th {
        background-color: #007bff;
        color: white;
      }
      .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
      }
      .btn-primary:hover {
        background-color: #28a745;
        border-color: #0056b3;
      }
    </style>
  </head>
  <body>
    <div class="container mt-5">
      <h1 class="text-center mb-5 " style="color: #28a745;">Farmers Management System</h1>

      <!-- Form Section -->
<div class="section form-section">
  <h2 class="mb-4">Add Farmer Information</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="Farmer_name">Farmer Name</label>
        <input type="text" class="form-control" id="Farmer_name" name="Farmer_name" placeholder="Enter farmer's name" required>
      </div>
      <div class="form-group col-md-6">
        <label for="Goods_taken">Goods Taken</label>
        <input type="text" class="form-control" id="Goods_taken" name="Goods_taken" placeholder="Enter goods name" required>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="quantity">Quantity</label>
        <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Enter quantity" min="1" required>
      </div>
      <div class="form-group col-md-6">
        <label for="total_price">Total Price</label>
        <input type="number" class="form-control" id="total_price" name="total_price" placeholder="Enter total price" step="0.01" min="0" required>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-12">
        <label for="image">Upload Image</label>
        <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary btn-block" name="submit_button">Submit</button>
  </form>
</div>


      <!-- php code -->

      <?php 
      // session_start();
      include 'connect.php'; 
      ?>
    <!-- php -->
    <!-- get data -->
    <?php
    if (isset($_POST['submit_button'])) {
      // code...
      $n=$_POST["Farmer_name"]; // post ke andr input ka name hona chahiye
      $gt=$_POST["Goods_taken"];
      $qn=$_POST["quantity"];
      $tp=$_POST["total_price"];
      

      

      $qry =  "INSERT INTO `Bhoomi_agency`(`Farmer_name`, `Goods_taken`, `quantity`, `total_price`) VALUES ('$n','$gt','$qn','$tp')";

      $result = mysqli_query($connect , $qry);

      if ($result) {
        // code...
        echo "<script>alert('Registered Successfully!');</script>";
        // Whenever you will refresh old data will not be saved in database .
        header('Location: '.$_SERVER['PHP_SELF']); 
        exit;
      }

      else {
        echo "failed";
      }

      } // If submit button

      $qry2="SELECT * FROM `Bhoomi_agency`;";
      $result2=mysqli_query($connect, $qry2); 
    
    ?>

    <!-- Data Display Section -->
<div class="section data-section">
  <h2 class="mb-4">All Farmers Data</h2>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Farmer Name</th>
          <th>Goods Taken</th>
          <th>Quantity</th>
          <th>Total Price</th>
          <th>Image</th>
        </tr>
      </thead>
      <tbody>
        <!-- PHP loop for data -->
        <?php while ($data2 = mysqli_fetch_assoc($result2)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($data2['Farmer_name']); ?></td>
          <td><?php echo htmlspecialchars($data2['Goods_taken']); ?></td>
          <td><?php echo htmlspecialchars($data2['quantity']); ?></td>
          <td><?php echo htmlspecialchars($data2['total_price']); ?></td>
          <td><?php if (!empty($data2['image_path'])) { ?><img src="<?php echo htmlspecialchars($data2['image_path']); ?>" alt="Image" width="100"><?php } else { echo "No Image"; } ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <p class="text-muted mt-3">Note: This is a static display. In a real application, data would be dynamically loaded from a database.</p>
</div>

      

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

    <?php
    // if (isset($_SESSION['success']) && $_SESSION['success']) {
    //     echo "<script>$('#successModal').modal('show');</script>";
    //     unset($_SESSION['success']); // Clear the flag after showing
    // }
    ?>

  </body>
</html>