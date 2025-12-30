<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
{ 
header('location:index.php');
}
else{
// Handle message actions
if(isset($_POST['action'])) {
    $action = $_POST['action'];
    $messageId = $_POST['messageId'];
    
    if($action == 'markRead') {
        mysqli_query($con,"update tblcontact set IsRead=1 where id='$messageId'");
        $msg="Message marked as read";
    } elseif($action == 'markUnread') {
        mysqli_query($con,"update tblcontact set IsRead=0 where id='$messageId'");
        $msg="Message marked as unread";
    } elseif($action == 'delete') {
        mysqli_query($con,"delete from tblcontact where id='$messageId'");
        $msg="Message deleted successfully";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">
        <!-- App title -->
        <title>Newsportal | Contact Messages</title>

        <!-- DataTables -->
        <link href="../plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="../plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
        <script src="assets/js/modernizr.min.js"></script>

    </head>

    <body class="fixed-left">

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Top Bar Start -->
           <?php include('includes/topheader.php');?>
            <!-- ========== Left Sidebar Start ========== -->
             <?php include('includes/leftsidebar.php');?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Contact Messages</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Home</a>
                                        </li>
                                        <li class="active">
                                            Contact Messages
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <!-- Success/Error Messages -->
                        <div class="row">
                            <div class="col-sm-12">  
                                <!---Success Message--->  
                                <?php if($msg){ ?>
                                <div class="alert alert-success" role="alert">
                                    <strong>Well done!</strong> <?php echo htmlentities($msg);?>
                                </div>
                                <?php } ?>

                                <!---Error Message--->
                                <?php if($error){ ?>
                                <div class="alert alert-danger" role="alert">
                                    <strong>Oh snap!</strong> <?php echo htmlentities($error);?>
                                </div>
                                <?php } ?>
                            </div>
                        </div>

                        <!-- Contact Messages Section -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card-box">
                                    <h4 class="m-b-30 m-t-0 header-title"><b>Received Messages</b></h4>
                                    
                                    <div class="table-rep-plugin">
                                        <div class="table-responsive" data-pattern="priority-columns">
                                            <table id="messages-table" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Subject</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query=mysqli_query($con,"select * from tblcontact order by PostingDate desc");
                                                    $cnt=1;
                                                    while($row=mysqli_fetch_array($query))
                                                    {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $cnt;?></td>
                                                        <td><?php echo $row['Name'];?></td>
                                                        <td><?php echo $row['Email'];?></td>
                                                        <td><?php echo $row['Subject'];?></td>
                                                        <td><?php echo date("d-m-Y", strtotime($row['PostingDate']));?></td>
                                                        <td>
                                                            <?php if($row['IsRead']==1) { ?>
                                                                <span class="badge badge-success">Read</span>
                                                            <?php } else { ?>
                                                                <span class="badge badge-warning">Unread</span>
                                                            <?php } ?>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button class="btn btn-sm btn-primary view-message" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['Name'];?>" data-email="<?php echo $row['Email'];?>" data-subject="<?php echo $row['Subject'];?>" data-message="<?php echo $row['Message'];?>">
                                                                    <i class="fa fa-eye"></i> View
                                                                </button>
                                                                
                                                                <?php if($row['IsRead']==0) { ?>
                                                                <form method="post" style="display:inline;">
                                                                    <input type="hidden" name="messageId" value="<?php echo $row['id'];?>">
                                                                    <input type="hidden" name="action" value="markRead">
                                                                    <button type="submit" class="btn btn-sm btn-success">
                                                                        <i class="fa fa-check"></i> Mark Read
                                                                    </button>
                                                                </form>
                                                                <?php } else { ?>
                                                                <form method="post" style="display:inline;">
                                                                    <input type="hidden" name="messageId" value="<?php echo $row['id'];?>">
                                                                    <input type="hidden" name="action" value="markUnread">
                                                                    <button type="submit" class="btn btn-sm btn-warning">
                                                                        <i class="fa fa-envelope"></i> Mark Unread
                                                                    </button>
                                                                </form>
                                                                <?php } ?>
                                                                
                                                                <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                                    <input type="hidden" name="messageId" value="<?php echo $row['id'];?>">
                                                                    <input type="hidden" name="action" value="delete">
                                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                                        <i class="fa fa-trash"></i> Delete
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php 
                                                    $cnt=$cnt+1;
                                                    } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- container -->
                </div> <!-- content -->
                <?php include('includes/footer.php');?>
            </div>
            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->
        </div>
        <!-- END wrapper -->

        <!-- Modal for viewing message -->
        <div id="messageModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="messageModalLabel">Message Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name:</label>
                            <p id="modalName"></p>
                        </div>
                        <div class="form-group">
                            <label>Email:</label>
                            <p id="modalEmail"></p>
                        </div>
                        <div class="form-group">
                            <label>Subject:</label>
                            <p id="modalSubject"></p>
                        </div>
                        <div class="form-group">
                            <label>Message:</label>
                            <p id="modalMessage"></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="replyButton">Reply</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>

        <!-- DataTables -->
        <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="../plugins/datatables/dataTables.bootstrap4.min.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

        <script>
            jQuery(document).ready(function(){
                // Initialize DataTable
                $('#messages-table').DataTable({
                    "pageLength": 10,
                    "order": [[ 4, "desc" ]]
                });
                
                // Handle view message button click
                $('.view-message').on('click', function() {
                    var id = $(this).data('id');
                    var name = $(this).data('name');
                    var email = $(this).data('email');
                    var subject = $(this).data('subject');
                    var message = $(this).data('message');
                    
                    $('#modalName').text(name);
                    $('#modalEmail').text(email);
                    $('#modalSubject').text(subject);
                    $('#modalMessage').text(message);
                    
                    $('#messageModal').modal('show');
                    
                    // Mark message as read when viewed
                    $.ajax({
                        url: '',
                        type: 'POST',
                        data: {
                            action: 'markRead',
                            messageId: id
                        },
                        success: function(response) {
                            // Update the UI to reflect the read status
                            // This would ideally refresh the table or update the specific row
                        }
                    });
                });
                
                // Handle reply button click
                $('#replyButton').on('click', function() {
                    var email = $('#modalEmail').text();
                    window.location.href = 'mailto:' + email;
                });
            });
        </script>
    </body>
</html>
<?php } ?>