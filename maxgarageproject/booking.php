<?php
    require 'dboooking.php';

    if(isset($_POST['submit']))
    {
        if(registrasi($_POST) > 0)
        {
            echo "<script>
            alert('Booking Berhasil Dilakukan');
            </script>";
            echo "<meta http-equiv='refresh' content='1;url=index.php'>";
        }  else {
            echo mysqli_error($conn);
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration Form</title>
	<link rel="stylesheet" href="booking.css">
</head>
<body>

<div class="wrapper">
  <form action="" method="POST">
    <div class="title">
      Registration Form
    </div>
    <div class="form">
       <div class="inputfield">
          <label>Nama</label>
          <input type="text" class="input" name="nama">
       </div>  
        <div class="inputfield">
          <label>Email</label>
          <input type="text" class="input" name="email">
       </div> 
       <div class="inputfield">
          <label>Tanggal</label>
          <input type="date" class="input" name="tanggal">
       </div>  

        <div class="inputfield">
          <label>Pilih Mekanik</label>
          <div class="custom_select">
            <select name="mekanik">
              <option value="">Select</option>
              <option value="Umar">Umar</option>
              <option value="Apip">Apip</option>
              <option value="Excell">Excell</option>
              <option value="Bintang">Bintang</option>
            </select>
          </div>
       </div> 
        <div class="inputfield">
          <label>No Telepon</label>
          <input type="text" class="input" name="no_telepon">
       </div> 
      <div class="inputfield">
        <input type="submit" value="Booking Now" class="btn" name="submit">
      </div>
    </div>
  </form>
</div>	
	
</body>
</html>