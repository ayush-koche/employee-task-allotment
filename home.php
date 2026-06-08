<?php include('db_connect.php') ?>
<?php
$twhere ="";
if($_SESSION['login_type'] != 1)
  $twhere = "  ";
?>
<!-- Chart.js library CDN (Graph dikhane ke liye) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="col-12">
          <div class="card">
            <div class="card-body">
              Welcome <?php echo $_SESSION['login_name'] ?>!
            </div>
          </div>
  </div>
  <hr>
  <!-- ================= GLOBAL NOTICE BOARD (YAHAN ADD KIYA HAI) ================= -->
<?php
    $notice_qry = $conn->query("SELECT * FROM system_notices limit 1");
    $notice_msg = $notice_qry->num_rows > 0 ? $notice_qry->fetch_assoc()['notice_msg'] : "Welcome to Employee Task Allotment System!";
?>
<div class="col-12 mb-3">
    <div class="alert alert-info alert-dismissible shadow-sm" style="background-color: #17a2b8; color:white; border:none;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="color:white;">×</button>
        <h5><i class="icon fas fa-bullhorn"></i> <b>Announcement Board</b></h5>
        <marquee scrollamount="6" style="font-size:1.2rem; margin-top:5px;"><b><?php echo $notice_msg; ?></b></marquee>
        
        <!-- Sirf Admin ko edit karne ka option dikhega -->
        <?php if($_SESSION['login_type'] == 1): ?>
            <hr style="border-top: 1px solid rgba(255,255,255,0.3);">
            <form id="notice-form" class="form-inline mt-2">
                <input type="text" name="notice_msg" class="form-control form-control-sm w-50 mr-2" value="<?php echo $notice_msg ?>" placeholder="Type new announcement..." required>
                <button type="submit" class="btn btn-sm btn-light text-info"><b>Update Notice</b></button>
            </form>
            <script>
                $('#notice-form').submit(function(e){
                    e.preventDefault();
                    start_load();
                    $.ajax({
                        url:'ajax.php?action=save_notice',
                        method:'POST',
                        data:$(this).serialize(),
                        success:function(resp){
                            if(resp==1) location.reload();
                        }
                    })
                })
            </script>
        <?php endif; ?>
    </div>
