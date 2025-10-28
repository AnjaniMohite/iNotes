<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  
  session_start();

  if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin']==false)
  {
    header("location: /ram/loginSystem/login.php/");
    exit;
  }


?>
<?php
  //INSERT INTO `notes` (`sr.`, `title`, `description`, `t_stamp`) VALUES (NULL, '12th January', 'Birthday of Aruna Mohite to be celebrated on.', current_timestamp());
  $insert=false;
  $update=false;
  $delete=false;
  $servername="localhost";
  $username="root";
  $password="";
  $database="users";
  $conn=mysqli_connect($servername,$username,$password,$database);
  if(!$conn)
  {
    die(mysqli_connect_error());
  }
  if(isset($_GET['delete']))
  {
    $sno=$_GET['delete'];
    $delete=true;
    $sql="DELETE FROM `notes` where `sr.`=$sno";
    $result=mysqli_query($conn,$sql);
  }

  if($_SERVER['REQUEST_METHOD']=='POST')
  {
    if(isset($_POST['snoEdit']))
    {
      $sno=$_POST["snoEdit"];
      $title=$_POST["titleEdit"];
      $desc=$_POST["descEdit"];

      $title=str_replace("<","&lt;",$title);
  $title=str_replace(">","&gt;",$title);

  $desc=str_replace("<","&lt;",$desc);
  $desc=str_replace(">","&gt;",$desc);

  
      $sql="UPDATE `notes` SET `title` = '$title', `description` = '$desc' WHERE `sr.` = $sno";

      $result=mysqli_query($conn,$sql);
      if($result)
      {
        $update=true;
      }
      else
      {
        echo "we could not update successfully";
      }
    }
    else
    {
    $title=$_POST['title'];
    $desc=$_POST['desc'];
    $sno=$_POST['sno'];
  $title=str_replace("<","&lt;",$title);
  $title=str_replace(">","&gt;",$title);

  $desc=str_replace("<","&lt;",$desc);
  $desc=str_replace(">","&gt;",$desc);


    $sql="INSERT INTO `notes` (`title`, `description`,`sno`) VALUES('$title','$desc','$sno')";
    $result=mysqli_query($conn,$sql);
    if($result)
    {
      $insert=true;
    }
    else
    {
      echo 'error';
    }}
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iNotes:) Notes taking making easy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
    
  </head>
  <body>

  
  <div class="modal" tabindex="-1" id="editModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit this Note</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/ram/loginSystem/welcome.php" method="post">
      <div class="modal-body">
        <input type="hidden" name="snoEdit" id="snoEdit">
            <div class="mb-3">
              <div class="mb-3">
                <label for="title" class="form-label">Note Title</label>
                <input type="text" class="form-control" id="titleEdit" name="titleEdit">
              </div>
            </div>
            <div class="mb-3">
              <div class="mb-3">
                <label for="desc" class="form-label">Note Description</label>
                <textarea class="form-control" id="descEdit" name="descEdit" rows="3"></textarea>
              </div>
            </div>
      </div>
      <div class="modal-footer d-block mr-auto">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>

    </div>
  </div>
</div>
<?php require 'partial/_nav.php' ?>

<div class="alert alert-info" role="alert">
Whenever you need to, be sure to logout <a href="/ram/loginSystem/logout.php/" class="alert-link"> using this link</a>. 
</div>



      <?php
        if($insert)
        {
          echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
  <strong>Success!</strong>Your notes has been inserted successfully.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>"; 
        }
      ?>

<?php
        if($delete)
        {
          echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
  <strong>Success!</strong>Your notes has been deleted successfully.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>"; 
        }
      ?>

<?php
        if($update)
        {
          echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
  <strong>Success!</strong>Your notes has been updates successfully.
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>"; 
        }
      ?>

<?php echo     ' <div class="container my-4">
        <h2>Add Note...</h2>
        <form action="/ram/loginSystem/welcome.php" method="post">
            <div class="mb-3">
              <div class="mb-3">
                <label for="title" class="form-label">Note Title</label>
                <input type="text" class="form-control" id="title" name="title">
              </div>
            </div>
            <div class="mb-3">
              <div class="mb-3">
                <label for="desc" class="form-label">Note Description</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
              </div>
            </div>
            <input type="hidden" name="sno" value="'.$_SESSION["sno"].'">
            <button type="submit" class="btn btn-primary">Add Note</button>
          </form>
      </div>';?>

      <div class="container my-4">
        
<table class="table" id="myTable">
  <thead>
    <tr>
      <th scope="col">Sr. No</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php
          $sno=0;
          $sno=$_SESSION['sno'];
          $sql="SELECT * from `notes` where sno=$sno";
          $result=mysqli_query($conn,$sql);
          while($row=mysqli_fetch_assoc($result))
          {
            $sno=$sno+1;
            echo "<tr>
            <th scope='row'>".$sno."</th>
            <td>".$row['title']."</td>
            <td>".$row['description']."</td>
            <td>
            <button type='button' class='btn btn-primary edit' data-bs-toggle='modal' data-bs-target='#editModal'
             id=".$row['sr.'].">Edit</button>

            <button type='button' class='btn btn-primary delete btn-sm'
             id=d".$row['sr.'].">Delete</button>
          </tr>";
          }
        ?>

   
  </tbody>
</table>
      </div>
          <hr>
      <script src="//cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <script>
      let table = new DataTable('#myTable');
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    <script>
  let edits = document.getElementsByClassName('edit');
  Array.from(edits).forEach((element) => {
    element.addEventListener("click", (e) => {
      console.log("edit");
      let tr = e.target.closest("tr"); // safer way to get row
      let title = tr.getElementsByTagName("td")[0].innerText;
      let desc = tr.getElementsByTagName("td")[1].innerText;
      console.log(title, desc);

      document.getElementById('titleEdit').value = title;
      document.getElementById('descEdit').value = desc;
      snoEdit.value=e.target.id;
      console.log(e.target.id);
      $('#editModal').modal('toggle');
      let editModal = new bootstrap.Modal(document.getElementById('editModal'));
      editModal.show();
    });
  });

  let deletes = document.getElementsByClassName('delete');
  Array.from(deletes).forEach((element) => {
    element.addEventListener("click", (e) => {
      console.log("edit");
      sno=e.target.id.substr(1,);
    if(confirm("Are you sure you want to delete this note?!"))
    {
      console.log("yes");
      window.location=`/index.php?delete=${sno}`;
      //create a form and use post request to submit form
    }
    else
    {
      console.log("no");
    }
    });
  });
</script>

<?php include 'partial/_footer.php'; ?>


  </body>
</html>