</div>
<!-- ============================================================================== -->
  <?php 

    $where = "";
    if($_SESSION['login_type'] == 2){
      $where = " where manager_id = '{$_SESSION['login_id']}' ";
    }elseif($_SESSION['login_type'] == 3){
      $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
    }
     $where2 = "";
    if($_SESSION['login_type'] == 2){
      $where2 = " where p.manager_id = '{$_SESSION['login_id']}' ";
    }elseif($_SESSION['login_type'] == 3){
      $where2 = " where concat('[',REPLACE(p.user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
    }
    
    // Graph ke liye array banaya (Counts store karne ke liye)
    $status_counts = array(0=>0, 1=>0, 2=>0, 3=>0, 4=>0, 5=>0);
    ?>
        
      <div class="row">
        <!-- LEFT SIDE: Table -->
        <div class="col-md-8">
        <div class="card card-outline card-success">
          <div class="card-header">
            <b>Project Progress</b>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table m-0 table-hover">
                <colgroup>
                  <col width="5%">
                  <col width="30%">
                  <col width="35%">
                  <col width="15%">
                  <col width="15%">
                </colgroup>
                <thead>
                  <th>#</th>
                  <th>Project</th>
                  <th>Progress</th>
                  <th>Status</th>
                  <th></th>
                </thead>
                <tbody>
                <?php
                $i = 1;
                $stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                
                $qry = $conn->query("SELECT * FROM project_list $where order by name asc");
                while($row= $qry->fetch_assoc()):
                  
                  $tprog = $conn->query("SELECT * FROM task_list where project_id = {$row['id']}")->num_rows;
                  $cprog = $conn->query("SELECT * FROM task_list where project_id = {$row['id']} and status = 3")->num_rows;
                  $prog = $tprog > 0 ? ($cprog/$tprog) * 100 : 0;
                  $prog = number_format($prog,2);
                  
                  $prog_class = "bg-success"; 
                  if($prog == 0){
                      $prog_class = "bg-secondary"; 
                  } elseif($prog < 50){
                      $prog_class = "bg-danger"; 
                  } elseif($prog < 100){
                      $prog_class = "bg-warning"; 
                  }

                  $prod = $conn->query("SELECT * FROM user_productivity where project_id = {$row['id']}")->num_rows;
                  
                  // SMART AUTOMATIC STATUS LOGIC
                  if($row['status'] != 3) {
                      if($tprog > 0 && $tprog == $cprog) {
                          $row['status'] = 5; // Done
                      } elseif(strtotime(date('Y-m-d')) > strtotime($row['end_date'])) {
                          $row['status'] = 4; // Over Due
                      } elseif($prod > 0 || $cprog > 0) {
                          $row['status'] = 2; // On-Progress
                      } elseif(strtotime(date('Y-m-d')) >= strtotime($row['start_date'])) {
                          $row['status'] = 1; // Started
                      } else {
                          $row['status'] = 0; // Pending
                      }
                      $conn->query("UPDATE project_list SET status = {$row['status']} WHERE id = {$row['id']}");
                  }
                  
                  // Count the status for our Chart
                  $status_counts[$row['status']]++;
                  ?>
                  <tr>
                      <td><?php echo $i++ ?></td>
                      <td>
                          <a><?php echo ucwords($row['name']) ?></a><br>
                          <small>Due: <?php echo date("Y-m-d",strtotime($row['end_date'])) ?></small>
                      </td>
                      <td class="project_progress">
                          <div class="progress progress-sm">
                              <div class="progress-bar <?php echo $prog_class; ?>" role="progressbar" aria-valuenow="<?php echo $prog ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $prog ?>%"></div>
                          </div>
                          <small><?php echo $prog ?>% Complete</small>
                      </td>
                      <td class="project-state">
                          <?php
                            if($stat[$row['status']] =='Pending'){
                              echo "<span class='badge badge-secondary'>{$stat[$row['status']]}</span>";
                            }elseif($stat[$row['status']] =='Started'){
                              echo "<span class='badge badge-primary'>{$stat[$row['status']]}</span>";
                            }elseif($stat[$row['status']] =='On-Progress'){
                              echo "<span class='badge badge-info'>{$stat[$row['status']]}</span>";
                            }elseif($stat[$row['status']] =='On-Hold'){
                              echo "<span class='badge badge-warning'>{$stat[$row['status']]}</span>";
                            }elseif($stat[$row['status']] =='Over Due'){
                              echo "<span class='badge badge-danger'>{$stat[$row['status']]}</span>";
                            }elseif($stat[$row['status']] =='Done'){
                              echo "<span class='badge badge-success'>{$stat[$row['status']]}</span>";
                            }
                          ?>
                      </td>
                      <td>
                        <a class="btn btn-primary btn-sm" href="./index.php?page=view_project&id=<?php echo $row['id'] ?>">
                              <i class="fas fa-folder"></i> View
                        </a>
                      </td>
                  </tr>
                <?php endwhile; ?>
                </tbody>  
              </table>
            </div>
          </div>
        </div>
        </div>
        
        <!-- RIGHT SIDE: Boxes & Chart -->
        <div class="col-md-4">
          <div class="row">
          
          <div class="col-12 col-sm-6 col-md-12">
            <div class="small-box bg-light shadow-sm border">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT * FROM project_list $where")->num_rows; ?></h3>
                <p>Total Projects</p>
              </div>
              <div class="icon">
                <i class="fa fa-layer-group text-primary"></i>
              </div>
            </div>
          </div>
          
          <div class="col-12 col-sm-6 col-md-12">
            <div class="small-box bg-light shadow-sm border">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT t.id FROM task_list t inner join project_list p on p.id = t.project_id $where2")->num_rows; ?></h3>
                <p>Total Tasks</p>
              </div>
              <div class="icon">
                <i class="fa fa-tasks text-info"></i>
              </div>
            </div>
          </div>
          
          <!-- PROJECT STATUS GRAPH CARD -->
          <div class="col-12 col-sm-12 col-md-12">
            <div class="card card-outline card-info shadow-sm border">
              <div class="card-header">
                <b>Project Status Analytics</b>
              </div>
              <div class="card-body p-3">
                <!-- Ye graph ka canvas hai -->
                <canvas id="statusChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
              </div>
            </div>
          </div>

      </div>
     </div>
</div>

<!-- Graph ki Script -->
<script>
    $(document).ready(function(){
        var ctx = document.getElementById('statusChart').getContext('2d');
        var statusChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Started', 'On-Progress', 'On-Hold', 'Over Due', 'Done'],
                datasets: [{
                    data: [
                        <?php echo $status_counts[0]; ?>,
                        <?php echo $status_counts[1]; ?>,
                        <?php echo $status_counts[2]; ?>,
                        <?php echo $status_counts[3]; ?>,
                        <?php echo $status_counts[4]; ?>,
                        <?php echo $status_counts[5]; ?>
                    ],
                    backgroundColor: [
                        '#6c757d', // Secondary for Pending
                        '#007bff', // Primary for Started
                        '#17a2b8', // Info for On-Progress
                        '#ffc107', // Warning for On-Hold
                        '#dc3545', // Danger for Over Due
                        '#28a745'  // Success for Done
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: 'bottom'
                }
            }
        });
    });
</script>